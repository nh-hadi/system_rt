<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAPORAN KAS KEUANGAN BLOK OE - {{ strtoupper($periodeLabel) }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm;
            margin-bottom: 1.5cm;
        }
        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            color: #333;
            background-color: #e5e7eb;
            margin: 0;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .action-bar {
            width: 210mm;
            max-width: 95vw;
            margin-bottom: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .btn {
            background-color: #0b63d6;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.2s ease;
        }

        .btn:hover {
            background-color: #094eb0;
            transform: translateY(-1px);
        }

        .btn-outline {
            background-color: #ffffff;
            color: #1e293b;
            border: 1px solid #cbd5e1;
        }

        .btn-outline:hover {
            background-color: #f1f5f9;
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

        .neraca {
            width: 210mm;
            min-height: 297mm;
            padding: 12mm 15mm 1.5cm 15mm;
            background: #ffffff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            box-sizing: border-box;
        }

        @media screen and (max-width: 768px) {
            body { padding: 10px 8px !important; }
            .neraca { width: 100% !important; max-width: 100% !important; min-height: auto !important; padding: 12px 10px !important; overflow-x: auto !important; }
            .header-kop { gap: 8px !important; }
            .logo-kop { width: 38px !important; height: 38px !important; }
            .header-text h3 { font-size: 11px !important; }
            .header-text h1 { font-size: 10px !important; }
            .header-text p { font-size: 7.5px !important; }
            table { width: 100% !important; font-size: 9px !important; }
            table th, table td { padding: 4px 3px !important; font-size: 9px !important; }
        }

        @media print {
            html, body {
                background: #ffffff !important;
                background-color: #ffffff !important;
                display: block !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .action-bar, .floating-print-btn {
                display: none !important;
            }
            .neraca {
                width: 100% !important;
                max-width: 100% !important;
                min-height: auto !important;
                padding: 0 !important;
                margin: 0 !important;
                box-shadow: none !important;
                border: none !important;
            }
        }

        thead {
            display: table-header-group !important;
        }

        tr {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }

        /* --- KOP SURAT RT --- */
        .header-kop {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 4px;
            gap: 15px;
        }

        .logo-kop {
            width: 58px;
            height: 58px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .header-text {
            text-align: center;
            flex-grow: 1;
        }

        .header-text h3 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #002266;
        }

        .header-text h1 {
            margin: 2px 0;
            font-size: 14.5px;
            font-weight: 800;
            color: #002266;
        }

        .header-text p {
            margin: 0;
            font-size: 9.5px;
            color: #002266;
            font-weight: 600;
        }

        .garis-kop {
            border: none;
            border-top: 2.5px solid #002266;
            border-bottom: 1px solid #002266;
            height: 4px;
            margin-top: 5px;
            margin-bottom: 10px;
        }

        .judul-laporan {
            text-align: center;
            color: #0f172a;
            font-size: 14px;
            font-weight: bold;
            margin: 2px 0 10px 0;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .tabel-neraca {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .tabel-neraca th, 
        .tabel-neraca td {
            border: 1px solid black;
            padding: 5px 7px;
        }

        .tabel-neraca th {
            background-color: #0284c7 !important;
            color: #ffffff !important;
            text-transform: uppercase;
            font-size: 12px;
            text-align: center;
            letter-spacing: 0.4px;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .capitalize { text-transform: capitalize; }
        .uppercase { text-transform: uppercase; }
        .font-bold { font-weight: bold; }

        .row-total {
            background-color: #f1f5f9 !important;
            font-weight: bold;
        }

        .row-saldo-awal {
            background-color: #f8fafc;
            font-weight: bold;
        }

        .ttd-container {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
            text-align: center;
            page-break-inside: avoid;
            font-size: 11px;
        }

        .ttd-box {
            width: 200px;
        }

        .ttd-space {
            height: 50px;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    @include('layouts.pdf-action-bar', [
        'title' => 'LAPORAN BUKU KAS RT',
        'subtitle' => 'Cluster Orchid E • Harvest City',
        'icon' => 'fa-book',
        'backUrl' => route('riwayat-kas.index'),
        'targetSelector' => '.neraca',
        'filename' => 'Laporan-Kas-RT.pdf',
    ])

    <!-- =================================================== -->
    <!-- KERTAS LAPORAN KAS (PERSIS CONTOH LAPORAN)          -->
    <!-- =================================================== -->
    <div class="neraca">
        <!-- KOP SURAT RT -->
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

        <!-- JUDUL LAPORAN -->
        <div class="judul-laporan">
            LAPORAN KAS KEUANGAN BLOK OE<br>
            <span style="font-size: 12px; font-weight: 600; color: #475569;">PERIODE {{ strtoupper($periodeLabel) }}</span>
        </div>

        <!-- TABEL ARUS KAS REAL DARI DATABASE -->
        <table class="tabel-neraca">
            <thead>
                <tr>
                    <th style="width: 32px;">NO</th>
                    <th style="width: 90px;">TANGGAL</th>
                    <th>KETERANGAN</th>
                    <th style="width: 105px;">PENERIMAAN</th>
                    <th style="width: 105px;">PENGELUARAN</th>
                    <th style="width: 115px;">SALDO</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $runningBalance = $saldoAwal ?? 0;
                    $rowGroupNo = 1;
                @endphp

                <!-- Saldo Awal -->
                <tr class="row-saldo-awal">
                    <td class="text-center">{{ $rowGroupNo++ }}</td>
                    <td class="text-center">-</td>
                    <td class="font-bold">Saldo Awal</td>
                    <td class="text-right">-</td>
                    <td class="text-right">-</td>
                    <td class="text-right font-bold">{{ number_format($saldoAwal ?? 0, 0, ',', '.') }}</td>
                </tr>

                @php
                    // Kelompokkan data per tanggal transaksi agar tampilan NO & TANGGAL menggunakan rowspan persis contoh
                    $groupedKas = $kasList->groupBy(function($item) {
                        return \Carbon\Carbon::parse($item->transaction_date)->format('Y-m-d');
                    });
                @endphp

                @forelse($groupedKas as $dateKey => $items)
                    @php
                        $formattedDate = \Carbon\Carbon::parse($dateKey)->translatedFormat('d-F-Y');
                        $rowCount = $items->count();
                        $currentGroupNo = $rowGroupNo++;
                    @endphp

                    @foreach($items as $iIdx => $item)
                        @php
                            if ($item->type === 'Pemasukan') {
                                $runningBalance += $item->amount;
                            } else {
                                $runningBalance -= $item->amount;
                            }

                            // KETERANGAN MURNI PROGRAM / KAS (TANPA MENAMPILKAN NAMA WARGA YANG MEMBAYAR)
                            if ($item->pembayaranIuran) {
                                $prog = $item->pembayaranIuran->iuran?->title ?: 'IPL WARGA';
                                $keterangan = strtoupper($prog);
                            } elseif ($item->type === 'Pemasukan') {
                                $desc = $item->description ?: ($item->category ?? 'Penerimaan Kas RT');
                                // Bersihkan nama warga jika ada pola " - KK ...", " - Warga ...", " oleh ..."
                                $cleaned = preg_replace('/\s*-\s*(?:KK|Warga|Bpk|Ibu|Keluarga|Nama)\s+.*$/i', '', $desc);
                                $cleaned = preg_replace('/\s+oleh\s+.*$/i', '', $cleaned);
                                $keterangan = trim($cleaned) ?: 'Penerimaan Kas RT';
                                
                                if (stripos($keterangan, 'iuran') !== false || stripos($keterangan, 'ipl') !== false) {
                                    $keterangan = 'IPL WARGA';
                                }
                            } else {
                                // Pengeluaran Kas RT murni operasional
                                $keterangan = $item->description ?: ($item->category ?? 'Pengeluaran Kas RT');
                            }
                        @endphp
                        <tr>
                            @if($iIdx === 0)
                                @if($rowCount > 1)
                                    <td class="text-center" rowspan="{{ $rowCount }}">{{ $currentGroupNo }}</td>
                                    <td class="text-center" rowspan="{{ $rowCount }}">{{ $formattedDate }}</td>
                                @else
                                    <td class="text-center">{{ $currentGroupNo }}</td>
                                    <td class="text-center">{{ $formattedDate }}</td>
                                @endif
                            @endif

                            <td>{{ $keterangan }}</td>
                            <td class="text-right">
                                {{ $item->type === 'Pemasukan' ? number_format($item->amount, 0, ',', '.') : '-' }}
                            </td>
                            <td class="text-right">
                                {{ $item->type === 'Pengeluaran' ? number_format($item->amount, 0, ',', '.') : '-' }}
                            </td>
                            <td class="text-right font-bold">
                                {{ number_format($runningBalance, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                @empty
                    @if(($saldoAwal ?? 0) == 0)
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 20px; color: #64748b; font-style: italic;">
                            Tidak ada data transaksi kas pada periode ini.
                        </td>
                    </tr>
                    @endif
                @endforelse

                <!-- Baris Total Keseluruhan (Hanya di Bagian Bawah Akhir Laporan) -->
                <tr style="background-color: #0b63d6 !important; color: #ffffff !important; font-weight: bold; font-size: 12.5px; letter-spacing: 0.4px;">
                    <td colspan="3" class="text-right" style="border: 1px solid black; padding: 6px 8px;">JUMLAH MUTASI {{ strtoupper($periodeLabel) }}</td>
                    <td class="text-right" style="border: 1px solid black; padding: 6px 8px; color: #ffffff !important;">{{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                    <td class="text-right" style="border: 1px solid black; padding: 6px 8px; color: #ffffff !important;">{{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                    <td class="text-right" style="border: 1px solid black; padding: 6px 8px; color: #ffffff !important;">{{ number_format($runningBalance, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
        
        <!-- TANDA TANGAN PENGURUS RT -->
        <div class="ttd-container">
            <div class="ttd-box">
                <p>Mengetahui,<br><strong>Ketua RT Blok OE</strong></p>
                <div class="ttd-space"></div>
                <p><strong>( {{ $rtProfile->ketua_name ?? 'Purwanto' }} )</strong></p>
            </div>
            <div class="ttd-box">
                <p>Bekasi, {{ now()->translatedFormat('d F Y') }}<br><strong>Bendahara RT Blok OE</strong></p>
                <div class="ttd-space"></div>
                <p><strong>( {{ $rtProfile->bendahara_name ?? 'Kamdono' }} )</strong></p>
            </div>
        </div>
    </div>
</body>
</html>
