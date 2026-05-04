@php
    $argonVersion = '2.0.4';
    $argonBase = "https://cdn.jsdelivr.net/npm/@creative-tim-official/argon-dashboard@{$argonVersion}";
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login - Sistem Penginputan Data Instalasi WiFi</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link href="{{ $argonBase }}/assets/css/argon-dashboard.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Tema selaras aplikasi: maroon/hitam + merah + hijau status */
        :root {
            --login-red: #dc2626;
            --login-red-dark: #b91c1c;
            --login-red-light: #ef4444;
            --login-gradient: linear-gradient(135deg, #b91c1c 0%, #dc2626 55%, #ef4444 100%);
            --login-success: #22c55e;
            --login-text: #0f172a;
            --login-muted: #64748b;
        }

        html, body {
            min-height: 100%;
            margin: 0;
        }

        body {
            font-family: "Open Sans", sans-serif;
        }

        /* id + kelas = specificity di atas Bootstrap/Argon */
        #login-app.login-page {
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-sizing: border-box;
            padding: clamp(1rem, 4vw, 2rem);
            background:
                radial-gradient(800px 520px at 14% 42%, rgba(220, 38, 38, 0.14) 0%, transparent 52%),
                linear-gradient(108deg, #4a1018 0%, #2c1218 32%, #161214 62%, #0a0a0c 100%);
        }

        #login-app .login-card {
            width: min(960px, 100%);
            max-width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-radius: 1.375rem;
            overflow: hidden;
            box-sizing: border-box;
            flex-shrink: 0;
            box-shadow:
                0 1.5rem 3rem rgba(0, 0, 0, 0.55),
                0 0 0 1px rgba(220, 38, 38, 0.18);
            margin: 0 auto;
            max-width: 90vw;
            width: min(960px, 95vw);
        }

        .login-hero {
            padding: 2.75rem 2.5rem;
            color: #fff;
            background: rgba(18, 12, 14, 0.52);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-hero h2 {
            margin: 0;
            font-size: clamp(1.5rem, 3.5vw, 1.85rem);
            font-weight: 700;
            line-height: 1.35;
            letter-spacing: 0.02em;
            text-shadow: 0 2px 24px rgba(0, 0, 0, 0.25);
        }

        .login-wifi {
            margin-top: 1.75rem;
            display: flex;
            align-items: flex-end;
            gap: 0.875rem;
        }

        .login-router {
            width: 7.5rem;
            height: 4.375rem;
            border-radius: 1.125rem;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.22);
            position: relative;
        }

        .login-router::before {
            content: "";
            position: absolute;
            left: 1.125rem;
            top: 1.125rem;
            width: 0.625rem;
            height: 0.625rem;
            border-radius: 50%;
            background: var(--login-success);
            box-shadow: 0 0 0 6px rgba(34, 197, 94, 0.28);
        }

        .login-antenna {
            width: 0.5rem;
            height: 2.875rem;
            border-radius: 0.625rem;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transform: translateY(-0.625rem);
        }

        #login-app .login-form-side {
            background: #fff;
            /* Banyak ruang atas & kiri agar header (ikon + “Instalasi WiFi”) tidak mepet sudut */
            padding: 3.5rem 2.5rem 2.75rem 5.75rem;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            box-sizing: border-box;
        }

        #login-app .login-form-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem 0 1.35rem 1.75rem;
        }

        .login-brand-badge {
            width: 2.75rem;
            height: 2.75rem;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--login-gradient);
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.42);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-brand-badge svg {
            display: block;
        }

        .login-form-brand-title {
            margin: 0;
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--login-text);
            line-height: 1.25;
            letter-spacing: -0.01em;
        }

        #login-app .login-form-divider {
            border: none;
            height: 1px;
            background: #e9ecef;
            margin: 0 0 1.375rem;
            opacity: 1;
        }

        #login-app .login-form-side h3 {
            margin: 0 0 1.25rem;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--login-text);
        }

        #login-app .login-form-side .form-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--login-muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 0.35rem;
        }

        #login-app .login-form-side .form-control {
            border-radius: 0.5rem;
            border: 1px solid #e9ecef;
            font-size: 0.9375rem;
            padding: 0.65rem 0.875rem;
        }

        #login-app .login-form-side .form-control:focus {
            border-color: var(--login-red);
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.2);
        }

        #login-app .login-form-side .form-control::placeholder {
            color: #adb5bd;
        }

        .btn-login-argon {
            margin-top: 1.5rem;
            width: 100%;
            padding: 0.85rem 1rem;
            font-size: 1rem;
            font-weight: 700;
            color: #fff !important;
            border: none;
            border-radius: 0.5rem;
            background: var(--login-red);
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.45);
            transition: background-color 0.15s ease, transform 0.08s ease, box-shadow 0.15s ease;
        }

        .btn-login-argon:hover {
            color: #fff !important;
            background: var(--login-red-light);
            box-shadow: 0 6px 20px rgba(220, 38, 38, 0.5);
        }

        .btn-login-argon:active {
            transform: translateY(1px);
        }

        .login-alert {
            border-radius: 0.5rem;
            padding: 0.875rem 1rem;
            margin-bottom: 1rem;
            background: #fff5f5;
            border: 1px solid #feb2b2;
            color: #c53030;
            font-size: 0.875rem;
        }

        .login-alert strong {
            display: block;
            margin-bottom: 0.25rem;
            font-weight: 800;
        }

        @media (max-width: 767.98px) {
            #login-app.login-page {
                padding: 1rem;
            }

            #login-app .login-card {
                grid-template-columns: 1fr;
                border-radius: 1.25rem;
                width: 100%;
                max-width: none;
            }

            .login-hero {
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.12);
                padding: 2rem 1.5rem;
            }

            #login-app .login-form-side {
                padding: 2.75rem 1.5rem 2.25rem 2.75rem;
            }

            #login-app .login-form-brand {
                padding: 0.625rem 0 1.25rem 1.25rem;
            }
        }
    </style>
