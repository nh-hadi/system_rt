@php
    $currYear = (int) ($selectedYear ?? request('year', date('Y')));
    $yy = substr((string) $currYear, -2);
    $yearOptions = $availableYears ?? collect([(int) date('Y'), $currYear])->unique()->sortDesc()->values();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>REKAPITULASI IURAN IPL WARGA BLOK OE - TAHUN {{ $currYear }}</title>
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
            min-height: 20.2cm;
            width: 29.7cm;
            margin: 0 auto 16px auto;
            padding: 0.5cm 0.75cm;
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
            margin-bottom: 2px;
            gap: 12px;
        }

        .logo-kop {
            width: 50px;
            height: 50px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .header-text {
            text-align: center;
            flex-grow: 1;
        }

        .header-text h3 {
            margin: 0;
            font-size: 19px;
            font-weight: bold;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: #002266;
        }

        .header-text h1 {
            margin: 1px 0;
            font-size: 14.5px;
            font-weight: 800;
            color: #002266;
        }

        .header-text p {
            margin: 0;
            font-size: 10px;
            color: #002266;
            font-weight: 600;
        }

        .garis-kop {
            border: none;
            border-top: 2px solid #002266;
            border-bottom: 1px solid #002266;
            height: 3px;
            margin-top: 3px;
            margin-bottom: 5px;
        }

        /* --- JUDUL LAPORAN DI BAWAH KOP --- */
        .judul-laporan {
            text-align: center;
            color: #0f172a;
            font-size: 13px;
            font-weight: bold;
            margin: 2px 0 6px 0;
            letter-spacing: 0.6px;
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
            font-size: 11px;
            background-color: #0b63d6;
            color: #ffffff;
            padding: 3.5px 2px;
        } 
        
        .table-iuran td {
            border: 1px solid black;
            font-size: 10.5px;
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

        /* Belum wajib iuran (sebelum tanggal/bulan mulai kewajiban): hitam solid */
        .belum-wajib-cell {
            background-color: #000000 !important;
            color: #000000 !important;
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

    @php
        $yearOptionsHtml = '';
        foreach ($yearOptions as $yr) {
            $url = e(request()->fullUrlWithQuery(['year' => $yr]));
            $sel = ((int) $yr === $currYear) ? ' selected' : '';
            $yearOptionsHtml .= "<option value=\"{$url}\"{$sel}>Tahun {$yr}</option>";
        }
        $extraControls = '
            <div style="display: inline-flex; align-items: center; gap: 10px; padding: 4px 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
                <span style="display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700; color: #334155;">
                    <i class="fas fa-calendar-alt" style="color: #0b63d6;"></i>
                    <select onchange="window.location.href = this.value" style="border: none; background: transparent; font-size: 12px; font-weight: 800; color: #0f172a; cursor: pointer; outline: none;">
                        ' . $yearOptionsHtml . '
                    </select>
                </span>
                <span style="width: 1px; height: 16px; background: #cbd5e1;"></span>
                <span style="display: inline-flex; align-items: center; gap: 5px; font-size: 10.5px; font-weight: 600; color: #475569; white-space: nowrap;">
                    <span style="display: inline-block; width: 11px; height: 11px; background: #000000; border-radius: 2px;"></span>
                    Belum Wajib
                </span>
            </div>
        ';
    @endphp

    @include('layouts.pdf-action-bar', [
        'title' => 'REKAPITULASI IURAN WARGA ' . $currYear,
        'subtitle' => 'Cluster Orchid E • Harvest City',
        'icon' => 'fa-table-list',
        'backUrl' => route('riwayat-kas.index'),
        'targetSelector' => '.kertas-dokumen',
        'filename' => 'Rekap-Iuran-Warga-' . $currYear . '.pdf',
        'maxWidth' => '29.7cm',
        'extraControls' => $extraControls,
    ])

    @php
        // Ambil data KK terurut
        $allKkList = \App\Models\KartuKeluarga::with(['kepalaKeluarga', 'wargas'])->orderBy('house_number', 'asc')->get();

        // Ambil seluruh data pembayaran iuran terverifikasi (Lunas & Cicilan) pada program iuran terdaftar
        $allPembayaran = \App\Models\PembayaranIuran::whereIn('status', ['Lunas', 'Cicilan'])
            ->whereNotNull('iuran_id')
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

        // Smart chunking: Muat hingga 24 KK di Halaman 1 agar hemat kertas (19 KK pas 1 halaman), halaman 2+ muat 30 KK
        $firstPageCount = 24;
        $otherPageCount = 30;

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
                            $blok = $kk->parsed_blok;
                            $nr = $kk->parsed_nomor_rumah;
                            $namaKepala = $kk->kepalaKeluarga?->name ?? ($kk->wargas->first()?->name ?? 'Warga RT');
                            $kkPem = $allPembayaran->where('kartu_keluarga_id', $kk->id);

                            // Pilih warna konsisten per baris
                            $rowColor = $colorClasses[($globalNo - 1) % count($colorClasses)];

                            // Kumpulkan status pembayaran per 12 bulan (Lunas & Cicilan) menggunakan parser kanonik
                            $monthsPaidCount = 0;
                            $monthsCicilanCount = 0;
                            $billableMonthsCount = 0;
                            $monthCells = [];

                            for ($m = 1; $m <= 12; $m++) {
                                $isBillable = $kk->isBilledFrom($currYear, $m);
                                if ($isBillable) {
                                    $billableMonthsCount++;
                                }

                                $matchedRows = $kkPem->filter(function ($p) use ($m, $currYear) {
                                    $parsed = \App\Services\IuranAllocationService::parsePeriod((string) $p->period_month, $p->payment_date?->format('Y-m-d'));
                                    return $parsed['year'] === (int) $currYear && $parsed['month'] === $m;
                                });

                                if ($matchedRows->isNotEmpty()) {
                                    $allCicilan = $matchedRows->every(fn($r) => $r->status === 'Cicilan');
                                    $latest = $matchedRows->sortByDesc('id')->first();
                                    if ($allCicilan) {
                                        $monthsCicilanCount++;
                                        $paidK = round($matchedRows->sum('amount_paid') / 1000);
                                        $monthCells[$m] = ['status' => 'Cicilan', 'text' => 'cicil ' . $paidK . 'rb'];
                                    } else {
                                        $monthsPaidCount++;
                                        $pDate = $latest->payment_date ? \Carbon\Carbon::parse($latest->payment_date)->translatedFormat('j-M-y') : '1-okt-' . $yy;
                                        $monthCells[$m] = ['status' => 'Lunas', 'text' => strtolower($pDate)];
                                    }
                                } elseif (!$isBillable) {
                                    $monthCells[$m] = ['status' => 'Belum Wajib', 'text' => ''];
                                } else {
                                    $monthCells[$m] = null;
                                }
                            }

                            $isZeroPaid = ($billableMonthsCount > 0 && $monthsPaidCount === 0 && $monthsCicilanCount === 0);
                            $isFullPaid = ($billableMonthsCount > 0 && $monthsPaidCount >= $billableMonthsCount);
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
                                @php $cell = $monthCells[$m]; @endphp
                                @if($cell && $cell['status'] === 'Lunas')
                                    <td class="{{ $rowColor }}">{{ $cell['text'] }}</td>
                                @elseif($cell && $cell['status'] === 'Cicilan')
                                    <td style="background-color: #fef3c7 !important; color: #92400e; font-weight: bold;">{{ $cell['text'] }}</td>
                                @elseif($cell && $cell['status'] === 'Belum Wajib')
                                    <td class="belum-wajib-cell" title="Belum wajib iuran"></td>
                                @else
                                    <td></td>
                                @endif
                            @endfor

                            @if($billableMonthsCount === 0 && $monthsPaidCount === 0 && $monthsCicilanCount === 0)
                                <td style="color: #64748b;">belum wajib</td>
                            @elseif($isZeroPaid)
                                <td class="belum-bayar-nama">belum bayar</td>
                            @elseif($isFullPaid)
                                <td class="{{ $rowColor }} text-bold">lunas</td>
                            @else
                                <td>{{ $monthsPaidCount }} bln{{ $monthsCicilanCount > 0 ? '+' . $monthsCicilanCount . 'c' : '' }}</td>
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
