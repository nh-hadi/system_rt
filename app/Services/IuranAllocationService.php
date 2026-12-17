<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\Iuran;
use App\Models\KartuKeluarga;
use App\Models\Message;
use App\Models\PembayaranIuran;
use App\Models\RiwayatKas;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class IuranAllocationService
{
    public const MONTH_NAMES_ID = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public const MONTH_PAIRS = [
        1 => ['Januari', 'January'],
        2 => ['Februari', 'February'],
        3 => ['Maret', 'March'],
        4 => ['April', 'April'],
        5 => ['Mei', 'May'],
        6 => ['Juni', 'June'],
        7 => ['Juli', 'July'],
        8 => ['Agustus', 'August'],
        9 => ['September', 'September'],
        10 => ['Oktober', 'October'],
        11 => ['November', 'November'],
        12 => ['Desember', 'December'],
    ];

    /**
     * Parse teks periode (mis. "December 2026" atau "Desember 2026") menjadi bulan, tahun, dan label kanonik.
     *
     * @return array{month: int|null, year: int|null, canonical: string}
     */
    public static function parsePeriod(string $period, ?string $fallbackDate = null): array
    {
        $raw = trim($period);
        $lower = strtolower($raw);
        $foundMonth = null;
        $foundYear = null;

        if (preg_match('/(20\d{2})/', $raw, $yMatch)) {
            $foundYear = (int) $yMatch[1];
        }

        foreach (self::MONTH_PAIRS as $mNum => [$idName, $enName]) {
            $idLow = strtolower($idName);
            $enLow = strtolower($enName);
            $idShort = substr($idLow, 0, 3);
            $enShort = substr($enLow, 0, 3);

            if (
                str_contains($lower, $idLow) ||
                str_contains($lower, $enLow) ||
                preg_match('/\b' . preg_quote($idShort, '/') . '\b/', $lower) ||
                preg_match('/\b' . preg_quote($enShort, '/') . '\b/', $lower)
            ) {
                $foundMonth = $mNum;
                break;
            }
        }

        if ((!$foundMonth || !$foundYear) && $fallbackDate) {
            try {
                $d = Carbon::parse($fallbackDate);
                $foundMonth = $foundMonth ?: (int) $d->format('n');
                $foundYear = $foundYear ?: (int) $d->format('Y');
            } catch (\Throwable $e) {
                // Abaikan tanggal tidak valid
            }
        }

        $canonical = ($foundMonth && $foundYear)
            ? (self::MONTH_NAMES_ID[$foundMonth] . ' ' . $foundYear)
            : $raw;

        return [
            'month' => $foundMonth,
            'year' => $foundYear,
            'canonical' => $canonical,
        ];
    }

    /**
     * Terapkan filter bulan & tahun pada query PembayaranIuran.
     */
    public static function applyPeriodFilter($query, ?string $selectedMonth, int $selectedYear): void
    {
        if ($selectedMonth !== null && $selectedMonth !== 'all') {
            $m = max(1, min(12, (int) $selectedMonth));
            [$idMonth, $enMonth] = self::MONTH_PAIRS[$m];
            $query->where(function ($q) use ($idMonth, $enMonth, $selectedYear, $m) {
                $q->where(function ($pm) use ($idMonth, $enMonth, $selectedYear) {
                    $pm->where('period_month', 'like', "%{$idMonth}%{$selectedYear}%")
                        ->orWhere('period_month', 'like', "%{$enMonth}%{$selectedYear}%");
                })->orWhere(function ($dt) use ($m, $selectedYear) {
                    $dt->where(function ($empty) {
                        $empty->whereNull('period_month')->orWhere('period_month', '');
                    })->whereRaw('MONTH(COALESCE(payment_date, created_at)) = ? AND YEAR(COALESCE(payment_date, created_at)) = ?', [$m, $selectedYear]);
                });
            });
        } else {
            $query->where(function ($q) use ($selectedYear) {
                $q->where('period_month', 'like', "%{$selectedYear}%")
                    ->orWhere(function ($dt) use ($selectedYear) {
                        $dt->where(function ($empty) {
                            $empty->whereNull('period_month')->orWhere('period_month', '');
                        })->whereRaw('YEAR(COALESCE(payment_date, created_at)) = ?', [$selectedYear]);
                    });
            });
        }
    }

    /**
     * Hitung ringkasan status 12 bulan per KK pada tahun tertentu (mendukung Lunas & Cicilan).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getMonthlySummaryForKk(
        int $iuranId,
        int $kkId,
        float $tarif,
        int $year,
        ?KartuKeluarga $kk = null
    ): array {
        $billingStart = $kk?->billingStart();

        $payments = PembayaranIuran::where('iuran_id', $iuranId)
            ->where('kartu_keluarga_id', $kkId)
            ->whereIn('status', ['Lunas', 'Cicilan'])
            ->orderBy('payment_date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $buckets = [];
        for ($m = 1; $m <= 12; $m++) {
            $isBillable = !$billingStart || $kk->isBilledFrom($year, $m);
            $buckets[$m] = [
                'month' => $m,
                'month_name' => self::MONTH_NAMES_ID[$m],
                'period' => self::MONTH_NAMES_ID[$m] . ' ' . $year,
                'tarif' => $tarif,
                'paid' => 0.0,
                'remaining' => $isBillable ? $tarif : 0.0,
                'status' => $isBillable ? 'Tunggak' : 'Belum Wajib',
                'billable' => $isBillable,
                'has_lunas_flag' => false,
                'latest_payment_id' => null,
                'latest_payment_date' => null,
                'latest_payment_method' => null,
            ];
        }

        foreach ($payments as $p) {
            $parsed = self::parsePeriod((string) $p->period_month, $p->payment_date ? $p->payment_date->format('Y-m-d') : null);
            if ($parsed['year'] !== $year || !$parsed['month']) {
                continue;
            }
            $m = $parsed['month'];
            $buckets[$m]['paid'] += (float) $p->amount_paid;
            $buckets[$m]['latest_payment_id'] = $p->id;
            $buckets[$m]['latest_payment_date'] = $p->payment_date ? $p->payment_date->format('Y-m-d') : null;
            $buckets[$m]['latest_payment_method'] = $p->payment_method;
            if ($p->status === 'Lunas') {
                $buckets[$m]['has_lunas_flag'] = true;
            }
        }

        for ($m = 1; $m <= 12; $m++) {
            $paid = $buckets[$m]['paid'];
            if ($tarif <= 0 && $paid > 0) {
                $buckets[$m]['status'] = 'Lunas';
                $buckets[$m]['remaining'] = 0.0;
            } elseif ($paid >= $tarif && $tarif > 0) {
                $buckets[$m]['status'] = 'Lunas';
                $buckets[$m]['remaining'] = 0.0;
            } elseif ($paid > 0) {
                $buckets[$m]['status'] = 'Cicilan';
                $buckets[$m]['remaining'] = max(0.0, $tarif - $paid);
            }
        }

        return $buckets;
    }

    /**
     * Daftar periode yang masih menjadi kewajiban (belum lunas) sejak awal kewajiban
     * warga sampai bulan berjalan, terurut dari yang paling lama.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function outstandingPeriodsForKk(
        Iuran $iuran,
        KartuKeluarga $kk,
        ?int $untilYear = null,
        ?int $untilMonth = null
    ): array {
        $iuranYear = $iuran->iuranYear?->year;
        $untilYear = $untilYear ?? (int) date('Y');
        $untilMonth = $untilMonth ?? (int) date('n');

        if ($iuranYear !== null) {
            if ($iuranYear > $untilYear) {
                return [];
            }
            if ($iuranYear < $untilYear) {
                $untilYear = $iuranYear;
                $untilMonth = 12;
            }
        }

        $tarif = $iuran->getAmountForYear($iuranYear ?? $untilYear);

        $billingStart = $kk->billingStart();
        $firstYear = $billingStart ? max(2000, (int) $billingStart->year) : $untilYear;
        if ($iuranYear !== null) {
            $firstYear = max($firstYear, $iuranYear);
        }
        if ($untilYear < $firstYear) {
            return [];
        }

        $payments = PembayaranIuran::where('iuran_id', $iuran->id)
            ->where('kartu_keluarga_id', $kk->id)
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $pendingByPeriod = [];
        $rejectedByPeriod = [];

        foreach ($payments->whereIn('status', ['Pending', 'Ditolak']) as $payment) {
            $parsed = self::parsePeriod(
                (string) $payment->period_month,
                $payment->payment_date?->format('Y-m-d')
            );
            if (!$parsed['month'] || !$parsed['year']) {
                continue;
            }
            $bucket = $payment->status === 'Pending' ? 'pending' : 'rejected';
            if ($bucket === 'pending') {
                $pendingRemaining = (float) ($payment->amount_paid ?? $tarif);
                $pm = (int) $parsed['month'];
                $py = (int) $parsed['year'];
                $step = 0;
                while ($pendingRemaining > 0 && $py <= $untilYear && $step < 60) {
                    $key = $py . '-' . $pm;
                    $pendingByPeriod[$key] ??= $payment;
                    $pendingRemaining -= max(1, $tarif);
                    $pm++;
                    if ($pm > 12) {
                        $pm = 1;
                        $py++;
                    }
                    $step++;
                }
            } else {
                $key = $parsed['year'] . '-' . $parsed['month'];
                $rejectedByPeriod[$key] ??= $payment;
            }
        }

        $periods = [];
        for ($year = $firstYear; $year <= $untilYear; $year++) {
            $lastMonth = $year === $untilYear ? $untilMonth : 12;
            $summary = self::getMonthlySummaryForKk(
                (int) $iuran->id,
                (int) $kk->id,
                $tarif,
                $year,
                $kk
            );

            for ($month = 1; $month <= $lastMonth; $month++) {
                $bucket = $summary[$month];
                if (!$bucket['billable'] || $bucket['status'] === 'Lunas') {
                    continue;
                }

                $key = $year . '-' . $month;
                $pending = $pendingByPeriod[$key] ?? null;
                $rejected = $rejectedByPeriod[$key] ?? null;

                if ($pending) {
                    $status = 'Pending';
                    $payment = $pending;
                } elseif ($rejected) {
                    $status = 'Ditolak';
                    $payment = $rejected;
                } elseif ($bucket['status'] === 'Cicilan') {
                    $status = 'Cicilan';
                    $payment = null;
                } else {
                    $status = 'Belum Lunas';
                    $payment = null;
                }

                $periods[] = [
                    'iuran' => $iuran,
                    'status' => $status,
                    'payment' => $payment,
                    'amount' => (float) $bucket['remaining'],
                    'paid' => (float) $bucket['paid'],
                    'period' => $bucket['period'],
                    'year' => $year,
                    'month' => $month,
                ];
            }
        }

        return $periods;
    }

    /**
     * Siapkan payload JSON untuk modal verifikasi & alokasi pembayaran Pending.
     */
    public static function buildAllocationModalPayload(PembayaranIuran $pembayaran, ?int $year = null): array
    {
        $pembayaran->loadMissing(['iuran', 'kartuKeluarga.kepalaKeluarga', 'warga']);
        $iuran = $pembayaran->iuran;
        $tarif = (float) ($iuran?->amount ?? 0);
        $kkId = (int) $pembayaran->kartu_keluarga_id;
        $currentYear = (int) date('Y');

        if ($year !== null) {
            $targetYear = $year;
        } else {
            // Prioritaskan tahun tunggakan terlama agar setoran otomatis masuk ke bulan menunggak paling awal
            $parsedPeriod = self::parsePeriod((string) ($pembayaran->period_month ?? ''), $pembayaran->payment_date?->format('Y-m-d'));
            $periodYear = !empty($parsedPeriod['year']) ? (int) $parsedPeriod['year'] : $currentYear;
            $startYear = min($periodYear, $currentYear - 1);
            $targetYear = null;

            for ($y = $startYear; $y <= $currentYear; $y++) {
                $candidateSummary = self::getMonthlySummaryForKk(
                    (int) $pembayaran->iuran_id,
                    $kkId,
                    $tarif,
                    $y,
                    $pembayaran->kartuKeluarga
                );
                $hasUnpaid = collect($candidateSummary)->contains(
                    fn($m) => in_array($m['status'] ?? '', ['Tunggak', 'Belum Lunas', 'Cicilan'], true)
                );
                if ($hasUnpaid) {
                    $targetYear = $y;
                    $summary = $candidateSummary;
                    break;
                }
            }

            if ($targetYear === null) {
                $targetYear = $periodYear ?: $currentYear;
            } else {
                // Jika nominal setoran melebihi total tunggakan di targetYear, sertakan juga tahun berikutnya agar sisa dana bisa langsung dialokasikan
                $unpaidInTarget = collect($summary)->sum(fn($m) => in_array($m['status'] ?? '', ['Tunggak', 'Belum Lunas', 'Cicilan'], true) ? (float) ($m['remaining'] ?? $tarif) : 0);
                $paidAmount = (float) $pembayaran->amount_paid;
                if ($paidAmount > $unpaidInTarget && $targetYear < $currentYear) {
                    for ($nextY = $targetYear + 1; $nextY <= $currentYear; $nextY++) {
                        $nextSummary = self::getMonthlySummaryForKk(
                            (int) $pembayaran->iuran_id,
                            $kkId,
                            $tarif,
                            $nextY,
                            $pembayaran->kartuKeluarga
                        );
                        $summary = array_merge($summary, $nextSummary);
                        $unpaidInTarget += collect($nextSummary)->sum(fn($m) => in_array($m['status'] ?? '', ['Tunggak', 'Belum Lunas', 'Cicilan'], true) ? (float) ($m['remaining'] ?? $tarif) : 0);
                        if ($paidAmount <= $unpaidInTarget) {
                            break;
                        }
                    }
                }
            }
        }

        if (!isset($summary)) {
            $summary = self::getMonthlySummaryForKk(
                (int) $pembayaran->iuran_id,
                $kkId,
                $tarif,
                $targetYear,
                $pembayaran->kartuKeluarga
            );
        }
        $payerName = $pembayaran->warga?->name ?? ($pembayaran->kartuKeluarga?->kepalaKeluarga?->name ?? 'Warga');
        $houseNumber = $pembayaran->kartuKeluarga?->house_number ?? '-';

        return [
            'status' => 'success',
            'payment' => [
                'id' => $pembayaran->id,
                'iuran_id' => $pembayaran->iuran_id,
                'iuran_title' => $iuran?->title ?? 'Iuran RT',
                'tarif' => $tarif,
                'kk_id' => $kkId,
                'payer_name' => $payerName,
                'house_number' => $houseNumber,
                'amount_paid' => (float) $pembayaran->amount_paid,
                'period_month' => $pembayaran->period_month,
                'payment_date' => $pembayaran->payment_date ? $pembayaran->payment_date->format('Y-m-d') : date('Y-m-d'),
                'payment_method' => $pembayaran->payment_method,
                'note' => $pembayaran->note,
                'proof_url' => $pembayaran->proof_file ? asset('storage/' . $pembayaran->proof_file) : null,
                'payment_status' => $pembayaran->status,
            ],
            'year' => $targetYear,
            'months' => array_values($summary),
        ];
    }

    /**
     * Terapkan pemetaan / alokasi nominal pembayaran per bulan (mendukung multi-bulan & cicilan).
     *
     * @param  array<int, array{period: string, amount: float|int|string}>  $rawAllocations
     * @param  array{payment_date?: string, payment_method?: string, proof_file?: ?string, note?: ?string, verified_by?: ?int}  $meta
     * @return array{primary_payment: PembayaranIuran, total_amount: float, summary_label: string, entries: array<int, PembayaranIuran>}
     */
    public static function applyAllocations(
        Iuran $iuran,
        KartuKeluarga $kk,
        array $rawAllocations,
        array $meta = [],
        ?PembayaranIuran $pendingSource = null
    ): array {
        $tarif = (float) ($iuran->amount ?? 0);
        $paymentDate = $meta['payment_date'] ?? ($pendingSource?->payment_date?->format('Y-m-d') ?? date('Y-m-d'));
        $paymentMethod = $meta['payment_method'] ?? ($pendingSource?->payment_method ?? 'Cash');
        $proofPath = $meta['proof_file'] ?? ($pendingSource?->proof_file ?? null);
        $verifierId = $meta['verified_by'] ?? null;
        $customNote = trim((string) ($meta['note'] ?? ''));

        // Gabungkan alokasi jika ada bulan sama yang diinput lebih dari sekali
        $grouped = [];
        foreach ($rawAllocations as $item) {
            $periodRaw = trim((string) ($item['period'] ?? ''));
            $amt = round((float) ($item['amount'] ?? 0), 2);
            if ($periodRaw === '' || $amt <= 0) {
                continue;
            }
            $parsed = self::parsePeriod($periodRaw, $paymentDate);
            $canonical = $parsed['canonical'];
            if (!isset($grouped[$canonical])) {
                $grouped[$canonical] = [
                    'period' => $canonical,
                    'month' => $parsed['month'],
                    'year' => $parsed['year'],
                    'amount' => 0.0,
                ];
            }
            $grouped[$canonical]['amount'] += $amt;
        }

        if (empty($grouped)) {
            throw new \InvalidArgumentException('Minimal satu alokasi bulan dengan nominal > 0 harus dipilih.');
        }

        $totalAmount = array_sum(array_column($grouped, 'amount'));

        $result = DB::transaction(function () use (
            $iuran,
            $kk,
            $grouped,
            $tarif,
            $paymentDate,
            $paymentMethod,
            $proofPath,
            $verifierId,
            $customNote,
            $pendingSource,
            $totalAmount
        ) {
            $kkName = $kk->kepalaKeluarga?->name ?? 'Warga';
            $wargaId = $pendingSource?->warga_id ?? $kk->kepalaKeluarga?->id;
            $entries = [];
            $summaryParts = [];
            $isFirst = true;

            foreach ($grouped as $alloc) {
                $periodLabel = $alloc['period'];
                $allocAmount = round((float) $alloc['amount'], 2);
                $mNum = $alloc['month'];
                $yNum = $alloc['year'];

                // Hitung pembayaran terverifikasi sebelumnya untuk bulan & tahun ini
                $priorRows = PembayaranIuran::where('iuran_id', $iuran->id)
                    ->where('kartu_keluarga_id', $kk->id)
                    ->whereIn('status', ['Lunas', 'Cicilan'])
                    ->when($pendingSource, fn($q) => $q->where('id', '!=', $pendingSource->id))
                    ->get()
                    ->filter(function ($row) use ($mNum, $yNum, $periodLabel) {
                        if ($mNum && $yNum) {
                            $p = self::parsePeriod((string) $row->period_month, $row->payment_date?->format('Y-m-d'));
                            return $p['month'] === $mNum && $p['year'] === $yNum;
                        }
                        return strtolower(trim((string) $row->period_month)) === strtolower($periodLabel);
                    });

                $priorPaid = (float) $priorRows->sum('amount_paid');
                $cumulativePaid = $priorPaid + $allocAmount;
                $isCompleted = ($tarif <= 0) || ($cumulativePaid >= $tarif);
                $rowStatus = $isCompleted ? 'Lunas' : 'Cicilan';

                $entryYear = (int) ($item['year'] ?? date('Y'));
                $targetIuranId = self::resolveIuranIdForYear($iuran, $entryYear);

                if ($isFirst && $pendingSource) {
                    $pendingSource->update([
                        'iuran_id' => $targetIuranId,
                        'period_month' => $periodLabel,
                        'amount_paid' => $allocAmount,
                        'payment_date' => $paymentDate,
                        'payment_method' => $paymentMethod,
                        'status' => $rowStatus,
                        'verified_by' => $verifierId,
                        'verified_at' => now(),
                        'note' => $customNote !== '' ? $customNote : $pendingSource->note,
                    ]);
                    $record = $pendingSource->fresh();
                } else {
                    $record = PembayaranIuran::create([
                        'iuran_id' => $targetIuranId,
                        'kartu_keluarga_id' => $kk->id,
                        'warga_id' => $wargaId,
                        'amount_paid' => $allocAmount,
                        'period_month' => $periodLabel,
                        'payment_date' => $paymentDate,
                        'payment_method' => $paymentMethod,
                        'proof_file' => $proofPath,
                        'note' => $customNote !== '' ? $customNote : $pendingSource?->note,
                        'status' => $rowStatus,
                        'verified_by' => $verifierId,
                        'verified_at' => $verifierId ? now() : null,
                    ]);
                }

                // Jika akumulasi bulan ini kini mencapai tarif, ubah seluruh cicilan sebelumnya di bulan tsb jadi Lunas
                if ($isCompleted && $priorRows->isNotEmpty()) {
                    $cicilanIds = $priorRows->where('status', 'Cicilan')->pluck('id')->all();
                    if (!empty($cicilanIds)) {
                        PembayaranIuran::whereIn('id', $cicilanIds)->update(['status' => 'Lunas']);
                    }
                }

                $entries[] = $record;
                $amtText = 'Rp ' . number_format($allocAmount, 0, ',', '.');
                if ($rowStatus === 'Cicilan') {
                    $sisa = max(0, $tarif - $cumulativePaid);
                    $summaryParts[] = "{$periodLabel}: {$amtText} (Cicilan, Sisa Rp " . number_format($sisa, 0, ',', '.') . ")";
                } else {
                    $summaryParts[] = "{$periodLabel}: {$amtText} (Lunas)";
                }

                $isFirst = false;
            }

            $primaryPayment = $entries[0];
            $summaryLabel = implode('; ', $summaryParts);

            // Catat 1 mutasi kas sesuai nominal uang riil yang masuk
            $existingKas = RiwayatKas::where('iuran_payment_id', $primaryPayment->id)->first();
            $kasDesc = "Pembayaran {$iuran->title} ({$summaryLabel}) - KK {$kkName}";
            if ($existingKas) {
                $existingKas->update([
                    'amount' => $totalAmount,
                    'transaction_date' => $paymentDate,
                    'description' => $kasDesc,
                ]);
            } else {
                RiwayatKas::create([
                    'type' => 'Pemasukan',
                    'category' => 'Iuran Warga',
                    'amount' => $totalAmount,
                    'transaction_date' => $paymentDate,
                    'description' => $kasDesc,
                    'iuran_payment_id' => $primaryPayment->id,
                    'proof_file' => $proofPath,
                    'created_by' => $verifierId ?? 1,
                ]);
            }

            return [
                'primary_payment' => $primaryPayment,
                'total_amount' => $totalAmount,
                'summary_label' => $summaryLabel,
                'entries' => $entries,
            ];
        });

        // Kirim notifikasi & pesan audit ke akun warga (non-blocking)
        self::notifyCitizen($iuran, $kk, $result, $verifierId, $customNote, $pendingSource !== null);

        return $result;
    }

    /**
     * Kirim pesan audit & notifikasi ke warga terkait rincian alokasi pembayaran.
     */
    private static function notifyCitizen(
        Iuran $iuran,
        KartuKeluarga $kk,
        array $result,
        ?int $verifierId,
        string $customNote,
        bool $isVerification
    ): void {
        if (!$isVerification) {
            return;
        }

        $primary = $result['primary_payment'];
        $summaryLabel = $result['summary_label'];
        $totalFormatted = 'Rp ' . number_format($result['total_amount'], 0, ',', '.');
        $verifier = $verifierId ? User::find($verifierId) : null;

        $targetUser = null;
        if ($primary->warga_id) {
            $targetUser = User::where('warga_id', $primary->warga_id)->first();
        }
        if (!$targetUser) {
            $targetUser = User::whereHas('warga', fn($q) => $q->where('kartu_keluarga_id', $kk->id))->first();
        }

        try {
            $chatBody = "Pembayaran {$iuran->title} sebesar {$totalFormatted} telah diverifikasi dan dipetakan oleh Pengurus RT:\n• {$summaryLabel}\n\nDana telah tercatat di Buku Kas RT dan kuitansi digital telah aktif.";
            if ($customNote !== '') {
                $chatBody .= "\n\nCatatan Pengurus: {$customNote}";
            }

            Message::create([
                'sender_id' => $verifierId ?? 1,
                'recipient_id' => $targetUser?->id,
                'recipient_role' => 'Individu',
                'category' => 'Iuran',
                'subject' => "Konfirmasi Pembayaran: {$iuran->title}",
                'body' => $chatBody,
                'message_type' => 'iuran_verification',
                'pembayaran_iuran_id' => $primary->id,
                'meta_data' => [
                    'amount' => $result['total_amount'],
                    'period' => $summaryLabel,
                    'iuran_title' => $iuran->title,
                    'status' => $primary->status,
                    'receipt_no' => 'KWT-RT02-' . str_pad($primary->id, 5, '0', STR_PAD_LEFT),
                    'payment_ids' => collect($result['entries'] ?? [])->pluck('id')->implode(','),
                    'verified_by_name' => $verifier?->name ?? 'Pengurus RT',
                    'verified_at' => now()->toDateTimeString(),
                    'note' => $customNote,
                ],
                'is_read' => false,
            ]);

            if ($targetUser) {
                AppNotification::create([
                    'user_id' => $targetUser->id,
                    'title' => 'Pembayaran Iuran Dikonfirmasi',
                    'message' => "Setoran {$iuran->title} ({$totalFormatted}) dialokasikan ke: {$summaryLabel}.",
                    'type' => 'iuran',
                    'icon' => 'fas fa-circle-check',
                    'action_url' => route('notifikasi.index'),
                    'is_read' => false,
                ]);
            }
        } catch (\Throwable $e) {
            // Abaikan error pengiriman chat/notifikasi
        }
    }

    /**
     * Petakan iuran_id sesuai tahun periode alokasi (misal sisa lebih bayar dari program 2025 masuk ke program 2026).
     */
    protected static function resolveIuranIdForYear(Iuran $baseIuran, int $year): int
    {
        if (preg_match('/\b(20\d{2})\b/', (string) $baseIuran->title, $m) && (int) $m[1] !== $year) {
            $candidates = Iuran::where('status', 'Aktif')->where('id', '!=', $baseIuran->id)->get();
            $exactYear = $candidates->first(fn($c) => str_contains((string) $c->title, (string) $year));
            if ($exactYear) {
                return (int) $exactYear->id;
            }
            if ($year === (int) date('Y')) {
                $currentProgram = $candidates->first(fn($c) => !preg_match('/\b20\d{2}\b/', (string) $c->title));
                if ($currentProgram) {
                    return (int) $currentProgram->id;
                }
            }
        }

        return (int) $baseIuran->id;
    }
}
