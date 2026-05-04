@extends('layouts.app', ['title' => 'Detail Instalasi', 'header' => 'Detail Instalasi'])

@section('content')
    <div class="grid-2">
        <div class="card shadow-sm app-content-card">
            <div class="card-body p-4">
                <h6 class="font-weight-bolder text-dark mb-3">Detail Instalasi</h6>

                <div class="d-grid gap-3">
                    <div>
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color:#8898aa">Nama Pelanggan</div>
                        <div class="font-weight-bold text-dark">{{ $item->customer_name }}</div>
                    </div>
                    <div>
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color:#8898aa">Alamat</div>
                        <div class="text-dark">{{ $item->address }}</div>
                    </div>
                    <div class="row-2">
                        <div>
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="color:#8898aa">Tanggal Instalasi</div>
                            <div class="text-dark">{{ optional($item->installation_date)->format('d M Y') }}</div>
                        </div>
                        <div>
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="color:#8898aa">Teknisi</div>
                            <div class="text-dark">{{ optional($item->technician)->name ?? '-' }}</div>
                        </div>
                    </div>
                    <div>
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color:#8898aa">Tiang ODP</div>
                        <div class="text-dark lh-base">{{ $item->notes ?: '-' }}</div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 justify-content-end mt-4">
                    <a class="btn" href="{{ route('instalasi.index') }}">Kembali</a>
                    <a class="btn" href="{{ route('instalasi.edit', $item) }}">Edit</a>
                    <a class="btn" href="{{ route('laporan.instalasi', $item) }}">Download Laporan (PDF)</a>
                    <a class="btn primary" href="{{ route('upload', ['installation_id' => $item->id]) }}">Upload Foto</a>
                </div>
            </div>
        </div>

        <div class="card shadow-sm app-content-card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap mb-2">
                    <div>
                        <h6 class="font-weight-bolder text-dark mb-1">Foto Dokumentasi</h6>
                        <p class="text-sm mb-0" style="color:#8898aa">Foto yang sudah diunggah.</p>
                    </div>
                    <span class="badge">{{ $item->photos->count() }} foto</span>
                </div>

                <div class="thumbs mt-3">
                    @forelse($item->photos as $p)
                        <div class="thumb">
                            <img alt="{{ $p->original_name ?? 'Foto' }}" src="{{ asset('storage/'.$p->path) }}">
                            <div class="meta">
                                <div class="font-weight-bold" style="color:#32325d">{{ $p->original_name ?? 'foto' }}</div>
                                <div class="text-xs" style="color:#8898aa">Dokumentasi instalasi</div>
                            </div>
                        </div>
                    @empty
                        <div class="border border-dashed rounded p-4 text-center text-sm w-100" style="color:#8898aa;border-color:#dee2e6!important">
                            Belum ada foto. Klik tombol <strong>Upload Foto</strong> untuk menambahkan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
