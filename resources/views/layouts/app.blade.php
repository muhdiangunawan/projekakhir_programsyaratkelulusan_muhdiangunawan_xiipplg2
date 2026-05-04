@php
    $argonVersion = '2.0.4';
    $argonBase = "https://cdn.jsdelivr.net/npm/@creative-tim-official/argon-dashboard@{$argonVersion}";
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $title ?? 'Sistem Penginputan Data Instalasi WiFi' }}</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link href="{{ $argonBase }}/assets/css/nucleo-icons.css" rel="stylesheet">
    <link href="{{ $argonBase }}/assets/css/nucleo-svg.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link id="pagestyle" href="{{ $argonBase }}/assets/css/argon-dashboard.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/button-fix.css') }}?v={{ time() }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="g-sidenav-show bg-gray-100">
<div class="min-height-300 bg-primary position-absolute w-100"></div>

<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4" id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0 d-flex align-items-center py-2 ps-2 pe-2" href="{{ route('dashboard') }}">
            <span class="sidenav-brand-wifi" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill="#fff" d="M12 17.75a1.25 1.25 0 1 0 0-2.5 1.25 1.25 0 0 0 0 2.5Z"/>
                    <path stroke="#fff" stroke-width="1.65" stroke-linecap="round" d="M7.65 14.35a5.25 5.25 0 0 1 8.7 0"/>
                    <path stroke="#fff" stroke-width="1.65" stroke-linecap="round" d="M4.2 10.85a9.15 9.15 0 0 1 15.6 0"/>
                </svg>
            </span>
            <span class="sidenav-brand-text">Instalasi WiFi</span>
        </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse w-auto h-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav" id="sidenav-scrollbar">
            <li class="nav-item">
                <a data-nav class="nav-link" href="{{ route('dashboard') }}">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-tv-2 text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a data-nav class="nav-link" href="{{ route('instalasi.create') }}">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-plus text-success text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Input Data</span>
                </a>
            </li>
            <li class="nav-item">
                <a data-nav class="nav-link" href="{{ route('upload') }}">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-image text-info text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Upload Foto</span>
                </a>
            </li>
            <li class="nav-item">
                <a data-nav class="nav-link" href="{{ route('instalasi.index') }}">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-collection text-warning text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Data Instalasi</span>
                </a>
            </li>
            <li class="nav-item">
                <a data-nav class="nav-link" href="{{ route('teknisi.index') }}">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-single-02 text-danger text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Data Teknisi</span>
                </a>
            </li>
        </ul>
    </div>
    <div class="sidenav-footer mx-3 mt-auto pt-3">
        <div class="card card-plain shadow-none">
            <div class="card-body text-center p-3 w-100 pt-0">
                <p class="text-xs text-muted mb-0 font-weight-bold">Sistem penginputan data instalasi WiFi</p>
            </div>
        </div>
    </div>
</aside>

<main class="main-content position-relative border-radius-lg">
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" data-scroll="false">
        <div class="container-fluid py-1 px-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-white" href="{{ route('dashboard') }}">{{ $breadcrumb ?? 'Menu' }}</a></li>
                    <li class="breadcrumb-item text-sm text-white active text-capitalize" aria-current="page">{{ $header ?? ($title ?? 'Halaman') }}</li>
                </ol>
                <h6 class="font-weight-bolder text-white mb-0">{{ $header ?? ($title ?? 'Dashboard') }}</h6>
            </nav>
            <button
                class="navbar-toggler shadow-none ms-2 d-lg-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbar"
                aria-controls="navbar"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon mt-2">
                    <span class="navbar-toggler-bar bar1 bg-white"></span>
                    <span class="navbar-toggler-bar bar2 bg-white"></span>
                    <span class="navbar-toggler-bar bar3 bg-white"></span>
                </span>
            </button>
            <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
                <ul class="navbar-nav ms-md-auto justify-content-end">
                    <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
                        <a href="javascript:;" class="nav-link text-white p-0" id="iconNavbarSidenav">
                            <div class="sidenav-toggler-inner">
                                <i class="sidenav-toggler-line bg-white"></i>
                                <i class="sidenav-toggler-line bg-white"></i>
                                <i class="sidenav-toggler-line bg-white"></i>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item d-flex align-items-center pe-3">
                        <form
                            action="{{ route('logout') }}"
                            method="post"
                            class="m-0"
                            data-swal-confirm
                            data-swal-title="Yakin mau logout?"
                            data-swal-text="Anda akan keluar dari sistem."
                            data-swal-confirm-text="Ya, logout"
                        >
                            @csrf
                            <button type="submit" class="btn btn-sm btn-white mb-0">
                                <i class="fas fa-right-from-bracket me-1"></i> Logout
                            </button>
                        </form>
                    </li>
                    <li class="nav-item d-flex align-items-center">
                        <img
                            src="{{ asset('assets/user-logo.png') }}"
                            alt="Pengguna"
                            class="avatar avatar-sm rounded-circle border border-2 border-white shadow"
                            style="object-fit:cover"
                        >
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        @yield('content')
    </div>
</main>

@if (session('success'))
    <div data-flash-success="{{ session('success') }}" style="display:none"></div>
@endif

<script src="{{ $argonBase }}/assets/js/core/popper.min.js"></script>
<script src="{{ $argonBase }}/assets/js/core/bootstrap.min.js"></script>
<script src="{{ $argonBase }}/assets/js/plugins/perfect-scrollbar.min.js"></script>
<script src="{{ $argonBase }}/assets/js/plugins/smooth-scrollbar.min.js"></script>
<script src="{{ $argonBase }}/assets/js/argon-dashboard.min.js?v={{ $argonVersion }}"></script>
<script defer src="{{ asset('assets/app.js') }}"></script>
<script>
  (function () {
    function onReady(fn) {
      if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn);
      else fn();
    }

    onReady(function () {
      var win = navigator.platform.indexOf('Win') > -1;
      if (win && document.querySelector('#sidenav-scrollbar')) {
        Scrollbar.init(document.querySelector('#sidenav-scrollbar'), { damping: '0.5' });
      }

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

      document.querySelectorAll('form[data-swal-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
          if (form.dataset.swalConfirmed === '1') return;
          if (!window.Swal) {
            var fallbackMsg = form.getAttribute('data-swal-text') || 'Lanjutkan aksi ini?';
            if (confirm(fallbackMsg)) {
              form.dataset.swalConfirmed = '1';
              form.submit();
            }
            e.preventDefault();
            return;
          }
          e.preventDefault();
          var title = form.getAttribute('data-swal-title') || 'Yakin?';
          var text = form.getAttribute('data-swal-text') || 'Tindakan ini tidak bisa dibatalkan.';
          var confirmText = form.getAttribute('data-swal-confirm-text') || 'Ya, lanjut';

          Swal.fire({
            icon: 'warning',
            title: title,
            text: text,
            showCancelButton: true,
            confirmButtonText: confirmText,
            cancelButtonText: 'Batal',
            reverseButtons: true
          }).then(function (r) {
            if (r.isConfirmed) {
              form.dataset.swalConfirmed = '1';
              form.submit();
            }
          });
        });
      });
    });
  })();
</script>
@stack('scripts')
</body>
</html>
