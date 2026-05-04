@extends('layouts.app', ['title' => 'Dashboard', 'header' => 'Dashboard', 'breadcrumb' => 'Menu'])

@section('content')
    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold text-muted">Total Instalasi</p>
                                <h5 class="font-weight-bolder mb-0">{{ $stats['installations'] }}</h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-primary shadow-primary text-center rounded-circle">
                                <i class="ni ni-collection text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold text-muted">Total Foto</p>
                                <h5 class="font-weight-bolder mb-0">{{ $stats['photos'] }}</h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-info shadow-info text-center rounded-circle">
                                <i class="ni ni-image text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-12 mb-4">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold text-muted">Total Teknisi</p>
                                <h5 class="font-weight-bolder mb-0">{{ $stats['technicians'] }}</h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-danger shadow-danger text-center rounded-circle">
                                <i class="ni ni-single-02 text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Kolom kiri: Statistik Instalasi (grafik garis gelap) — sebelumnya di kanan --}}
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow dashboard-stat-chart-wrap h-100">
                <div class="card-body p-4 dashboard-stat-chart-inner">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-3">
                        <div>
                            <p class="text-xs text-uppercase font-weight-bold mb-1 dashboard-stat-chart-kicker">Ringkasan</p>
                            <h5 class="text-white mb-0 font-weight-bolder">Statistik instalasi</h5>
                        </div>
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            <a class="btn btn-sm btn-primary mb-0" href="{{ route('instalasi.create') }}">Input Data</a>
                        </div>
                    </div>
                    <div style="height: 280px; position: relative;">
                        <canvas id="dashboardInstallationChart" aria-label="Grafik instalasi per periode"></canvas>
                    </div>
                </div>
            </div>
            <script type="application/json" id="dash-data-month">@json($chart)</script>
        </div>

        {{-- Kolom kanan: Data instalasi terbaru — sebelumnya di kiri --}}
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header pb-0">
                    <h6 class="mb-0">Data Instalasi Terbaru</h6>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive table-sticky-header" style="max-height: 360px;">
                        <table class="table align-items-center mb-0" aria-label="Data Instalasi Terbaru">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">No</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Alamat</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tanggal</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($recent as $i => $row)
                                <tr>
                                    <td class="text-sm text-center">{{ $i + 1 }}</td>
                                    <td class="text-sm font-weight-bold">{{ $row->customer_name }}</td>
                                    <td class="text-sm text-muted">{{ $row->address }}</td>
                                    <td class="text-sm">{{ optional($row->installation_date)->format('d M Y') }}</td>
                                    <td class="text-sm">
                                        <a class="btn btn-sm btn-primary mb-0" href="{{ route('instalasi.show', $row) }}">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-sm text-muted text-center py-4">Belum ada data. Input dulu di menu <strong>Input Data</strong>.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .dashboard-stat-chart-wrap {
            background: linear-gradient(145deg, #3d0f14 0%, #1f1216 48%, #0e0e10 100%);
            border-radius: 1rem;
        }
        .dashboard-stat-chart-inner {
            background: transparent;
        }
        .dashboard-stat-chart-kicker {
            color: rgba(148, 163, 184, 0.95);
            letter-spacing: 0.06em;
        }
    </style>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    (function () {
        function onReady(fn) {
            if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn);
            else fn();
        }

        onReady(function () {
            var canvas = document.getElementById('dashboardInstallationChart');
            if (!canvas || typeof Chart === 'undefined') return;

            var monthRaw = document.getElementById('dash-data-month');
            var monthData = monthRaw ? JSON.parse(monthRaw.textContent) : [];

            var ctx = canvas.getContext('2d');
            var gradient = ctx.createLinearGradient(0, 0, 0, 280);
            gradient.addColorStop(0, 'rgba(220, 38, 38, 0.42)');
            gradient.addColorStop(0.5, 'rgba(220, 38, 38, 0.12)');
            gradient.addColorStop(1, 'rgba(220, 38, 38, 0)');

            function buildChartConfig(rows) {
                var labels = rows.map(function (r) { return r.label; });
                var values = rows.map(function (r) { return r.value; });
                var maxVal = Math.max.apply(null, values.concat([0]));
                var suggestedMax = maxVal < 5 ? 5 : maxVal + Math.max(1, Math.ceil(maxVal * 0.15));

                return {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Instalasi',
                            data: values,
                            borderColor: '#dc2626',
                            backgroundColor: gradient,
                            borderWidth: 3,
                            fill: true,
                            tension: 0.42,
                            pointRadius: 0,
                            pointHoverRadius: 5,
                            pointHoverBackgroundColor: '#dc2626',
                            pointHoverBorderColor: '#fff',
                            pointHoverBorderWidth: 2,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { intersect: false, mode: 'index' },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: 'rgba(15, 23, 42, 0.94)',
                                titleColor: '#f8fafc',
                                bodyColor: '#e2e8f0',
                                borderColor: 'rgba(220, 38, 38, 0.45)',
                                borderWidth: 1,
                                padding: 12,
                                displayColors: true,
                                callbacks: {
                                    title: function (items) {
                                        return items.length ? String(items[0].label) : '';
                                    },
                                    label: function (item) {
                                        return ' ' + item.parsed.y + ' instalasi';
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    color: 'rgba(148, 163, 184, 0.12)',
                                    drawBorder: false
                                },
                                ticks: {
                                    color: 'rgba(203, 213, 225, 0.85)',
                                    maxRotation: 45,
                                    minRotation: 0,
                                    font: { size: 11 }
                                }
                            },
                            y: {
                                beginAtZero: true,
                                suggestedMax: suggestedMax,
                                grid: {
                                    color: 'rgba(148, 163, 184, 0.15)',
                                    borderDash: [4, 4],
                                    drawBorder: false
                                },
                                ticks: {
                                    color: 'rgba(203, 213, 225, 0.8)',
                                    precision: 0,
                                    font: { size: 11 }
                                }
                            }
                        }
                    }
                };
            }

            new Chart(ctx, buildChartConfig(monthData));
        });
    })();
</script>
@endpush
