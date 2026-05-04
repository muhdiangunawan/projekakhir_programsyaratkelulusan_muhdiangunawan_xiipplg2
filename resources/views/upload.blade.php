@extends('layouts.app', ['title' => 'Upload Foto Dokumentasi', 'header' => 'Upload Foto Dokumentasi'])

@section('content')
    <div class="grid-2">
        <div class="card shadow-sm app-content-card">
            <div class="card-body p-4">
                <h6 class="mb-1 text-dark font-weight-bold">Upload Foto</h6>
                <p class="text-sm mb-4" style="color:#8898aa">Pilih instalasi lalu unggah foto (max 5MB per foto).</p>

                @if ($errors->any())
                    <div class="alert alert-danger text-sm mb-4 py-3" role="alert">
                        <strong>Upload gagal</strong><br>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('upload.store') }}" method="post" enctype="multipart/form-data" class="form">
                    @csrf
                    <div class="field">
                        <label for="installation_id">Data Instalasi</label>
                        <select id="installation_id" class="control" name="installation_id" required
                                onchange="window.location='{{ route('upload') }}?installation_id='+this.value">
                            <option value="">Pilih instalasi...</option>
                            @foreach($installations as $it)
                                <option value="{{ $it->id }}" @selected(optional($selected)->id === $it->id)>
                                    #{{ $it->id }} - {{ $it->customer_name }} ({{ optional($it->installation_date)->format('d M Y') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="dropzone" data-dropzone>
                        <svg viewBox="0 0 24 24" width="46" height="46" fill="none" aria-hidden="true">
                            <path d="M12 3l4 4h-3v7h-2V7H8l4-4Z" fill="#dc2626"/>
                            <path d="M5 19h14v2H5v-2Z" fill="#94a3b8"/>
                        </svg>
                        <div class="font-weight-bold text-dark">Pilih Foto</div>
                        <div class="text-sm" style="color:#8898aa">PNG/JPG maksimal 5MB</div>
                        <label class="btn primary mb-0" style="display:inline-flex;align-items:center;gap:8px">
                            <span>Unggah</span>
                            <input data-upload-input name="photos[]" type="file" accept="image/*" multiple style="display:none" required>
                        </label>
                    </div>

                    <div class="d-flex justify-content-end pt-3">
                        <button class="btn primary" type="submit">Simpan Foto</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm app-content-card">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap mb-2">
                    <div>
                        <h6 class="mb-1 text-dark font-weight-bold">Preview</h6>
                        <p class="text-sm mb-0" style="color:#8898aa">Preview file yang dipilih + foto yang sudah tersimpan.</p>
                    </div>
                    @if($selected)
                        <a class="btn mb-0" href="{{ route('instalasi.show', $selected) }}">Detail</a>
                    @else
                        <a class="btn mb-0" href="{{ route('instalasi.index') }}">Lihat Data</a>
                    @endif
                </div>

                <div class="thumbs" data-upload-thumbs style="margin-top:14px;max-height:60vh;overflow-y:auto;padding-right:8px;scrollbar-width:thin">
                    <style>
                        .thumbs::-webkit-scrollbar {
                            width: 6px;
                        }
                        .thumbs::-webkit-scrollbar-track {
                            background: #f1f5f9;
                            border-radius: 3px;
                        }
                        .thumbs::-webkit-scrollbar-thumb {
                            background: #cbd5e1;
                            border-radius: 3px;
                        }
                        .thumbs::-webkit-scrollbar-thumb:hover {
                            background: #94a3b1;
                        }
                    </style>
                    @if($selected && $selected->photos->count())
                        @foreach($selected->photos as $p)
                            <div class="thumb">
                                <img alt="{{ $p->original_name ?? 'Foto' }}" src="{{ asset('storage/'.$p->path) }}">
                                <div class="meta d-flex align-items-center justify-content-between gap-2">
                                    <div class="min-w-0">
                                        <div class="font-weight-bold text-truncate" style="color:#32325d;max-width:140px">
                                            {{ $p->original_name ?? 'foto' }}
                                        </div>
                                        <div class="text-xs" style="color:#8898aa">{{ $p->size ? round($p->size/1024) : '-' }} KB</div>
                                    </div>
                                    <form action="{{ route('upload.destroy', $p) }}" method="post" class="m-0">
                                        @csrf
                                        <button class="btn" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="border border-dashed rounded p-4 text-center text-sm" style="color:#8898aa;border-color:#dee2e6!important">
                            Belum ada foto tersimpan. Pilih instalasi, lalu unggah foto.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
