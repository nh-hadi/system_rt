<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Message;
use App\Models\PembayaranIuran;
use App\Models\Iuran;
use App\Models\User;
use App\Models\Warga;
use App\Models\KartuKeluarga;
use App\Models\RiwayatKas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Str;
use App\Traits\ImageCompressor;

class NotifikasiController extends Controller
{
    use ImageCompressor;

    /**
     * Halaman Pusat Notifikasi & Chat Audit RT
     */
    public function index(Request $request)
    {
        $this->ensureTableExists();
        $this->syncPastIuranPayments();

        $user = Auth::user();
        $isPengurus = ($user->isPengurus() || $user->isAdmin()) && session('active_portal_mode', 'pengurus') !== 'warga';
        $selectedUserId = $request->query('user_id');
        $selectedPembayaranId = $request->query('pembayaran_id');
        $filter = $request->query('filter', 'all'); // 'all', 'pending', 'selesai'
        $search = $request->query('q');

        // Statistik Keseluruhan
        $totalPendingIuran = PembayaranIuran::where('status', 'Pending')->count();
        $totalPendingUser = User::where('role', 'Warga')
            ->where(function ($q) {
                $q->where('status', 'Pending')->orWhereNull('status');
            })->count();

        $totalUnreadMessages = Message::where(function ($q) use ($user, $isPengurus) {
            $q->where('recipient_id', $user->id);
            if ($isPengurus) {
                $q->orWhere('recipient_role', 'Semua Pengurus');
            } else {
                $q->orWhere('recipient_role', 'Semua Warga');
            }
        })->where('is_read', false)->count();

        $totalPerluTindakan = $totalPendingIuran + $totalPendingUser;

        if ($isPengurus) {
            // ==========================================
            // LOGIKA UNTUK PENGURUS / ADMIN
            // ==========================================

            // 1. Dapatkan semua Warga yang memiliki aktivitas (Pesan / Pembayaran / Akun)
            $wargaUsersQuery = User::where(function ($q) {
                $q->where('role', 'Warga')->orWhereNotNull('warga_id');
            })
                ->with(['warga.kartuKeluarga.kepalaKeluarga'])
                ->withCount([
                    'sentMessages as unread_messages_count' => function ($q) {
                        $q->where('is_read', false);
                    }
                ]);

            if ($search) {
                $wargaUsersQuery->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhereHas('warga', function ($sub) use ($search) {
                          $sub->where('name', 'like', "%{$search}%")
                              ->orWhere('nik', 'like', "%{$search}%")
                              ->orWhereHas('kartuKeluarga', function ($kkSub) use ($search) {
                                  $kkSub->where('house_number', 'like', "%{$search}%")
                                        ->orWhere('address', 'like', "%{$search}%");
                              });
                      });
                });
            }

            $wargaUsers = $wargaUsersQuery->get();

            // Tambahkan metadata pembayaran pending & pesan terakhir ke setiap warga
            $channels = $wargaUsers->map(function ($wUser) {
                $kkId = $wUser->warga?->kartu_keluarga_id;
                
                // Cek pembayaran iuran pending secara aman
                $pendingIuranCount = 0;
                $totalPaid = 0;
                if ($wUser->warga_id || $kkId) {
                    $pendingIuranCount = PembayaranIuran::where('status', 'Pending')
                        ->where(function ($q) use ($wUser, $kkId) {
                            if ($wUser->warga_id) $q->where('warga_id', $wUser->warga_id);
                            if ($kkId) $q->orWhere('kartu_keluarga_id', $kkId);
                        })->count();

                    $totalPaid = PembayaranIuran::where('status', 'Lunas')
                        ->where(function ($q) use ($wUser, $kkId) {
                            if ($wUser->warga_id) $q->where('warga_id', $wUser->warga_id);
                            if ($kkId) $q->orWhere('kartu_keluarga_id', $kkId);
                        })->sum('amount_paid');
                }

                // Ambil pesan terakhir
                $lastMsg = Message::where(function ($q) use ($wUser) {
                    $q->where('sender_id', $wUser->id)
                      ->orWhere('recipient_id', $wUser->id);
                })->latest()->first();

                return (object)[
                    'user' => $wUser,
                    'warga' => $wUser->warga,
                    'kk' => $wUser->warga?->kartuKeluarga,
                    'house_number' => $wUser->house_number ?: ($wUser->warga?->kartuKeluarga?->house_number ?? 'Belum Diatur'),
                    'pending_iuran_count' => $pendingIuranCount,
                    'is_pending_user' => in_array($wUser->status, ['Pending', null]),
                    'unread_count' => $wUser->unread_messages_count ?? 0,
                    'last_message' => $lastMsg,
                    'last_activity_time' => $lastMsg?->created_at ?? $wUser->created_at,
                    'total_paid' => $totalPaid,
                ];
            });

            // Urutkan channel: Prioritaskan yang ada pembayaran pending / akun pending, lalu pesan terbaru
            $channels = $channels->sort(function ($a, $b) {
                if ($a->pending_iuran_count !== $b->pending_iuran_count) {
                    return $b->pending_iuran_count <=> $a->pending_iuran_count;
                }
                if ($a->is_pending_user !== $b->is_pending_user) {
                    return $b->is_pending_user <=> $a->is_pending_user;
                }
                if ($a->unread_count !== $b->unread_count) {
                    return $b->unread_count <=> $a->unread_count;
                }
                return $b->last_activity_time <=> $a->last_activity_time;
            });

            // Terapkan filter tabs
            if ($filter === 'pending') {
                $channels = $channels->filter(function ($c) {
                    return $c->pending_iuran_count > 0 || $c->is_pending_user || $c->unread_count > 0;
                });
            } elseif ($filter === 'selesai') {
                $channels = $channels->filter(function ($c) {
                    return $c->pending_iuran_count === 0 && !$c->is_pending_user;
                });
            }

