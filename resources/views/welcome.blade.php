@extends('layouts.app', ['title' => 'Welcome', 'header' => 'Welcome'])

@section('content')
    <div class="card pad" style="max-width:760px">
        <div style="font-weight:900;font-size:18px">Demo UI Instalasi WiFi</div>
        <div style="color:var(--muted);margin-top:6px;line-height:1.6">
            Halaman default Laravel sudah diganti. Mulai dari <a class="small-link" href="{{ route('login') }}">Login</a>
            atau langsung ke <a class="small-link" href="{{ route('dashboard') }}">Dashboard</a>.
        </div>
    </div>
@endsection
