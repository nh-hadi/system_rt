<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $surat->type ?? 'Surat Keterangan Pengantar' }} - {{ $surat->warga?->name ?? 'Warga' }}</title>
    
    <!-- Google Fonts & Font Awesome CDN -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- html2pdf.js & SweetAlert2 CDN for Direct PDF Download -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
        }

        body {
            background-color: #f1f5f9;
            font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;
            padding: 24px 12px;
            color: #1e293b;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* Floating action bar - Hidden during print */
        .no-print-bar {
            max-width: 210mm;
            margin: 0 auto 20px auto;
            background: linear-gradient(135deg, #090d16 0%, #17153b 50%, #1e1b4b 100%);
            color: #fff;
            padding: 14px 20px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 12px 35px -8px rgba(15, 23, 42, 0.45);
            gap: 16px;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .no-print-bar .brand-info {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            flex: 1;
        }

        .no-print-bar .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.25) 0%, rgba(139, 92, 246, 0.25) 100%);
            border: 1px solid rgba(129, 140, 248, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #a5b4fc;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
        }

        .no-print-bar .brand-text {
            min-width: 0;
        }

        .no-print-bar .brand-title {
            margin: 0;
            font-size: 13.5px;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .no-print-bar .brand-subtitle {
            margin: 2px 0 0 0;
            font-size: 11px;
            color: #94a3b8;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .no-print-bar .highlight-mono {
            font-family: 'JetBrains Mono', monospace;
            color: #cbd5e1;
            font-weight: 600;
        }

        .actions-group {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 15px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: inherit;
            white-space: nowrap;
            box-sizing: border-box;
        }

        .btn-action:active {
            transform: scale(0.97);
        }

        .btn-dashboard {
            background-color: rgba(2, 132, 199, 0.15);
            color: #38bdf8;
            border: 1px solid rgba(56, 189, 248, 0.3);
        }

        .btn-dashboard:hover {
            background-color: rgba(2, 132, 199, 0.3);
            color: #ffffff;
        }

        .btn-back {
            background-color: #334155;
            color: #f1f5f9;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .btn-back:hover {
            background-color: #475569;
            color: #ffffff;
        }

        .btn-download {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: #ffffff;
            border: 1px solid rgba(52, 211, 153, 0.35);
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35);
            font-weight: 800;
        }

        .btn-download:hover {
            background: linear-gradient(135deg, #047857 0%, #059669 100%);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);
        }

        .btn-print {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: #ffffff;
            border: 1px solid rgba(167, 139, 250, 0.3);
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.4);
            font-weight: 800;
        }

        .btn-print:hover {
            background: linear-gradient(135deg, #4338ca 0%, #6d28d9 100%);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.55);
        }

        .kertas-dokumen {
            background-color: white;
            max-width: 210mm;
            min-height: 297mm;
            padding: 20mm 25mm;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin: 0 auto;
            border-radius: 8px;
            position: relative;
            transition: all 0.2s;
        }

        /* --- Header Kop Surat RT Resmi --- */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 4px;
            gap: 15px;
        }

        .logo-img {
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

        .garis-header {
            border: none;
            border-top: 3px solid #002266 !important;
            border-bottom: 1.5px solid #002266 !important;
            height: 3px !important;
            margin-top: 8px !important;
            margin-bottom: 18px !important;
            box-sizing: content-box !important;
            display: block !important;
            width: 100% !important;
            opacity: 1 !important;
            clear: both !important;
        }

        /* --- Judul Surat --- */
        .judul-surat {
            text-align: center;
            margin-bottom: 25px;
        }

        .judul-surat u {
            font-weight: bold;
            font-size: 16px;
            text-transform: uppercase;
        }

        .judul-surat p {
            margin-top: 5px;
            font-size: 13px;
        }

        /* --- Isi Surat --- */
        .pembuka {
            text-align: justify;
            line-height: 1.6;
            margin-bottom: 20px;
            font-size: 13.5px;
        }

        /* --- Tabel Formulir --- */
        .tabel-form {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .tabel-form td {
            padding: 5px 0;
            vertical-align: top;
            font-size: 13.5px;
        }

        .col-no {
            width: 30px;
        }

        .col-label {
            width: 160px;
        }

        .col-sep {
            width: 20px;
            text-align: center;
        }

        .alamat-text {
            line-height: 1.5;
        }

        /* --- Penutup dan Tanda Tangan --- */
        .penutup {
            text-align: justify;
            margin-bottom: 30px;
            font-size: 13.5px;
            line-height: 1.6;
        }

        .container-ttd {
            display: flex;
            justify-content: space-between;
            margin-bottom: 50px;
        }

        .ttd-kiri,
        .ttd-kanan {
            width: 250px;
            text-align: center;
            font-size: 13.5px;
        }

        .ttd-tengah {
            text-align: center;
            width: 250px;
            margin: 0 auto;
            font-size: 13.5px;
        }

        .spasi-ttd {
            height: 65px;
        }

        .nama-jelas {
            font-weight: bold;
            text-decoration: underline;
        }

        /* Responsive Screen Media Rules */
        @media screen and (max-width: 850px) {
            body {
                padding: 12px 8px;
            }

            .kertas-dokumen {
                padding: 20px 16px;
                border-radius: 6px;
                min-height: auto;
            }
        }

        @media screen and (max-width: 640px) {
            .no-print-bar {
                flex-direction: column;
                align-items: stretch;
                padding: 12px 14px;
                gap: 12px;
                margin-bottom: 14px;
                border-radius: 14px;
            }

            .no-print-bar .brand-info {
                gap: 10px;
            }

            .no-print-bar .brand-icon {
                width: 36px;
                height: 36px;
                font-size: 15px;
                border-radius: 10px;
            }

            .no-print-bar .brand-title {
                font-size: 12.5px;
            }

            .no-print-bar .brand-subtitle {
                font-size: 10px;
            }

            .actions-group {
                display: grid;
                grid-template-columns: 1fr 1fr 1.35fr;
                gap: 6px;
                width: 100%;
            }

            .btn-action {
                padding: 9px 8px;
                font-size: 11px;
                border-radius: 9px;
                justify-content: center;
            }

            .btn-action i {
                font-size: 11px;
            }

            .header {
                gap: 8px;
            }

            .logo-img {
                width: 48px;
                height: 48px;
            }

            .header-text h3 {
                font-size: 14px;
            }

            .header-text h1 {
                font-size: 12px;
            }

            .header-text p {
                font-size: 8.5px;
            }

            .garis-header {
                border-top: 2.5px solid #002266 !important;
                border-bottom: 1px solid #002266 !important;
                height: 2px !important;
                margin-top: 5px !important;
                margin-bottom: 12px !important;
            }

            .col-label {
                width: 120px;
            }

            .tabel-form td {
                font-size: 12px;
            }

            .pembuka, .penutup {
                font-size: 12px;
            }
        }

        @media screen and (max-width: 440px) {
            .actions-group {
                grid-template-columns: 1fr 1.35fr;
            }

            .actions-group .btn-dashboard {
                display: none;
            }

            .btn-action {
                padding: 10px 12px;
                font-size: 11.5px;
            }
        }

        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            html, body {
                background-color: white !important;
                background: white !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .no-print-bar,
            .no-print-bar * {
                display: none !important;
                visibility: hidden !important;
                height: 0 !important;
                width: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
                opacity: 0 !important;
            }

            .kertas-dokumen {
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                width: 100% !important;
                min-height: auto !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            @page {
                size: A4 portrait;
                margin: 10mm 15mm;
            }
        }
    </style>

    <!-- Dedicated Print Media Stylesheet (100% Guaranteed Non-Printable Toolbar) -->
    <style media="print">
        .no-print-bar {
            display: none !important;
            visibility: hidden !important;
            height: 0 !important;
            width: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
        }
    </style>
</head>

<body>

@php
    $rtRwRaw = $surat->warga?->kartuKeluarga?->rt_rw ?? 'RT 02 / RW 09';
    preg_match('/RT\s*(\d+)/i', $rtRwRaw, $rtMatch);
    preg_match('/RW\s*(\d+)/i', $rtRwRaw, $rwMatch);
    $rtNum = !empty($rtMatch[1]) ? sprintf('%02d', (int)$rtMatch[1]) : '02';
    $rwNum = !empty($rwMatch[1]) ? sprintf('%02d', (int)$rwMatch[1]) : '09';
    
    // Ambil Nama Ketua RT dari data Pengurus (jika ada yang aktif)
    $pengurusRt = \App\Models\Pengurus::with('warga')
        ->where('status', 'Aktif')
        ->where(function($q) use ($rtNum) {
            $q->where(function($sq) use ($rtNum) {
                $sq->where('position', 'LIKE', '%Ketua RT%')
                   ->where('rt', 'LIKE', "%$rtNum%");
            })->orWhere('position', 'LIKE', "%Ketua RT%{$rtNum}%");
        })->first();

    if (!$pengurusRt) {
        $pengurusRt = \App\Models\Pengurus::with('warga')
            ->where('status', 'Aktif')
            ->where('position', 'LIKE', '%Ketua RT%')
            ->first();
    }
    $namaKetuaRt = $pengurusRt?->warga?->name ?? '';

    // Ambil Nama Ketua RW dari data Pengurus (jika ada yang aktif)
    $pengurusRw = \App\Models\Pengurus::with('warga')
        ->where('status', 'Aktif')
        ->where(function($q) use ($rwNum) {
            $q->where(function($sq) use ($rwNum) {
                $sq->where('position', 'LIKE', '%Ketua RW%')
                   ->where('rt', 'LIKE', "%$rwNum%");
            })->orWhere('position', 'LIKE', "%Ketua RW%{$rwNum}%");
        })->first();

    if (!$pengurusRw) {
        $pengurusRw = \App\Models\Pengurus::with('warga')
            ->where('status', 'Aktif')
            ->where('position', 'LIKE', '%Ketua RW%')
            ->first();
    }
    $namaKetuaRw = $pengurusRw?->warga?->name ?? '';

    $bulanRomawi = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'];
    $typeLower = strtolower($surat->type ?? '');
    $judulSurat = strtoupper($surat->type ?: 'SURAT KETERANGAN PENGANTAR');
    $kalimatPenutup = "Demikian surat keterangan ini dibuat untuk dapat dipergunakan sesuai dengan keperluannya.";

    if (str_contains($typeLower, 'domisili')) {
        $typeCode = 'SKD';
        $kalimatPembuka = "Yang bertanda tangan di bawah ini Pengurus RT. {$rtNum} RW. {$rwNum} Cluster Orchid E Harvest City, Desa Cikarageman Kecamatan Setu Kabupaten Bekasi, menerangkan dengan sebenarnya bahwa :";
    } elseif (str_contains($typeLower, 'kematian')) {
        $typeCode = 'SKK';
        $kalimatPembuka = "Yang bertanda tangan di bawah ini Pengurus RT. {$rtNum} RW. {$rwNum} Cluster Orchid E Harvest City, Desa Cikarageman Kecamatan Setu Kabupaten Bekasi, menerangkan dengan sebenarnya bahwa warga kami :";
    } elseif (str_contains($typeLower, 'tidak mampu') || str_contains($typeLower, 'sktm')) {
        $typeCode = 'SKTM';
        $kalimatPembuka = "Yang bertanda tangan di bawah ini Pengurus RT. {$rtNum} RW. {$rwNum} Cluster Orchid E Harvest City, Desa Cikarageman Kecamatan Setu Kabupaten Bekasi, menerangkan bahwa :";
    } elseif (str_contains($typeLower, 'usaha') || str_contains($typeLower, 'sku')) {
        $typeCode = 'SKU';
        $kalimatPembuka = "Yang bertanda tangan di bawah ini Pengurus RT. {$rtNum} RW. {$rwNum} Cluster Orchid E Harvest City, Desa Cikarageman Kecamatan Setu Kabupaten Bekasi, menerangkan bahwa :";
    } elseif (str_contains($typeLower, 'pengantar')) {
        $typeCode = 'SKP';
        $kalimatPembuka = "Yang bertanda tangan di bawah ini Pengurus RT. {$rtNum} RW. {$rwNum} Cluster Orchid E Harvest City, Desa Cikarageman Kecamatan Setu Kabupaten Bekasi, menerangkan bahwa :";
    } else {
        // Singkatan dari huruf awal setiap kata untuk jenis custom
        $words = preg_split('/\s+/', trim($surat->type ?? ''));
        $acronym = '';
        foreach ($words as $w) {
            $clean = preg_replace('/[^a-zA-Z0-9]/', '', $w);
            if (!empty($clean)) {
                $acronym .= strtoupper(substr($clean, 0, 1));
            }
        }
        $typeCode = $acronym ?: 'SK';
        $kalimatPembuka = "Yang bertanda tangan di bawah ini Pengurus RT. {$rtNum} RW. {$rwNum} Cluster Orchid E Harvest City, Desa Cikarageman Kecamatan Setu Kabupaten Bekasi, menerangkan bahwa :";
    }

    $bulanAngka = date('m', strtotime($surat->request_date ?? now()));

    // Standardize letter number display: [Nomor Urut Per Jenis]/[Singkatan]_[nort].[norw]/[Bulan Angka]/[Tahun]
    if (!empty($surat->letter_number)) {
        $nomorSurat = $surat->letter_number;
    } else {
        $typeApprovedCount = \App\Models\Surat::whereIn('status', ['Disetujui', 'Selesai'])
            ->where('type', $surat->type)
            ->whereMonth('created_at', $bulanAngka)
            ->whereYear('created_at', date('Y', strtotime($surat->request_date ?? now())))
            ->where('id', '<=', $surat->id ?? 0)
            ->count();
        $fallbackSeq = sprintf('%03d', max(1, $typeApprovedCount));
        $nomorSurat = sprintf('%s/%s_%s.%s/%s/%s', $fallbackSeq, $typeCode, $rtNum, $rwNum, $bulanAngka, date('Y', strtotime($surat->request_date ?? now())));
    }
@endphp

    <!-- Floating Action Toolbar (Non-printable) -->
    <div class="no-print-bar">
        <div class="brand-info">
            <a href="{{ route('surat.index') }}" onclick="if(window.history.length > 1) { window.history.back(); return false; }" class="brand-icon" style="text-decoration:none; background:#f1f5f9; color:#334155; border:1px solid #e2e8f0;" title="Kembali">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div class="brand-icon">
                <i class="fas fa-file-signature"></i>
            </div>
            <div class="brand-text">
                <h4 class="brand-title">{{ $judulSurat }}</h4>
                <p class="brand-subtitle">
                    No: <span class="highlight-mono">{{ $nomorSurat }}</span> • <span>{{ $surat->warga?->name ?? 'Warga' }}</span>
                </p>
            </div>
        </div>
        <div class="actions-group">
            <button type="button" onclick="downloadSuratPdf()" class="btn-action btn-download" title="Unduh / Download Berkas PDF Langsung">
                <i class="fas fa-file-arrow-down"></i> <span>Download</span>
            </button>
            <button type="button" onclick="window.print()" class="btn-action btn-print" title="Cetak Dokumen (A4)">
                <i class="fas fa-print"></i> <span>Cetak</span>
            </button>
        </div>
    </div>

    <div class="kertas-dokumen">
        <!-- HEADER KOP SURAT RESMI -->
        <div class="header">
            <!-- Logo Kiri: Pemda Kab. Bekasi -->
            <img src="{{ asset('img/Logo_Kabupaten_Bekasi.jpg') }}" alt="Logo Pemda" class="logo-img">

            <div class="header-text">
                <h3>RUKUN TETANGGA</h3>
                <h1>RT 02, RT 04, dan RT 05 RW 09 CLUSTER ORCHID E</h1>
                <p>HARVEST CITY, DESA CIKARAGEMAN, KEC. SETU, KAB. BEKASI - JAWA BARAT 17320</p>
            </div>

            <!-- Logo Kanan: Harvest City -->
            <img src="{{ asset('img/harvest_city.jpg') }}" alt="Logo Harvest City" class="logo-img">
        </div>
        <div class="garis-header"></div>

        <!-- JUDUL -->
        <div class="judul-surat">
            <u>{{ $judulSurat }}</u>
            <p>NO : {{ $nomorSurat }}</p>
        </div>

        <!-- PEMBUKA -->
        <p class="pembuka">
            {{ $kalimatPembuka }}
        </p>

        <!-- FORMULIR ISIAN -->
        <table class="tabel-form">
            <tr>
                <td class="col-no">1.</td>
                <td class="col-label">Nama Lengkap</td>
                <td class="col-sep">:</td>
                <td><strong>{{ strtoupper($surat->warga?->name ?? '-') }}</strong></td>
            </tr>
            <tr>
                <td class="col-no">2.</td>
                <td class="col-label">NIK</td>
                <td class="col-sep">:</td>
                <td style="font-family: monospace; font-weight: bold; letter-spacing: 1px;">{{ $surat->warga?->nik ?? '-' }}</td>
            </tr>
            <tr>
                <td class="col-no">3.</td>
                <td class="col-label">Jenis Kelamin</td>
                <td class="col-sep">:</td>
                <td>{{ (strtoupper($surat->warga?->gender ?? '') === 'P' || str_starts_with(strtoupper($surat->warga?->gender ?? ''), 'PEREM')) ? 'Perempuan' : 'Laki-Laki' }}</td>
            </tr>
            <tr>
                <td class="col-no">4.</td>
                <td class="col-label">Agama</td>
                <td class="col-sep">:</td>
                <td>{{ $surat->warga?->religion ?? 'Islam' }}</td>
            </tr>
            <tr>
                <td class="col-no">5.</td>
                <td class="col-label">Kewarganegaraan</td>
                <td class="col-sep">:</td>
                <td>WNI (Indonesia)</td>
            </tr>
            <tr>
                <td class="col-no">6.</td>
                <td class="col-label">Alamat Domisili</td>
                <td class="col-sep">:</td>
                <td class="alamat-text">
                    {{ $surat->warga?->kartuKeluarga?->address ?? 'Harvest City Cluster Orchid E' }} Blok {{ $surat->warga?->kartuKeluarga?->house_number ?? '...' }} RT. {{ $rtNum }} RW. {{ $rwNum }}<br>
                    Desa Cikarageman, Kecamatan Setu, Kabupaten Bekasi
                </td>
            </tr>
            <tr>
                <td class="col-no">7.</td>
                <td class="col-label">Keperluan / Keterangan</td>
                <td class="col-sep">:</td>
                <td><strong>{{ $surat->reason }}</strong></td>
            </tr>
        </table>

        <!-- PENUTUP -->
        <p class="penutup">
            {{ $kalimatPenutup }}
        </p>

        <!-- TANDA TANGAN -->
        <table style="width: 100%; border-collapse: collapse; margin-top: 35px; font-size: 13.5px; page-break-inside: avoid;">
            <tr>
                <td style="width: 50%; text-align: left; vertical-align: top;">
                    <div style="display: inline-block; text-align: center; min-width: 200px;">
                        <p style="margin: 0 0 6px 0;">Bekasi, {{ \Carbon\Carbon::parse($surat->request_date ?? now())->translatedFormat('d F Y') }}</p>
                        <p style="margin: 0 0 6px 0; font-weight: bold;">Pemohon,</p>
                        <div style="height: 65px;"></div>
                        <p style="margin: 0; font-weight: bold;">{{ strtoupper($surat->warga?->name ?? 'Pemohon') }}</p>
                    </div>
                </td>
                <td style="width: 50%; text-align: right; vertical-align: top;">
                    <div style="display: inline-block; text-align: center; min-width: 200px;">
                        <p style="margin: 0 0 6px 0;">&nbsp;</p>
                        <p style="margin: 0 0 6px 0; font-weight: bold;">Ketua RT. {{ $rtNum }}</p>
                        <div style="height: 65px;"></div>
                        <p style="margin: 0; font-weight: bold; {{ empty($namaKetuaRt) ? 'text-decoration: underline;' : '' }}">
                            {!! !empty($namaKetuaRt) ? e($namaKetuaRt) : '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' !!}
                        </p>
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center; vertical-align: top; padding-top: 25px;">
                    <div style="display: inline-block; text-align: center; min-width: 200px;">
                        <p style="margin: 0 0 4px 0;">Mengetahui,</p>
                        <p style="margin: 0 0 6px 0; font-weight: bold;">Ketua RW. {{ $rwNum }}</p>
                        <div style="height: 65px;"></div>
                        <p style="margin: 0; font-weight: bold; {{ empty($namaKetuaRw) ? 'text-decoration: underline;' : '' }}">
                            {!! !empty($namaKetuaRw) ? e($namaKetuaRw) : '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' !!}
                        </p>
                    </div>
                </td>
            </tr>
        </table>

    </div>

    <script>
        // Fungsi Unduh / Download Surat PDF Langsung ke HP / Komputer
        function downloadSuratPdf() {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    html: `
                        <div class="text-center font-sans space-y-2.5 py-2">
                            <div class="w-10 h-10 mx-auto rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg border border-emerald-100">
                                <i class="fas fa-spinner fa-spin"></i>
                            </div>
                            <h4 class="font-black text-slate-800 text-xs">Membuat Berkas PDF Surat...</h4>
                            <p class="text-[10.5px] text-slate-400">File PDF akan otomatis terunduh ke perangkat</p>
                        </div>
                    `,
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    customClass: {
                        popup: '!rounded-2xl !p-3.5 !max-w-[260px] shadow-2xl border border-slate-100',
                        htmlContainer: '!m-0 !p-0'
                    }
                });
            }

            const element = document.querySelector('.kertas-dokumen');
            if (!element) {
                window.print();
                return;
            }

            const rawName = @json($surat->warga?->name ?? 'Warga');
            const safeName = rawName.replace(/[^a-zA-Z0-9]/g, '_');
            const rawType = @json($surat->type ?? 'Surat_Pengantar');
            const safeType = rawType.replace(/[^a-zA-Z0-9]/g, '_');
            const filename = `${safeType}_${safeName}.pdf`;

            const opt = {
                margin: [6, 8, 6, 8],
                filename: filename,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true, letterRendering: true, logging: false },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
                pagebreak: { mode: ['avoid-all', 'css', 'legacy'] }
            };

            html2pdf().set(opt).from(element).save().then(function() {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'File PDF Surat berhasil diunduh!',
                        timer: 2000,
                        showConfirmButton: false,
                        customClass: { popup: '!rounded-2xl !p-4 !max-w-[280px]' }
                    });
                }
            }).catch(function(err) {
                console.error('Error generating PDF:', err);
                if (typeof Swal !== 'undefined') {
                    Swal.close();
                }
                window.print();
            });
        }

        window.addEventListener('DOMContentLoaded', function() {
            @if(request('auto_print'))
                setTimeout(function() {
                    window.print();
                }, 350);
            @endif
        });
    </script>
</body>

</html>
