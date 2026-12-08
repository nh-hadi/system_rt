<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>REKAPITULASI IURAN IPL WARGA BLOK OE - TAHUN {{ date('Y') }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
        }

        body {
            margin: 0;
            padding: 20px 0;
            background-color: #d1d5db;
            font-family: Arial, Helvetica, sans-serif;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .kertas-a4 {
            min-height: 21cm;
            width: 29.7cm;
            margin: 0 auto 20px auto;
            padding: 0.8cm 1cm;
            box-sizing: border-box;
            border: 1px solid black;
            background-color: #ffffff;
            page-break-after: always;
            break-after: page;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .kertas-a4:last-of-type {
            margin-bottom: 0;
            page-break-after: auto;
            break-after: auto;
        }

        /* --- KOP SURAT RT (HANYA DI HALAMAN 1) --- */
        .header-kop {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 4px;
            gap: 15px;
        }

        .logo-kop {
            width: 65px;
            height: 65px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .header-text {
            text-align: center;
            flex-grow: 1;
        }

        .header-text h3 {
            margin: 0;
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #002266;
        }

        .header-text h1 {
            margin: 2px 0;
            font-size: 18px;
            font-weight: 800;
            color: #002266;
        }

        .header-text p {
            margin: 0;
            font-size: 11px;
            color: #002266;
            font-weight: 600;
        }

        .garis-kop {
            border: none;
            border-top: 2.5px solid #002266;
            border-bottom: 1px solid #002266;
            height: 4px;
            margin-top: 5px;
            margin-bottom: 8px;
        }

        /* --- JUDUL LAPORAN DI BAWAH KOP --- */
        .judul-laporan {
            text-align: center;
            color: #0f172a;
            font-size: 15px;
            font-weight: bold;
            margin: 4px 0 10px 0;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        /* --- TABEL IURAN --- */
        .table-iuran {
            border-collapse: collapse;
            width: 100%;
        }

        .table-iuran th {
            font-family: Calibri, Arial, sans-serif;
            border: 1px solid black;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            font-size: 12px;
            background-color: #0b63d6;
            color: #ffffff;
            padding: 4px 2px;
        } 
        
        .table-iuran td {
            border: 1px solid black;
            font-size: 11px;
            white-space: nowrap;
            text-align: center;
            vertical-align: middle;
            background-color: #ffffff;
            padding: 2.5px 2px;
        }

        .table-iuran td:nth-child(1),
        .table-iuran td:nth-child(2),
        .table-iuran td:nth-child(3),
        .table-iuran td:nth-child(4) {
            background-color: #ffffff;
        }

        .rata-kiri {
            text-align: left !important;
            vertical-align: middle !important;
            font-size: 11.5px !important;
            padding-left: 6px !important;
            text-transform: capitalize;
        }

        /* Belum bayar sama sekali: background nama merah cerah */
        .belum-bayar-nama {
            background-color: #ef4444 !important;
            color: #ffffff !important;
            font-weight: bold !important;
        }

        .text-bold {
            font-weight: bold !important;
        }

        /* WARNA CERAH SOLID SERAGAM PER BARIS */
        .bg-kuning {
            background-color: #ffff00 !important;
            color: #000000 !important;
            font-weight: 500;
        }

        .bg-cyan {
            background-color: #00f0ff !important;
            color: #000000 !important;
            font-weight: 500;
        }

        .bg-sky {
            background-color: #60a5fa !important;
            color: #000000 !important;
            font-weight: 500;
        }

        .bg-amber {
            background-color: #ffb703 !important;
            color: #000000 !important;
            font-weight: 500;
        }

        .bg-orange {
            background-color: #ff7700 !important;
            color: #ffffff !important;
            font-weight: bold;
        }

        .bg-lavender {
            background-color: #a78bfa !important;
            color: #000000 !important;
            font-weight: 500;
        }

        .bg-pink {
            background-color: #38bdf8 !important;
            color: #000000 !important;
            font-weight: 500;
        }

        /* --- ACTION TOOLBAR (TOMBOL PRINT & NAVIGASI) --- */
        .no-print-toolbar {
            width: 29.7cm;
            max-width: 95vw;
            margin: 0 auto 16px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            background: #ffffff;
            padding: 10px 18px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
        }

        .toolbar-title {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .toolbar-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: none;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background-color: #0b63d6;
            color: #ffffff;
            box-shadow: 0 2px 4px rgba(11, 99, 214, 0.3);
        }
        .btn-primary:hover {
            background-color: #094eb0;
            transform: translateY(-1px);
        }
        .btn-outline {
            background-color: #ffffff;
            color: #334155;
            border: 1px solid #cbd5e1;
        }
        .btn-outline:hover {
            background-color: #f8fafc;
            border-color: #94a3b8;
        }

        .floating-print-btn {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9999;
            background: linear-gradient(135deg, #0b63d6 0%, #1e40af 100%);
            color: #ffffff;
            border: none;
            padding: 12px 20px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: bold;
            box-shadow: 0 4px 16px rgba(11, 99, 214, 0.4);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }
        .floating-print-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(11, 99, 214, 0.5);
            background: linear-gradient(135deg, #094eb0 0%, #172554 100%);
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 0;
            }
            html, body {
                padding: 0 !important;
                margin: 0 !important;
                background: #ffffff !important;
                background-color: #ffffff !important;
                display: block !important;
                width: 100% !important;
            }
            .no-print-toolbar, .floating-print-btn {
                display: none !important;
            }
            .kertas-a4 {
                width: 100% !important;
                max-width: 100% !important;
                min-height: 20cm !important;
                height: auto !important;
                margin: 0 !important;
                padding: 6mm 10mm !important;
                border: none !important;
                box-shadow: none !important;
                overflow: visible !important;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    @include('layouts.pdf-action-bar', [
        'title' => 'REKAPITULASI IURAN WARGA ' . date('Y'),
        'subtitle' => 'Cluster Orchid E • Harvest City',
        'icon' => 'fa-table-list',
        'backUrl' => route('riwayat-kas.index'),
        'targetSelector' => '.kertas-dokumen',
        'filename' => 'Rekap-Iuran-Warga-' . date('Y') . '.pdf',
    ])


    @php
        $currYear = date('Y');
        $yy = date('y');

        // Ambil data KK terurut
        $allKkList = \App\Models\KartuKeluarga::with(['kepalaKeluarga', 'wargas'])->orderBy('house_number', 'asc')->get();

        // Ambil seluruh data pembayaran iuran status Lunas pada program iuran terdaftar
        $allPembayaran = \App\Models\PembayaranIuran::where('status', 'Lunas')
            ->whereNotNull('iuran_id')
            ->where(function($q) use ($currYear) {
                $q->whereYear('payment_date', $currYear)
                  ->orWhere('period_month', 'like', "%$currYear%");
            })
            ->get();

        $namaBulanList = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        $namaBulanFull = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $colorClasses = ['bg-kuning', 'bg-cyan', 'bg-sky', 'bg-amber', 'bg-orange', 'bg-lavender', 'bg-pink'];

        // Smart chunking: Halaman 1 memuat 16 KK (karena ada Kop Surat & Judul), halaman 2+ memuat 22 KK
        $firstPageCount = 16;
        $otherPageCount = 22;

        $chunkedKk = collect();
        if ($allKkList->count() <= $firstPageCount) {
            $chunkedKk->push($allKkList);
        } else {
            $chunkedKk->push($allKkList->slice(0, $firstPageCount));
            $remaining = $allKkList->slice($firstPageCount);
            foreach ($remaining->chunk($otherPageCount) as $chunk) {
                $chunkedKk->push($chunk);
            }
        }
        $globalNo = 1;
    @endphp

    @forelse($chunkedKk as $pageIndex => $pageKks)
        <div class="kertas-a4">
            @if($pageIndex === 0)
                <!-- KOP SURAT SISTEM RT (HALAMAN 1) -->
                <div class="header-kop">
                    <img src="{{ asset('img/Logo_Kabupaten_Bekasi.jpg') }}" alt="Logo Pemda" class="logo-kop">
                    <div class="header-text">
                        <h3>RUKUN TETANGGA</h3>
                        <h1>RT 02, RT 04, dan RT 05 RW 09 CLUSTER ORCHID E</h1>
                        <p>HARVEST CITY, DESA CIKARAGEMAN, KEC. SETU, KAB. BEKASI - JAWA BARAT 17320</p>
                    </div>
                    <img src="{{ asset('img/harvest_city.jpg') }}" alt="Logo Harvest City" class="logo-kop">
                </div>
                <hr class="garis-kop">
                
                <!-- JUDUL LAPORAN DI BAWAH KOP -->
                <div class="judul-laporan">IPL WARGA BLOK OE {{ $currYear }}</div>
            @else
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #002266; padding-bottom: 4px; margin-bottom: 8px;">
                    <div style="font-size: 13px; font-weight: bold; color: #002266;">
                        IPL WARGA BLOK OE {{ $currYear }} (Lanjutan Hal. {{ $pageIndex + 1 }})
                    </div>
                    <div style="font-size: 10.5px; color: #64748b; font-weight: 600;">
                        RT 02, RT 04, RT 05 RW 09 Cluster Orchid E
                    </div>
                </div>
            @endif

            <table class="table-iuran">
                <thead>
                    <tr>
                        <th style="width: 28px;">No.</th>
                        <th style="width: 45px;">Blok</th>
                        <th style="width: 38px;">N.R</th>
                        <th style="width: 175px;">Nama</th>
                        <th>Jan-{{ $yy }}</th>
                        <th>Feb-{{ $yy }}</th>
                        <th>Mar-{{ $yy }}</th>
                        <th>Apr-{{ $yy }}</th>
                        <th>Mei-{{ $yy }}</th>
                        <th>Jun-{{ $yy }}</th>
                        <th>Jul-{{ $yy }}</th>
                        <th>Agu-{{ $yy }}</th>
                        <th>Sep-{{ $yy }}</th>
                        <th>Okt-{{ $yy }}</th>
                        <th>Nov-{{ $yy }}</th>
                        <th>Des-{{ $yy }}</th>
                        <th style="width: 80px;">Ket</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pageKks as $kk)
                        @php
                            $house = trim($kk->house_number ?? '');
                            $nomorRaw = trim($kk->nomor_rumah ?? ($kk->kepalaKeluarga?->nomor_rumah ?? ''));
                            $blokRaw = trim($kk->blok ?? ($kk->kepalaKeluarga?->blok ?? ''));

                            $blok = 'OE';
                            $nr = '-';

                            // 1. Ekstrak Nomor Rumah (NR) - murni angka
                            if (!empty($nomorRaw)) {
                                $cleanNr = preg_replace('/^(?:no\.?|nomor)\s*/i', '', $nomorRaw);
                                $nr = trim($cleanNr) ?: '-';
                            } elseif (!empty($house)) {
                                if (preg_match('/(?:no\.?|nomor)\s*([0-9A-Za-z\-]+)/i', $house, $mNr)) {
                                    $nr = trim($mNr[1]);
                                } elseif (preg_match('/[\/\s\-]+([0-9]+[A-Za-z]?)$/i', $house, $mNr)) {
                                    $nr = trim($mNr[1]);
                                }
                            }

                            // 2. Ekstrak Blok
                            if (!empty($blokRaw)) {
                                $cleanBlok = preg_replace('/^Blok\s+/i', '', $blokRaw);
                                $blok = trim($cleanBlok) ?: 'OE';
                            } elseif (!empty($house)) {
                                $cleaned = preg_replace('/\s*(?:no\.?|nomor).*$/i', '', $house);
                                $cleaned = preg_replace('/^Blok\s+/i', '', $cleaned);
                                $parts = preg_split('/[\s\/\-]+/', trim($cleaned));
                                $b = !empty($parts[0]) ? trim($parts[0]) : trim($cleaned);
                                if (!empty($b) && !in_array(strtolower($b), ['no', 'nomor'])) {
                                    $blok = $b;
                                }
                            }
                            $namaKepala = $kk->kepalaKeluarga?->name ?? ($kk->wargas->first()?->name ?? 'Warga RT');
                            $kkPem = $allPembayaran->where('kartu_keluarga_id', $kk->id);

                            // Pilih warna konsisten per baris
                            $rowColor = $colorClasses[($globalNo - 1) % count($colorClasses)];

                            // Kumpulkan status pembayaran per 12 bulan
                            $monthsPaidCount = 0;
                            $monthDates = [];

                            for ($m = 1; $m <= 12; $m++) {
                                $mShort = strtolower($namaBulanList[$m]);
                                $mFull = strtolower($namaBulanFull[$m]);

                                $match = $kkPem->first(function($p) use ($m, $mShort, $mFull, $currYear) {
                                    $pm = strtolower($p->period_month ?? '');
                                    if (str_contains($pm, $mShort) || str_contains($pm, $mFull)) return true;
                                    if ($p->payment_date) {
                                        $d = \Carbon\Carbon::parse($p->payment_date);
                                        return (int)$d->format('n') === $m && (int)$d->format('Y') === (int)$currYear;
                                    }
                                    return false;
                                });

                                if ($match) {
                                    $monthsPaidCount++;
                                    $pDate = $match->payment_date ? \Carbon\Carbon::parse($match->payment_date)->translatedFormat('j-M-y') : '1-okt-' . $yy;
                                    $monthDates[$m] = strtolower($pDate);
                                } else {
                                    $monthDates[$m] = null;
                                }
                            }

                            $isZeroPaid = ($monthsPaidCount === 0);
                            $isFullPaid = ($monthsPaidCount === 12);
                        @endphp
                        <tr>
                            <td>{{ $globalNo++ }}</td>
                            <td>{{ $blok }}</td>
                            <td>{{ $nr }}</td>
                            
                            @if($isZeroPaid)
                                <td class="rata-kiri belum-bayar-nama">{{ $namaKepala }}</td>
                            @else
                                <td class="rata-kiri">{{ $namaKepala }}</td>
                            @endif

                            @for($m = 1; $m <= 12; $m++)
                                @if($monthDates[$m])
                                    <td class="{{ $rowColor }}">{{ $monthDates[$m] }}</td>
                                @else
                                    <td></td>
                                @endif
                            @endfor

                            @if($isZeroPaid)
                                <td class="belum-bayar-nama">belum bayar</td>
                            @elseif($isFullPaid)
                                <td class="{{ $rowColor }} text-bold">lunas</td>
                            @else
                                <td>-</td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="display: flex; justify-content: space-between; font-size: 9px; color: #64748b; margin-top: 6px;">
                <span>Halaman {{ $pageIndex + 1 }} dari {{ $chunkedKk->count() }}</span>
                <span>Dicetak pada {{ now()->translatedFormat('d F Y, H:i') }} WIB</span>
            </div>
        </div>
    @empty
        <div class="kertas-a4" style="text-align: center; padding: 40px;">
            <p style="color: #64748b;">Belum ada data warga terdaftar.</p>
        </div>
    @endforelse

</body>
</html>
