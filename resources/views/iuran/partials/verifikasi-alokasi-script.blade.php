<script>
    /**
     * Modal Verifikasi & Pemetaan Alokasi Pembayaran Iuran Per Bulan (Mendukung Multi-Bulan & Cicilan)
     */
    window.openVerifikasiAlokasiModal = function (paymentId, postVerifyBaseUrl, postRejectBaseUrl) {
        if (!paymentId) return;
        const verifyBase = postVerifyBaseUrl || "{{ url('/iuran/verify-payment') }}";
        const rejectBase = postRejectBaseUrl || "{{ url('/iuran/reject-payment') }}";

        Swal.fire({
            title: 'Memuat Data Tagihan Warga...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        const loadAndRender = (year) => {
            const url = "{{ url('/iuran/payment-allocation-data') }}/" + paymentId + (year ? ("?year=" + year) : "");
            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(res => res.json())
                .then(data => {
                    if (!data || data.status !== 'success') {
                        Swal.fire('Gagal', 'Data pembayaran tidak ditemukan.', 'error');
                        return;
                    }
                    renderAllocationSwal(data, verifyBase, rejectBase, loadAndRender);
                })
                .catch(() => {
                    Swal.fire('Error', 'Gagal mengambil rincian tagihan dari server.', 'error');
                });
        };

        loadAndRender(null);
    };

    function renderAllocationSwal(data, verifyBase, rejectBase, reloadFn) {
        const p = data.payment;
        const tarif = Number(p.tarif || 0);
        const curYear = Number(data.year || new Date().getFullYear());
        const baseYear = new Date().getFullYear();

        const yearOptions = [baseYear - 1, baseYear, baseYear + 1].map(y =>
            `<option value="${y}" ${y === curYear ? 'selected' : ''}>Tahun ${y}</option>`
        ).join('');

        const proofHtml = p.proof_url
            ? `<a href="${p.proof_url}" target="_blank" class="shrink-0 group relative block w-16 h-16 rounded-lg overflow-hidden border border-slate-300 bg-slate-900" title="Klik untuk perbesar bukti transfer">
                    <img src="${p.proof_url}" alt="Bukti" class="w-full h-full object-cover group-hover:opacity-80 transition-opacity">
                    <span class="absolute bottom-0 inset-x-0 bg-black/65 text-white text-[8px] font-bold text-center py-0.5">Perbesar</span>
               </a>`
            : `<div class="w-16 h-16 rounded-lg border border-dashed border-slate-300 bg-slate-100 flex items-center justify-center text-[9px] text-slate-400 font-bold text-center px-1 shrink-0">Tanpa Foto</div>`;

        const monthsRowsHtml = (data.months || []).filter(m => m.status !== 'Belum Wajib').map(m => {
            const isLunas = m.status === 'Lunas';
            const isCicilan = m.status === 'Cicilan';
            const paid = Number(m.paid || 0);
            const remaining = Number(m.remaining || 0);
            const badgeHtml = isLunas
                ? `<span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[8.5px] font-black uppercase">Lunas</span>`
                : isCicilan
                    ? `<span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[8.5px] font-black">Cicilan • Sisa Rp ${remaining.toLocaleString('id-ID')}</span>`
                    : `<span class="px-1.5 py-0.5 rounded bg-rose-100 text-rose-700 text-[8.5px] font-bold">Tunggak Rp ${tarif.toLocaleString('id-ID')}</span>`;

            return `
                <div class="alloc-row flex flex-wrap sm:flex-nowrap items-center justify-between gap-2 p-2 rounded-lg border ${isLunas ? 'bg-emerald-50/50 border-emerald-200/80 opacity-75' : 'bg-white border-slate-200'}">
                    <label class="flex items-center gap-2 min-w-0 flex-1 ${isLunas ? 'cursor-not-allowed' : 'cursor-pointer'}">
                        <input type="checkbox"
                            class="alloc-month-cb w-4 h-4 text-emerald-600 rounded focus:ring-0 shrink-0"
                            data-period="${m.period}"
                            data-month="${m.month}"
                            data-paid="${paid}"
                            data-remaining="${remaining}"
                            data-tarif="${tarif}"
                            ${isLunas ? 'disabled' : ''}>
                        <div class="min-w-0">
                            <span class="text-xs font-extrabold text-slate-800 block leading-tight">${m.month_name} ${m.year || curYear}</span>
                            <div class="mt-0.5 flex flex-wrap items-center gap-1">${badgeHtml}</div>
                        </div>
                    </label>
                    <div class="flex items-center gap-1.5 shrink-0 w-full sm:w-auto justify-end">
                        ${isLunas ? `
                            <span class="text-[10.5px] font-mono font-bold text-emerald-700">Rp ${paid.toLocaleString('id-ID')}</span>
                        ` : `
                            <div class="flex flex-col items-end gap-0.5">
                                <div class="flex items-center gap-1">
                                    <span class="text-[10px] font-bold text-slate-400">Rp</span>
                                    <input type="number" min="0" step="1000" value="0" disabled
                                        class="alloc-month-amt w-28 px-2 py-1 text-right font-mono text-xs font-black border border-slate-300 rounded-md bg-slate-100 text-slate-700 outline-none focus:border-emerald-600 focus:bg-white disabled:opacity-50"
                                        data-period="${m.period}">
                                </div>
                                <span class="alloc-status-hint text-[9px] font-bold text-slate-400"></span>
                            </div>
                        `}
                    </div>
                </div>
            `;
        }).join('');

        Swal.fire({
            title: 'Konfirmasi & Pemetaan Pembayaran',
            width: 'min(96vw, 880px)',
            html: `
                <div class="text-left font-sans space-y-2 sm:space-y-3 w-full overflow-x-hidden text-xs">
                    <!-- Ringkasan Setoran Warga -->
                    <div class="p-2.5 sm:p-3 bg-blue-50/80 border border-blue-200 rounded-xl flex items-start justify-between gap-2">
                        <div class="min-w-0 space-y-1 flex-1">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="px-1.5 py-0.5 bg-blue-600 text-white rounded text-[9px] font-black uppercase">${p.iuran_title}</span>
                                <span class="text-[10px] font-bold text-slate-500">Tarif: Rp ${tarif.toLocaleString('id-ID')}/bln</span>
                            </div>
                            <p class="text-sm font-black text-slate-900 uppercase truncate">${p.payer_name} <span class="text-xs font-bold text-slate-500">(${p.house_number})</span></p>
                            <p class="text-[11px] text-slate-600">
                                Metode: <strong>${p.payment_method}</strong> &bull; Tgl: <strong>${p.payment_date}</strong>
                                ${p.period_month ? `<br>Info Warga: <strong class="text-blue-700">${p.period_month}</strong>` : ''}
                                ${p.note ? `<br>Catatan: <em class="text-slate-700">"${p.note}"</em>` : ''}
                            </p>
                        </div>
                        ${proofHtml}
                    </div>

                    <!-- Nominal Dana Masuk & Pilih Tahun -->
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="text-[9.5px] sm:text-[10px] font-bold text-slate-500 uppercase block mb-1">Total Dana (Rp)</label>
                            <input type="number" id="alloc-total-received" value="${Math.round(p.amount_paid)}" min="1000" step="1000"
                                class="w-full px-2.5 sm:px-3 py-1.5 sm:py-2 bg-emerald-50 border border-emerald-300 rounded-lg text-xs sm:text-sm font-black font-mono text-emerald-800 outline-none focus:bg-white focus:border-emerald-600">
                        </div>
                        <div>
                            <label class="text-[9.5px] sm:text-[10px] font-bold text-slate-500 uppercase block mb-1">Tahun Tagihan</label>
                            <select id="alloc-year-select" class="w-full px-2.5 sm:px-3 py-1.5 sm:py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs font-bold text-slate-800 outline-none focus:border-blue-600">
                                ${yearOptions}
                            </select>
                        </div>
                    </div>

                    <!-- Kontrol Bantu Alokasi -->
                    <div class="flex flex-wrap items-center justify-between gap-1.5">
                        <span class="text-[10.5px] font-extrabold text-slate-700 uppercase">Petakan Ke Bulan Berikut:</span>
                        <div class="flex items-center gap-1.5">
                            <button type="button" id="btn-auto-alloc-fifo" class="px-2.5 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-[10px] font-bold cursor-pointer shadow-2xs">
                                <i class="fas fa-wand-magic-sparkles"></i> Auto-Alokasi Terlama
                            </button>
                            <button type="button" id="btn-reset-alloc" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-md text-[10px] font-bold border border-slate-200 cursor-pointer">
                                Reset
                            </button>
                        </div>
                    </div>

                    <!-- Daftar Bulan -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-1.5 sm:gap-2 max-h-52 md:max-h-[380px] overflow-y-auto p-1.5 sm:p-2 bg-slate-50 rounded-xl border border-slate-200">
                        ${monthsRowsHtml}
                    </div>

                    <!-- Indikator Validasi Sisa Alokasi -->
                    <div id="alloc-balance-bar" class="p-2 sm:p-2.5 rounded-xl border flex flex-wrap items-center justify-between gap-1.5 text-[10px] sm:text-[11px] font-bold">
                        <span>Total Dana: <strong id="lbl-alloc-target" class="font-mono">Rp 0</strong></span>
                        <span>Dialokasikan: <strong id="lbl-alloc-sum" class="font-mono">Rp 0</strong></span>
                        <span>Sisa: <strong id="lbl-alloc-diff" class="font-mono">Rp 0</strong></span>
                    </div>

                    <!-- Catatan Pengurus -->
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Catatan Pengurus (Opsional)</label>
                        <input type="text" id="alloc-note" placeholder="Contoh: Dialokasikan 1 bulan lunas + cicilan Rp 50rb bulan berikutnya."
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 outline-none focus:bg-white focus:border-emerald-600">
                    </div>
                </div>
            `,
            showCancelButton: true,
            showDenyButton: true,
            confirmButtonColor: '#10b981',
            denyButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fas fa-check-circle"></i> Setujui & Simpan Alokasi',
            denyButtonText: '<i class="fas fa-times-circle"></i> Tolak',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl shadow-2xl !p-3.5 sm:!p-5 box-border overflow-x-hidden',
                title: '!text-sm sm:!text-base !px-1',
                htmlContainer: '!mx-0 !px-0 !overflow-x-hidden'
            },
            didOpen: () => {
                const targetInput = document.getElementById('alloc-total-received');
                const yearSelect = document.getElementById('alloc-year-select');
                const cbs = Array.from(document.querySelectorAll('.alloc-month-cb:not(:disabled)'));
                const amts = Array.from(document.querySelectorAll('.alloc-month-amt'));

                const refreshUI = () => {
                    const target = Number(targetInput.value || 0);
                    let sum = 0;

                    cbs.forEach(cb => {
                        const row = cb.closest('.alloc-row');
                        const amtInput = row.querySelector('.alloc-month-amt');
                        const hint = row.querySelector('.alloc-status-hint');
                        const paidBefore = Number(cb.dataset.paid || 0);
                        const tarifBulan = Number(cb.dataset.tarif || 0);

                        if (cb.checked) {
                            amtInput.disabled = false;
                            amtInput.classList.remove('bg-slate-100');
                            amtInput.classList.add('bg-white');
                            const val = Math.max(0, Number(amtInput.value || 0));
                            sum += val;

                            if (val <= 0) {
                                hint.innerHTML = '<span class="text-rose-500">Isi nominal > 0</span>';
                            } else if (tarifBulan <= 0 || (paidBefore + val) >= tarifBulan) {
                                hint.innerHTML = '<span class="text-emerald-600">→ Jadi LUNAS</span>';
                            } else {
                                const sisaBln = tarifBulan - (paidBefore + val);
                                hint.innerHTML = `<span class="text-amber-600">→ Cicilan (Sisa Rp ${sisaBln.toLocaleString('id-ID')})</span>`;
                            }
                        } else {
                            amtInput.disabled = true;
                            amtInput.value = 0;
                            amtInput.classList.add('bg-slate-100');
                            amtInput.classList.remove('bg-white');
                            hint.innerHTML = '';
                        }
                    });

                    const diff = target - sum;
                    const noBalanceLeft = diff <= 0;
                    const firstUncheckedIdx = cbs.findIndex(cb => !cb.checked);
                    cbs.forEach((cb, idx) => {
                        const row = cb.closest('.alloc-row');
                        if (!cb.checked) {
                            const locked = noBalanceLeft || idx !== firstUncheckedIdx;
                            cb.disabled = locked;
                            if (row) row.classList.toggle('opacity-50', locked);
                        } else {
                            cb.disabled = false;
                            if (row) row.classList.remove('opacity-50');
                        }
                    });
                    document.getElementById('lbl-alloc-target').innerText = 'Rp ' + target.toLocaleString('id-ID');
                    document.getElementById('lbl-alloc-sum').innerText = 'Rp ' + sum.toLocaleString('id-ID');
                    document.getElementById('lbl-alloc-diff').innerText = 'Rp ' + diff.toLocaleString('id-ID');

                    const bar = document.getElementById('alloc-balance-bar');
                    bar.className = 'p-2.5 rounded-xl border flex flex-wrap items-center justify-between gap-2 text-[11px] font-bold ' +
                        (Math.abs(diff) <= 1 && sum > 0
                            ? 'bg-emerald-50 border-emerald-300 text-emerald-800'
                            : 'bg-amber-50 border-amber-300 text-amber-800');
                };

                const runAutoFifo = () => {
                    let remainingCash = Math.max(0, Number(targetInput.value || 0));
                    cbs.forEach(cb => {
                        const row = cb.closest('.alloc-row');
                        const amtInput = row.querySelector('.alloc-month-amt');
                        const need = Number(cb.dataset.remaining || tarif || remainingCash);
                        if (remainingCash > 0 && need > 0) {
                            const give = Math.min(remainingCash, need);
                            cb.checked = true;
                            amtInput.value = Math.round(give);
                            remainingCash -= give;
                        } else {
                            cb.checked = false;
                            amtInput.value = 0;
                        }
                    });
                    refreshUI();
                };

                cbs.forEach(cb => {
                    cb.addEventListener('change', () => {
                        const row = cb.closest('.alloc-row');
                        const amtInput = row.querySelector('.alloc-month-amt');
                        if (cb.checked && Number(amtInput.value || 0) <= 0) {
                            // Hitung sisa dana yang belum dialokasikan untuk pengisian otomatis saat mencentang bulan
                            const target = Number(targetInput.value || 0);
                            const currentAllocated = cbs.reduce((acc, item) => {
                                if (item === cb || !item.checked) return acc;
                                return acc + Number(item.closest('.alloc-row').querySelector('.alloc-month-amt').value || 0);
                            }, 0);
                            const cashLeft = Math.max(0, target - currentAllocated);
                            const need = Number(cb.dataset.remaining || tarif || cashLeft);
                            amtInput.value = cashLeft > 0 ? Math.round(Math.min(cashLeft, need)) : Math.round(need);
                        }
                        refreshUI();
                    });
                });

                amts.forEach(inp => inp.addEventListener('input', refreshUI));
                targetInput.addEventListener('input', refreshUI);

                document.getElementById('btn-auto-alloc-fifo').addEventListener('click', runAutoFifo);
                document.getElementById('btn-reset-alloc').addEventListener('click', () => {
                    cbs.forEach(cb => {
                        cb.checked = false;
                        cb.closest('.alloc-row').querySelector('.alloc-month-amt').value = 0;
                    });
                    refreshUI();
                });

                yearSelect.addEventListener('change', () => {
                    reloadFn(yearSelect.value);
                });

                // Otomatis jalankan FIFO sebagai usulan awal agar pengurus tinggal konfirmasi atau ubah
                runAutoFifo();
            },
            preConfirm: () => {
                const target = Number(document.getElementById('alloc-total-received').value || 0);
                const cbs = Array.from(document.querySelectorAll('.alloc-month-cb:checked'));
                const allocations = [];
                let sum = 0;

                cbs.forEach(cb => {
                    const amt = Number(cb.closest('.alloc-row').querySelector('.alloc-month-amt').value || 0);
                    if (amt > 0) {
                        allocations.push({ period: cb.dataset.period, amount: amt });
                        sum += amt;
                    }
                });

                if (allocations.length === 0 || sum <= 0) {
                    Swal.showValidationMessage('Pilih minimal 1 bulan dan masukkan nominal alokasinya.');
                    return false;
                }
                if (Math.abs(target - sum) > 1) {
                    Swal.showValidationMessage(`Total alokasi (Rp ${sum.toLocaleString('id-ID')}) harus sama dengan Total Dana Diterima (Rp ${target.toLocaleString('id-ID')}).`);
                    return false;
                }

                return {
                    total_received: target,
                    allocations: allocations,
                    catatan: document.getElementById('alloc-note').value || ''
                };
            }
        }).then(result => {
            if (result.isConfirmed && result.value) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `${verifyBase}/${p.id}`;
                form.innerHTML = `
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="total_received" value="${result.value.total_received}">
                    <input type="hidden" name="allocations_json" value='${JSON.stringify(result.value.allocations).replace(/'/g, "&#39;")}'>
                    <input type="hidden" name="catatan" value="${(result.value.catatan || '').replace(/"/g, '&quot;')}">
                `;
                document.body.appendChild(form);
                form.submit();
            } else if (result.isDenied) {
                Swal.fire({
                    title: 'Tolak Bukti Pembayaran?',
                    input: 'textarea',
                    inputLabel: 'Alasan Penolakan (Dikirim ke Warga)',
                    inputPlaceholder: 'Contoh: Nominal tidak sesuai / bukti transfer buram / belum masuk mutasi...',
                    inputValue: 'Bukti transfer belum valid atau nominal tidak sesuai.',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    confirmButtonText: 'Ya, Tolak Pembayaran',
                    cancelButtonText: 'Batal'
                }).then(rej => {
                    if (rej.isConfirmed) {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `${rejectBase}/${p.id}`;
                        form.innerHTML = `
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="alasan" value="${(rej.value || '').replace(/"/g, '&quot;')}">
                        `;
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            }
        });
    }
</script>