            // Tentukan Warga Aktif
            $activeChannel = null;
            if ($selectedUserId) {
                $activeChannel = $channels->firstWhere('user.id', (int)$selectedUserId);

                // Jika warga yang dipilih belum ada di list channels atau tersembunyi karena filter tab
                if (!$activeChannel) {
                    $selectedUser = User::with(['warga.kartuKeluarga.kepalaKeluarga'])->find($selectedUserId);
                    if ($selectedUser) {
                        $kkId = $selectedUser->warga?->kartu_keluarga_id;
                        $pendingIuranCount = 0;
                        $totalPaid = 0;
                        if ($selectedUser->warga_id || $kkId) {
                            $pendingIuranCount = PembayaranIuran::where('status', 'Pending')
                                ->where(function ($q) use ($selectedUser, $kkId) {
                                    if ($selectedUser->warga_id) $q->where('warga_id', $selectedUser->warga_id);
                                    if ($kkId) $q->orWhere('kartu_keluarga_id', $kkId);
                                })->count();

                            $totalPaid = PembayaranIuran::where('status', 'Lunas')
                                ->where(function ($q) use ($selectedUser, $kkId) {
                                    if ($selectedUser->warga_id) $q->where('warga_id', $selectedUser->warga_id);
                                    if ($kkId) $q->orWhere('kartu_keluarga_id', $kkId);
                                })->sum('amount_paid');
                        }

                        $lastMsg = Message::where(function ($q) use ($selectedUser) {
                            $q->where('sender_id', $selectedUser->id)
                              ->orWhere('recipient_id', $selectedUser->id);
                        })->latest()->first();

                        $activeChannel = (object)[
                            'user' => $selectedUser,
                            'warga' => $selectedUser->warga,
                            'kk' => $selectedUser->warga?->kartuKeluarga,
                            'house_number' => $selectedUser->house_number ?: ($selectedUser->warga?->kartuKeluarga?->house_number ?? 'Belum Diatur'),
                            'pending_iuran_count' => $pendingIuranCount,
                            'is_pending_user' => in_array($selectedUser->status, ['Pending', null]),
                            'unread_count' => 0,
                            'last_message' => $lastMsg,
                            'last_activity_time' => $lastMsg?->created_at ?? $selectedUser->created_at,
                            'total_paid' => $totalPaid,
                        ];

                        // Tambahkan ke channels paling atas
                        $channels->prepend($activeChannel);
                    }
                }
            } elseif ($selectedPembayaranId) {
                $targetPembayaran = PembayaranIuran::find($selectedPembayaranId);
                if ($targetPembayaran) {
                    $activeChannel = $channels->first(function ($c) use ($targetPembayaran) {
                        return $c->user->warga_id === $targetPembayaran->warga_id || 
                               ($c->kk && $c->kk->id === $targetPembayaran->kartu_keluarga_id);
                    });
                }
            }

            // Default ke warga pertama dalam daftar jika tidak ada yang dipilih
            if (!$activeChannel && $channels->isNotEmpty()) {
                $activeChannel = $channels->first();
            }

            $messages = collect();
            $pendingPayments = collect();
            $paymentHistory = collect();

