@extends('layouts.app')

@section('title', 'Edit Surat Resmi - ' . $surat->type)

@section('content')
@php
    $tpl = $surat->template;
    $custom = $surat->custom_data ?? [];
    $kopHeader = $custom['kop_header'] ?? $tpl?->kop_header ?? "RUKUN TETANGGA\nRT 02 RW 09 CLUSTER ORCHID E\nHARVEST CITY, DESA CIKARAGEMAN, KEC. SETU, BEKASI - 17320";
    $title = $custom['title'] ?? $tpl?->title ?? strtoupper($surat->type);
    $openingText = $custom['opening_text'] ?? $tpl?->opening_text ?? 'Yang bertanda tangan di bawah ini RT. 02, RW. 09 Desa Cikarageman Kecamatan Setu Kabupaten Bekasi, menerangkan bahwa :';
    $bodyText = $custom['body_text'] ?? $tpl?->body_text ?? '';
    $closingText = $custom['closing_text'] ?? $tpl?->closing_text ?? 'Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.';
    $visibleFields = $custom['visible_fields'] ?? $tpl?->visible_fields ?? ['nama_lengkap', 'jenis_kelamin', 'tempat_tgl_lahir', 'no_kk_ktp', 'pekerjaan', 'agama', 'kewarganegaraan', 'alamat'];
    $showPemohon = $custom['show_pemohon_ttd'] ?? $tpl?->show_pemohon_ttd ?? true;
    $showRt = $custom['show_rt_ttd'] ?? $tpl?->show_rt_ttd ?? true;
    $showRw = $custom['show_rw_ttd'] ?? $tpl?->show_rw_ttd ?? true;

    $rtRwRaw = $surat->warga?->rt_rw ?? $surat->warga?->kartuKeluarga?->rt_rw ?? '';
    preg_match('/RT\s*\.?\s*(\d+)/i', $rtRwRaw, $rtMatch);
    $rtNum = !empty($rtMatch[1]) ? (int) $rtMatch[1] : null;
    $pengurusAktif = \App\Models\Pengurus::with('warga')->where('status', \App\Models\Pengurus::STATUS_AKTIF)->get();
    $ketuaRtPengurus = $pengurusAktif->first(function ($p) use ($rtNum) {
        $pos = strtolower(trim($p->position ?? ''));
        $pRt = preg_replace('/\D/', '', (string) ($p->rt ?? ''));
        return str_contains($pos, 'ketua rt') && ($rtNum === null || $pRt === '' || (int) $pRt === $rtNum);
    }) ?? $pengurusAktif->first(fn ($p) => str_contains(strtolower($p->position ?? ''), 'ketua rt'));
    $ketuaRwPengurus = $pengurusAktif->first(fn ($p) => str_contains(strtolower($p->position ?? ''), 'ketua rw'));

    $rtName = $custom['rt_name'] ?? $ketuaRtPengurus?->warga?->name ?? $tpl?->rt_name ?? '';
    $rwName = $custom['rw_name'] ?? $ketuaRwPengurus?->warga?->name ?? $tpl?->rw_name ?? '';
    $cityName = $custom['city_name'] ?? $tpl?->city_name ?? 'Bekasi';
    $letterDate = $custom['letter_date'] ?? ($surat->request_date ? $surat->request_date->format('Y-m-d') : date('Y-m-d'));
@endphp

<div class="max-w-4xl mx-auto px-4 py-6 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fas fa-file-pen text-indigo-600"></i>
                Edit Isi Surat Resmi
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">
                Pemohon: <strong class="text-slate-800 dark:text-slate-200">{{ $surat->warga?->name ?? '-' }}</strong> ({{ $surat->type }})
            </p>
        </div>
        <a href="{{ route('surat.index') }}" class="px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs sm:text-sm font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800">
            Kembali
        </a>
    </div>

    <form action="{{ route('surat.update', $surat->id) }}" method="POST" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm p-5 sm:p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nomor Surat Resmi</label>
                <input type="text" name="letter_number" value="{{ old('letter_number', $surat->letter_number) }}" placeholder="Otomatis saat disetujui jika kosong"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm font-mono text-slate-900 dark:text-white">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Tanggal Surat</label>
                <input type="date" name="letter_date" value="{{ old('letter_date', $letterDate) }}"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Judul Surat *</label>
            <input type="text" name="title" value="{{ old('title', $title) }}" required
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm uppercase font-bold text-slate-900 dark:text-white">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kop Surat (Header)</label>
            <textarea name="kop_header" rows="3"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white">{{ old('kop_header', $kopHeader) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kalimat Pembuka</label>
            <textarea name="opening_text" rows="2"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white">{{ old('opening_text', $openingText) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2">Data Warga yang Ditampilkan (Otomatis dari Data Warga)</label>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700">
                @foreach($availableFields as $key => $label)
                    <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-300 cursor-pointer">
                        <input type="checkbox" name="visible_fields[]" value="{{ $key }}" {{ in_array($key, $visibleFields) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Keperluan / Alasan Pengajuan *</label>
            <textarea name="reason" rows="2" required
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white">{{ old('reason', $surat->reason) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Isi / Keterangan Surat</label>
            <textarea name="body_text" rows="3"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white">{{ old('body_text', $bodyText) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kalimat Penutup</label>
            <textarea name="closing_text" rows="2"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white">{{ old('closing_text', $closingText) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700">
            <div>
                <label class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 mb-2 cursor-pointer">
                    <input type="checkbox" name="show_pemohon_ttd" value="1" {{ $showPemohon ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600">
                    <span>Tampilkan TTD Pemohon</span>
                </label>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kota/Kabupaten</label>
                <input type="text" name="city_name" value="{{ old('city_name', $cityName) }}"
                    class="w-full px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-900 dark:text-white">
            </div>
            <div>
                <label class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 mb-2 cursor-pointer">
                    <input type="checkbox" name="show_rt_ttd" value="1" {{ $showRt ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600">
                    <span>Tampilkan TTD Ketua RT</span>
                </label>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nama Ketua RT</label>
                <input type="text" name="rt_name" value="{{ old('rt_name', $rtName) }}"
                    class="w-full px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-900 dark:text-white">
            </div>
            <div>
                <label class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 mb-2 cursor-pointer">
                    <input type="checkbox" name="show_rw_ttd" value="1" {{ $showRw ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600">
                    <span>Tampilkan Mengetahui RW</span>
                </label>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nama Ketua RW</label>
                <input type="text" name="rw_name" value="{{ old('rw_name', $rwName) }}"
                    class="w-full px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-900 dark:text-white">
            </div>
        </div>

        @if($surat->status !== 'Disetujui')
            <label class="flex items-center gap-2 text-xs sm:text-sm font-bold text-emerald-700 dark:text-emerald-400 cursor-pointer">
                <input type="checkbox" name="approve_now" value="1" checked class="rounded border-emerald-400 text-emerald-600">
                <span>Langsung Setujui & Terbitkan Nomor Surat Resmi</span>
            </label>
        @endif

        <div class="flex flex-wrap justify-end gap-3 pt-2">
            <button type="submit" name="action" value="save" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs sm:text-sm font-bold shadow-sm">
                Simpan Perubahan
            </button>
            <button type="submit" name="action" value="print" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-bold shadow-sm">
                <i class="fas fa-print mr-1"></i> Simpan & Cetak Surat
            </button>
        </div>
    </form>
</div>
@endsection
