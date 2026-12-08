<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan Neraca - {{ $mode === 'yearly' ? 'Tahun ' . $year : ($namaBulan ?? '') . ' ' . $year }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm;
        }
        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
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
            padding: 12mm 15mm;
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
            font-size: 10.5px;
        }

        .tabel-neraca th, 
        .tabel-neraca td {
            border: 1px solid black;
            padding: 4px 6px;
        }

        .tabel-neraca th {
            background-color: #0284c7 !important;
            color: #ffffff !important;
            text-transform: uppercase;
            font-size: 10px;
            text-align: center;
            letter-spacing: 0.4px;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .capitalize { text-transform: capitalize; }
        .uppercase { text-transform: uppercase; }

        .row-total {
            background-color: #f1f5f9 !important;
            font-weight: bold;
        }

        .ttd-container {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            text-align: center;
            page-break-inside: avoid;
            font-size: 11px;
        }

        .ttd-box {
            width: 180px;
        }

        .ttd-space {
            height: 50px;
        }
    </style>
</head>
<body>
    @include('layouts.pdf-action-bar', [
        'title' => 'LAPORAN PENDAPATAN & NERACA',
        'subtitle' => ($mode === 'yearly' ? 'Tahun ' . $year : ($namaBulan ?? '') . ' ' . $year),
        'icon' => 'fa-chart-line',
        'backUrl' => route('riwayat-kas.index'),
        'targetSelector' => '.neraca',
        'filename' => 'Laporan-Pendapatan-RT.pdf',
    ])

    <div class="neraca">
        <!-- KOP SURAT SISTEM RT -->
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
            SETORAN IPL<br>
            <span style="font-size: 12px; font-weight: 600; color: #475569;">{{ $periodeLabel }}</span>
        </div>

        @php
            // Group data pembayaran iuran berdasarkan tanggal pembayaran
            $groupedByDate = $pembayaranList->groupBy(function($item) {
                return $item->payment_date ? \Carbon\Carbon::parse($item->payment_date)->format('Y-m-d') : 'unknown';
            });
            $groupNo = 1;
            $grandTotal = 0;
        @endphp

        <table class="tabel-neraca">
            <thead>
                <tr>
                    <th style="width: 32px;">No</th>
                    <th style="width: 90px;">Tanggal</th>
                    <th>Nama Warga</th>
                    <th style="width: 48px;">Ref</th>
                    <th style="width: 42px;">Blok</th>
                    <th style="width: 40px;">N.R</th>
                    <th>Keterangan Pembayaran</th>
                    <th style="width: 105px;">Penerimaan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($groupedByDate as $dateKey => $items)
                    @php
                        $dayTotal = $items->sum('amount_paid');
                        $grandTotal += $dayTotal;
                        $formattedDate = $dateKey !== 'unknown' ? \Carbon\Carbon::parse($dateKey)->translatedFormat('d F Y') : '-';
                        $rowCount = $items->count();
                    @endphp

                    @foreach($items as $iIndex => $item)
                        @php
                            $kk = $item->kartuKeluarga;
                            $namaWarga = $kk?->kepalaKeluarga?->name ?? ($kk?->wargas->first()?->name ?? 'Warga RT');
                            $method = $item->payment_method ? (strtoupper($item->payment_method) === 'TRANSFER' ? 'TF' : strtoupper($item->payment_method)) : 'TF';
                            
                            $house = $kk?->house_number ?? '';
                            $blok = 'OE';
                            $nr = '-';
                            if ($house) {
                                $parts = preg_split('/[\s\/\-]+/', $house);
                                if (count($parts) >= 2) {
                                    $blok = $parts[0];
                                    $nr = $parts[1];
                                } else {
                                    $nr = $house;
                                }
                            }
                            
                            $keterangan = $item->period_month ?? ($item->iuran?->title ?? 'Iuran IPL');
                        @endphp
                        <tr>
                            @if($iIndex === 0)
                                <td class="text-center" rowspan="{{ $rowCount }}">{{ $groupNo++ }}</td>
                                <td class="text-center" rowspan="{{ $rowCount }}">{{ $formattedDate }}</td>
                            @endif
                            <td class="capitalize">{{ $namaWarga }}</td>
                            <td class="text-center uppercase">{{ $method }}</td>
                            <td class="text-center uppercase">{{ $blok }}</td>
                            <td class="text-center">{{ $nr }}</td>
                            <td class="capitalize">{{ $keterangan }}</td>
                            <td class="text-right">{{ number_format($item->amount_paid, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach

                    <!-- TOTAL PER HARI -->
                    <tr class="row-total">
                        <td colspan="7" class="text-right">Total / Hari</td>
                        <td class="text-right">{{ number_format($dayTotal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center" style="padding: 24px; color: #64748b; font-style: italic;">
                            Tidak ada data setoran iuran pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background-color: #0b63d6 !important; color: #ffffff !important; font-weight: bold; font-size: 11.5px; letter-spacing: 0.5px;">
                    <td colspan="7" class="text-right" style="border: 1px solid black; padding: 7px 9px;">TOTAL PENERIMAAN {{ $mode === 'yearly' ? '1 TAHUN (' . $year . ')' : '1 BULAN (' . strtoupper($namaBulan) . ' ' . $year . ')' }}</td>
                    <td class="text-right" style="border: 1px solid black; padding: 7px 9px; font-size: 12.5px; color: #ffffff !important;">{{ number_format($grandTotal, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

    </div>
</body>
</html>
