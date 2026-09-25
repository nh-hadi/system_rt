<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class PesanController extends Controller
{
    /**
     * Halaman Kotak Masuk & Pesan Terkirim
     */
    public function index(Request $request)
    {
        $this->ensureTablesExist();
        $this->seedSampleMessagesIfEmpty();

        $user = Auth::user();
        $tab = $request->input('tab', 'inbox');
        $category = $request->input('category');
        $search = $request->input('q');

        if ($tab === 'sent') {
            $query = Message::with(['recipient', 'sender'])->where('sender_id', $user->id);
        } else {
            // Kotak Masuk (Inbox): Pesan pribadi ke user atau broadcast sesuai role
            $query = Message::with(['sender', 'recipient'])->where(function ($q) use ($user) {
                $q->where('recipient_id', $user->id);
                if ($user->isWarga()) {
                    $q->orWhere('recipient_role', 'Semua Warga');
                }
                if ($user->isPengurus()) {
                    $q->orWhere('recipient_role', 'Semua Pengurus');
                }
            });
        }

        // Filter Kategori
        if ($category) {
            $query->where('category', $category);
        }

        // Pencarian Subjek / Isi
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('body', 'like', "%{$search}%");
            });
        }

        $messages = $query->latest()->paginate(10)->withQueryString();

        // Hitung statistik
        $unreadCount = Message::where(function ($q) use ($user) {
            $q->where('recipient_id', $user->id);
            if ($user->isWarga()) $q->orWhere('recipient_role', 'Semua Warga');
            if ($user->isPengurus()) $q->orWhere('recipient_role', 'Semua Pengurus');
        })->where('is_read', false)->count();

        $inboxCount = Message::where(function ($q) use ($user) {
            $q->where('recipient_id', $user->id);
            if ($user->isWarga()) $q->orWhere('recipient_role', 'Semua Warga');
            if ($user->isPengurus()) $q->orWhere('recipient_role', 'Semua Pengurus');
        })->count();

        $sentCount = Message::where('sender_id', $user->id)->count();

        return view('pesan.index', compact(
            'messages',
            'tab',
            'category',
            'search',
            'unreadCount',
            'inboxCount',
            'sentCount'
        ));
    }

    /**
     * Form Tulis Pesan Baru
     */
    public function create(Request $request)
    {
        $this->ensureTablesExist();
        $user = Auth::user();

        // Tentukan daftar penerima berdasarkan peran pengirim
        if ($user->isPengurus()) {
            // Pengurus bisa kirim ke Warga spesifik atau broadcast ke semua warga
            $recipients = User::where('id', '!=', $user->id)->get();
            $canBroadcast = true;
            // Warga mengirim ke Pengurus RT (Ketua RT, Sekretaris, Bendahara, Pengurus, Seksi Keamanan, Admin)
            $recipients = User::whereIn('role', ['Admin', 'Super Admin', 'Ketua RT', 'Sekretaris', 'Bendahara', 'Pengurus', 'Seksi Keamanan'])
                ->where('id', '!=', $user->id)
                ->orderBy('role', 'asc')
                ->get();
            $canBroadcast = false;
        }

        $replyTo = null;
        if ($request->filled('reply_to')) {
            $replyTo = Message::with('sender')->find($request->reply_to);
        }

        return view('pesan.create', compact('recipients', 'canBroadcast', 'replyTo'));
    }

    /**
     * Simpan Pesan Baru & Buat Notifikasi Otomatis
     */
    public function store(Request $request)
    {
        $this->ensureTablesExist();
        $user = Auth::user();

        $request->validate([
            'subject' => 'required|string|max:255',
            'category' => 'required|in:Aspirasi,Keluhan,Pertanyaan,Iuran,Administrasi,Umum',
            'body' => 'required|string',
            'recipient_type' => 'required|in:individu,semua_warga,semua_pengurus',
        ], [
            'subject.required' => 'Judul / Subjek pesan wajib diisi.',
            'body.required' => 'Isi pesan wajib ditulis.',
            'category.required' => 'Kategori pesan wajib dipilih.',
        ]);

        $recipientId = null;
        $recipientRole = 'Individu';

        if ($request->recipient_type === 'semua_warga' && $user->isPengurus()) {
            $recipientRole = 'Semua Warga';
        } elseif ($request->recipient_type === 'semua_pengurus') {
            $recipientRole = 'Semua Pengurus';
        } else {
            $request->validate([
                'recipient_id' => 'required|exists:users,id',
            ], [
                'recipient_id.required' => 'Penerima pesan wajib dipilih.',
            ]);
            $recipientId = $request->recipient_id;
        }

        $message = Message::create([
            'sender_id' => $user->id,
            'recipient_id' => $recipientId,
            'recipient_role' => $recipientRole,
            'category' => $request->category,
            'subject' => $request->subject,
            'body' => $request->body,
            'is_read' => false,
        ]);

        // Buat Notifikasi Otomatis untuk Penerima
        if ($recipientRole === 'Semua Warga') {
            AppNotification::create([
                'user_id' => null,
                'target_role' => 'Warga',
                'type' => 'pesan',
                'title' => 'Pengumuman Baru dari Pengurus RT',
                'message' => "{$user->name}: {$request->subject}",
                'icon' => 'fas fa-bullhorn',
                'action_url' => route('pesan.show', $message->id),
            ]);
        } elseif ($recipientRole === 'Semua Pengurus') {
            AppNotification::create([
                'user_id' => null,
                'target_role' => 'Pengurus',
                'type' => 'pesan',
                'title' => "Pesan Baru dari {$user->name}",
                'message' => "[{$request->category}] {$request->subject}",
                'icon' => 'fas fa-envelope-open-text',
                'action_url' => route('pesan.show', $message->id),
            ]);
        } else {
            AppNotification::create([
                'user_id' => $recipientId,
                'type' => 'pesan',
                'title' => "Pesan Baru dari {$user->name}",
                'message' => $request->subject,
                'icon' => 'fas fa-envelope',
                'action_url' => route('pesan.show', $message->id),
            ]);
        }

        return redirect()->route('pesan.index')
            ->with('success', 'Pesan Anda berhasil dikirim.');
    }

    /**
     * Tampilkan Detail Pesan & Rantai Percakapan
     */
    public function show($id)
    {
        $this->ensureTablesExist();
        $user = Auth::user();

        $message = Message::with(['sender', 'recipient', 'replies.sender'])->findOrFail($id);

        // Tandai sudah dibaca jika penerimanya adalah user saat ini
        if ($message->recipient_id === $user->id || 
           ($message->recipient_role === 'Semua Warga' && $user->isWarga()) ||
           ($message->recipient_role === 'Semua Pengurus' && $user->isPengurus())) {
            if (!$message->is_read) {
                $message->update([
                    'is_read' => true,
                    'read_at' => now(),
                ]);
            }
        }

        return view('pesan.show', compact('message'));
    }

    /**
     * Balas Pesan dalam Percakapan
     */
    public function reply(Request $request, $id)
    {
        $this->ensureTablesExist();
        $user = Auth::user();

        $parentMessage = Message::findOrFail($id);

        $request->validate([
            'body' => 'required|string',
        ], [
            'body.required' => 'Isi balasan wajib diisi.',
        ]);

        // Penerima balasan adalah pengirim pesan sebelumnya
        $recipientId = ($parentMessage->sender_id === $user->id) 
            ? $parentMessage->recipient_id 
            : $parentMessage->sender_id;

        $reply = Message::create([
            'sender_id' => $user->id,
            'recipient_id' => $recipientId,
            'recipient_role' => 'Individu',
            'category' => $parentMessage->category,
            'subject' => 'Re: ' . $parentMessage->subject,
            'body' => $request->body,
            'parent_id' => $parentMessage->id,
            'is_read' => false,
        ]);

        // Buat notifikasi balasan
        if ($recipientId) {
            AppNotification::create([
                'user_id' => $recipientId,
                'type' => 'pesan',
                'title' => "Balasan Pesan dari {$user->name}",
                'message' => "Membalas: {$parentMessage->subject}",
                'icon' => 'fas fa-reply',
                'action_url' => route('pesan.show', $parentMessage->id),
            ]);
        }

        return back()->with('success', 'Balasan pesan berhasil terkirim.');
    }

    /**
     * Hapus Pesan
     */
    public function destroy($id)
    {
        $this->ensureTablesExist();
        $user = Auth::user();

        $message = Message::findOrFail($id);

        // Hanya pengirim atau penerima yang boleh menghapus
        if ($message->sender_id === $user->id || $message->recipient_id === $user->id || $user->isAdmin()) {
            $message->delete();
            return redirect()->route('pesan.index')
                ->with('success', 'Pesan berhasil dihapus.');
        }

        return back()->with('error', 'Anda tidak memiliki hak akses untuk menghapus pesan ini.');
    }

    /**
     * Auto-create database tables if not existing
     */
    protected function ensureTablesExist(): void
    {
        if (!Schema::hasTable('messages')) {
            Schema::create('messages', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('sender_id');
                $table->unsignedBigInteger('recipient_id')->nullable();
                $table->string('recipient_role', 50)->default('Individu');
                $table->string('category', 50)->default('Umum');
                $table->string('subject');
                $table->text('body');
                $table->boolean('is_read')->default(false);
                $table->timestamp('read_at')->nullable();
                $table->unsignedBigInteger('parent_id')->nullable();
                $table->timestamps();
            });
        }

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

    /**
     * Seed sampel pesan awal jika kosong
     */
    protected function seedSampleMessagesIfEmpty(): void
    {
        try {
            if (Message::count() === 0) {
                $admin = User::where('email', 'admin@rt-smart.id')->first();
                $warga = User::where('email', 'warga@rt-smart.id')->first();

                if ($admin && $warga) {
                    // Pesan 1: Warga ke Pengurus
                    $m1 = Message::create([
                        'sender_id' => $warga->id,
                        'recipient_id' => $admin->id,
                        'recipient_role' => 'Individu',
                        'category' => 'Aspirasi',
                        'subject' => 'Usulan Kerja Bakti Saluran Air RT 02 Menjelang Musim Hujan',
                        'body' => 'Selamat siang Pengurus RT. Kami warga Blok B mengusulkan agar diadakan kerja bakti pembersihan selokan dan saluran air pada hari Minggu pagi ini untuk mengantisipasi genangan air hujan. Terima kasih.',
                        'is_read' => true,
                        'read_at' => now(),
                    ]);

                    // Balasan Pengurus
                    Message::create([
                        'sender_id' => $admin->id,
                        'recipient_id' => $warga->id,
                        'recipient_role' => 'Individu',
                        'category' => 'Aspirasi',
                        'subject' => 'Re: Usulan Kerja Bakti Saluran Air RT 02 Menjelang Musim Hujan',
                        'body' => 'Terima kasih atas usulannya Pak Budi. Usulan sangat baik dan sudah diagendakan pengurus untuk Minggu pagi pukul 07.00 WIB. Pengumuman resmi akan segera kami siarkan ke grup warga.',
                        'parent_id' => $m1->id,
                        'is_read' => false,
                    ]);

                    // Pesan 2: Broadcast Pengurus ke Semua Warga
                    Message::create([
                        'sender_id' => $admin->id,
                        'recipient_id' => null,
                        'recipient_role' => 'Semua Warga',
                        'category' => 'Iuran',
                        'subject' => 'Pemberitahuan Rekapitulasi Kas & Iuran Warga Bulan Ini',
                        'body' => 'Diberitahukan kepada seluruh warga RT 02 / RW 09, laporan kas iuran bulan ini telah diperbarui secara transparan di sistem. Bagi warga yang belum melakukan konfirmasi pembayaran, dapat mengecek menu Keuangan & Iuran. Terima kasih.',
                        'is_read' => false,
                    ]);

                    // Notifikasi demo
                    AppNotification::create([
                        'user_id' => $admin->id,
                        'type' => 'pesan',
                        'title' => 'Usulan Aspirasi Warga Baru',
                        'message' => 'Bapak Budi Santoso mengirim aspirasi kerja bakti saluran air.',
                        'icon' => 'fas fa-hand-holding-heart',
                        'action_url' => route('pesan.show', $m1->id),
                        'is_read' => false,
                    ]);

                    AppNotification::create([
                        'user_id' => null,
                        'target_role' => 'Warga',
                        'type' => 'iuran',
                        'title' => 'Laporan Kas Iuran RT Diperbarui',
                        'message' => 'Transparansi kas RT bulan ini telah selesai direkapitulasi.',
                        'icon' => 'fas fa-wallet',
                        'action_url' => url('/iuran'),
                        'is_read' => false,
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // Ignore error
        }
    }
}
