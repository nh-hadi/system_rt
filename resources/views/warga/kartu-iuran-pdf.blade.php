<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KARTU IURAN PENGELOLAAN LINGKUNGAN PDF - {{ $kepalaKeluarga->name ?? 'Warga' }}</title>
    
    <!-- Google Fonts & Font Awesome CDN -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 15mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            color: #002266;
            background-color: #f1f5f9;
            margin: 0;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* --- ACTION BAR ATAS (NAVIGASI & PRINT) --- */
        .action-bar {
            width: 210mm;
            max-width: 95vw;
            margin-bottom: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            background: #ffffff;
            padding: 10px 18px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            box-sizing: border-box;
            flex-wrap: wrap;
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
            box-shadow: none;
        }

        .btn-outline:hover {
            background-color: #f8fafc;
            border-color: #94a3b8;
        }

        .select-year {
            padding: 7px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            background: #ffffff;
            color: #002266;
            border: 1px solid #cbd5e1;
            outline: none;
            cursor: pointer;
        }

        /* --- KERTAS A4 PORTRAIT --- */
        .kertas-kartu {
            width: 210mm;
            min-height: 297mm;
            padding: 12mm 18mm 18mm 18mm;
            background: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            margin-bottom: 20px;
            page-break-after: always;
        }

        .kertas-kartu:last-child {
            margin-bottom: 0;
            page-break-after: auto;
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
            text-transform: uppercase;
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

        /* --- JUDUL LAPORAN --- */
        .judul-kartu {
            text-align: center;
            color: #002266;
            font-size: 17px;
            font-weight: 900;
            margin: 0 0 22px 0;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* --- IDENTITAS WARGA --- */
        .identitas-container {
            margin-bottom: 20px;
        }

        .identitas-table {
            border-collapse: collapse;
        }

        .identitas-table td {
            padding: 2.5px 0;
            font-size: 16px;
            color: #002266;
            vertical-align: middle;
        }

        .identitas-table .id-label {
            width: 115px;
            font-weight: 800;
        }

        .identitas-table .id-sep {
            width: 20px;
            text-align: left;
            font-weight: 800;
        }

        .identitas-table .id-val {
            font-weight: 900;
        }

        /* --- 3 TABEL IURAN 4-BULANAN PERSIS CONTOH PDF --- */
        .table-kartu {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3px;
            border: 3px solid #002266;
            margin-bottom: 20px;
            background-color: #ffffff;
        }

        .table-kartu th, 
        .table-kartu td {
            border: 2px solid #002266;
            background-color: #ffffff;
            padding: 4px 6px;
            font-size: 14.5px;
            color: #002266;
            vertical-align: middle;
            line-height: 1.25;
        }

        .table-kartu th {
            font-weight: normal;
            text-align: center;
        }

        .table-kartu th.th-label {
            text-align: left;
            padding-left: 6px;
            width: 22%;
            font-weight: normal;
        }

        .table-kartu th.th-month {
            width: 19.5%;
            font-weight: 900;
            font-size: 17.5px;
            letter-spacing: 0.3px;
        }

        .table-kartu td.col-label {
            font-weight: normal;
            text-align: left;
            padding-left: 6px;
        }

        .table-kartu td.col-val {
            text-align: center;
        }

        .table-kartu td.val-transfer {
            font-weight: normal;
        }

        .table-kartu td.val-date {
            font-weight: normal;
        }

        .table-kartu td.nominal {
            font-style: normal;
            font-weight: normal;
        }

        /* --- SECTION TANDA TANGAN BENDAHARA (BARCODE KOSONG) --- */
        .ttd-section {
            margin-top: 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .ttd-title {
            font-size: 16px;
            font-weight: 800;
            color: #002266;
            margin-bottom: 4px;
        }

        /* Ruang barcode dikosongkan persis sesuai permintaan */
        .ttd-barcode-empty {
            height: 90px;
            width: 100%;
        }

        .ttd-name {
            font-size: 16px;
            font-weight: 900;
            color: #002266;
            letter-spacing: 5px;
            text-align: center;
            text-transform: uppercase;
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

        /* --- PRINT MEDIA STYLING --- */
        @media print {
            html, body {
                background: #ffffff !important;
                background-color: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                display: block !important;
                width: 100% !important;
            }
            .action-bar, .floating-print-btn {
                display: none !important;
            }
            .kertas-kartu {
                width: 100% !important;
                max-width: 100% !important;
                min-height: auto !important;
                padding: 0 !important;
                margin: 0 !important;
                box-shadow: none !important;
                border: none !important;
                page-break-after: always !important;
                break-after: page !important;
            }
            .kertas-kartu:last-child {
                page-break-after: auto !important;
                break-after: auto !important;
                margin-bottom: 0 !important;
            }
            .table-kartu {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                border-collapse: separate !important;
            }
            .ttd-section {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
        }
    </style>
</head>
<body>

    <!-- ACTION BAR ATAS (NAVIGASI & PRINT) -->
    <div class="action-bar">
        <div style="font-size: 12px; font-weight: bold; color: #475569; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-id-card" style="color: #0b63d6;"></i>
            <span>Kartu IPL Warga v1</span>
            <span style="color: #94a3b8;">•</span>
            <span style="color: #002266; font-weight: 800;">{{ $kepalaKeluarga->name ?? 'Warga' }} (Blok {{ $kk->house_number ?? '-' }})</span>
        </div>
        <div style="display: flex; gap: 8px; align-items: center;">
            <form method="GET" action="{{ route('warga.kartu-iuran-pdf', $kk->id) }}" style="margin: 0;">
                <select name="year" onchange="this.form.submit()" class="select-year">
                    @foreach($availableYears as $yr)
                        <option value="{{ $yr }}" {{ $year == $yr ? 'selected' : '' }}>
                            Tahun {{ $yr }}
                        </option>
                    @endforeach
                </select>
            </form>
            <a href="{{ route('warga.show', $kk->id) }}" class="btn btn-outline">
                <i class="fas fa-user"></i> Detail Warga
            </a>
            <button type="button" class="btn" onclick="window.print()">
                <i class="fas fa-print"></i> Cetak / Print (A4)
            </button>
        </div>
    </div>

    @php
        // Singkatan bulan standar untuk header tabel
        $shortMonths = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Aug',
            9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec'
        ];
        $yrSuffix = substr($year, -2);
        $namaBendahara = !empty($rtProfile->bendahara_name) ? $rtProfile->bendahara_name : 'KAMDONO';
    @endphp

    @forelse($monthlyCards as $mCard)
        @php
            $bulanItems = $mCard['kartuBulan'] ?? [];
            // Bagi 12 bulan menjadi 3 kuartal (0..3, 4..7, 8..11)
            $quarter1 = array_slice($bulanItems, 0, 4);
            $quarter2 = array_slice($bulanItems, 4, 4);
            $quarter3 = array_slice($bulanItems, 8, 4);
        @endphp

        <!-- KERTAS DOKUMEN A4 PORTRAIT -->
        <div class="kertas-kartu">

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
            <div class="judul-kartu">
                KARTU IURAN PENGELOLAAN LINGKUNGAN PDF
            </div>

            <!-- IDENTITAS WARGA -->
            <div class="identitas-container">
                <table class="identitas-table">
                    <tr>
                        <td class="id-label">No. Rumah</td>
                        <td class="id-sep">:</td>
                        <td class="id-val">Blok {{ $kk->house_number ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="id-label">Nama</td>
                        <td class="id-sep">:</td>
                        <td class="id-val">{{ $kepalaKeluarga->name ?? 'Warga RT' }}</td>
                    </tr>
                    <tr>
                        <td class="id-label">No. Hp</td>
                        <td class="id-sep">:</td>
                        <td class="id-val">{{ $kepalaKeluarga->phone ?? ($kk->wargas->whereNotNull('phone')->first()?->phone ?? '') }}</td>
                    </tr>
                </table>
            </div>

            <!-- ============================================== -->
            <!-- TABEL 1 : JANUARI - APRIL                      -->
            <!-- ============================================== -->
            <table class="table-kartu">
                <thead>
                    <tr>
                        <th class="th-label">Bulan</th>
                        @foreach($quarter1 as $idx => $item)
                            @php $mNum = $idx + 1; @endphp
                            <th class="th-month">{{ $shortMonths[$mNum] }}-{{ $yrSuffix }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="col-label">Metode Bayar</td>
                        @foreach($quarter1 as $item)
                            <td class="col-val val-transfer">
                                {{ $item['is_lunas'] ? ($item['metode_bayar'] ?: 'Transfer') : '-' }}
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="col-label">Tanggal Bayar</td>
                        @foreach($quarter1 as $item)
                            @php
                                $tglFormat = '-';
                                if ($item['is_lunas']) {
                                    if (!empty($item['pem']?->payment_date)) {
                                        $tglFormat = \Carbon\Carbon::parse($item['pem']->payment_date)->format('d-M-y');
                                    } elseif (!empty($item['tanggal_bayar']) && $item['tanggal_bayar'] !== '-') {
                                        $tglFormat = $item['tanggal_bayar'];
                                    } else {
                                        $tglFormat = 'Lunas';
                                    }
                                }
                            @endphp
                            <td class="col-val val-date">{{ $tglFormat }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="col-label">Nominal Bayar</td>
                        @foreach($quarter1 as $item)
                            <td class="col-val nominal">
                                @if($item['is_lunas'] && $item['nominal_bayar'] > 0)
                                    Rp {{ number_format($item['nominal_bayar'], 0, ',', '.') }}
                                @elseif($item['is_lunas'])
                                    Rp {{ number_format($mCard['nominalStandar'], 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>

            <!-- ============================================== -->
            <!-- TABEL 2 : MEI - AGUSTUS                        -->
            <!-- ============================================== -->
            <table class="table-kartu">
                <thead>
                    <tr>
                        <th class="th-label">Bulan</th>
                        @foreach($quarter2 as $idx => $item)
                            @php $mNum = $idx + 5; @endphp
                            <th class="th-month">{{ $shortMonths[$mNum] }}-{{ $yrSuffix }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="col-label">Metode Bayar</td>
                        @foreach($quarter2 as $item)
                            <td class="col-val val-transfer">
                                {{ $item['is_lunas'] ? ($item['metode_bayar'] ?: 'Transfer') : '-' }}
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="col-label">Tanggal Bayar</td>
                        @foreach($quarter2 as $item)
                            @php
                                $tglFormat = '-';
                                if ($item['is_lunas']) {
                                    if (!empty($item['pem']?->payment_date)) {
                                        $tglFormat = \Carbon\Carbon::parse($item['pem']->payment_date)->format('d-M-y');
                                    } elseif (!empty($item['tanggal_bayar']) && $item['tanggal_bayar'] !== '-') {
                                        $tglFormat = $item['tanggal_bayar'];
                                    } else {
                                        $tglFormat = 'Lunas';
                                    }
                                }
                            @endphp
                            <td class="col-val val-date">{{ $tglFormat }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="col-label">Nominal Bayar</td>
                        @foreach($quarter2 as $item)
                            <td class="col-val nominal">
                                @if($item['is_lunas'] && $item['nominal_bayar'] > 0)
                                    Rp {{ number_format($item['nominal_bayar'], 0, ',', '.') }}
                                @elseif($item['is_lunas'])
                                    Rp {{ number_format($mCard['nominalStandar'], 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>

            <!-- ============================================== -->
            <!-- TABEL 3 : SEPTEMBER - DESEMBER                 -->
            <!-- ============================================== -->
            <table class="table-kartu">
                <thead>
                    <tr>
                        <th class="th-label">Bulan</th>
                        @foreach($quarter3 as $idx => $item)
                            @php $mNum = $idx + 9; @endphp
                            <th class="th-month">{{ $shortMonths[$mNum] }}-{{ $yrSuffix }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="col-label">Metode Bayar</td>
                        @foreach($quarter3 as $item)
                            <td class="col-val val-transfer">
                                {{ $item['is_lunas'] ? ($item['metode_bayar'] ?: 'Transfer') : '-' }}
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="col-label">Tanggal Bayar</td>
                        @foreach($quarter3 as $item)
                            @php
                                $tglFormat = '-';
                                if ($item['is_lunas']) {
                                    if (!empty($item['pem']?->payment_date)) {
                                        $tglFormat = \Carbon\Carbon::parse($item['pem']->payment_date)->format('d-M-y');
                                    } elseif (!empty($item['tanggal_bayar']) && $item['tanggal_bayar'] !== '-') {
                                        $tglFormat = $item['tanggal_bayar'];
                                    } else {
                                        $tglFormat = 'Lunas';
                                    }
                                }
                            @endphp
                            <td class="col-val val-date">{{ $tglFormat }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="col-label">Nominal Bayar</td>
                        @foreach($quarter3 as $item)
                            <td class="col-val nominal">
                                @if($item['is_lunas'] && $item['nominal_bayar'] > 0)
                                    Rp {{ number_format($item['nominal_bayar'], 0, ',', '.') }}
                                @elseif($item['is_lunas'])
                                    Rp {{ number_format($mCard['nominalStandar'], 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>

            <!-- ============================================== -->
            <!-- TANDA TANGAN BENDAHARA (BARCODE KOSONG)        -->
            <!-- ============================================== -->
            <div class="ttd-section">
                <div class="ttd-title">Bendahara,</div>
                <!-- Ruang barcode dikosongkan persis sesuai permintaan -->
                <div class="ttd-barcode-empty"></div>
                <div class="ttd-name">{{ implode(' ', str_split(str_replace(' ', '', strtoupper($namaBendahara)))) }}</div>
            </div>

        </div>
    @empty
        <div class="kertas-kartu" style="text-align: center; padding: 50px 20px;">
            <p style="font-size: 16px; color: #64748b;">Belum ada data program iuran aktif untuk ditampilkan.</p>
        </div>
    @endforelse

</body>
</html>
