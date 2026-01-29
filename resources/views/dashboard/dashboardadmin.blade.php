@extends('layouts.admin.tabler')
@section('content')

<div class="page-header d-print-none">
    <div class="container-xl">
        <h2 class="page-title">Dashboard</h2>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        {{-- QUICK STATS --}}
        <div class="row row-cards">

            {{-- Karyawan Hadir (ICON: ti ti-user-check) --}}
            <div class="col-sm-6 col-lg-3">
    <div class="card card-sm">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <span class="bg-primary text-white avatar">
                    <ion-icon name="person-circle-outline" style="font-size:28px"></ion-icon>
                </span>
                <div class="ms-3">
                    <div class="font-weight-medium">{{ $hadir_hari_ini ?? 0 }}</div>
                    <div class="text-muted">Karyawan Hadir</div>
                </div>
            </div>
        </div>
    </div>
</div>

            {{-- Karyawan Terlambat (ICON: ti ti-clock-exclamation) --}}
            <div class="col-sm-6 col-lg-3">
    <div class="card card-sm">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <span class="bg-danger text-white avatar">
                    <ion-icon name="alarm-outline" style="font-size:28px"></ion-icon>
                </span>
                <div class="ms-3">
                    <div class="font-weight-medium">{{ $terlambat_hari_ini ?? 0 }}</div>
                    <div class="text-muted">Karyawan Terlambat</div>
                </div>
            </div>
        </div>
    </div>
</div>
            {{-- Karyawan Sakit/Izin (ICON: ti ti-ambulance) --}}
            <div class="col-sm-6 col-lg-3">
    <div class="card card-sm">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <span class="bg-warning text-white avatar">
                    <ion-icon name="medkit-outline" style="font-size:28px"></ion-icon>
                </span>
                <div class="ms-3">
                    <div class="font-weight-medium">{{ $izin_hari_ini ?? 0 }}</div>
                    <div class="text-muted">Karyawan Sakit/Izin</div>
                </div>
            </div>
        </div>
    </div>
</div>

            {{-- Karyawan Cuti (ICON: ti ti-plane-departure) --}}
            <div class="col-sm-6 col-lg-3">
    <div class="card card-sm">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <span class="bg-info text-white avatar">
                    <ion-icon name="airplane-outline" style="font-size:28px"></ion-icon>
                </span>
                <div class="ms-3">
                    <div class="font-weight-medium">{{ $cuti_hari_ini ?? 0 }}</div>
                    <div class="text-muted">Karyawan Cuti</div>
                </div>
            </div>
        </div>
    </div>
</div>
        </div>

        {{-- Perbaikan Pengajuan Pending --}}

        {{-- CHART SECTION --}}
        <div class="row mt-3">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Grafik Kehadiran Bulanan</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="chartAbsensi"></canvas>
                    </div>
                </div>
            </div>

            {{-- PENGAJUAN PENDING --}}
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Pengajuan Pending</h3>
                    </div>
                    <div class="card-body">
                        @forelse ($pendingList as $p)
                            <div class="mb-2 p-2 border rounded">
                                <strong>{{ $p->nama }}</strong><br>
                                <small>{{ $p->keterangan }}</small><br>
                                <span class="badge bg-warning">Menunggu</span>
                            </div>
                        @empty
                            <p class="text-muted">Tidak ada pengajuan pending.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- AKTIVITAS TERBARU --}}
        <div class="row mt-3">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Aktivitas Terbaru</h3>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            @foreach ($aktivitas as $a)
                                <li class="mb-2">
                                    <i class="ti ti-point"></i>
                                    <strong>{{ $a->nama }}</strong>
                                    {{ $a->aksi }}
                                    <span class="text-muted">({{ $a->waktu }})</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
@php
    $jsonTanggal = json_encode($tanggal);
    $jsonHadir = json_encode($hadir);
    $jsonTelat = json_encode($telat);
    $jsonIzinCuti = json_encode($izin_cuti);
@endphp

@push('myscript')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Pastikan Anda memanggil Chart.js dengan data dari PHP
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('chartAbsensi');
        
        // Data dari Controller
        const labels = @json($tanggal);
        const dataHadir = @json($hadir);
        const dataTelat = @json($telat);
        const dataIzinCuti = @json($izin_cuti);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Hadir',
                        data: dataHadir,
                        backgroundColor: 'rgba(75, 192, 192, 0.6)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Terlambat',
                        data: dataTelat,
                        backgroundColor: 'rgba(255, 99, 132, 0.6)',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Izin/Cuti',
                        data: dataIzinCuti,
                        backgroundColor: 'rgba(255, 205, 86, 0.6)',
                        borderColor: 'rgba(255, 205, 86, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
</script>
@endpush