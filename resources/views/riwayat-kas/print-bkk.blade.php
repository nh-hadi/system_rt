<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Kas Keluar (BKK) - #{{ str_pad($kas->id, 4, '0', STR_PAD_LEFT) }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/harvest_city.jpg') }}">
    
    <!-- Google Fonts & Tailwind -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' };</script>

    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 15mm 15mm 15mm;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .bkk-container {
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="py-8 px-4 sm:px-6">

    @php
        function penyebutTerbilang($nilai) {
            $nilai = abs($nilai);
            $huruf = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
            $temp = "";
            if ($nilai < 12) {
                $temp = " " . $huruf[$nilai];
            } else if ($nilai < 20) {
                $temp = penyebutTerbilang($nilai - 10) . " Belas";
            } else if ($nilai < 100) {
                $temp = penyebutTerbilang($nilai / 10) . " Puluh" . penyebutTerbilang($nilai % 10);
            } else if ($nilai < 200) {
                $temp = " Seratus" . penyebutTerbilang($nilai - 100);
            } else if ($nilai < 1000) {
                $temp = penyebutTerbilang($nilai / 100) . " Ratus" . penyebutTerbilang($nilai % 100);
            } else if ($nilai < 2000) {
                $temp = " Seribu" . penyebutTerbilang($nilai - 1000);
            } else if ($nilai < 1000000) {
                $temp = penyebutTerbilang($nilai / 1000) . " Ribu" . penyebutTerbilang($nilai % 1000);
            } else if ($nilai < 1000000000) {
                $temp = penyebutTerbilang($nilai / 1000000) . " Juta" . penyebutTerbilang($nilai % 1000000);
            } else if ($nilai < 1000000000000) {
                $temp = penyebutTerbilang($nilai / 1000000000) . " Milyar" . penyebutTerbilang(fmod($nilai, 1000000000));
            }
            return $temp;
        }

        function formatTerbilang($nilai) {
            if ($nilai < 0) {
                $hasil = "Minus ". trim(penyebutTerbilang($nilai));
            } else {
                $hasil = trim(penyebutTerbilang($nilai));
            }     
            return $hasil ? $hasil . " Rupiah" : "Nol Rupiah";
        }

        $rtNum = $rtProfile->rt_number ?? '02';
        $rwNum = $rtProfile->rw_number ?? '09';
        $bkkNumber = 'BKK/RT' . $rtNum . '/' . date('Y', strtotime($kas->transaction_date)) . '/' . str_pad($kas->id, 4, '0', STR_PAD_LEFT);
    @endphp

    @include('layouts.pdf-action-bar', [
        'title' => 'BUKTI KAS KELUAR (BKK)',
        'subtitle' => 'Cluster Orchid E • Harvest City',
        'icon' => 'fa-file-invoice-dollar',
        'backUrl' => route('riwayat-kas.index'),
        'targetSelector' => '.max-w-4xl.mx-auto.bg-white',
        'filename' => 'Bukti-Kas-Keluar.pdf',
    ])

    <!-- Main Container Voucher BKK -->
    <div class="bkk-container max-w-4xl mx-auto bg-white rounded-2xl shadow-xl border border-slate-200 p-8 sm:p-10 relative overflow-hidden">
        
        <!-- Watermark -->
        <div class="absolute inset-0 flex items-center justify-center opacity-[0.03] pointer-events-none select-none">
            <span class="text-9xl font-black tracking-widest text-slate-900 uppercase">KAS RT</span>
        </div>

        <!-- KOP SURAT RT -->
        <div class="border-b-2 border-slate-900 pb-4 mb-6">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-indigo-900 text-white flex items-center justify-center font-black text-2xl border-2 border-indigo-700 shrink-0">
                        RT
                    </div>
                    <div>
                        <h1 class="text-lg sm:text-xl font-extrabold uppercase tracking-tight text-slate-900">
                            RUKUN TETANGGA {{ $rtNum }} / RUKUN WARGA {{ $rwNum }}
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-600 font-medium">
                            Kelurahan {{ $rtProfile->kelurahan ?? 'Harapan Baru' }}, Kecamatan {{ $rtProfile->kecamatan ?? 'Setu' }}, {{ $rtProfile->kota_kabupaten ?? 'Kab. Bogor' }}
                        </p>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            Sekretariat: {{ $rtProfile->address ?? 'Jl. Mawar Raya No. 02' }} | Hotline: {{ $rtProfile->phone ?? '0812-3456-7890' }}
                        </p>
                    </div>
                </div>

                <div class="text-right shrink-0">
                    <div class="inline-block px-3 py-1 bg-slate-900 text-white font-bold text-xs rounded-lg uppercase tracking-wider">
                        ASLI (ARSIP KAS)
                    </div>
                </div>
            </div>
        </div>

        <!-- JUDUL & NOMOR BKK -->
        <div class="text-center mb-8">
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 uppercase tracking-wide inline-block border-b-2 border-indigo-600 pb-1">
                BUKTI KAS KELUAR (BKK)
            </h2>
            <p class="text-xs font-mono font-bold text-slate-600 mt-1.5">
                Nomor: <span class="text-slate-900">{{ $bkkNumber }}</span>
            </p>
        </div>

        <!-- RINCIAN TRANSAKSI TABLE -->
        <div class="bg-slate-50 rounded-xl border border-slate-200 overflow-hidden mb-6">
            <table class="w-full text-xs text-left text-slate-800">
                <tbody>
                    <tr class="border-b border-slate-200">
                        <td class="py-3 px-4 font-bold text-slate-500 w-1/3 bg-slate-100/70">Tanggal Pengeluaran</td>
                        <td class="py-3 px-4 font-bold text-slate-900">
                            {{ \Carbon\Carbon::parse($kas->transaction_date)->translatedFormat('l, d F Y') }}
                        </td>
                    </tr>
                    <tr class="border-b border-slate-200">
                        <td class="py-3 px-4 font-bold text-slate-500 bg-slate-100/70">Kategori Beban / Pos Anggaran</td>
                        <td class="py-3 px-4 font-semibold text-slate-900">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                {{ $kas->category }}
                            </span>
                        </td>
                    </tr>
                    <tr class="border-b border-slate-200">
                        <td class="py-3 px-4 font-bold text-slate-500 bg-slate-100/70">Uraian / Keperluan Dana</td>
                        <td class="py-3 px-4 text-slate-800 leading-relaxed font-medium">
                            {{ $kas->description ?: 'Pengeluaran operasional / belanja lingkungan RT.' }}
                        </td>
                    </tr>
                    <tr class="border-b border-slate-200">
                        <td class="py-3 px-4 font-bold text-slate-500 bg-slate-100/70">Jumlah Pengeluaran (Nominal)</td>
                        <td class="py-3 px-4">
                            <span class="text-base sm:text-lg font-black text-rose-600 font-mono">
                                Rp {{ number_format($kas->amount, 0, ',', '.') }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="py-3 px-4 font-bold text-slate-500 bg-slate-100/70">Terbilang</td>
                        <td class="py-3 px-4 font-bold italic text-slate-700 bg-indigo-50/50">
                            "{{ formatTerbilang($kas->amount) }}"
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($kas->proof_file)
        <!-- LAMPIRAN NOTA / STRUK BUKTI FISIK -->
        <div class="mb-8 p-4 rounded-xl border border-dashed border-slate-300 bg-slate-50">
            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                <i class="fas fa-paperclip text-slate-400"></i> Lampiran Nota / Kuitansi Fisik:
            </p>
            <div class="max-h-56 overflow-hidden rounded-lg border border-slate-200 flex items-center justify-center bg-white p-2">
                <img src="{{ asset('storage/' . $kas->proof_file) }}" alt="Nota Bukti" class="max-h-52 object-contain rounded">
            </div>
        </div>
        @endif

        <!-- TANDA TANGAN 3 PIHAK (PENERIMA, BENDAHARA, KETUA RT) -->
        <div class="mt-8 pt-4">
            <div class="text-right text-xs text-slate-600 mb-6 font-medium">
                Ditetapkan di: {{ $rtProfile->kota_kabupaten ?? 'Bogor' }}, {{ \Carbon\Carbon::parse($kas->transaction_date)->translatedFormat('d F Y') }}
            </div>

            <div class="grid grid-cols-3 gap-4 text-center text-xs">
                
                <!-- 1. Penerima Uang -->
                <div class="flex flex-col justify-between h-36 p-3 rounded-xl border border-slate-200 bg-slate-50/50">
                    <p class="font-bold text-slate-600 uppercase text-[10px] tracking-wider">Yang Menerima Uang,</p>
                    <div class="border-b border-slate-400 mx-4"></div>
                    <div>
                        <p class="font-bold text-slate-900 whitespace-nowrap">( ........................... )</p>
                        <p class="text-[10px] text-slate-500">Pelaksana / Pihak Ketiga</p>
                    </div>
                </div>

                <!-- 2. Bendahara RT -->
                <div class="flex flex-col justify-between h-36 p-3 rounded-xl border border-slate-200 bg-slate-50/50">
                    <p class="font-bold text-slate-600 uppercase text-[10px] tracking-wider">Yang Mengeluarkan (Kas),</p>
                    <div class="border-b border-slate-400 mx-4"></div>
                    <div>
                        <p class="font-bold text-slate-900">{{ $kas->creator?->name ?? 'Bendahara RT' }}</p>
                        <p class="text-[10px] text-slate-500">Bendahara / Pengurus RT</p>
                    </div>
                </div>

                <!-- 3. Ketua RT -->
                <div class="flex flex-col justify-between h-36 p-3 rounded-xl border border-slate-200 bg-slate-50/50">
                    <p class="font-bold text-slate-600 uppercase text-[10px] tracking-wider">Mengetahui & Menyetujui,</p>
                    <div class="border-b border-slate-400 mx-4"></div>
                    <div>
                        <p class="font-bold text-slate-900 underline">{{ $rtProfile->ketua_name ?? 'Ketua RT 02' }}</p>
                        <p class="text-[10px] text-slate-500">Ketua RT {{ $rtNum }}</p>
                    </div>
                </div>

            </div>
        </div>

        <!-- FOOTER CATATAN -->
        <div class="mt-8 pt-4 border-t border-slate-200 flex items-center justify-between text-[10px] text-slate-400">
            <span>Sistem Informasi RT Digital Terpadu • Dokumen Valid Terverifikasi</span>
            <span>Dicetak pada: {{ now()->translatedFormat('d F Y, H:i:s') }} WIB</span>
        </div>

    </div>

</body>
</html>
