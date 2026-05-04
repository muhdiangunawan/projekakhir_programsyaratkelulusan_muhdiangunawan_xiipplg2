@extends('layouts.app', ['title' => 'Input Data Instalasi', 'header' => 'Input Data Instalasi'])

@section('content')
    <div class="card shadow-sm app-content-card" style="max-width:820px">
        
            @if ($errors->any())
                <div class="alert alert-danger text-sm mb-4 py-3" role="alert">
                    <strong>Validasi gagal</strong><br>
                    {{ $errors->first() }}
                </div>
            @endif

            <form class="form" action="{{ route('instalasi.store') }}" method="post">
                @csrf
                <div class="row-2">
                    <div class="field">
                        <label for="nama">Nama Pelanggan</label>
                        <input id="nama" class="control" name="customer_name" value="{{ old('customer_name') }}" placeholder="Nama pelanggan" required>
                    </div>
                    <div class="field">
                        <label for="tanggal">Tanggal Instalasi</label>
                        <input id="tanggal" class="control" name="installation_date" type="date" value="{{ old('installation_date', now()->toDateString()) }}" required>
                    </div>
                </div>

                <div class="field">
                    <label for="alamat">Alamat</label>
                    <input id="alamat" class="control" name="address" value="{{ old('address') }}" placeholder="Alamat lengkap" required>
                </div>

                <div class="row-2">
                    <div class="field">
                        <label for="teknisi1">Teknisi</label>
                        <select id="teknisi1" class="control" name="technician_id" required>
                            <option value="">Pilih teknisi</option>
                            @foreach($technicians as $t)
                                <option value="{{ $t->id }}" @selected((string)old('technician_id') === (string)$t->id)>{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label for="catatan">Tiang ODP</label>
                    <textarea id="catatan" class="control" name="notes" rows="4" placeholder="Tiang ODP">{{ old('notes') }}</textarea>
                </div>

                <div class="d-flex flex-wrap gap-2 justify-content-end pt-2">
                    <a class="btn" href="{{ route('dashboard') }}">Batal</a>
                    <button class="btn primary" type="submit">Simpan & Upload Foto</button>
                </div>
            </form>
        </div>
    </div>
@endsection
