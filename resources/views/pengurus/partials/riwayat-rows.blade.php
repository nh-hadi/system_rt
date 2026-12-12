<tbody class="divide-y divide-slate-100">
    @forelse($riwayatPenguruses as $arsip)
        <tr class="hover:bg-slate-50/70 transition-colors">
            <td class="px-4 py-3">
                <div class="font-bold text-slate-800 uppercase">{{ $arsip->warga?->name ?? 'Nama Pengurus' }}</div>
                <div class="text-[10px] font-mono text-slate-500">{{ $arsip->warga?->nik ?? '-' }}</div>
            </td>
            <td class="px-4 py-3 font-bold text-slate-700 uppercase">{{ $arsip->position }}</td>
            <td class="px-4 py-3 font-bold text-indigo-700">{{ $arsip->rt_label }}</td>
            <td class="px-4 py-3 font-mono text-slate-600">{{ $arsip->period_start }} - {{ $arsip->exit_date?->format('Y') ?? $arsip->period_end }}</td>
            <td class="px-4 py-3 font-mono text-slate-600">{{ $arsip->sk_number ?? '-' }}</td>
            <td class="px-4 py-3">
                <div class="font-mono text-slate-600">{{ $arsip->exit_date?->format('d/m/Y') ?? '-' }}</div>
                <div class="text-[10px] text-slate-400 italic">{{ $arsip->exit_note ?? '-' }}</div>
            </td>
            <td class="px-4 py-3">
                <span class="px-2 py-1 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 text-[9px] font-black uppercase tracking-wider">
                    {{ strtoupper($arsip->status === 'Demisioner' ? 'DEMISIONER / OFF' : $arsip->status) }}
                </span>
            </td>
            <td class="px-4 py-3 text-right whitespace-nowrap">
                <form action="{{ route('pengurus.restore', $arsip->id) }}" method="POST" id="form-restore-pengurus-{{ $arsip->id }}" class="inline"
                      data-name="{{ $arsip->warga?->name ?? 'Pengurus' }}">
                    @csrf
                    <button type="button" onclick="confirmRestorePengurus({{ $arsip->id }})" title="Aktifkan kembali sebagai pengurus"
                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg text-[10px] font-bold mr-1">
                        <i class="fas fa-rotate-left"></i> Aktifkan
                    </button>
                </form>
                <a href="{{ route('pengurus.edit', $arsip->id) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg text-[10px] font-bold">
                    <i class="fas fa-pen"></i> Detail
                </a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" class="px-4 py-10 text-center">
                <i class="fas fa-inbox text-slate-300 text-2xl mb-2 block"></i>
                <p class="text-xs font-bold text-slate-600">Belum ada riwayat pengurus OFF / DEMISIONER</p>
                <p class="text-[10px] text-slate-400 mt-1">Ubah status pengurus menjadi OFF / Demisioner pada form edit untuk mengarsipkannya di sini.</p>
            </td>
        </tr>
    @endforelse
</tbody>
