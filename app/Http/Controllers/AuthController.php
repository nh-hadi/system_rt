<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LoginActivity;
use App\Models\House;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login modern sistem RT dengan tantangan keamanan
     */
    public function showLoginForm(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            return ($user && $user->isWarga())
                ? redirect()->route('portal-warga.index')
                : redirect()->route('dashboard');
        }

        // Auto-provisioning akun default & perbaikan kolom skema secara otomatis
        $this->ensureDefaultUsersExist();

        // Ambil daftar akun pengguna yang tersedia di database untuk kemudahan uji coba
        $availableUsers = [];
        try {
            if (Schema::hasTable('users')) {
                $availableUsers = User::take(4)->get(['name', 'email']);
            }
        } catch (\Throwable $e) {
            // Ignore error
        }

        // Generate Math Challenge Captcha
        $n1 = random_int(1, 12);
        $n2 = random_int(1, 12);
        $answer = $n1 + $n2;

        session([
            'login_captcha_answer' => $answer,
            'login_form_time' => microtime(true),
        ]);

        $captchaQuestion = "{$n1} + {$n2} = ?";

        // Login hunian memakai username unit; akun pengurus tetap memakai email.
        $loginHint = 'nama@gmail.com atau username hunian (mis. E4/01)';

        return view('auth.login', compact('captchaQuestion', 'availableUsers', 'loginHint'));
    }

    /**
     * Tampilkan halaman registrasi akun warga
     */
    public function showRegisterForm(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            return ($user && $user->isWarga())
                ? redirect()->route('portal-warga.index')
                : redirect()->route('dashboard');
        }

        $n1 = random_int(1, 12);
        $n2 = random_int(1, 12);
        $answer = $n1 + $n2;

        session([
            'login_captcha_answer' => $answer,
            'login_form_time' => microtime(true),
        ]);

        $captchaQuestion = "{$n1} + {$n2} = ?";

        // AMAN: Hanya ambil nama RT dan nama Blok (TIDAK ADA data warga, nama, NIK, KK, atau user yang dimuat)
        $rtList = [];
        $rwList = [];
        try {
            app(\App\Http\Controllers\PengaturanController::class)->ensureMasterRtsAndRwsExist();

            if (Schema::hasTable('master_rts')) {
                $rts = \App\Models\MasterRt::with(['bloks' => function($q) {
                    $q->select('id', 'master_rt_id', 'nama_blok')->orderBy('nama_blok', 'asc');
                }])->select('id', 'nama_rt')->orderBy('id', 'asc')->get();

                foreach ($rts as $r) {
                    $rtList[] = [
                        'id' => $r->id,
                        'nama_rt' => $r->nama_rt,
                        'bloks' => $r->bloks->pluck('nama_blok')->values()->toArray(),
                    ];
                }
            }
            if (Schema::hasTable('master_rws')) {
                $rwList = \App\Models\MasterRw::orderBy('id', 'asc')->pluck('nama_rw')->toArray();
            }
        } catch (\Throwable $e) {
            $rtList = [];
            $rwList = [];
        }

        return view('auth.register', compact('captchaQuestion', 'rtList', 'rwList'));
    }

    /**
     * Proses pendaftaran akun warga
     */
    public function register(Request $request)
    {
        // 1. Honeypot check
        if ($request->filled('website_rt_check')) {
            return back()->withInput()->withErrors(['email' => 'Permintaan pendaftaran tidak valid.']);
        }

        // 2. Validasi Captcha
        $expectedCaptcha = session('login_captcha_answer');
        $userCaptcha = (int) $request->input('captcha');
        if (empty($expectedCaptcha) || $userCaptcha !== (int) $expectedCaptcha) {
            $this->regenerateCaptcha();
            return back()
                ->withInput($request->except('password', 'password_confirmation', 'captcha'))
                ->withErrors(['captcha' => 'Jawaban hitung cepat belum tepat. Silakan coba lagi.']);
        }

        // Gabungkan pilihan RT, Blok, dan Nomor Rumah jika diinput terpisah
        $rtInput = $request->input('rt');
        $rwInput = $request->input('rw') ?: '09';
        $blokInput = $request->input('block');
        $noRumahInput = $request->input('house_no');

        // Normalisasi angka murni untuk RT, RW, Nomor Rumah dan kode murni untuk Blok
        $rtVal = !empty($rtInput) ? str_pad(preg_replace('/\D/', '', $rtInput), 2, '0', STR_PAD_LEFT) : null;
        $rwVal = !empty($rwInput) ? str_pad(preg_replace('/\D/', '', $rwInput), 2, '0', STR_PAD_LEFT) : '09';
        $blokVal = !empty($blokInput) ? preg_replace('/^Blok\s+/i', '', trim($blokInput)) : null;
        if ($blokVal && (strtolower($blokVal) === 'no' || strtolower($blokVal) === 'nomor')) {
            $blokVal = null;
        }
        $noRumahVal = !empty($noRumahInput) ? preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($noRumahInput)) : null;

        if ($blokVal || $noRumahVal) {
            $comb = trim(($blokVal ? $blokVal . ' ' : '') . ($noRumahVal ? 'No. ' . $noRumahVal : ''));
            $request->merge(['house_number' => $comb ?: $request->input('house_number')]);
        }

        // 3. Validasi Form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'required|string|min:9|max:25',
            'nik' => 'required|string|size:16|regex:/^[0-9]+$/',
            'rt' => 'nullable|string|max:50',
            'rw' => 'nullable|string|max:50',
            'block' => 'nullable|string|max:50',
            'house_no' => 'nullable|string|max:50',
            'house_number' => 'required|string|max:100',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Nama lengkap warga wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan login atau gunakan email lain.',
            'phone.required' => 'Nomor WhatsApp / Telepon wajib diisi.',
            'phone.min' => 'Nomor WhatsApp minimal 9 digit.',
            'nik.required' => 'Nomor Induk Kependudukan (NIK) 16 digit wajib diisi.',
            'nik.size' => 'Nomor NIK harus tepat 16 digit angka.',
            'nik.regex' => 'Nomor NIK hanya boleh berisi angka.',
            'house_number.required' => 'Nomor Rumah / Blok wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        // Pastikan kolom phone, nik, house_number, blok & nomor_rumah ada di tabel users
        if (Schema::hasTable('users')) {
            try {
                if (!Schema::hasColumn('users', 'phone')) {
                    Schema::table('users', function (Blueprint $table) {
                        $table->string('phone', 25)->nullable()->after('email');
                    });
                }
                if (!Schema::hasColumn('users', 'nik')) {
                    Schema::table('users', function (Blueprint $table) {
                        $table->string('nik', 25)->nullable()->after('phone');
                    });
                }
                if (!Schema::hasColumn('users', 'house_number')) {
                    Schema::table('users', function (Blueprint $table) {
                        $table->string('house_number', 50)->nullable()->after('nik');
                    });
                }
                if (!Schema::hasColumn('users', 'blok')) {
                    Schema::table('users', function (Blueprint $table) {
                        $table->string('blok', 50)->nullable()->after('house_number');
                    });
                }
                if (!Schema::hasColumn('users', 'nomor_rumah')) {
                    Schema::table('users', function (Blueprint $table) {
                        $table->string('nomor_rumah', 50)->nullable()->after('blok');
                    });
                }
                if (!Schema::hasColumn('users', 'rt')) {
                    Schema::table('users', function (Blueprint $table) {
                        $table->string('rt', 50)->nullable()->after('nomor_rumah');
                    });
                }
                if (!Schema::hasColumn('users', 'rw')) {
                    Schema::table('users', function (Blueprint $table) {
                        $table->string('rw', 50)->nullable()->after('rt');
                    });
                }
            } catch (\Throwable $e) {
                // Ignore error
            }
        }

        // Cek apakah NIK warga sudah terdaftar di sensus RT lama (hanya untuk referensi/pencocokan)
        $wargaId = null;
        try {
            if (!empty($validated['nik'])) {
                $matchedWarga = \App\Models\Warga::all()->first(function ($w) use ($validated) {
                    return $w->nik === $validated['nik'];
                });
                if ($matchedWarga) {
                    $wargaId = $matchedWarga->id;
                }
            }
        } catch (\Throwable $e) {
            // Log & continue
        }

        // Simpan Data Pendaftaran di Tabel Isolasi Akun (Status: PENDING)
        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'nik' => $validated['nik'],
            'house_number' => $validated['house_number'] ?? null,
            'blok' => $blokVal,
            'nomor_rumah' => $noRumahVal,
            'rt' => $rtVal,
            'rw' => $rwVal,
            'password' => Hash::make($validated['password']),
            'role' => 'Warga',
            'warga_id' => $wargaId,
            'status' => 'Pending', // Menunggu persetujuan pengurus RT
        ];

        $user = User::create($userData);

        // Kirim Notifikasi ke Pengurus RT
        try {
            \App\Models\AppNotification::create([
                'title' => 'Pendaftaran Akun Warga Baru',
                'message' => "Warga baru {$user->name} ({$user->email}) telah mendaftar akun dan menunggu verifikasi pengurus.",
                'type' => 'akun_baru',
                'icon' => 'fas fa-user-plus',
                'target_role' => 'Pengurus',
                'action_url' => route('notifikasi.index', ['filter' => 'akun_baru']),
                'is_read' => false,
            ]);
        } catch (\Throwable $e) {
            // Ignore error
        }

        // Catat Audit Keamanan
        $this->logSecurityAttempt($user->id, $user->email, $request->ip(), $request->userAgent(), 'SUCCESS', 'Warga account registered (Pending approval)');

        // Akun belum disetujui tidak boleh langsung masuk - arahkan ke halaman login dengan SweetAlert info
        return redirect()->route('login')
            ->with('account_pending', true)
            ->with('pending_email', $user->email)
            ->with('pending_name', $user->name)
            ->with('pending_house', $user->house_number ?? ($blokVal ? $blokVal . ' No. ' . $noRumahVal : ''))
            ->with('success', "Pendaftaran berhasil! Akun Anda ({$user->email}) sedang menunggu verifikasi dan persetujuan Pengurus RT sebelum dapat digunakan untuk masuk.");
    }

    /**
     * Endpoint AJAX untuk menyegarkan soal Captcha tanpa reload seluruh halaman
     */
    public function refreshCaptcha()
    {
        $n1 = random_int(1, 12);
        $n2 = random_int(1, 12);
        $answer = $n1 + $n2;

        session([
            'login_captcha_answer' => $answer,
            'login_form_time' => microtime(true),
        ]);

        return response()->json([
            'status' => 'success',
            'question' => "{$n1} + {$n2} = ?",
        ]);
    }

    /**
     * Proses autentikasi ketat (Defense-in-Depth)
     */
    public function login(Request $request)
    {
        $ip = $request->ip();
        $email = trim(strtolower((string) $request->input('email', '')));
        $throttleKey = Str::transliterate($email . '|' . $ip);
        $ipThrottleKey = 'login-ip|' . $ip;

        // 1. Periksa Honeypot Trap (Anti-Bot Scraper)
        if ($request->filled('website_rt_check')) {
            $this->logSecurityAttempt(null, $email, $ip, $request->userAgent(), 'BOT_DETECTED', 'Honeypot field triggered');
            usleep(500000);
            return back()->with('security_error', 'Permintaan Anda diblokir oleh sistem keamanan otomatis (Honeypot Trap).');
        }

        // 2. Periksa Kecepatan Pengiriman Form (Bot Speed Detection)
        $formRenderTime = session('login_form_time');
        if ($formRenderTime && (microtime(true) - (float) $formRenderTime) < 1.0) {
            $this->logSecurityAttempt(null, $email, $ip, $request->userAgent(), 'BOT_DETECTED', 'Form submitted in under 1 second');
            usleep(500000);
            return back()->with('security_error', 'Aktivitas otomatis terdeteksi. Silakan isi formulir secara manual.');
        }

        // 3. Periksa Pembatasan Percobaan Login (Brute Force Rate Limiting - Max 5 attempts per minute)
        if (RateLimiter::tooManyAttempts($throttleKey, 5) || RateLimiter::tooManyAttempts($ipThrottleKey, 10)) {
            $seconds = max(
                RateLimiter::availableIn($throttleKey),
                RateLimiter::availableIn($ipThrottleKey)
            );

            $this->logSecurityAttempt(null, $email, $ip, $request->userAgent(), 'RATE_LIMITED', "Account locked for {$seconds} seconds");

            return back()->with([
                'security_error' => "Terlalu banyak percobaan masuk yang gagal. Demi keamanan akun Sistem RT, akses dikunci sementara.",
                'lockout_seconds' => $seconds,
            ]);
        }

        // 4. Validasi Format Input (mendukung email pengurus/warga & username hunian)
        $identifier = trim((string) $request->input('email', ''));
        $usernameRule = str_contains($identifier, '@')
            ? ['required', 'string', 'email', 'max:255']
            : ['required', 'string', 'max:100'];

        $request->validate([
            'email' => $usernameRule,
            'password' => ['required', 'string'],
            'captcha' => ['required', 'numeric'],
        ], [
            'email.required' => 'Email atau username hunian wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'captcha.required' => 'Jawaban verifikasi keamanan wajib diisi.',
            'captcha.numeric' => 'Jawaban verifikasi keamanan harus berupa angka.',
        ]);

        // 5. Validasi Dynamic Math Captcha
        $expectedCaptcha = session('login_captcha_answer');
        if (is_null($expectedCaptcha) || (int) $request->input('captcha') !== (int) $expectedCaptcha) {
            RateLimiter::hit($throttleKey, 60);
            RateLimiter::hit($ipThrottleKey, 60);

            $this->logSecurityAttempt(null, $email, $ip, $request->userAgent(), 'CAPTCHA_FAILED', 'Incorrect math challenge answer');

            // Refresh Captcha untuk percobaan berikutnya
            $this->regenerateCaptcha();

            return back()
                ->withInput($request->except('password', 'captcha', 'website_rt_check'))
                ->withErrors(['captcha' => 'Jawaban verifikasi keamanan tidak cocok. Silakan coba lagi.']);
        }

        // 6. Percobaan Autentikasi Kredensial
        $credentials = [
            'email' => $email,
            'password' => (string) $request->input('password', ''),
        ];
        $remember = $request->boolean('remember');

        // 6a. Login berbasis rumah: identifier "E4/01" memakai akun hunian.
        $houseLogin = $this->attemptHouseLogin($request, $ip);
        if ($houseLogin instanceof \Illuminate\Http\RedirectResponse) {
            return $houseLogin;
        }

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Cegah login jika akun warga belum diverifikasi / disetujui Pengurus RT
            if ($user->role === 'Warga' && $user->status !== 'Aktif') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $this->logSecurityAttempt($user->id, $email, $ip, $request->userAgent(), 'LOGIN_BLOCKED', 'Account pending RT admin confirmation');
                $this->regenerateCaptcha();

                return back()
                    ->withInput($request->except('password', 'captcha', 'website_rt_check'))
                    ->with('account_pending', true)
                    ->with('pending_email', $user->email)
                    ->with('pending_name', $user->name)
                    ->with('pending_house', $user->house_number ?? '')
                    ->withErrors([
                        'email' => 'Akun Anda sedang dalam proses peninjauan oleh Pengurus RT. Silakan hubungi Pengurus RT untuk aktivasi.'
                    ]);
            }

            // Berhasil login!
            RateLimiter::clear($throttleKey);
            RateLimiter::clear($ipThrottleKey);

            // Super Admin selalu mendapatkan persistensi sesi (Remember Me aktif permanen)
            if ($user->isAdmin()) {
                Auth::login($user, true);
            }

            // Cegah Session Fixation dengan regenerasi ID sesi
            $request->session()->regenerate();

            // Catat log sukses
            $this->logSecurityAttempt($user->id, $email, $ip, $request->userAgent(), 'SUCCESS', 'Authenticated successfully');

            // Update info login terakhir pengguna jika kolom tersedia
            try {
                if (Schema::hasColumn('users', 'last_login_at')) {
                    $user->last_login_at = now();
                }
                if (Schema::hasColumn('users', 'last_login_ip')) {
                    $user->last_login_ip = $ip;
                }
                $user->save();
            } catch (\Throwable $e) {
                // Ignore schema discrepancy
            }

            $isWarga = method_exists($user, 'isWarga') && $user->isWarga();
            $roleLabel = $isWarga ? 'Warga RT 02' : ($user->role ?? 'Pengurus RT');
            $defaultRoute = $isWarga ? route('portal-warga.index') : route('dashboard');

            // Cek intended URL. Jika intended URL adalah root '/', '/dashboard', atau kosong, arahkan langsung ke Portal Warga
            $intendedUrl = session()->get('url.intended');
            if ($isWarga) {
                if (!$intendedUrl || $intendedUrl === url('/') || $intendedUrl === route('dashboard') || $intendedUrl === route('home') || str_ends_with($intendedUrl, '/dashboard') || str_ends_with($intendedUrl, '/')) {
                    session()->forget('url.intended');
                    return redirect()->route('portal-warga.index')
                        ->with('welcome_user', [
                            'name' => $user->name,
                            'role' => $roleLabel,
                        ])
                        ->with('success', "Selamat datang, {$user->name}! Anda berhasil masuk ke Portal Warga.");
                }
            }

            return redirect()->intended($defaultRoute)
                ->with('welcome_user', [
                    'name' => $user->name,
                    'role' => $roleLabel,
                ])
                ->with('success', "Selamat datang, {$user->name}! Anda berhasil masuk ke Sistem RT.");
        }

        // 7. Gagal Login (Kredensial Tidak Cocok)
        RateLimiter::hit($throttleKey, 60);
        RateLimiter::hit($ipThrottleKey, 60);

        // Anti-Timing Attack: Micro jitter delay
        usleep(random_int(150000, 300000));

        $this->logSecurityAttempt(null, $email, $ip, $request->userAgent(), 'FAILED_CREDENTIALS', 'Invalid email or password');

        // Segarkan captcha
        $this->regenerateCaptcha();

        $attemptsLeft = 5 - RateLimiter::attempts($throttleKey);
        $warningMsg = 'Email atau kata sandi yang Anda masukkan salah.';
        if ($attemptsLeft > 0 && $attemptsLeft <= 2) {
            $warningMsg .= " Peringatan: Tersisa {$attemptsLeft} kesempatan sebelum akun terkunci.";
        }

        return back()
            ->withInput($request->except('password', 'captcha', 'website_rt_check'))
            ->withErrors(['email' => $warningMsg]);
    }

    /**
     * Login berbasis rumah (username hunian seperti "E4/01").
     *
     * Akun login hunian dipakai oleh penghuni aktif (penyewa) atau pemilik.
     * Pemilik dengan beberapa rumah cukup memakai rumah utamanya (is_primary_home)
     * untuk memantau seluruh properti, karena akun tetap terikat ke warga pemilik.
     *
     * @return \Illuminate\Http\RedirectResponse|null Null jika identifier bukan username hunian.
     */
    private function attemptHouseLogin(Request $request, string $ip): ?\Illuminate\Http\RedirectResponse
    {
        $identifier = trim((string) $request->input('email', ''));
        if ($identifier === '' || str_contains($identifier, '@')) {
            return null;
        }

        $house = House::query()
            ->whereRaw('LOWER(username) = ?', [strtolower($identifier)])
            ->first();

        if (!$house) {
            return null;
        }

        if (!$house->is_login_enabled) {
            RateLimiter::hit(Str::transliterate($identifier . '|' . $ip), 60);
            $this->logSecurityAttempt(null, $identifier, $ip, $request->userAgent(), 'LOGIN_BLOCKED', 'House login disabled');
            $this->regenerateCaptcha();

            return back()
                ->withInput($request->except('password', 'captcha', 'website_rt_check'))
                ->withErrors(['email' => "Login untuk unit {$house->username} sedang dinonaktifkan. Hubungi Pengurus RT."]);
        }

        if (!Auth::validate(['email' => $this->houseAccountEmail($house), 'password' => (string) $request->input('password', '')])) {
            $credentialsValid = $this->ensureHouseAccount($house)
                && \Illuminate\Support\Facades\Hash::check((string) $request->input('password', ''), $house->password);

            if (!$credentialsValid) {
                RateLimiter::hit(Str::transliterate($identifier . '|' . $ip), 60);
                $this->logSecurityAttempt(null, $identifier, $ip, $request->userAgent(), 'FAILED_CREDENTIALS', 'Invalid house password');
                $this->regenerateCaptcha();

                return back()
                    ->withInput($request->except('password', 'captcha', 'website_rt_check'))
                    ->withErrors(['email' => "Username atau kata sandi unit {$house->username} salah."]);
            }

            // Sinkronkan kata sandi akun portal dengan kata sandi unit yang baru saja cocok.
            $account = User::where('email', $this->houseAccountEmail($house))->first();
            if ($account) {
                $account->forceFill(['password' => $house->password])->save();
            }
        } else {
            $this->ensureHouseAccount($house);
        }

        $account = User::where('email', $this->houseAccountEmail($house))->first();

        if (!$account) {
            $this->regenerateCaptcha();

            return back()
                ->withInput($request->except('password', 'captcha', 'website_rt_check'))
                ->withErrors(['email' => "Akun portal untuk unit {$house->username} belum tersedia. Hubungi Pengurus RT."]);
        }

        if ($account->status !== 'Aktif' && !$account->isAdmin()) {
            $this->regenerateCaptcha();

            return back()
                ->withInput($request->except('password', 'captcha', 'website_rt_check'))
                ->withErrors(['email' => 'Akun hunian ini belum diaktifkan oleh Pengurus RT.']);
        }

        Auth::login($account, $request->boolean('remember'));
        $request->session()->regenerate();

        // Simpan konteks rumah aktif agar portal warga bisa menampilkan unit yang dipakai login.
        session([
            'active_house_id' => $house->id,
            'active_house_username' => $house->username,
        ]);

        $this->logSecurityAttempt($account->id, $account->email, $ip, $request->userAgent(), 'SUCCESS', 'Authenticated via house login ' . $house->username);

        try {
            $account->forceFill(['last_login_at' => now(), 'last_login_ip' => $ip])->save();
        } catch (\Throwable $e) {
            // Abaikan bila kolom audit belum tersedia
        }

        return redirect()->route('portal-warga.index')
            ->with('welcome_user', ['name' => $account->name, 'role' => 'Warga ' . $house->username])
            ->with('success', "Selamat datang! Anda masuk sebagai penghuni unit {$house->username}.");
    }

    /**
     * Email akun portal yang dipakai untuk login sebuah unit.
     */
    private function houseAccountEmail(House $house): string
    {
        return strtolower(str_replace('/', '-', $house->username)) . '@hunian.rt.local';
    }

    /**
     * Pastikan akun portal untuk unit tersedia dan terhubung ke penghuni/pemilik.
     */
    private function ensureHouseAccount(House $house): ?User
    {
        $email = $this->houseAccountEmail($house);
        $account = User::where('email', $email)->first();

        $resident = $house->activeTenant() ?? $house->owner;

        if ($account) {
            if (!$account->warga_id && $resident) {
                $account->forceFill(['warga_id' => $resident->id])->save();
            }

            return $account;
        }

        if (!$resident) {
            return null;
        }

        return User::create([
            'name' => $resident->name,
            'email' => $email,
            'phone' => $resident->phone,
            'nik' => $resident->nik,
            'house_number' => $house->unit_label,
            'blok' => $house->blok,
            'nomor_rumah' => $house->no_rumah,
            'rt' => $house->rt,
            'rw' => $house->rw,
            'password' => $house->password,
            'role' => 'Warga',
            'status' => 'Aktif',
            'warga_id' => $resident->id,
        ]);
    }

    /**
     * Proses Keluar (Logout) Aman
     */
    public function logout(Request $request)
    {
        $userId = Auth::id();
        $email = Auth::user()?->email;

        Auth::logout();

        // Invalidate & Regenerate Token untuk keamanan sesi
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $this->logSecurityAttempt($userId, $email, $request->ip(), $request->userAgent(), 'SUCCESS', 'User logged out');

        return redirect()->route('login')
            ->with('info', 'Anda telah keluar dari sesi dengan aman. Data RT tetap terlindungi.');
    }

    /**
     * Auto-provisioning akun default & auto-heal missing columns
     */
    private function ensureDefaultUsersExist(): void
    {
        // Cache guard: hindari query skema dan hash bcrypt berulang di setiap request
        if (Cache::has('sys_defaults_seeded_v1')) {
            return;
        }

        try {
            if (!Schema::hasTable('users')) {
                return;
            }

            // 1. Auto-healing kolom skema users jika belum ada
            if (!Schema::hasColumn('users', 'role')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('role', 50)->default('Pengurus')->after('password');
                });
            }
            if (!Schema::hasColumn('users', 'warga_id')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->unsignedBigInteger('warga_id')->nullable()->after('role');
                });
            }
            if (!Schema::hasColumn('users', 'last_login_at')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->timestamp('last_login_at')->nullable();
                });
            }
            if (!Schema::hasColumn('users', 'last_login_ip')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('last_login_ip', 45)->nullable();
                });
            }

            // 2. Auto-healing tabel login_activities jika belum ada
            if (!Schema::hasTable('login_activities')) {
                Schema::create('login_activities', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('user_id')->nullable();
                    $table->string('email')->nullable();
                    $table->string('ip_address', 45)->nullable();
                    $table->text('user_agent')->nullable();
                    $table->string('status', 50)->default('FAILED_CREDENTIALS');
                    $table->string('failure_reason')->nullable();
                    $table->string('device_info')->nullable();
                    $table->timestamp('attempted_at')->useCurrent();
                    $table->timestamps();
                });
            }

            // Selesai auto-healing skema dasar

            // 6. Pastikan Master Iuran Dasar Tersedia
            if (Schema::hasTable('iurans') && \App\Models\Iuran::count() === 0) {
                \App\Models\Iuran::create([
                    'title' => 'Iuran Kebersihan & Sampah Lingkungan',
                    'type' => 'Bulanan',
                    'amount' => 35000,
                    'description' => 'Pengangkutan sampah harian warga dan pemeliharaan kebersihan selokan lingkungan RT 02.',
                    'status' => 'Aktif',
                ]);
                \App\Models\Iuran::create([
                    'title' => 'Iuran Keamanan & Ronda Kamling',
                    'type' => 'Bulanan',
                    'amount' => 50000,
                    'description' => 'Operasional pos satpam 24 jam, pemeliharaan portal barat/timur, dan CCTV lingkungan.',
                    'status' => 'Aktif',
                ]);
                \App\Models\Iuran::create([
                    'title' => 'Iuran Kas & Dana Sosial Warga',
                    'type' => 'Bulanan',
                    'amount' => 25000,
                    'description' => 'Santunan duka warga, bantuan sosial darurat, dan kas operasional kegiatan RT 02.',
                    'status' => 'Aktif',
                ]);
            }

            // 7. Pastikan Pengumuman Sampel Tersedia
            if (Schema::hasTable('pengumumans') && \App\Models\Pengumuman::count() === 0) {
                \App\Models\Pengumuman::create([
                    'title' => 'Kerja Bakti Akbar & Fogging Pencegahan DBD Lingkungan RT 02',
                    'category' => 'Kerja Bakti',
                    'content' => 'Dihimbau kepada seluruh warga RT 02/RW 09 untuk berpartisipasi dalam agenda kerja bakti massal membersihkan selokan dan pemangkasan dahan pohon, dilanjutkan penyemprotan fogging DBD oleh petugas puskesmas.',
                    'event_date' => now()->addDays(5)->setTime(7, 0),
                    'location' => 'Balai Warga RT 02 & Seluruh Area Blok B',
                    'is_pinned' => true,
                    'author_id' => $admin->id ?? null,
                ]);
                \App\Models\Pengumuman::create([
                    'title' => 'Rapat Koordinasi Musyawarah Warga & Pembahasan Kas Semester II',
                    'category' => 'Rapat',
                    'content' => 'Mengundang perwakilan kepala keluarga untuk hadir dalam musyawarah pertanggungjawaban kas dan persiapan agenda akhir tahun RT 02.',
                    'event_date' => now()->addDays(10)->setTime(19, 30),
                    'location' => 'Ruang Rapat Sekretariat RT 02',
                    'is_pinned' => false,
                    'author_id' => $admin->id ?? null,
                ]);
                \App\Models\Pengumuman::create([
                    'title' => 'Himbauan Wajib Lapor Tamu 1x24 Jam & Penutupan Portal Malam',
                    'category' => 'Penting',
                    'content' => 'Demi menjaga keamanan bersama, tamu yang menginap wajib dilaporkan ke pengurus/satpam. Portal gang akan ditutup mulai pukul 23.00 WIB.',
                    'event_date' => null,
                    'location' => 'Pos Keamanan Utama RT 02',
                    'is_pinned' => false,
                    'author_id' => $admin->id ?? null,
                ]);
            }

            // Tandai bahwa inisialisasi skema default sudah selesai
            Cache::forever('sys_defaults_seeded_v1', true);
        } catch (\Throwable $e) {
            Log::warning('Auto-provisioning user check: ' . $e->getMessage());
        }
    }

    /**
     * Helper untuk membuat soal captcha baru
     */
    private function regenerateCaptcha(): void
    {
        $n1 = random_int(1, 12);
        $n2 = random_int(1, 12);
        session([
            'login_captcha_answer' => $n1 + $n2,
            'login_form_time' => microtime(true),
        ]);
    }

    /**
     * Helper pencatatan log keamanan (Database & File fallback)
     */
    private function logSecurityAttempt($userId, $email, $ip, $userAgent, $status, $reason): void
    {
        try {
            if (Schema::hasTable('login_activities')) {
                LoginActivity::create([
                    'user_id' => $userId,
                    'email' => $email,
                    'ip_address' => $ip,
                    'user_agent' => substr((string) $userAgent, 0, 500),
                    'status' => $status,
                    'failure_reason' => $reason,
                    'device_info' => $this->parseDeviceInfo($userAgent),
                    'attempted_at' => now(),
                ]);
                return;
            }
        } catch (\Throwable $e) {
            // Fallback to file logging if DB is not ready
        }

        // File Security Log
        Log::channel('single')->info("SECURITY_AUDIT: [{$status}] Email: {$email} | IP: {$ip} | Reason: {$reason}");
    }

    /**
     * Parse ringkas device/browser dari User Agent
     */
    private function parseDeviceInfo(?string $userAgent): string
    {
        if (!$userAgent) {
            return 'Unknown Device';
        }

        $platform = 'Desktop';
        if (preg_match('/(android|iphone|ipad|mobile)/i', $userAgent)) {
            $platform = 'Mobile';
        }

        $browser = 'Browser';
        if (str_contains($userAgent, 'Firefox')) {
            $browser = 'Firefox';
        } elseif (str_contains($userAgent, 'Edg')) {
            $browser = 'Edge';
        } elseif (str_contains($userAgent, 'Chrome')) {
            $browser = 'Chrome';
        } elseif (str_contains($userAgent, 'Safari')) {
            $browser = 'Safari';
        }

        return "{$platform} ({$browser})";
    }
}
