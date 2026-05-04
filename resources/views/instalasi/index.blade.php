@extends('layouts.app', ['title' => 'Data Instalasi', 'header' => 'Data Instalasi'])

@section('content')
    <div class="card shadow-sm app-content-card mb-3">
        <div class="card-body py-3">
            <div class="page-toolbar">
                <div class="page-toolbar__lead">
                    <form action="{{ route('instalasi.index') }}" method="get" class="search" role="search">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" aria-hidden="true">
                            <path d="M10.5 3a7.5 7.5 0 1 0 4.56 13.47l3.49 3.49 1.41-1.41-3.49-3.49A7.5 7.5 0 0 0 10.5 3Zm0 2a5.5 5.5 0 1 1 0 11 5.5 5.5 0 0 1 0-11Z" fill="#64748b"/>
                        </svg>
                        <input name="q" value="{{ $q ?? '' }}" placeholder="Cari nama/alamat/teknisi..." aria-label="Cari">
                        <button class="btn" type="submit">Cari</button>
                        @if(!empty($q))
                            <a class="btn" href="{{ route('instalasi.index') }}">Reset</a>
                        @endif
                    </form>
                </div>
                <div class="page-toolbar__actions">
                    <a class="btn" href="{{ route('upload') }}">Upload Foto</a>
                    <a class="btn primary" href="{{ route('instalasi.create') }}">Input Data</a>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success text-sm mt-3 mb-0 py-2" role="alert">{{ session('success') }}</div>
            @endif
        </div>
    </div>

    <div class="card shadow-sm app-content-card overflow-hidden">
        <div class="table-responsive table-sticky-header" style="max-height: 360px;">
            <table class="table table-hover align-items-center mb-0" aria-label="Data Instalasi">
                <thead class="table-light">
                <tr>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center" scope="col" style="width:48px">No</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Nama Pelanggan</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Alamat</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col" style="width:110px">Tanggal</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col" style="width:120px">Teknisi</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Tiang ODP</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end" scope="col" style="min-width:260px;width:1%">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @foreach($rows as $i => $row)
                    <tr>
                        <td class="text-sm text-dark text-center">{{ ($rows->currentPage() - 1) * $rows->perPage() + $i + 1 }}</td>
                        <td class="text-sm font-weight-bold text-dark">{{ $row->customer_name }}</td>
                        <td class="text-sm" style="color:#8898aa">{{ \Illuminate\Support\Str::limit($row->address, 48, '…') }}</td>
                        <td class="text-sm text-dark text-nowrap">{{ optional($row->installation_date)->format('d M Y') }}</td>
                        <td class="text-sm text-nowrap" style="color:#8898aa">{{ optional($row->technician)->name ?? '-' }}</td>
                        <td class="text-sm" style="color:#8898aa">{{ \Illuminate\Support\Str::limit((string)($row->notes ?? ''), 40, '…') ?: '-' }}</td>
                        <td class="text-end">
                            <div class="table-actions-row justify-content-end">
                                <a class="btn" href="{{ route('instalasi.show', $row) }}">Detail</a>
                                <a class="btn" href="{{ route('instalasi.edit', $row) }}">Edit</a>
                                <a class="btn" href="{{ route('upload', ['installation_id' => $row->id]) }}">Foto</a>
                                <form
                                    action="{{ route('instalasi.destroy', $row) }}"
                                    method="post"
                                    data-swal-confirm
                                    data-swal-title="Hapus data instalasi?"
                                    data-swal-text="Foto dokumentasi juga akan ikut terhapus."
                                    data-swal-confirm-text="Ya, hapus"
                                >
                                    @csrf
                                    <button class="btn" type="submit" style="border-color:#fecaca;color:#9f1239">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $rows->links() }}
    </div>
@endsection
