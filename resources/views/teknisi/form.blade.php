@extends('layouts.app', [
    'title' => $mode === 'edit' ? 'Edit Teknisi' : 'Tambah Teknisi',
    'header' => $mode === 'edit' ? 'Edit Teknisi' : 'Tambah Teknisi'
])

@section('content')
    <div class="card shadow-sm app-content-card" style="max-width:760px">
        <div class="card-body p-4">
            @if ($errors->any())
                <div class="alert alert-danger text-sm mb-4 py-3" role="alert">
                    <strong>Validasi gagal</strong><br>
                    {{ $errors->first() }}
                </div>
            @endif

            <form class="form" action="{{ $mode === 'edit' ? route('teknisi.update', $item) : route('teknisi.store') }}" method="post">
                @csrf

                <div class="row-2">
                    <div class="field">
                        <label for="nama">Nama</label>
                        <input id="nama" class="control" name="name" value="{{ old('name', $item->name) }}" placeholder="Nama teknisi" required>
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" class="control" name="email" value="{{ old('email', $item->email) }}" placeholder="email@contoh.com" required>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 justify-content-end pt-2">
                    <a class="btn" href="{{ route('teknisi.index') }}">Batal</a>
                    <button class="btn primary" type="submit">{{ $mode === 'edit' ? 'Simpan Perubahan' : 'Simpan' }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection
