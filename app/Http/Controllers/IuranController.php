<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Iuran;
use App\Models\KartuKeluarga;
use App\Models\PembayaranIuran;
use App\Models\RiwayatKas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class IuranController extends Controller
{
    /**
     * Tampilkan kelola program iuran & dana warga
     */
    public function index(Request $request)
    {
        if (Auth::check() && Auth::user()->isWarga()) {
            return redirect()->route('portal-warga.tagihan');
        }

        $search = $request->query('search');

        $iurans = Iuran::withCount('pembayaranIurans')
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        $totalTerkumpul = PembayaranIuran::where('status', 'Lunas')->sum('amount_paid');
        $totalKk = KartuKeluarga::count();
        $totalLunasKk = PembayaranIuran::where('status', 'Lunas')->distinct('kartu_keluarga_id')->count('kartu_keluarga_id');
        $totalBelumLunas = max(0, $totalKk - $totalLunasKk);

        return view('iuran.index', compact('iurans', 'totalTerkumpul', 'totalKk', 'totalLunasKk', 'totalBelumLunas'));
    }

    /**
     * Form buat program iuran baru
     */
    public function create()
    {
        $kartuKeluargas = KartuKeluarga::with('kepalaKeluarga')->get();
        return view('iuran.create', compact('kartuKeluargas'));
    }

    /**
     * Simpan program iuran baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:Bulanan,Mingguan,Harian,Insidental',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Iuran::create([
            'title' => $request->title,
            'type' => $request->type,
            'amount' => $request->amount,
            'description' => $request->description,
            'status' => 'Aktif',
        ]);

        return redirect()->route('iuran.index')->with('success', 'Program iuran baru berhasil dipublikasikan.');
    }

    /**
     * Detail program iuran & riwayat pembayaran KK
     */
    public function show($id)
    {
        $iuran = Iuran::with(['pembayaranIurans.kartuKeluarga.kepalaKeluarga'])->findOrFail($id);
        $kartuKeluargas = KartuKeluarga::with('kepalaKeluarga')->get();

        $totalKk = $kartuKeluargas->count();

        // Get all payments for this iuran program
        $pembayarans = PembayaranIuran::where('iuran_id', $id)->get()->keyBy('kartu_keluarga_id');

        $countLunas = 0;
        $countPending = 0;
        $countBelum = 0;
        $totalTerkumpul = 0;

        foreach ($kartuKeluargas as $kk) {
            $pem = $pembayarans->get($kk->id);
            if ($pem && $pem->status === 'Lunas') {
                $countLunas++;
                $totalTerkumpul += $pem->amount_paid;
            } elseif ($pem && $pem->status === 'Pending') {
                $countPending++;
            } else {
                $countBelum++;
            }
        }

        return view('iuran.show', compact(
            'iuran',
            'kartuKeluargas',
            'pembayarans',
            'totalKk',
            'countLunas',
            'countPending',
            'countBelum',
            'totalTerkumpul'
        ));
    }

    /**
     * Simpan transaksi pembayaran iuran
     */
    public function storePayment(Request $request, $id)
    {
        $iuran = Iuran::findOrFail($id);

        $request->validate([
            'kartu_keluarga_id' => 'required|exists:kartu_keluargas,id',
            'amount_paid' => 'required|numeric|min:0',
            'period_month' => 'required|string',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:Cash,Transfer,QRIS',
            'proof_file' => 'nullable|image|max:2048',
        ]);

        $proofPath = null;
        if ($request->hasFile('proof_file')) {
            $proofPath = $request->file('proof_file')->store('iuran-proofs', 'public');
        }

        $kk = KartuKeluarga::with('kepalaKeluarga')->findOrFail($request->kartu_keluarga_id);

        DB::transaction(function () use ($iuran, $kk, $request, $proofPath) {
            $pembayaran = PembayaranIuran::create([
                'iuran_id' => $iuran->id,
                'kartu_keluarga_id' => $kk->id,
                'warga_id' => $kk->kepalaKeluarga?->id,
                'amount_paid' => $request->amount_paid,
                'period_month' => $request->period_month,
                'payment_date' => $request->payment_date,
                'payment_method' => $request->payment_method,
                'proof_file' => $proofPath,
                'status' => 'Lunas',
            ]);

            // Otomatis catat ke Riwayat Kas (Pemasukan)
            RiwayatKas::create([
                'type' => 'Pemasukan',
                'category' => 'Iuran Warga',
                'amount' => $request->amount_paid,
                'transaction_date' => $request->payment_date,
                'description' => "Pembayaran {$iuran->title} ({$request->period_month}) - KK " . ($kk->kepalaKeluarga?->name ?? 'Warga'),
                'iuran_payment_id' => $pembayaran->id,
                'proof_file' => $proofPath,
                'created_by' => Auth::id(),
            ]);
        });

        return redirect()->route('iuran.show', $iuran->id)->with('success', 'Pembayaran iuran berhasil dicatat dan masuk ke kas RT.');
    }

    /**
     * Verifikasi pembayaran iuran warga (Pending -> Lunas)
     */
    public function verifyPayment($id)
    {
        $pembayaran = PembayaranIuran::with(['iuran', 'kartuKeluarga.kepalaKeluarga'])->findOrFail($id);

        DB::transaction(function () use ($pembayaran) {
            $pembayaran->update([
                'status' => 'Lunas',
            ]);

            // Catat ke Riwayat Kas jika belum tercatat
            $existingKas = RiwayatKas::where('iuran_payment_id', $pembayaran->id)->first();
            if (!$existingKas) {
                $kkName = $pembayaran->kartuKeluarga?->kepalaKeluarga?->name ?? 'Warga';
                $iuranTitle = $pembayaran->iuran?->title ?? 'Iuran RT';
                RiwayatKas::create([
                    'type' => 'Pemasukan',
                    'category' => 'Iuran Warga',
                    'amount' => $pembayaran->amount_paid,
                    'transaction_date' => $pembayaran->payment_date ?? now()->toDateString(),
                    'description' => "Pembayaran {$iuranTitle} ({$pembayaran->period_month}) - KK {$kkName}",
                    'iuran_payment_id' => $pembayaran->id,
                    'proof_file' => $pembayaran->proof_file,
                    'created_by' => Auth::id(),
                ]);
            }
        });

        // Kirim notifikasi ke Warga jika ada akun user terkait
        try {
            $wargaUser = User::where('warga_id', $pembayaran->warga_id)->first();
            if ($wargaUser) {
                AppNotification::create([
                    'user_id' => $wargaUser->id,
                    'title' => 'Pembayaran Terverifikasi',
                    'message' => "Pembayaran {$pembayaran->iuran?->title} ({$pembayaran->period_month}) sebesar Rp " . number_format($pembayaran->amount_paid, 0, ',', '.') . " telah diverifikasi oleh Bendahara/Pengurus RT.",
                    'type' => 'iuran',
                    'action_url' => route('portal-warga.tagihan'),
                    'is_read' => false,
                ]);
            }
        } catch (\Throwable $e) {
            // Abaikan kesalahan notifikasi
        }

        return redirect()->back()->with('success', 'Pembayaran warga berhasil diverifikasi dan dicatat ke kas RT.');
    }

    /**
     * Hapus program iuran
     */
    public function destroy($id)
    {
        $iuran = Iuran::findOrFail($id);
        $iuran->pembayaranIurans()->delete();
        $iuran->delete();

        return redirect()->route('iuran.index')->with('success', 'Program iuran berhasil dihapus.');
    }
}