            // Otomatis tandai notifikasi sistem (AppNotification) untuk pengurus sebagai dibaca
            AppNotification::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('target_role', 'Semua')
                  ->orWhere('target_role', 'Pengurus');
            })->where('is_read', false)->update(['is_read' => true, 'read_at' => now()]);

            if ($activeChannel) {
                $targetUser = $activeChannel->user;

                // Tandai pesan dari warga ini sebagai sudah dibaca
                Message::where(function ($q) use ($targetUser, $user) {
                    $q->where('sender_id', $targetUser->id)
                      ->where(function ($sq) use ($user) {
                          $sq->where('recipient_id', $user->id)
                             ->orWhere('recipient_role', 'Semua Pengurus')
                             ->orWhereNull('recipient_id');
                      });
                })->where('is_read', false)->update([
                    'is_read' => true,
                    'read_at' => now(),
                ]);

                // Ambil seluruh pesan dalam percakapan
                $messages = Message::with(['sender', 'pembayaranIuran.iuran', 'pembayaranIuran.verifier'])
                    ->where(function ($q) use ($targetUser) {
                        $q->where('sender_id', $targetUser->id)
                          ->orWhere('recipient_id', $targetUser->id);
                    })
                    ->orderBy('created_at', 'asc')
                    ->get();

                // Ambil daftar pembayaran iuran warga ini
                $kkId = $activeChannel->kk?->id;
                $pendingPayments = collect();
                $paymentHistory = collect();

                if ($targetUser->warga_id || $kkId) {
                    $paymentQuery = PembayaranIuran::with(['iuran', 'verifier'])
                        ->where(function ($q) use ($targetUser, $kkId) {
                            if ($targetUser->warga_id) $q->where('warga_id', $targetUser->warga_id);
                            if ($kkId) $q->orWhere('kartu_keluarga_id', $kkId);
                        })
                        ->latest();

                    $pendingPayments = (clone $paymentQuery)->where('status', 'Pending')->get();
                    $paymentHistory = (clone $paymentQuery)->get();
                }
            }

            $allWargas = Warga::with(['kartuKeluarga', 'user'])->orderBy('name', 'asc')->get();

            return view('notifikasi.index', compact(
                'isPengurus',
                'channels',
                'activeChannel',
                'allWargas',
                'messages',
                'pendingPayments',
                'paymentHistory',
                'filter',
                'search',
                'totalPendingIuran',
                'totalPendingUser',
                'totalUnreadMessages',
                'totalPerluTindakan'
            ));

        } else {
            // ==========================================
            // LOGIKA UNTUK WARGA (PORTAL WARGA VIEW)
            // ==========================================
            $kk = $user->warga?->kartuKeluarga;
            $kkId = $kk?->id;

            // Tandai notifikasi sistem (AppNotification) untuk warga ini sebagai sudah dibaca
            AppNotification::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('target_role', 'Semua')
                  ->orWhere('target_role', 'Warga');
            })->where('is_read', false)->update(['is_read' => true, 'read_at' => now()]);

            // Hitung pesan chat yang belum dibuka oleh warga (hanya ditandai dibaca saat membuka tab Chat)
            $unreadChatQuery = Message::where(function ($q) use ($user) {
                $q->where('recipient_id', $user->id)
                  ->orWhere('recipient_role', 'Semua Warga');
            })->where('is_read', false);

            $wargaUnreadChatCount = (clone $unreadChatQuery)->count();

            if ($request->query('tab') === 'chat') {
                $unreadChatQuery->update([
                    'is_read' => true,
                    'read_at' => now(),
                ]);
                $wargaUnreadChatCount = 0;
            }

            // Ambil seluruh percakapan warga dengan Pengurus RT (termasuk pesan iuran keluarga/KK)
            $messages = Message::with(['sender', 'pembayaranIuran.iuran', 'pembayaranIuran.verifier'])
                ->where(function ($q) use ($user, $kkId) {
                    $q->where('sender_id', $user->id)
                      ->orWhere('recipient_id', $user->id)
                      ->orWhere('recipient_role', 'Semua Warga');
                    if ($user->warga_id) {
                        $q->orWhereHas('pembayaranIuran', function ($pq) use ($user) {
                            $pq->where('warga_id', $user->warga_id);
                        });
                    }
                    if ($kkId) {
                        $q->orWhereHas('pembayaranIuran', function ($pq) use ($kkId) {
                            $pq->where('kartu_keluarga_id', $kkId);
                        });
                    }
                })
                ->orderBy('created_at', 'asc')
                ->get();

            // Ambil data iuran warga & keluarga
            $paymentQuery = PembayaranIuran::with(['iuran', 'verifier'])
                ->where(function ($q) use ($user, $kkId) {
                    if ($user->warga_id) $q->where('warga_id', $user->warga_id);
                    if ($kkId) $q->orWhere('kartu_keluarga_id', $kkId);
                })
                ->latest();

            $pendingPayments = (clone $paymentQuery)->where('status', 'Pending')->get();
            $paymentHistory = (clone $paymentQuery)->get();
            $wargaTotalPaid = (clone $paymentQuery)->where('status', 'Lunas')->sum('amount_paid');

            // Pengurus kontak untuk hotline & WhatsApp warga
            $pengurusContact = User::whereIn('role', ['Ketua RT', 'Bendahara', 'Admin'])
                ->whereNotNull('phone')
                ->where('phone', '!=', '')
                ->first() ?? User::whereIn('role', ['Ketua RT', 'Bendahara', 'Admin'])->first();

            $pengurusWa = $pengurusContact?->wa_number ?: ($pengurusContact?->phone ? \App\Models\Warga::formatIndonesianPhone($pengurusContact->phone) : null);
            $activeIurans = Iuran::latest()->get();

            // Bangun daftar notifikasi terpadu untuk Warga (Pembayaran, Peringatan Iuran, Pengumuman, AppNotification)
            $wargaNotifications = collect();

            foreach ($paymentHistory->take(8) as $p) {
                $iuranTitle = $p->iuran?->title ?? 'Iuran Warga';
                $nominal = 'Rp ' . number_format($p->amount_paid ?? 0, 0, ',', '.');
                if ($p->status === 'Lunas') {
                    $wargaNotifications->push((object)[
                        'notif_key' => 'pay-' . $p->id . '-lunas',
                        'title' => "Pembayaran {$iuranTitle} Berhasil",
                        'message' => "Setoran {$nominal} ({$p->period_month}) telah dikonfirmasi Lunas oleh Bendahara RT.",
                        'category' => 'Pembayaran',
                        'icon' => 'fa-circle-check',
                        'color' => 'emerald',
                        'target_type' => 'chat',
                        'pembayaran_id' => $p->id,
                        'action_url' => '#chat',
                        'time' => $p->updated_at ?? $p->created_at,
                    ]);
                } elseif ($p->status === 'Ditolak') {
                    $wargaNotifications->push((object)[
                        'notif_key' => 'pay-' . $p->id . '-ditolak',
                        'title' => "Pembayaran {$iuranTitle} Ditolak",
                        'message' => $p->rejection_reason ?: "Bukti transfer {$nominal} perlu diunggah ulang.",
                        'category' => 'Pembayaran',
                        'icon' => 'fa-triangle-exclamation',
                        'color' => 'rose',
                        'target_type' => 'chat',
                        'pembayaran_id' => $p->id,
                        'action_url' => '#chat',
                        'time' => $p->updated_at ?? $p->created_at,
                    ]);
                } else {
                    $wargaNotifications->push((object)[
                        'notif_key' => 'pay-' . $p->id . '-pending',
                        'title' => "Menunggu Verifikasi: {$iuranTitle}",
                        'message' => "Bukti transfer {$nominal} ({$p->period_month}) sedang ditinjau Pengurus RT.",
                        'category' => 'Pembayaran',
                        'icon' => 'fa-clock',
                        'color' => 'blue',
                        'target_type' => 'chat',
                        'pembayaran_id' => $p->id,
                        'action_url' => '#chat',
                        'time' => $p->created_at,
                    ]);
                }
            }

            // Peringatan iuran aktif yang belum dibayar
            $paidOrPendingIds = $paymentHistory->whereIn('status', ['Lunas', 'Pending'])->pluck('iuran_id')->filter()->toArray();
            foreach ($activeIurans->where('status', 'Aktif') as $ai) {
                if (!in_array($ai->id, $paidOrPendingIds)) {
                    $wargaNotifications->push((object)[
                        'notif_key' => 'iuran-' . $ai->id,
                        'title' => "Pengingat Tagihan: {$ai->title}",
                        'message' => "Tagihan sebesar Rp " . number_format($ai->amount, 0, ',', '.') . " belum dibayar. Ketuk untuk bayar sekarang.",
                        'category' => 'Tagihan',
                        'icon' => 'fa-bell',
                        'color' => 'amber',
                        'target_type' => 'link',
                        'action_url' => route('portal-warga.tagihan', ['highlight' => 'iuran-' . $ai->id]),
                        'time' => $ai->updated_at ?? $ai->created_at,
                    ]);
                }
            }

            // Pengumuman terbaru dari RT
            if (class_exists(\App\Models\Pengumuman::class)) {
                $recentPengumumans = \App\Models\Pengumuman::latest()->take(5)->get();
                foreach ($recentPengumumans as $pg) {
                    $wargaNotifications->push((object)[
                        'notif_key' => 'pengumuman-' . $pg->id,
                        'title' => "Pengumuman: {$pg->title}",
                        'message' => \Illuminate\Support\Str::limit(strip_tags($pg->content ?? $pg->description ?? 'Ada agenda/info baru dari pengurus RT.'), 95),
                        'category' => 'Pengumuman',
                        'icon' => 'fa-bullhorn',
                        'color' => 'indigo',
                        'target_type' => 'link',
                        'action_url' => route('portal-warga.pengumuman', ['highlight' => 'pengumuman-' . $pg->id]),
                        'time' => $pg->created_at,
                    ]);
                }
            }

            // Notifikasi sistem lain (Surat / Umum)
            $sysNotifs = AppNotification::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhereIn('target_role', ['Semua', 'Warga']);
            })->latest()->take(8)->get();

            foreach ($sysNotifs as $sn) {
                $isChatTarget = str_contains(strtolower($sn->action_url ?? ''), 'notifikasi') || str_contains(strtolower($sn->title ?? ''), 'pembayaran');
                $wargaNotifications->push((object)[
                    'notif_key' => 'sys-' . $sn->id,
                    'title' => $sn->title,
                    'message' => $sn->message,
                    'category' => $sn->type ?: 'Info RT',
                    'icon' => $sn->icon ?: 'fa-bell',
                    'color' => 'blue',
                    'target_type' => $isChatTarget ? 'chat' : 'link',
                    'action_url' => $isChatTarget ? '#chat' : ($sn->action_url ?: route('portal-warga.index')),
                    'time' => $sn->created_at,
                ]);
            }

            $wargaNotifications = $wargaNotifications->sortByDesc('time')->values();

            $activeChannel = null;
            $channels = collect();
            $filter = 'all';
            $search = '';

            return view('notifikasi.index', compact(
                'isPengurus',
                'messages',
                'pendingPayments',
                'paymentHistory',
                'kk',
                'totalPendingIuran',
                'totalPendingUser',
                'totalUnreadMessages',
                'totalPerluTindakan',
                'wargaTotalPaid',
                'pengurusContact',
                'pengurusWa',
                'activeIurans',
                'wargaNotifications',
                'wargaUnreadChatCount',
                'activeChannel',
                'channels',
                'filter',
                'search'
            ));
        }
    }

    /**
     * Kirim Pesan Chat Baru / Balasan Audit
     */
    public function sendMessage(Request $request)
    {
        $user = Auth::user();
        $isPengurus = ($user->isPengurus() || $user->isAdmin()) && session('active_portal_mode', 'pengurus') !== 'warga';

        $request->validate([
            'body' => 'required_without:attachment|nullable|string',
            'recipient_id' => 'nullable|exists:users,id',
            'attachment' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $recipientId = null;
        $recipientRole = 'Individu';

        if ($isPengurus) {
            $recipientId = $request->input('recipient_id');
            if (!$recipientId) {
                return back()->with('error', 'Penerima pesan belum dipilih.');
            }

            // Validasi akun warga baru: Wajib dikonfirmasi terlebih dahulu sebelum bisa chat
            $targetUser = User::find($recipientId);
            if ($targetUser && in_array($targetUser->status, ['Pending', null])) {
                $err = 'Akun warga baru ini belum dikonfirmasi. Silakan tinjau data dan konfirmasi akun terlebih dahulu sebelum memulai obrolan.';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['status' => 'error', 'message' => $err], 422);
                }
                return back()->with('error', $err);
            }
        } else {
            // Warga mengirim ke Pengurus RT
            $recipientRole = 'Semua Pengurus';
            // Cari admin/ketua RT teratas untuk menerima pesan
            $firstAdmin = User::whereIn('role', ['Ketua RT', 'Admin', 'Super Admin', 'Bendahara'])->first();
            $recipientId = $firstAdmin?->id;
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $this->compressAndStoreImage($request->file('attachment'), 'chat-attachments', 1200, 85);
        }

        $message = Message::create([
            'sender_id' => $user->id,
            'recipient_id' => $recipientId,
            'recipient_role' => $recipientRole,
            'category' => 'Iuran',
            'subject' => $request->input('subject', 'Percakapan Notifikasi & Audit RT'),
            'body' => $request->input('body', 'Mengirim lampiran'),
            'attachment' => $attachmentPath,
            'message_type' => 'text',
            'is_read' => false,
        ]);

        // Catatan: Tidak perlu membuat AppNotification duplikat untuk pesan obrolan, 
        // karena tabel Message sudah memiliki pencatatan notifikasi pesan tersendiri.

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Pesan berhasil dikirim.',
                'data' => [
                    'id' => $message->id,
                    'body' => $message->body,
                    'sender_name' => $user->name,
                    'is_sender' => true,
                    'attachment_url' => $message->attachment ? asset('storage/' . $message->attachment) : null,
                    'time' => $message->created_at->format('H:i'),
                ]
            ]);
        }

        return redirect()->back()->with('success', 'Pesan berhasil terkirim.');
    }

    /**
     * Verifikasi / Terima Pembayaran Iuran Warga & Kirim Konfirmasi Chat Otomatis
     */
    public function verifikasiPembayaran(Request $request, $id)
    {
        $pembayaran = PembayaranIuran::with(['iuran', 'kartuKeluarga.kepalaKeluarga', 'warga'])->findOrFail($id);
        $user = Auth::user();
        $customNote = $request->input('catatan');

        $pembayaran->update([
            'status' => 'Lunas',
            'verified_by' => $user->id,
            'verified_at' => now(),
        ]);

        $kkName = $pembayaran->kartuKeluarga?->kepalaKeluarga?->name ?? 'Warga';
        $iuranTitle = $pembayaran->iuran?->title ?? 'Iuran RT';

        // 1. Catat ke Riwayat Kas jika belum ada
        $existingKas = RiwayatKas::where('iuran_payment_id', $pembayaran->id)->first();
        if (!$existingKas) {
            RiwayatKas::create([
                'type' => 'Pemasukan',
                'category' => 'Iuran Warga',
                'amount' => $pembayaran->amount_paid,
                'transaction_date' => $pembayaran->payment_date ?? now()->toDateString(),
                'description' => "Pembayaran {$iuranTitle} ({$pembayaran->period_month}) - KK {$kkName}",
                'iuran_payment_id' => $pembayaran->id,
                'proof_file' => $pembayaran->proof_file,
                'created_by' => $user->id,
            ]);
        }

        // 2. Cari Akun User Warga Terkait
        $targetUser = null;
        if ($pembayaran->warga_id) {
            $targetUser = User::where('warga_id', $pembayaran->warga_id)->first();
        }
        if (!$targetUser && $pembayaran->kartu_keluarga_id) {
            $targetUser = User::whereHas('warga', function ($q) use ($pembayaran) {
                $q->where('kartu_keluarga_id', $pembayaran->kartu_keluarga_id);
            })->first();
        }

        // 3. Buat Balasan Chat Konfirmasi Resmi ke Thread Warga
        try {
            $chatBody = "Pembayaran {$iuranTitle} ({$pembayaran->period_month}) sebesar Rp " . number_format($pembayaran->amount_paid, 0, ',', '.') . " telah diverifikasi & disetujui LUNAS oleh Bendahara/Pengurus RT. Kuitansi digital resmi telah aktif dan tercatat pada Buku Kas RT.";
            if ($customNote) {
                $chatBody .= "\n\nCatatan Pengurus: " . $customNote;
            }

            Message::create([
                'sender_id' => $user->id,
                'recipient_id' => $targetUser?->id,
                'recipient_role' => 'Individu',
                'category' => 'Iuran',
                'subject' => "Konfirmasi Lunas: {$iuranTitle}",
                'body' => $chatBody,
                'message_type' => 'iuran_verification',
                'pembayaran_iuran_id' => $pembayaran->id,
                'meta_data' => [
                    'amount' => $pembayaran->amount_paid,
                    'period' => $pembayaran->period_month,
                    'iuran_title' => $iuranTitle,
                    'status' => 'Lunas',
                    'receipt_no' => 'KWT-RT02-' . str_pad($pembayaran->id, 5, '0', STR_PAD_LEFT),
                    'verified_by_name' => $user->name,
                    'verified_at' => now()->toDateTimeString(),
                    'note' => $customNote,
                ],
                'is_read' => false,
            ]);

            // Buat Notifikasi Popover ke Warga
            if ($targetUser) {
                AppNotification::create([
                    'user_id' => $targetUser->id,
                    'title' => 'Pembayaran Iuran Dikonfirmasi Lunas',
                    'message' => "Setoran {$iuranTitle} ({$pembayaran->period_month}) telah disetujui oleh Pengurus RT.",
                    'type' => 'iuran',
                    'icon' => 'fas fa-circle-check',
                    'action_url' => route('notifikasi.index'),
                    'is_read' => false,
                ]);
            }
        } catch (\Throwable $e) {
            // Ignore chat creation error
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Pembayaran iuran berhasil dikonfirmasi dan dicatat ke kas RT.',
            ]);
        }

        return redirect()->back()->with('success', 'Pembayaran iuran berhasil diverifikasi (Lunas), dicatat ke kas, dan notifikasi konfirmasi dikirim ke warga.');
    }

    /**
     * Tolak Pembayaran Iuran Warga & Kirim Alasan ke Thread Chat
     */
    public function tolakPembayaran(Request $request, $id)
    {
        $pembayaran = PembayaranIuran::with(['iuran', 'kartuKeluarga.kepalaKeluarga', 'warga'])->findOrFail($id);
        $user = Auth::user();

        $alasan = $request->input('alasan', 'Bukti transfer tidak valid atau dana belum masuk ke rekening kas RT.');

        $pembayaran->update([
            'status' => 'Ditolak',
            'verified_by' => $user->id,
            'verified_at' => now(),
            'rejection_reason' => $alasan,
        ]);

        $iuranTitle = $pembayaran->iuran?->title ?? 'Iuran RT';

        // Cari Akun User Warga Terkait
        $targetUser = null;
        if ($pembayaran->warga_id) {
            $targetUser = User::where('warga_id', $pembayaran->warga_id)->first();
        }
        if (!$targetUser && $pembayaran->kartu_keluarga_id) {
            $targetUser = User::whereHas('warga', function ($q) use ($pembayaran) {
                $q->where('kartu_keluarga_id', $pembayaran->kartu_keluarga_id);
            })->first();
        }

        // Buat Balasan Chat Penolakan ke Thread Warga
        try {
            $chatBody = "Pengajuan pembayaran {$iuranTitle} ({$pembayaran->period_month}) sebesar Rp " . number_format($pembayaran->amount_paid, 0, ',', '.') . " DITOLAK oleh Pengurus RT.\n\nAlasan Penolakan: " . $alasan . "\n\nSilakan periksa kembali bukti transaksi Anda atau unggah ulang struk pembayaran yang valid.";

            Message::create([
                'sender_id' => $user->id,
                'recipient_id' => $targetUser?->id,
                'recipient_role' => 'Individu',
                'category' => 'Iuran',
                'subject' => "Pembayaran Ditolak: {$iuranTitle}",
                'body' => $chatBody,
                'message_type' => 'iuran_rejection',
                'pembayaran_iuran_id' => $pembayaran->id,
                'meta_data' => [
                    'amount' => $pembayaran->amount_paid,
                    'period' => $pembayaran->period_month,
                    'iuran_title' => $iuranTitle,
                    'status' => 'Ditolak',
                    'rejection_reason' => $alasan,
                    'rejected_by_name' => $user->name,
                    'rejected_at' => now()->toDateTimeString(),
                ],
                'is_read' => false,
            ]);

            if ($targetUser) {
                AppNotification::create([
                    'user_id' => $targetUser->id,
                    'title' => 'Pembayaran Iuran Ditolak',
                    'message' => "Pengajuan {$iuranTitle} ditolak. Alasan: {$alasan}",
                    'type' => 'iuran',
                    'icon' => 'fas fa-triangle-exclamation',
                    'action_url' => route('notifikasi.index'),
                    'is_read' => false,
                ]);
            }
        } catch (\Throwable $e) {
            // Ignore chat error
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Pembayaran iuran telah ditolak dan alasan terkirim ke obrolan warga.',
            ]);
        }

        return redirect()->back()->with('success', 'Pengajuan pembayaran iuran telah ditolak dan pesan alasan dikirim ke warga.');
    }

    /**
     * Konfirmasi / Setujui Pendaftaran Akun Warga Baru
     */
    public function verifikasiAkun(Request $request, $id)
    {
        $targetUser = User::findOrFail($id);
        $adminUser = Auth::user();

        // 1. Hubungkan atau buat data Warga & Kartu Keluarga jika belum ada
        $warga = null;
        if ($targetUser->warga_id) {
            $warga = Warga::find($targetUser->warga_id);
        }

        if (!$warga && !empty($targetUser->nik)) {
            $warga = Warga::where('nik', $targetUser->nik)->first()
                ?? Warga::all()->first(function ($w) use ($targetUser) {
                    return $w->nik === $targetUser->nik;
                });
        }

        $houseNumber = $targetUser->house_number ?: 'Belum Diatur';
        $appSetting = Schema::hasTable('app_settings') ? \Illuminate\Support\Facades\DB::table('app_settings')->first() : null;
        $defaultAddress = $appSetting?->address ?: 'Lingkungan RT Digital';
        
        $rtVal = !empty($targetUser->rt) ? str_pad(preg_replace('/\D/', '', $targetUser->rt), 2, '0', STR_PAD_LEFT) : '02';
        $rwVal = !empty($targetUser->rw) ? str_pad(preg_replace('/\D/', '', $targetUser->rw), 2, '0', STR_PAD_LEFT) : '09';
        $rtRw = "RT {$rtVal} / RW {$rwVal}";

        // Parse blok & nomor_rumah
        $blokVal = $targetUser->blok ?: null;
        $noRumahVal = $targetUser->nomor_rumah ?: null;
        if (!$blokVal && !empty($targetUser->house_number) && $targetUser->house_number !== 'Belum Diatur') {
            if (preg_match('/^(?:no\.?|nomor)\s*([0-9A-Za-z\.\/\-]+)$/i', $targetUser->house_number, $m)) {
                $blokVal = null;
                $noRumahVal = trim($m[1]);
            } elseif (preg_match('/(?:Blok\s+)?([A-Za-z0-9\/\-]+)\s*(?:No\.?|Nomor)?\s*([0-9A-Za-z\.\/\-]+)?/i', $targetUser->house_number, $m)) {
                $b = preg_replace('/^Blok\s+/i', '', trim($m[1] ?? ''));
                $blokVal = (strtolower($b) === 'no' || strtolower($b) === 'nomor') ? null : $b;
                if (!empty($m[2])) {
                    $noRumahVal = preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($m[2]));
                }
            }
        }
        if ($noRumahVal) {
            $noRumahVal = preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($noRumahVal));
        }

        if (!$warga) {
            $kk = KartuKeluarga::where('house_number', $houseNumber)->first();
            if (!$kk) {
                $kk = KartuKeluarga::create([
                    'house_number' => $houseNumber,
                    'address' => 'Blok/Rumah ' . $houseNumber,
                    'rt_rw' => $rtRw,
                    'rt' => $rtVal,
                    'rw' => $rwVal,
                    'blok' => $blokVal,
                    'nomor_rumah' => $noRumahVal,
                    'residence_status' => 'Tetap',
                    'status_ekonomi' => 'Mampu',
                ]);
            }

            $isHead = !$kk->wargas()->where('is_head_of_family', true)->exists();

            $warga = Warga::create([
                'kartu_keluarga_id' => $kk->id,
                'name' => $targetUser->name,
                'nik' => $targetUser->nik ?: ('3201' . random_int(100000000000, 999999999999)),
                'gender' => $request->input('gender', 'L'),
                'religion' => $request->input('religion', 'Islam'),
                'phone' => Warga::formatIndonesianPhone($targetUser->phone),
                'relation' => $isHead ? 'Kepala Keluarga' : 'Anggota',
                'is_head_of_family' => $isHead,
                'rt' => $rtVal,
                'rw' => $rwVal,
                'blok' => $blokVal,
                'nomor_rumah' => $noRumahVal,
            ]);
        } else {
            $wargaUpdate = [
                'name' => $targetUser->name ?: $warga->name,
                'phone' => Warga::formatIndonesianPhone($targetUser->phone ?: $warga->phone),
                'nik' => $targetUser->nik ?: $warga->nik,
            ];
            if ($rtVal) $wargaUpdate['rt'] = $rtVal;
            if ($rwVal) $wargaUpdate['rw'] = $rwVal;
            if ($blokVal) $wargaUpdate['blok'] = $blokVal;
            if ($noRumahVal) $wargaUpdate['nomor_rumah'] = $noRumahVal;
            $warga->update($wargaUpdate);

            if ($warga->kartuKeluarga) {
                $kkUpdate = [];
                if (empty($warga->kartuKeluarga->house_number) || $warga->kartuKeluarga->house_number === 'Belum Diatur') {
                    $kkUpdate['house_number'] = $houseNumber;
                }
                if ($rtVal) $kkUpdate['rt'] = $rtVal;
                if ($rwVal) $kkUpdate['rw'] = $rwVal;
                if ($blokVal) $kkUpdate['blok'] = $blokVal;
                if ($noRumahVal) $kkUpdate['nomor_rumah'] = $noRumahVal;
                if (!empty($kkUpdate)) {
                    $warga->kartuKeluarga->update($kkUpdate);
                }
            }
        }

        // 2. Update status akun user ke Aktif
        $targetUser->warga_id = $warga->id;
        $targetUser->status = 'Aktif';
        $targetUser->email_verified_at = $targetUser->email_verified_at ?: now();
        $targetUser->save();

        // 3. Buat pesan sambutan otomatis di thread chat
        try {
            $welcomeText = "Halo Bapak/Ibu {$targetUser->name}, akun pendaftaran warga Anda telah resmi DISETUJUI & DIKONFIRMASI AKTIF oleh Pengurus RT. Anda sekarang dapat mengakses seluruh layanan portal warga, mengajukan surat, menyetor iuran kas RT, dan berdiskusi di saluran obrolan ini.";

            Message::create([
                'sender_id' => $adminUser ? $adminUser->id : 1,
                'recipient_id' => $targetUser->id,
                'recipient_role' => 'Individu',
                'category' => 'Umum',
                'subject' => 'Akun Warga Telah Dikonfirmasi',
                'body' => $welcomeText,
                'message_type' => 'user_verification',
                'meta_data' => [
                    'status' => 'Aktif',
                    'verified_by_name' => $adminUser ? $adminUser->name : 'Pengurus RT',
                    'verified_at' => now()->toDateTimeString(),
                    'user_name' => $targetUser->name,
                    'house_number' => $targetUser->house_number,
                ],
                'is_read' => false,
            ]);

            // Kirim notifikasi sistem ke warga
            AppNotification::create([
                'user_id' => $targetUser->id,
                'title' => 'Akun Berhasil Dikonfirmasi',
                'message' => 'Akun warga Anda telah disetujui oleh Pengurus RT. Selamat bergabung!',
                'type' => 'akun_disetujui',
                'icon' => 'fas fa-circle-check',
                'action_url' => route('notifikasi.index'),
                'is_read' => false,
            ]);
        } catch (\Throwable $e) {
            // Ignore error
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Akun warga berhasil dikonfirmasi dan diaktifkan.',
            ]);
        }

        return redirect()->route('notifikasi.index', ['user_id' => $targetUser->id])
            ->with('success', "Akun warga {$targetUser->name} berhasil dikonfirmasi dan diaktifkan. Obrolan sekarang terbuka.");
    }

    /**
     * Tolak Pendaftaran Akun Warga Baru
     */
    public function tolakAkun(Request $request, $id)
    {
        $targetUser = User::findOrFail($id);
        $alasan = $request->input('alasan', 'Data pendaftaran tidak sesuai atau bukan warga RT 02 / RW 09.');

        $targetUser->status = 'Ditolak';
        $targetUser->save();

        try {
            AppNotification::where('user_id', $targetUser->id)->delete();
        } catch (\Throwable $e) {
            // Ignore
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Pendaftaran akun warga telah ditolak.',
            ]);
        }

        return redirect()->route('notifikasi.index')
            ->with('success', "Pendaftaran akun warga {$targetUser->name} telah ditolak.");
    }


    /**
     * Endpoint Polling Real-time untuk Pesan Terbaru
     */
    public function pollMessages(Request $request, $userId = null)
    {
        $currentUser = Auth::user();
        $isPengurus = ($currentUser->isPengurus() || $currentUser->isAdmin()) && session('active_portal_mode', 'pengurus') !== 'warga';
        $targetUserId = $userId ?: $request->query('user_id');

        $query = Message::with(['sender', 'pembayaranIuran.iuran', 'pembayaranIuran.verifier']);

        if ($isPengurus && $targetUserId) {
            $query->where(function ($q) use ($targetUserId) {
                $q->where('sender_id', $targetUserId)
                  ->orWhere('recipient_id', $targetUserId);
            });
        } elseif (!$isPengurus) {
            $kkId = $currentUser->warga?->kartu_keluarga_id;
            $query->where(function ($q) use ($currentUser, $kkId) {
                $q->where('sender_id', $currentUser->id)
                  ->orWhere('recipient_id', $currentUser->id)
                  ->orWhere('recipient_role', 'Semua Warga');
                if ($currentUser->warga_id) {
                    $q->orWhereHas('pembayaranIuran', function ($pq) use ($currentUser) {
                        $pq->where('warga_id', $currentUser->warga_id);
                    });
                }
                if ($kkId) {
                    $q->orWhereHas('pembayaranIuran', function ($pq) use ($kkId) {
                        $pq->where('kartu_keluarga_id', $kkId);
                    });
                }
            });
        } else {
            return response()->json(['messages' => []]);
        }

        if ($request->has('last_id')) {
            $query->where('id', '>', (int)$request->query('last_id'));
        }

        $newMessages = $query->orderBy('created_at', 'asc')->get();

        // Tandai sebagai dibaca jika penerima adalah user saat ini
        foreach ($newMessages as $msg) {
            if ($msg->recipient_id === $currentUser->id && !$msg->is_read) {
                $msg->update(['is_read' => true, 'read_at' => now()]);
            }
        }

        return response()->json([
            'count' => $newMessages->count(),
            'messages' => $newMessages->map(function ($m) use ($currentUser) {
                return [
                    'id' => $m->id,
                    'sender_id' => $m->sender_id,
                    'sender_name' => $m->sender?->name ?? 'Pengurus RT',
                    'is_self' => $m->sender_id === $currentUser->id,
                    'body' => $m->body,
                    'message_type' => $m->message_type,
                    'attachment_url' => $m->attachment ? asset('storage/' . $m->attachment) : null,
                    'time' => $m->created_at->format('H:i'),
                    'date' => $m->created_at->format('d M Y'),
                    'meta_data' => $m->meta_data,
                    'pembayaran_id' => $m->pembayaran_iuran_id,
                    'payment_status' => $m->pembayaranIuran?->status,
                ];
            }),
        ]);
    }

    /**
     * Tandai semua percakapan dengan user tertentu sebagai dibaca
     */
    public function markThreadAsRead(Request $request, $userId = null)
    {
        $currentUser = Auth::user();
        $targetUserId = $userId ?: $request->input('user_id');

        if ($targetUserId) {
            Message::where('sender_id', $targetUserId)
                ->where('recipient_id', $currentUser->id)
                ->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now()]);
        }

        return response()->json(['status' => 'success']);
    }


    public function markAsRead($id)
    {
        $user = Auth::user();
        $notif = AppNotification::findOrFail($id);

        if ($notif->user_id === $user->id || 
            $notif->target_role === 'Semua' || 
            ($notif->target_role === 'Pengurus' && $user->isPengurus()) ||
            ($notif->target_role === 'Warga' && $user->isWarga())) {
            
            $notif->update(['is_read' => true, 'read_at' => now()]);

            if ($notif->action_url) {
                return redirect($notif->action_url);
            }
        }

        return back()->with('success', 'Notifikasi telah ditandai sudah dibaca.');
    }

    public function markAllAsRead()
    {
        $user = Auth::user();

        AppNotification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhere('target_role', 'Semua');
            if ($user->isPengurus()) $q->orWhere('target_role', 'Pengurus');
            if ($user->isWarga()) $q->orWhere('target_role', 'Warga');
        })->where('is_read', false)->update(['is_read' => true, 'read_at' => now()]);

        return back()->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
    }

    public function destroy($id)
    {
        $notif = AppNotification::findOrFail($id);
        $notif->delete();

        return back()->with('success', 'Notifikasi berhasil dihapus.');
    }

    /**
     * Hapus Riwayat Chat / Percakapan
     */
    public function clearChatHistory(Request $request, $userId = null)
    {
        $currentUser = Auth::user();
        $isPengurus = ($currentUser->isPengurus() || $currentUser->isAdmin()) && session('active_portal_mode', 'pengurus') !== 'warga';
        $targetUserId = $userId ?: $request->input('user_id');

        if ($isPengurus && $targetUserId) {
            Message::where(function ($q) use ($targetUserId) {
                $q->where('sender_id', $targetUserId)
                  ->orWhere('recipient_id', $targetUserId);
            })->delete();
        } elseif (!$isPengurus) {
            Message::where(function ($q) use ($currentUser) {
                $q->where('sender_id', $currentUser->id)
                  ->orWhere('recipient_id', $currentUser->id);
            })->delete();
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Riwayat pesan obrolan berhasil dihapus.'
            ]);
        }

        return redirect()->back()->with('success', 'Riwayat pesan obrolan berhasil dihapus.');
    }

    /**
     * Membuka atau memulai obrolan baru dengan warga
     */
    public function startChat(Request $request)
    {
        $wargaId = $request->input('warga_id');
        $userId = $request->input('user_id');

        if ($userId) {
            return redirect()->route('notifikasi.index', ['user_id' => $userId, 'filter' => 'all']);
        }

        if ($wargaId) {
            $warga = Warga::findOrFail($wargaId);
            $user = User::where('warga_id', $warga->id)->first();

            if (!$user && !empty($warga->nik)) {
                $user = User::where('nik', $warga->nik)->first();
            }

            if (!$user) {
                // Buat user portal untuk warga ini jika belum ada akun
                $cleanName = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($warga->name));
                $email = ($cleanName ?: 'warga') . $warga->id . '@warga.rt';

                $counter = 1;
                while (User::where('email', $email)->exists()) {
                    $email = ($cleanName ?: 'warga') . $warga->id . '_' . $counter . '@warga.rt';
                    $counter++;
                }

                $user = User::create([
                    'name' => $warga->name,
                    'email' => $email,
                    'phone' => $warga->phone,
                    'nik' => $warga->nik,
                    'house_number' => $warga->kartuKeluarga?->house_number,
                    'password' => \Illuminate\Support\Facades\Hash::make('password123'),
                    'role' => 'Warga',
                    'status' => 'Aktif',
                    'warga_id' => $warga->id,
                ]);
            } else {
                if (!$user->warga_id) {
                    $user->warga_id = $warga->id;
                    $user->save();
                }
            }

            return redirect()->route('notifikasi.index', ['user_id' => $user->id, 'filter' => 'all']);
        }

        return redirect()->route('notifikasi.index');
    }

    public function getUnreadJson()
    {
        $user = Auth::user();
        if (!$user) return response()->json(['count' => 0, 'notifications' => []]);

        $unreadNotifCount = AppNotification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhere('target_role', 'Semua');
            if ($user->isPengurus()) $q->orWhere('target_role', 'Pengurus');
            if ($user->isWarga()) $q->orWhere('target_role', 'Warga');
        })->where('type', '!=', 'pesan')->where('is_read', false)->count();

        $unreadMessageCount = 0;
        if ($user->isPengurus()) {
            $unreadMessageCount = Message::where(function($q) use ($user) {
                $q->where('recipient_id', $user->id)
                  ->orWhere('recipient_role', 'Semua Pengurus');
            })->where('is_read', false)->count();
        } else {
            $unreadMessageCount = Message::where(function($q) use ($user) {
                $q->where('recipient_id', $user->id)
                  ->orWhere('recipient_role', 'Semua Warga');
            })->where('is_read', false)->count();
        }

        // Ambil HANYA notifikasi baru (is_read = false)
        $notifications = AppNotification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhere('target_role', 'Semua');
            if ($user->isPengurus()) $q->orWhere('target_role', 'Pengurus');
            if ($user->isWarga()) $q->orWhere('target_role', 'Warga');
        })->where('type', '!=', 'pesan')->where('is_read', false)->latest()->take(5)->get();

        // Ambil HANYA pesan baru yang belum dibaca (is_read = false)
        $unreadMessagesQuery = Message::with('sender')->where('is_read', false);
        if ($user->isPengurus()) {
            $unreadMessagesQuery->where(function($q) use ($user) {
                $q->where('recipient_id', $user->id)
                  ->orWhere('recipient_role', 'Semua Pengurus');
            });
        } else {
            $unreadMessagesQuery->where(function($q) use ($user) {
                $q->where('recipient_id', $user->id)
                  ->orWhere('recipient_role', 'Semua Warga');
            });
        }
        $unreadMessages = $unreadMessagesQuery->latest()->take(5)->get();

        $items = collect();

        foreach ($notifications as $n) {
            $items->push([
                'id' => 'notif-' . $n->id,
                'title' => $n->title,
                'message' => $n->message,
                'icon' => $n->icon ?: 'fas fa-bell',
                'action_url' => $n->action_url ?: route('notifikasi.index'),
                'time_ago' => $n->created_at ? $n->created_at->diffForHumans() : '',
                'created_at' => $n->created_at,
            ]);
        }

        foreach ($unreadMessages as $m) {
            $senderName = $m->sender?->name ?? 'Pengurus RT';
            $targetUrl = route('notifikasi.index', $user->isPengurus() ? ['user_id' => $m->sender_id] : []);
            $items->push([
                'id' => 'msg-' . $m->id,
                'title' => 'Pesan Baru dari ' . $senderName,
                'message' => Str::limit($m->body, 60),
                'icon' => 'fas fa-comment-dots text-amber-500',
                'action_url' => $targetUrl,
                'time_ago' => $m->created_at ? $m->created_at->diffForHumans() : '',
                'created_at' => $m->created_at,
            ]);
        }

        $sortedItems = $items->sortByDesc('created_at')->values()->take(5);

        $totalUnread = $unreadNotifCount + $unreadMessageCount;

        return response()->json([
            'count' => $totalUnread,
            'notif_count' => $unreadNotifCount,
            'message_count' => $unreadMessageCount,
            'total_unread' => $totalUnread,
            'notifications' => $sortedItems,
        ]);
    }

    /**
     * Sinkronisasi data pembayaran iuran lama agar otomatis muncul di riwayat chat audit
     */
    protected function syncPastIuranPayments(): void
    {
        try {
            $pembayarans = PembayaranIuran::with(['iuran', 'kartuKeluarga.kepalaKeluarga', 'warga'])->get();
            $adminUser = User::whereIn('role', ['Ketua RT', 'Admin', 'Super Admin', 'Bendahara'])->first();

            foreach ($pembayarans as $p) {
                // Cari user pembayar yang ber-role Warga terlebih dahulu
                $payerUser = null;
                if ($p->warga_id) {
                    $payerUser = User::where('warga_id', $p->warga_id)->where('role', 'Warga')->first()
                        ?? User::where('warga_id', $p->warga_id)->first();
                }
                if (!$payerUser && $p->kartu_keluarga_id) {
                    $payerUser = User::whereHas('warga', function ($q) use ($p) {
                        $q->where('kartu_keluarga_id', $p->kartu_keluarga_id);
                    })->where('role', 'Warga')->first()
                        ?? User::whereHas('warga', function ($q) use ($p) {
                            $q->where('kartu_keluarga_id', $p->kartu_keluarga_id);
                        })->first();
                }

                if (!$payerUser) {
                    continue;
                }

                // Perbarui pesan yang sudah ada jika sebelumnya sender_id salah terisi admin
                Message::where('pembayaran_iuran_id', $p->id)
                    ->where('message_type', 'iuran_submission')
                    ->where('sender_id', '!=', $payerUser->id)
                    ->update(['sender_id' => $payerUser->id]);

                Message::where('pembayaran_iuran_id', $p->id)
                    ->whereIn('message_type', ['iuran_verification', 'iuran_rejection'])
                    ->where('recipient_id', '!=', $payerUser->id)
                    ->update(['recipient_id' => $payerUser->id]);

                // Cek apakah pembayaran ini sudah punya pesan submission di tabel messages
                $existingMsg = Message::where('pembayaran_iuran_id', $p->id)
                    ->where('message_type', 'iuran_submission')
                    ->first();

                if (!$existingMsg) {

                    $payerName = $p->warga?->name ?? ($p->kartuKeluarga?->kepalaKeluarga?->name ?? 'Warga');
                    $iuranTitle = $p->iuran?->title ?? 'Iuran RT';

                    // Buat pesan kirim bukti bayar
                    Message::create([
                        'sender_id' => $payerUser->id,
                        'recipient_id' => $adminUser?->id,
                        'recipient_role' => 'Semua Pengurus',
                        'category' => 'Iuran',
                        'subject' => "Setoran Iuran {$iuranTitle} ({$p->period_month})",
                        'body' => $p->note ?: "Saya telah mengirimkan konfirmasi setoran iuran {$iuranTitle} ({$p->period_month}) sebesar Rp " . number_format($p->amount_paid, 0, ',', '.') . " via {$p->payment_method}.",
                        'attachment' => $p->proof_file,
                        'message_type' => 'iuran_submission',
                        'pembayaran_iuran_id' => $p->id,
                        'meta_data' => [
                            'amount' => $p->amount_paid,
                            'period' => $p->period_month,
                            'method' => $p->payment_method,
                            'iuran_title' => $iuranTitle,
                            'status' => $p->status,
                            'warga_name' => $payerName,
                            'house_number' => $p->kartuKeluarga?->house_number,
                            'note' => $p->note,
                        ],
                        'is_read' => true,
                        'created_at' => $p->created_at,
                        'updated_at' => $p->created_at,
                    ]);
                }

                $payerName = $p->warga?->name ?? ($p->kartuKeluarga?->kepalaKeluarga?->name ?? 'Warga');
                $iuranTitle = $p->iuran?->title ?? 'Iuran RT';

                // Pastikan pesan konfirmasi balasan dari Pengurus selalu ada jika status sudah Lunas / Ditolak
                if ($p->status === 'Lunas' && !Message::where('pembayaran_iuran_id', $p->id)->where('message_type', 'iuran_verification')->exists()) {
                    Message::create([
                        'sender_id' => $adminUser?->id ?? 1,
                        'recipient_id' => $payerUser->id,
                        'recipient_role' => 'Individu',
                        'category' => 'Iuran',
                        'subject' => "Konfirmasi Lunas: {$iuranTitle}",
                        'body' => "Pembayaran {$iuranTitle} ({$p->period_month}) sebesar Rp " . number_format($p->amount_paid, 0, ',', '.') . " telah diverifikasi & disetujui LUNAS oleh Bendahara RT. Kuitansi resmi telah aktif dan tercatat pada Buku Kas RT.",
                        'message_type' => 'iuran_verification',
                        'pembayaran_iuran_id' => $p->id,
                        'meta_data' => [
                            'amount' => $p->amount_paid,
                            'period' => $p->period_month,
                            'iuran_title' => $iuranTitle,
                            'status' => 'Lunas',
                            'receipt_no' => 'KWT-RT02-' . str_pad($p->id, 5, '0', STR_PAD_LEFT),
                            'verified_by_name' => $adminUser?->name ?? 'Bendahara RT',
                            'verified_at' => ($p->updated_at ?? now())->toDateTimeString(),
                        ],
                        'is_read' => true,
                        'created_at' => $p->updated_at ?? now(),
                        'updated_at' => $p->updated_at ?? now(),
                    ]);
                } elseif ($p->status === 'Ditolak' && !Message::where('pembayaran_iuran_id', $p->id)->where('message_type', 'iuran_rejection')->exists()) {
                    Message::create([
                        'sender_id' => $adminUser?->id ?? 1,
                        'recipient_id' => $payerUser->id,
                        'recipient_role' => 'Individu',
                        'category' => 'Iuran',
                        'subject' => "Pembayaran Ditolak: {$iuranTitle}",
                        'body' => "Pengajuan pembayaran {$iuranTitle} ({$p->period_month}) DITOLAK oleh Pengurus RT. Alasan: " . ($p->rejection_reason ?: 'Bukti transfer tidak valid.'),
                        'message_type' => 'iuran_rejection',
                        'pembayaran_iuran_id' => $p->id,
                        'meta_data' => [
                            'amount' => $p->amount_paid,
                            'period' => $p->period_month,
                            'iuran_title' => $iuranTitle,
                            'status' => 'Ditolak',
                            'rejection_reason' => $p->rejection_reason ?: 'Bukti transfer tidak valid.',
                            'rejected_by_name' => $adminUser?->name ?? 'Pengurus RT',
                            'rejected_at' => ($p->updated_at ?? now())->toDateTimeString(),
                        ],
                        'is_read' => true,
                        'created_at' => $p->updated_at ?? now(),
                        'updated_at' => $p->updated_at ?? now(),
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // Log & continue
        }
    }

    protected function ensureTableExists(): void
    {
        if (!Schema::hasTable('app_notifications')) {
            Schema::create('app_notifications', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('target_role', 50)->nullable();
                $table->string('type', 50)->default('pesan');
                $table->string('title');
                $table->text('message');
                $table->string('icon', 100)->default('fas fa-bell');
                $table->string('action_url')->nullable();
                $table->boolean('is_read')->default(false);
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }
    }
}