</head>
<body>
<div id="login-app" class="login-page">
    <div class="login-card" role="region" aria-label="Login">
        <div class="login-hero">
            <h2>Sistem Penginputan Data<br>Instalasi WiFi</h2>
            <div class="login-wifi" aria-hidden="true">
                <div class="login-antenna"></div>
                <div class="login-router"></div>
                <div class="login-antenna"></div>
            </div>
        </div>
        <div class="login-form-side">
            <div class="login-form-brand">
                <span class="login-brand-badge" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill="#fff" d="M12 17.75a1.25 1.25 0 1 0 0-2.5 1.25 1.25 0 0 0 0 2.5Z"/>
                        <path stroke="#fff" stroke-width="1.65" stroke-linecap="round" d="M7.65 14.35a5.25 5.25 0 0 1 8.7 0"/>
                        <path stroke="#fff" stroke-width="1.65" stroke-linecap="round" d="M4.2 10.85a9.15 9.15 0 0 1 15.6 0"/>
                    </svg>
                </span>
                <p class="login-form-brand-title">Instalasi WiFi</p>
            </div>
            <hr class="login-form-divider">
            <h3>Masuk</h3>
            @if ($errors->any())
                <div class="login-alert" role="alert">
                    <strong>Login gagal</strong>
                    {{ $errors->first('auth') }}
                </div>
            @endif
            <form action="{{ route('login.submit') }}" method="post" autocomplete="off">
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input
                        id="username"
                        class="form-control"
                        name="username"
                        value=""
                        placeholder="Masukkan username"
                        autocomplete="off"
                        required
                    >
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input
                        id="password"
                        class="form-control"
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="new-password"
                        required
                    >
                </div>
                <button type="submit" class="btn btn-login-argon">Masuk</button>
            </form>
        </div>
    </div>
</div>

@if (session('success'))
    <div data-flash-success="{{ session('success') }}" style="display:none"></div>
@endif

<script>
  (function () {
    function onReady(fn) {
      if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn);
      else fn();
    }
    onReady(function () {
      var ok = document.querySelector('[data-flash-success]');
      if (ok && window.Swal) {
        Swal.fire({
          icon: 'success',
          title: ok.getAttribute('data-flash-success') || 'Berhasil',
          timer: 1800,
          showConfirmButton: false,
          timerProgressBar: true
        });
      }
    });
  })();
</script>
</body>
</html>
