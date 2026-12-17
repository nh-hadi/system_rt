<div id="tab-content-surat" class="hidden space-y-6">
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="p-4 sm:p-6 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fas fa-file-signature text-indigo-600 dark:text-indigo-400"></i>
                    Pengaturan Daftar & Template Surat
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">
                    Atur jenis surat yang tampil di layanan surat, kop surat, isi keterangan, data warga yang ditampilkan, dan penandatangan.
                </p>
            </div>
            <button type="button" onclick="openSuratTemplateModal()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-bold shadow-sm transition-all shrink-0">
                <i class="fas fa-plus"></i>
                <span>Tambah Jenis Surat</span>
            </button>
        </div>

        <div class="p-4 sm:p-6 space-y-4">
            @forelse($suratTemplates as $tpl)
                <div class="rounded-xl border {{ $tpl->is_active ? 'border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/40' : 'border-slate-200/60 dark:border-slate-800 bg-slate-100/50 dark:bg-slate-900/50 opacity-70' }} p-4 transition-all">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div class="space-y-1.5 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-lg text-xs font-mono font-bold bg-indigo-100 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300">
                                    {{ $tpl->code }}
                                </span>
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white">
                                    {{ $tpl->name }}
                                </h3>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $tpl->is_active ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-slate-200 text-slate-600 dark:bg-slate-700 dark:text-slate-300' }}">
                                    {{ $tpl->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <p class="text-xs font-semibold text-slate-600 dark:text-slate-400">
                                Judul Cetak: <span class="text-slate-800 dark:text-slate-200">{{ $tpl->title }}</span>
                            </p>
                            @if($tpl->body_text)
                                <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-2">
                                    {{ $tpl->body_text }}
                                </p>
                            @endif
                            <div class="flex flex-wrap gap-1.5 pt-1">
                                @foreach(($tpl->visible_fields ?? []) as $fieldKey)
                                    @if(isset($availableSuratFields[$fieldKey]))
                                        <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300">
                                            {{ $availableSuratFields[$fieldKey] }}
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button"
                                onclick='openSuratTemplateModal(@json($tpl))'
                                class="px-3 py-1.5 rounded-lg text-xs font-bold bg-amber-50 hover:bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:hover:bg-amber-900/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800 transition-all">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </button>

                            <form action="{{ route('pengaturan.surat-template.toggle', $tpl->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $tpl->is_active ? 'bg-slate-100 hover:bg-slate-200 text-slate-700 dark:bg-slate-800 dark:text-slate-300' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' }} border border-slate-200 dark:border-slate-700 transition-all">
                                    {{ $tpl->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>

                            <form action="{{ route('pengaturan.surat-template.destroy', $tpl->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus template surat {{ $tpl->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-rose-50 hover:bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:hover:bg-rose-900/60 dark:text-rose-300 border border-rose-200 dark:border-rose-800 transition-all">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-10 text-slate-500 dark:text-slate-400 text-sm">
                    Belum ada template surat. Klik "Tambah Jenis Surat" untuk membuat.
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Modal Tambah / Edit Template Surat -->
<div id="modal-surat-template" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-2xl w-full max-w-3xl max-h-[90vh] overflow-y-auto">
        <div class="p-4 sm:p-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between sticky top-0 bg-white dark:bg-slate-900 z-10">
            <h3 id="modal-surat-title" class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white">
                Tambah Jenis Surat
            </h3>
            <button type="button" onclick="closeSuratTemplateModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>

        <form id="form-surat-template" method="POST" action="{{ route('pengaturan.surat-template.store') }}" class="p-4 sm:p-6 space-y-5">
            @csrf
            <input type="hidden" name="_method" id="surat-form-method" value="POST">

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nama Layanan Surat *</label>
                    <input type="text" name="name" id="tpl-name" required placeholder="Contoh: Surat Keterangan Tidak Mampu"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kode Nomor *</label>
                    <input type="text" name="code" id="tpl-code" required placeholder="SKTM"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm uppercase font-mono text-slate-900 dark:text-white">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Judul Resmi di Dokumen *</label>
                <input type="text" name="title" id="tpl-title" required placeholder="SURAT KETERANGAN TIDAK MAMPU"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm uppercase text-slate-900 dark:text-white">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kop Surat (Header)</label>
                <textarea name="kop_header" id="tpl-kop" rows="3" placeholder="RUKUN TETANGGA&#10;RT 02 RW 09 CLUSTER ORCHID E&#10;HARVEST CITY, DESA CIKARAGEMAN, KEC. SETU, BEKASI - 17320"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kalimat Pembuka</label>
                <textarea name="opening_text" id="tpl-opening" rows="2" placeholder="Yang bertanda tangan di bawah ini RT. 02, RW. 09 Desa Cikarageman Kecamatan Setu Kabupaten Bekasi, menerangkan bahwa :"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2">Data Warga yang Ditampilkan (Ceklis)</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700">
                    @foreach($availableSuratFields as $key => $label)
                        <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-300 cursor-pointer">
                            <input type="checkbox" name="visible_fields[]" value="{{ $key }}" class="tpl-field-checkbox rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Isi / Keterangan Surat</label>
                <textarea name="body_text" id="tpl-body" rows="3" placeholder="Adalah warga kami dengan status ekonomi tergolong TIDAK MAMPU..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kalimat Penutup</label>
                <textarea name="closing_text" id="tpl-closing" rows="2" placeholder="Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700">
                <div>
                    <label class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 mb-2 cursor-pointer">
                        <input type="checkbox" name="show_pemohon_ttd" id="tpl-show-pemohon" value="1" checked class="rounded border-slate-300 text-indigo-600">
                        <span>Tampilkan TTD Pemohon</span>
                    </label>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kota/Kabupaten</label>
                    <input type="text" name="city_name" id="tpl-city" value="Bekasi"
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-900 dark:text-white">
                </div>
                <div>
                    <label class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 mb-2 cursor-pointer">
                        <input type="checkbox" name="show_rt_ttd" id="tpl-show-rt" value="1" checked class="rounded border-slate-300 text-indigo-600">
                        <span>Tampilkan TTD Ketua RT</span>
                    </label>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Otomatis dari data Pengurus (Ketua RT)</p>
                </div>
                <div>
                    <label class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 mb-2 cursor-pointer">
                        <input type="checkbox" name="show_rw_ttd" id="tpl-show-rw" value="1" checked class="rounded border-slate-300 text-indigo-600">
                        <span>Tampilkan Mengetahui RW</span>
                    </label>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Otomatis dari data Pengurus (Ketua RW)</p>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeSuratTemplateModal()" class="px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs sm:text-sm font-bold text-slate-700 dark:text-slate-300">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-bold shadow-sm">
                    Simpan Template
                </button>
            </div>
        </form>
    </div>
</div>
