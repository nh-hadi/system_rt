<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuitansi Pembayaran Iuran - #{{ str_pad($pembayaran->id, 5, '0', STR_PAD_LEFT) }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/harvest_city.jpg') }}">
    
    <!-- Google Fonts & Font Awesome & Tailwind -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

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
            .kuitansi-container {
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
<body class="py-4 px-2 sm:py-8 sm:px-6">

    @php
        function terbilangRupiah($nilai) {
            $nilai = abs($nilai);
            $huruf = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
            $temp = "";
            if ($nilai < 12) {
                $temp = " " . $huruf[$nilai];
            } else if ($nilai < 20) {
                $temp = terbilangRupiah($nilai - 10) . " Belas";
            } else if ($nilai < 100) {
                $temp = terbilangRupiah($nilai / 10) . " Puluh" . terbilangRupiah($nilai % 10);
            } else if ($nilai < 200) {
                $temp = " Seratus" . terbilangRupiah($nilai - 100);
            } else if ($nilai < 1000) {
                $temp = terbilangRupiah($nilai / 100) . " Ratus" . terbilangRupiah($nilai % 100);
            } else if ($nilai < 2000) {
                $temp = " Seribu" . terbilangRupiah($nilai - 1000);
            } else if ($nilai < 1000000) {
                $temp = terbilangRupiah($nilai / 1000) . " Ribu" . terbilangRupiah($nilai % 1000);
            } else if ($nilai < 1000000000) {
                $temp = terbilangRupiah($nilai / 1000000) . " Juta" . terbilangRupiah($nilai % 1000000);
            } else if ($nilai < 1000000000000) {
                $temp = terbilangRupiah($nilai / 1000000000) . " Milyar" . terbilangRupiah(fmod($nilai, 1000000000));
            }
            return $temp;
        }

        function formatTerbilangKwt($nilai) {
            if ($nilai < 0) {
                $hasil = "Minus ". trim(terbilangRupiah($nilai));
            } else {
                $hasil = trim(terbilangRupiah($nilai));
            }     
            return $hasil ? $hasil . " Rupiah" : "Nol Rupiah";
        }

        $rtRaw = $pembayaran->kartuKeluarga?->rt ?? ($rtProfile->rt_number ?? '02');
        $rtNum = str_pad(preg_replace('/\D/', '', (string)$rtRaw) ?: '02', 2, '0', STR_PAD_LEFT);
        $rwNum = $pembayaran->kartuKeluarga?->rw ?? ($rtProfile->rw_number ?? '09');
        $dateCode = ($pembayaran->payment_date ? \Carbon\Carbon::parse($pembayaran->payment_date) : ($pembayaran->updated_at ?? now()))->format('Ymd');
        $seqNo = str_pad($pembayaran->id, 4, '0', STR_PAD_LEFT);
        $kwtNumber = "KWT/RT{$rtNum}/{$dateCode}/{$seqNo}";
        $namaWarga = $pembayaran->warga?->name ?? ($pembayaran->kartuKeluarga?->kepalaKeluarga?->name ?? 'Warga');
        $alamatRumah = $pembayaran->kartuKeluarga?->house_number ?? ($pembayaran->kartuKeluarga?->address ?? 'Cluster Orchid E');
        $verifierUser = $pembayaran->verifier ?? \App\Models\User::where('role', 'Bendahara')->first();
        $verifierName = $verifierUser?->name ?? ($rtProfile->ketua_name ?? 'Bendahara RT');
        $verifierRole = $verifierUser?->role ?? 'Bendahara RT';
        $bendaharaUser = \App\Models\User::where('role', 'Bendahara')->first();
        $bendaharaName = $bendaharaUser?->name ?? ($rtProfile->bendahara_name ?? $verifierName);
        $bendaharaWa = $bendaharaUser?->phone ?? ($rtProfile->phone ?? '-');
        $nominalTotal = isset($totalAmount) ? (float) $totalAmount : (float) $pembayaran->amount_paid;
        $labelPeriode = $periodSummary ?? $pembayaran->period_month;
        $statusFinal = $combinedStatus ?? $pembayaran->status;
        $rincianItems = isset($breakdown) ? $breakdown : collect();
        $verifiedAt = $pembayaran->updated_at ? \Carbon\Carbon::parse($pembayaran->updated_at)->translatedFormat('d F Y, H:i') : now()->translatedFormat('d F Y, H:i');
    @endphp

    @include('layouts.pdf-action-bar', [
        'title' => 'KUITANSI PEMBAYARAN IURAN',
        'subtitle' => $kwtNumber . ' • ' . $namaWarga,
        'icon' => 'fa-receipt',
        'backUrl' => $backUrl ?? route('portal-warga.tagihan'),
        'targetSelector' => '.kuitansi-container',
        'filename' => 'Kuitansi-' . str_replace('/', '-', $kwtNumber) . '.pdf',
    ])

    <!-- Main Container Kuitansi -->
    <div class="kuitansi-container max-w-3xl mx-auto bg-white rounded-2xl shadow-xl border-2 border-slate-900 p-3 sm:p-10 relative overflow-hidden">
        
        <!-- Watermark Status (1 saja di tengah, tidak tertutup background) -->
        @if($statusFinal === 'Lunas')
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none select-none z-20">
                <div class="rotate-[-18deg] border-4 border-emerald-600/25 text-emerald-600/25 px-6 py-2 rounded-2xl text-3xl sm:text-5xl font-black uppercase tracking-widest">
                    LUNAS
                </div>
            </div>
        @elseif($statusFinal === 'Cicilan' || $statusFinal === 'Lunas & Cicilan')
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none select-none z-20">
                <div class="rotate-[-18deg] border-4 border-amber-600/25 text-amber-600/25 px-6 py-2 rounded-2xl text-2xl sm:text-4xl font-black uppercase tracking-widest text-center">
                    {{ strtoupper($statusFinal) }}
                </div>
            </div>
        @endif

        <!-- KOP SURAT RT -->
        <div class="border-b-2 border-slate-900 pb-2.5 sm:pb-4 mb-3 sm:mb-6 relative z-10">
            <div class="flex items-center gap-2.5 sm:gap-4">
                <img src="{{ asset('img/harvest_city.jpg') }}" alt="Harvest City" class="w-10 h-10 sm:w-14 sm:h-14 rounded-xl object-cover border border-slate-200 bg-white p-0.5 shrink-0">
                <div class="min-w-0">
                    <h1 class="text-[11px] sm:text-lg font-extrabold uppercase tracking-tight text-slate-900 leading-tight">
                        PENGURUS RUKUN TETANGGA {{ $rtNum }} / RW {{ $rwNum }}
                    </h1>
                    <p class="text-[9.5px] sm:text-xs text-slate-600 font-semibold leading-tight mt-0.5">
                        Cluster Orchid E &bull; Harvest City, {{ $rtProfile->kecamatan ?? 'Kec. Setu' }}, {{ $rtProfile->kota_kabupaten ?? 'Kab. Bekasi' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- JUDUL & NOMOR KUITANSI -->
        <div class="text-center mb-3 sm:mb-6 relative z-10">
            <h2 class="text-xs sm:text-xl font-extrabold text-slate-900 uppercase tracking-wider inline-block border-b-2 border-slate-900 pb-0.5">
                KUITANSI PEMBAYARAN IURAN
            </h2>
            <p class="text-[10px] sm:text-xs font-mono font-bold text-slate-600 mt-1">
                No: <span class="text-slate-900">{{ $kwtNumber }}</span>
            </p>
        </div>

        <!-- ISI FORMULIR KUITANSI -->
        <div class="bg-transparent rounded-xl border border-slate-200 overflow-hidden mb-4 sm:mb-6 p-2.5 sm:p-5 text-[10px] sm:text-xs text-slate-800 space-y-2 sm:space-y-3 relative z-10">
            
            <div class="grid grid-cols-12 gap-1.5 sm:gap-2 py-0.5 sm:py-1 border-b border-slate-200/60 items-center">
                <span class="font-bold text-slate-500 col-span-4 sm:col-span-3">Diterima Dari</span>
                <span class="font-black text-slate-900 col-span-8 sm:col-span-9 text-[11px] sm:text-sm">{{ $namaWarga }}</span>
            </div>

            <div class="grid grid-cols-12 gap-1.5 sm:gap-2 py-0.5 sm:py-1 border-b border-slate-200/60 items-center">
                <span class="font-bold text-slate-500 col-span-4 sm:col-span-3">Alamat / Blok</span>
                <span class="font-semibold text-slate-800 col-span-8 sm:col-span-9">{{ $alamatRumah }} (RT {{ $pembayaran->kartuKeluarga?->rt ?? $rtNum }} / RW {{ $pembayaran->kartuKeluarga?->rw ?? $rwNum }})</span>
            </div>

            <div class="grid grid-cols-12 gap-1.5 sm:gap-2 py-0.5 sm:py-1 border-b border-slate-200/60 items-start">
                <span class="font-bold text-slate-500 col-span-4 sm:col-span-3">Guna Membayar</span>
                <div class="font-bold text-indigo-900 col-span-8 sm:col-span-9">
                    <span>{{ $pembayaran->iuran?->title ?? 'Iuran Warga' }} ({{ $labelPeriode }})</span>
                    @if($rincianItems->count() > 1)
                        <div class="mt-1.5 space-y-0.5 text-[9.5px] sm:text-[10.5px] font-semibold text-slate-600 bg-slate-50/80 border border-slate-200/80 rounded-lg p-2">
                            @foreach($rincianItems as $item)
                                <div class="flex items-center justify-between gap-2">
                                    <span>&bull; {{ $item['period'] }} <span class="text-[8.5px] uppercase font-bold {{ $item['status'] === 'Cicilan' ? 'text-amber-600' : 'text-emerald-600' }}">({{ $item['status'] }})</span></span>
                                    <span class="font-mono font-bold text-slate-800">{{ $item['amount_formatted'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-12 gap-1.5 sm:gap-2 py-0.5 sm:py-1 border-b border-slate-200/60 items-center">
                <span class="font-bold text-slate-500 col-span-4 sm:col-span-3">Metode Bayar</span>
                <span class="font-semibold text-slate-800 col-span-8 sm:col-span-9 flex flex-wrap items-center gap-1.5">
                    <span class="px-1.5 py-0.5 bg-slate-200 text-slate-800 rounded font-bold text-[9px] sm:text-[10px] uppercase">
                        {{ $pembayaran->payment_method }}
                    </span>
                    @if($pembayaran->payment_date)
                        <span class="text-slate-500 text-[9.5px] sm:text-[11px]">{{ \Carbon\Carbon::parse($pembayaran->payment_date)->translatedFormat('d M Y') }}</span>
                    @endif
                </span>
            </div>

            <div class="grid grid-cols-12 gap-1.5 sm:gap-2 py-1.5 sm:py-2 border-b border-slate-200/60 px-1 rounded-lg items-center">
                <span class="font-bold text-emerald-800 col-span-4 sm:col-span-3">Nominal</span>
                <div class="col-span-8 sm:col-span-9">
                    <span class="text-sm sm:text-xl font-black text-emerald-700 font-mono">
                        Rp {{ number_format($nominalTotal, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-12 gap-1.5 sm:gap-2 py-0.5 sm:py-1 border-b border-slate-200/60 items-start">
                <span class="font-bold text-slate-500 col-span-4 sm:col-span-3">Terbilang</span>
                <span class="font-bold italic text-slate-700 col-span-8 sm:col-span-9">
                    "{{ formatTerbilangKwt($nominalTotal) }}"
                </span>
            </div>

            <div class="grid grid-cols-12 gap-1.5 sm:gap-2 py-0.5 sm:py-1 items-start">
                <span class="font-bold text-slate-500 col-span-4 sm:col-span-3">Disetujui Oleh</span>
                <span class="font-bold text-indigo-900 col-span-8 sm:col-span-9">
                    {{ $verifierName }} ({{ $verifierRole }}) &bull; <span class="font-normal text-slate-500">{{ $verifiedAt }} WIB</span>
                </span>
            </div>

        </div>

        <!-- PENGESAHAN DIGITAL (BARCODE SAJA + TEKS BENDAHARA DI BAWAHNYA) -->
        <div class="mt-5 sm:mt-6 pt-2 flex justify-end">
            @php
                $qrPayload = "{$bendaharaName} | WA: {$bendaharaWa}";
            @endphp
            <div class="text-center">
                <div id="kuitansi-qr" class="inline-block p-1.5 rounded-xl border border-slate-200 bg-white"></div>
                <p class="text-[11px] font-bold text-slate-800 mt-1.5">Bendahara RT {{ $rtNum }}</p>
            </div>
        </div>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
        <script>
            (function() {
                const el = document.getElementById('kuitansi-qr');
                if (el && typeof QRCode !== 'undefined') {
                    new QRCode(el, {
                        text: @json($qrPayload),
                        width: 88,
                        height: 88,
                        colorDark: "#0f172a",
                        colorLight: "#ffffff",
                        correctLevel: QRCode.CorrectLevel.M
                    });
                }
            })();
        </script>

        <!-- UCAPAN TERIMA KASIH -->
        <div class="mt-4 p-2.5 sm:p-3 rounded-xl border border-slate-200 text-center relative z-10">
            <p class="text-[11px] sm:text-xs font-bold text-slate-800">Terima Kasih Atas Partisipasi Anda!</p>
            <p class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5 leading-snug">
                Pembayaran iuran Anda membantu menjaga keamanan, kebersihan, dan kenyamanan Cluster Orchid E.
            </p>
        </div>

        <!-- FOOTER CATATAN -->
        <div class="mt-3 pt-3 border-t border-slate-200 text-center text-[9.5px] sm:text-[10px] text-slate-400">
            <span>Kuitansi sah diterbitkan oleh Sistem RT Orchid E.</span>
        </div>

    </div>

</body>
</html>
