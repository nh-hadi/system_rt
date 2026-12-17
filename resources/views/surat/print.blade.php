<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak {{ $surat->type }} - {{ $surat->warga?->name ?? 'Warga' }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 18mm 20mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            color: #111827;
            background: #f3f4f6;
            margin: 0;
            padding: 20px;
            font-size: 12pt;
            line-height: 1.5;
        }
        .no-print {
            max-width: 210mm;
            margin: 0 auto 14px auto;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        .btn {
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            font-family: system-ui, -apple-system, sans-serif;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-primary {
            background: #2a2185;
            border-color: #2a2185;
            color: #ffffff;
        }
        .sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 18mm 20mm;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        .kop {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            border-bottom: 3px double #000000;
            padding-bottom: 10px;
            margin-bottom: 18px;
            position: relative;
        }
        .kop-logo {
            width: 68px;
            height: 68px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .kop-lines {
            text-align: center;
            text-transform: uppercase;
            flex: 1;
            line-height: 1.3;
        }
        .kop-main {
            font-weight: 700;
            font-size: 14.5pt;
        }
        .kop-sub {
            font-weight: 400;
            font-size: 9.5pt;
            margin-top: 2px;
        }
        .title-block {
            text-align: center;
            margin-bottom: 18px;
        }
        .title-block h1 {
            margin: 0;
            font-size: 13pt;
            font-weight: 700;
            text-decoration: underline;
            text-transform: uppercase;
        }
        .title-block .nomor {
            margin-top: 4px;
            font-size: 11.5pt;
            font-weight: 700;
        }
        .paragraph {
            text-align: justify;
            margin: 0 0 12px 0;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0 16px 0;
        }
        .data-table td {
            padding: 3px 4px;
            vertical-align: top;
            font-size: 12pt;
        }
        .data-table td.no {
            width: 24px;
        }
        .data-table td.label {
            width: 165px;
        }
        .data-table td.sep {
            width: 14px;
            text-align: center;
        }
        .ttd-section {
            margin-top: 28px;
            width: 100%;
        }
        .ttd-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
        }
        .ttd-box {
            width: 38%;
            text-align: center;
        }
        .ttd-box-right {
            width: 28%;
            text-align: center;
        }
        .ttd-space {
            height: 64px;
        }
        .ttd-center {
            margin-top: 24px;
            text-align: center;
        }
        .ttd-name {
            font-weight: 400;
        }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .sheet {
                width: auto;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
@php
    $warga = $surat->warga;
    $kk = $warga?->kartuKeluarga;
    $tpl = $surat->template;
    $custom = $surat->custom_data ?? [];

    $rtRwRaw = $warga?->rt_rw ?? $kk?->rt_rw ?? 'RT 02 / RW 09';
    preg_match('/RT\s*\.?\s*(\d+)/i', $rtRwRaw, $rtMatch);
    preg_match('/RW\s*\.?\s*(\d+)/i', $rtRwRaw, $rwMatch);
    $rtNum = !empty($rtMatch[1]) ? sprintf('%02d', (int) $rtMatch[1]) : '02';
    $rwNum = !empty($rwMatch[1]) ? sprintf('%02d', (int) $rwMatch[1]) : '09';

    $replaceRtRw = function (?string $text) use ($rtNum, $rwNum): string {
        if (empty($text)) {
            return '';
        }
        $text = str_replace(['{RT}', '{rt}'], $rtNum, $text);
        $text = str_replace(['{RW}', '{rw}'], $rwNum, $text);
        $text = preg_replace('/\bRT\s*\.?\s*\d+/i', 'RT ' . $rtNum, $text);
        $text = preg_replace('/\bRW\s*\.?\s*\d+/i', 'RW ' . $rwNum, $text);
        return $text;
    };

    $kopHeader = $replaceRtRw($custom['kop_header'] ?? $tpl?->kop_header ?? "RUKUN TETANGGA\nRT {$rtNum} RW {$rwNum} CLUSTER ORCHID E\nHARVEST CITY, DESA CIKARAGEMAN, KEC. SETU, BEKASI - 17320");
    $title = $custom['title'] ?? $tpl?->title ?? strtoupper($surat->type);
    $openingText = $replaceRtRw($custom['opening_text'] ?? $tpl?->opening_text ?? "Yang bertanda tangan di bawah ini RT. {$rtNum}, RW. {$rwNum} Desa Cikarageman Kecamatan Setu Kabupaten Bekasi, menerangkan bahwa :");
    $bodyText = $replaceRtRw($custom['body_text'] ?? $tpl?->body_text ?? '');
    $closingText = $custom['closing_text'] ?? $tpl?->closing_text ?? 'Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.';
    $visibleFields = $custom['visible_fields'] ?? $tpl?->visible_fields ?? [
        'nama_lengkap', 'jenis_kelamin', 'tempat_tgl_lahir', 'no_kk_ktp',
        'pekerjaan', 'agama', 'kewarganegaraan', 'alamat'
    ];

    $showPemohon = $custom['show_pemohon_ttd'] ?? $tpl?->show_pemohon_ttd ?? true;
    $showRt = $custom['show_rt_ttd'] ?? $tpl?->show_rt_ttd ?? true;
    $showRw = $custom['show_rw_ttd'] ?? $tpl?->show_rw_ttd ?? true;

    $pengurusAktif = \App\Models\Pengurus::with('warga')
        ->where('status', \App\Models\Pengurus::STATUS_AKTIF)
        ->get();

    $ketuaRtPengurus = $pengurusAktif->first(function ($p) use ($rtNum) {
        $pos = strtolower(trim($p->position ?? ''));
        $pRt = preg_replace('/\D/', '', (string) ($p->rt ?? ''));
        return str_contains($pos, 'ketua rt') && ($pRt === '' || (int) $pRt === (int) $rtNum);
    }) ?? $pengurusAktif->first(fn ($p) => str_contains(strtolower($p->position ?? ''), 'ketua rt'));

    $ketuaRwPengurus = $pengurusAktif->first(fn ($p) => str_contains(strtolower($p->position ?? ''), 'ketua rw'));

    $rtName = $custom['rt_name'] ?? $ketuaRtPengurus?->warga?->name ?? $tpl?->rt_name ?? '....................';
    $rwName = $custom['rw_name'] ?? $ketuaRwPengurus?->warga?->name ?? $tpl?->rw_name ?? '....................';
    $cityName = $custom['city_name'] ?? $tpl?->city_name ?? 'Bekasi';

    $rawDate = $custom['letter_date'] ?? ($surat->request_date ? $surat->request_date->format('Y-m-d') : date('Y-m-d'));
    \Carbon\Carbon::setLocale('id');
    $formattedLetterDate = \Carbon\Carbon::parse($rawDate)->translatedFormat('j F Y');

    $birthPlace = $warga?->birthplace ?? $warga?->tempat_lahir ?? '-';
    $birthDate = $warga?->birth_date ? \Carbon\Carbon::parse($warga->birth_date)->translatedFormat('j F Y') : '-';
    $ttl = ($birthPlace !== '-' || $birthDate !== '-') ? trim($birthPlace . ', ' . $birthDate, ', ') : '-';

    $noKk = $kk?->no_kk ?? $warga?->no_kk ?? '-';
    $noNik = $warga?->nik ?? '-';
    $kkKtp = ($noKk !== '-' || $noNik !== '-') ? "{$noKk} / {$noNik}" : '-';

    $blokVal = $warga?->blok ?: '....';
    $noRumahVal = $warga?->nomor_rumah ?: '....';
    $alamat = "Harvest City Cluster Orchid E Blok {$blokVal} No. {$noRumahVal} RT. {$rtNum} RW. {$rwNum}\nDesa Cikarageman, Kecamatan Setu, Kabupaten Bekasi";

    $fieldMap = [
        'nama_lengkap' => ['label' => 'Nama Lengkap', 'value' => $warga?->name ?? '-'],
        'jenis_kelamin' => ['label' => 'Jenis Kelamin', 'value' => $warga?->gender ?? $warga?->jenis_kelamin ?? '-'],
        'tempat_tgl_lahir' => ['label' => 'Tempat/Tgl Lahir', 'value' => $ttl],
        'no_kk_ktp' => ['label' => 'No. KK/ KTP', 'value' => $kkKtp],
        'pekerjaan' => ['label' => 'Pekerjaan', 'value' => $warga?->occupation ?? $warga?->pekerjaan ?? '-'],
        'agama' => ['label' => 'Agama', 'value' => $warga?->religion ?? $warga?->agama ?? 'Islam'],
        'kewarganegaraan' => ['label' => 'Kewarganegaraan', 'value' => $warga?->nationality ?? 'Indonesia'],
        'alamat' => ['label' => 'Alamat', 'value' => $alamat],
        'keperluan' => ['label' => 'Keperluan', 'value' => $surat->reason ?? '-'],
    ];
@endphp

<div class="no-print">
    <a href="{{ route('surat.index') }}" class="btn">Kembali</a>
    <button type="button" onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
</div>

<div class="sheet">
    @if(!empty($kopHeader))
        @php
            $kopLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $kopHeader))));
            $lastKopLine = count($kopLines) > 2 ? array_pop($kopLines) : null;
        @endphp
        <div class="kop">
            <img src="{{ asset('img/Logo_Kabupaten_Bekasi.jpg') }}" alt="Logo Kabupaten Bekasi" class="kop-logo">
            <div class="kop-lines">
                @foreach($kopLines as $line)
                    <div class="kop-main">{{ $line }}</div>
                @endforeach
                @if($lastKopLine)
                    <div class="kop-sub">{{ $lastKopLine }}</div>
                @endif
            </div>
            <img src="{{ asset('img/harvest_city.jpg') }}" alt="Logo Harvest City" class="kop-logo">
        </div>
    @endif

    <div class="title-block">
        <h1>{{ $title }}</h1>
        @php
            $displayNumber = $surat->letter_number ?? '....../....../....../......';
            $romanMap = [1=>'I',2=>'II',3=>'III',4=>'IV',5=>'V',6=>'VI',7=>'VII',8=>'VIII',9=>'IX',10=>'X',11=>'XI',12=>'XII'];
            $displayNumber = preg_replace_callback('/\/(0?[1-9]|1[0-2])\/(\d{4})$/', function ($m) use ($romanMap) {
                return '/' . ($romanMap[(int)$m[1]] ?? $m[1]) . '/' . $m[2];
            }, $displayNumber);
        @endphp
        <div class="nomor">NO : {{ $displayNumber }}</div>
    </div>

    @if(!empty($openingText))
        <p class="paragraph">{{ $openingText }}</p>
    @endif

    <table class="data-table">
        @php $rowNum = 1; @endphp
        @foreach($visibleFields as $key)
            @if(isset($fieldMap[$key]))
                <tr>
                    <td class="no">{{ $rowNum++ }}.</td>
                    <td class="label">{{ $fieldMap[$key]['label'] }}</td>
                    <td class="sep">:</td>
                    <td>{{ $fieldMap[$key]['value'] }}</td>
                </tr>
            @endif
        @endforeach
    </table>

    @if(!empty($bodyText))
        <p class="paragraph">{{ $bodyText }}</p>
    @endif

    @if(!empty($closingText))
        <p class="paragraph">{{ $closingText }}</p>
    @endif

    <div class="ttd-section">
        <div class="ttd-row">
            <div class="ttd-box">
                <div style="margin-bottom: 4px;">{{ $cityName }}, {{ $formattedLetterDate }}</div>
                @if($showPemohon)
                    <div>Pemohon,</div>
                    <div class="ttd-space"></div>
                    <div class="ttd-name">{{ $warga?->name ?? '....................' }}</div>
                @endif
            </div>

            <div class="ttd-box-right">
                <div style="margin-bottom: 4px; visibility: hidden;">&nbsp;</div>
                @if($showRt)
                    <div>RT. {{ $rtNum }}</div>
                    <div class="ttd-space"></div>
                    <div class="ttd-name">{{ $rtName ?: '....................' }}</div>
                @endif
            </div>
        </div>

        @if($showRw)
            <div class="ttd-center">
                <div>Mengetahui RW. {{ $rwNum }}</div>
                <div class="ttd-space"></div>
                <div class="ttd-name">{{ $rwName ?: '....................' }}</div>
            </div>
        @endif
    </div>
</div>
</body>
</html>
