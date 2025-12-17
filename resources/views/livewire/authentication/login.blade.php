<div>
    {{-- Custom CSS --}}
    <style>
        /* ===============================
           PALET WARNA MUHAMMADIYAH
        =============================== */
        :root {
            --primary-color: #006A4E;   /* Hijau Muhammadiyah */
            --secondary-color: #009B77; /* Hijau pendamping */
            --accent-color: #4CAF50;    /* Hijau muda */
        }

        /* ===============================
           BACKGROUND
        =============================== */
        .auth-bg {
            background-image:
                linear-gradient(
                    rgba(0, 106, 78, 0.75),
                    rgba(0, 106, 78, 0.75)
                ),
                url('https://images.unsplash.com/photo-1541339907198-e0875662f976?q=80&w=2070&auto=format&fit=crop');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ===============================
           LOGIN CARD
        =============================== */
        .login-card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 420px;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(
                90deg,
                var(--primary-color),
                var(--secondary-color)
            );
        }

        /* ===============================
           LOGO
        =============================== */
        .logo-container img {
            height: 95px;
            margin-bottom: 1rem;
            filter: drop-shadow(0 5px 6px rgba(0,0,0,0.15));
        }

        /* ===============================
           FORM
        =============================== */
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 0.95rem;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(0, 106, 78, 0.25);
            border-color: var(--primary-color);
        }

        /* ===============================
           BUTTON
        =============================== */
        .btn-primary {
            background: linear-gradient(
                135deg,
                var(--primary-color),
                var(--secondary-color)
            );
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 106, 78, 0.35);
            background: linear-gradient(
                135deg,
                #005441,
                #008b6b
            );
        }

        /* ===============================
           LINK & TEXT
        =============================== */
        a {
            color: var(--primary-color);
        }

        a:hover {
            color: var(--secondary-color);
        }
    </style>

    <div class="auth-bg">
        <div class="login-card animate__animated animate__fadeInUp">

            {{-- Header --}}
            <div class="text-center logo-container">

                {{-- Back Button --}}
                <div class="mb-3 text-start">
                    <a href="{{ route('welcome') }}" class="text-decoration-none small">
                        <i class="bi bi-arrow-left"></i> Kembali ke Homepage
                    </a>
                </div>

                {{-- Logo Sekolah --}}
                {{-- <img src="URL_LOGO_SMK_MUHAMMADIYAH" alt="Logo SMK Muhammadiyah"> --}}

                <h4 class="fw-bold mt-2" style="color: var(--primary-color);">
                    SMK MUHAMMADIYAH
                </h4>
                <p class="text-muted small mb-4">
                    Sistem Informasi Akademik
                </p>
            </div>

            {{-- Alerts --}}
            @if (session('error'))
            <div class="alert alert-warning alert-dismissible fade show text-sm">
                <i class="bi bi-exclamation-triangle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @error('email')
            <div class="alert alert-danger alert-dismissible fade show text-sm">
                <i class="bi bi-x-circle me-2"></i>
                {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @enderror

            @error('password')
            <div class="alert alert-danger alert-dismissible fade show text-sm">
                <i class="bi bi-x-circle me-2"></i>
                {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @enderror

            {{-- Form --}}
            <form wire:submit.prevent="authenticate">

                {{-- Email --}}
                <div class="mb-3 position-relative">
                    <input type="email"
                           wire:model.blur="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Alamat Email">
                </div>

                {{-- Password --}}
                <div class="mb-3 position-relative">
                    <input type="{{ $input_type }}"
                           wire:model.blur="password"
                           class="form-control pe-5 @error('password') is-invalid @enderror"
                           placeholder="Kata Sandi">

                    <span wire:click="togglePasswordVisibility"
                          title="{{ $input_title }}"
                          class="position-absolute top-50 end-0 translate-middle-y me-3 text-muted"
                          style="cursor:pointer;">
                        <i class="{{ $icon }}"></i>
                    </span>
                </div>

                {{-- Remember Me --}}
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" wire:model="remember_me" id="rememberMe">
                    <label class="form-check-label small" for="rememberMe">
                        Ingat Saya
                    </label>
                </div>

                {{-- Button --}}
                <button class="btn btn-primary w-100 shadow-sm" type="submit">
                    Masuk Dashboard
                </button>
            </form>

            {{-- Footer --}}
            <div class="text-center mt-4">
                <p class="text-muted small" style="font-size: 0.75rem;">
                    © {{ date('Y') }} SMK Muhammadiyah
                </p>
            </div>

        </div>
    </div>
</div>
