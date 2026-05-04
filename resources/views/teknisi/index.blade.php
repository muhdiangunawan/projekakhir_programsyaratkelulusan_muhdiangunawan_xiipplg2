@extends('layouts.app', ['title' => 'Data Teknisi', 'header' => 'Data Teknisi'])

@section('content')
    <div class="card shadow-sm app-content-card mb-3">
        <div class="card-body py-3">
            <div class="page-toolbar">
                <form method="get" action="{{ route('teknisi.index') }}" class="page-toolbar__form" role="search">
                    <div class="page-toolbar__search">
                        <div class="search">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" aria-hidden="true">
                                <path d="M10.5 3a7.5 7.5 0 1 0 4.56 13.47l3.49 3.49 1.41-1.41-3.49-3.49A7.5 7.5 0 0 0 10.5 3Zm0 2a5.5 5.5 0 1 1 0 11 5.5 5.5 0 0 1 0-11Z" fill="#64748b"/>
                            </svg>
                            <input name="q" value="{{ $q ?? '' }}" placeholder="Cari nama/email..." aria-label="Cari teknisi">
                            <button class="btn" type="submit">Cari</button>
                        </div>
                    </div>
                    @if(($q ?? '') !== '')
                        <a class="btn page-toolbar__reset" href="{{ route('teknisi.index') }}">Reset</a>
                    @endif
                </form>
                <a class="btn primary page-toolbar__cta" href="{{ route('teknisi.create') }}">Tambah Teknisi</a>
            </div>

            @if (session('success'))
                <div class="alert alert-success text-sm mt-3 mb-0 py-2" role="alert">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger text-sm mt-3 mb-0 py-2" role="alert">{{ $errors->first() }}</div>
            @endif
        </div>
    </div>

    <div class="card shadow-sm app-content-card overflow-hidden">
        <div class="table-responsive table-sticky-header" style="max-height: 360px;">
            <table class="table table-hover align-items-center mb-0" aria-label="Data Teknisi">
                <thead class="table-light">
                <tr>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center" scope="col" style="width:70px">No</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Nama</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Email</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col" style="width:120px">Dibuat</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end" scope="col" style="min-width:180px">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse($rows as $i => $row)
                    <tr>
                        <td class="text-sm text-dark text-center">{{ ($rows->firstItem() ?? 0) + $i }}</td>
                        <td class="text-sm font-weight-bold text-dark">{{ $row->name }}</td>
                        <td class="text-sm" style="color:#8898aa">{{ $row->email }}</td>
                        <td class="text-sm text-dark text-nowrap">{{ optional($row->created_at)->format('d M Y') }}</td>
                        <td class="text-end">
                            <div class="table-actions-row justify-content-end">
                                <a class="btn" href="{{ route('teknisi.edit', $row) }}">Edit</a>
                                <form
                                    action="{{ route('teknisi.destroy', $row) }}"
                                    method="post"
                                    data-swal-confirm
                                    data-swal-title="Hapus teknisi?"
                                    data-swal-text="Teknisi yang sudah dipakai di data instalasi tidak bisa dihapus."
                                    data-swal-confirm-text="Ya, hapus"
                                >
                                    @csrf
                                    <button class="btn" type="submit" style="border-color:#fecaca;color:#9f1239">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-sm py-4 text-center" style="color:#8898aa">Belum ada teknisi. Klik <strong>Tambah Teknisi</strong>.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $rows->links() }}
    </div>
@endsection
