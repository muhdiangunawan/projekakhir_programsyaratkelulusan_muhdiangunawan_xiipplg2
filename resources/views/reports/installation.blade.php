<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Instalasi</title>
    <style>
        @page { margin: 24px 28px; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #0f172a; background: #ffffff; }
        .header {
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 14px 16px;
            background: #ffffff;
            position: relative;
            overflow: hidden;
        }
        .header:before{
            content:"";
            position:absolute;
            left:0; top:0; right:0;
            height:6px;
            background: #c1121f;
        }
        .title { font-size: 16px; font-weight: 800; margin: 0; padding-top: 4px; }
        .sub { margin: 4px 0 0; color: #64748b; font-size: 11px; }
        .meta {
            margin-top: 10px;
            font-size: 10px;
            color: #64748b;
        }
        .meta b { color: #0f172a; }
        .section { margin-top: 14px; }
        .card {
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 14px 16px;
            background: #fff;
        }
        .section-title{
            font-size: 12px;
            font-weight: 800;
            margin: 0 0 10px 0;
        }
        .section-title:after{
            content:"";
            display:block;
            margin-top:6px;
            width: 56px;
            height: 3px;
            background: #c1121f;
            border-radius: 999px;
        }
        .grid { width: 100%; border-collapse: collapse; }
        .grid td { padding: 7px 0; vertical-align: top; }
        .label { color: #64748b; width: 140px; }
        .value { font-weight: 700; }
        .muted { color: #64748b; }

        .photos .note { font-size: 11px; color: #64748b; margin-bottom: 10px; }
        .photo-table { width: 100%; border-collapse: separate; border-spacing: 10px 10px; }
        .photo-cell { width: 50%; vertical-align: top; }
        .photo-box{
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 10px;
            background: #ffffff;
        }
        .photo-box img { width: 100%; height: 170px; object-fit: cover; border-radius: 10px; border: 1px solid #eef2f7; }
        .caption { margin-top: 8px; font-size: 10px; color: #64748b; }
        .page-break { page-break-before: always; }
        .footer { margin-top: 16px; font-size: 10px; color: #64748b; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <p class="title">Laporan Dokumentasi Instalasi</p>
        <p class="sub">Sistem Penginputan Data Instalasi WiFi</p>
        <div class="meta">
            Dicetak: <b>{{ now()->format('d M Y H:i') }}</b>
        </div>
    </div>

    <div class="section card">
        <p class="section-title">Detail Instalasi</p>
        <table class="grid" aria-label="Detail Instalasi">
            <tr>
                <td class="label">Nama Pelanggan</td>
                <td class="value">{{ $item->customer_name }}</td>
            </tr>
            <tr>
                <td class="label">Alamat</td>
                <td>{{ $item->address }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Instalasi</td>
                <td class="value">{{ optional($item->installation_date)->format('d M Y') }}</td>
            </tr>
            <tr>
                <td class="label">Teknisi</td>
                <td class="value">{{ optional($item->technician)->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Tiang ODP</td>
                <td>{{ $item->notes ?: '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="section card photos">
        <p class="section-title">Foto Dokumentasi</p>
        <div class="note">{{ $item->photos->count() }} foto</div>

        @if($item->photos->count() === 0)
            <div class="muted">Belum ada foto.</div>
        @else
            @php($rows = $item->photos->chunk(2))
            @foreach($rows as $rIndex => $pair)
                @if($rIndex > 0 && $rIndex % 4 === 0)
                    <div class="page-break"></div>
                @endif
                <table class="photo-table" aria-label="Foto Dokumentasi">
                    <tr>
                        @foreach($pair as $p)
                            @php($abs = public_path('storage/'.$p->path))
                            <td class="photo-cell">
                                <div class="photo-box">
                                    @if(is_file($abs))
                                        <img src="{{ $abs }}" alt="{{ $p->original_name ?? 'Foto' }}">
                                    @else
                                        <div class="muted">File tidak ditemukan: {{ 'storage/'.$p->path }}</div>
                                    @endif
                                    <div class="caption">{{ $p->original_name ?? '-' }}</div>
                                </div>
                            </td>
                        @endforeach
                        @if($pair->count() === 1)
                            <td class="photo-cell"></td>
                        @endif
                    </tr>
                </table>
            @endforeach
        @endif
    </div>

    <div class="footer">
        Sistem Penginputan Data Instalasi WiFi
    </div>
</body>
</html>

