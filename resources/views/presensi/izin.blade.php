@extends('layouts.presensi')

@section('header')
<style>
    #modalEditIzin {
        z-index: 9999 !important;
    }
    .modal-backdrop {
        z-index: 9998 !important;
    }
</style>
@php
    $statusList = [
        "1" => "Izin Sakit",
        "2" => "Cuti Keluarga Meninggal",
        "3" => "Cuti Melahirkan",
        "4" => "Cuti Ibadah",
        "5" => "Cuti Belajar",
        "6" => "Izin Tidak Masuk Kerja",
    ];
@endphp

{{-- APP HEADER (Di-styling untuk Dark Mode Emas di CSS Eksternal) --}}
<div class="appHeader bg-primary text-light">
    <div class="left">
    </div>
    <div class="PageTitle">Data IZIN / Cuti</div>
    <div class="right"></div>
</div>
@endsection

@section('content')
{{-- FAB BUTTON (Tombol Tambah Izin/Sakit) --}}
<div class="fab-button bottom-right" style="margin-bottom:70px">
    <a href="/buatizin" class="fab">
        <ion-icon name="add-outline"></ion-icon>
    </a>
</div>

{{-- ALERT SECTION --}}
<div class="row" style="margin-bottom:10px; margin-top:50px;">
    <div class="col">
    @php
    $massagesuccess = Session::get('success');
    $massageerror = Session::get('error');
    @endphp
    @if (Session::get('success'))
    <div class="alert alert-success">
        {{ $massagesuccess }}
    </div>
    @endif
    @if (Session::get('error'))
    <div class="alert alert-danger">
        {{ $massageerror }}
    </div>
    @endif
    </div>
</div>

{{-- DATA CARD LIST --}}
<div class="row">
    <div class="col">
        @foreach ($dataizin as $d )
        <div class="izin-card">
            <div class="izin-item">
                
                {{-- Kiri: Tanggal & Keterangan --}}
                <div class="izin-info">
                    <div class="tgl-izin">
                        {{-- Menggunakan format Hari, dd Bulan --}}
                        <strong>
                            @php
                                // Asumsi hari dalam English
                                $day = date('l', strtotime($d->dari_tanggal)); 
                            @endphp
                            {{ $day }}, {{ date("d F", strtotime($d->dari_tanggal)) }}
                        </strong>
                    </div>

                    {{-- Jenis Izin/Cuti --}}
                    <div class="jenis-izin mt-1">
                        {{ $statusList[$d->status] ?? '-' }}
                    </div>
                </div>

                {{-- Kanan: Badge Status & Aksi --}}
                <div class="status-right text-right">
                    @php
                        $badgeClass = '';
                        $statusText = '';

                        if($d->status_approve == 0) {
                            $badgeClass = 'bg-warning';
                            $statusText = 'Waiting';
                        } elseif($d->status_approve == 1) {
                            $badgeClass = 'bg-success';
                            $statusText = 'Approve';
                        } elseif($d->status_approve == 2) {
                            $badgeClass = 'bg-danger';
                            $statusText = 'Decline';
                        }
                    @endphp
                    
                    {{-- Badge Status --}}
                    <span class="status-badge {{ $badgeClass }}">
                        {{ $statusText }}
                    </span>
                    
                    {{-- Keterangan Singkat dan Tombol Aksi --}}
                    <div class="keterangan-singkat mt-1">
                        <small>{{ $d->keterangan }}</small>
                    </div>

                    {{-- Tombol Edit/Cancel (Jika diperlukan, untuk user sendiri)  --}}
                    <div class="action-buttons mt-2">
                        @if($d->status_approve == 0)
                            {{-- Hanya tampilkan tombol edit jika status masih Waiting (0) --}}
                            <a href="#" class="btn btn-sm btn-primary edit-izin" id_izin="{{ $d->id }}">
    Edit
</a>
                        @endif
                    </div>
                    
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
<div class="modal fade" id="modalEditIzin" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Izin</h5>
                <a href="javascript:;" data-dismiss="modal">Close</a>
            </div>
            <div class="modal-body" id="load-edit-form">
                </div>
        </div>
    </div>
</div>

{{-- Catatan: Pastikan Anda menambahkan CSS Eksternal yang telah diberikan sebelumnya untuk styling Dark Mode. --}}

@endsection

@push('myscript')
<script>
   $(document).on('click', '.edit-izin', function(e) {
    e.preventDefault();
    var id = $(this).attr('id_izin');
    
    // Test apakah tombol merespon
    console.log("Tombol diklik, ID: " + id);

    $.ajax({
        type: 'POST',
        url: '/presensi/editizin',
        cache: false,
        data: {
            _token: "{{ csrf_token() }}",
            id: id
        },
        success: function(respond) {
            console.log("Data berhasil dimuat ke modal");
            $("#load-edit-form").html(respond);
            
            // Mencoba memunculkan modal dengan dua cara (antisipasi versi BS)
            if ($("#modalEditIzin").modal) {
                $("#modalEditIzin").modal("show");
            } else {
                var myModal = new bootstrap.Modal(document.getElementById('modalEditIzin'));
                myModal.show();
            }
        },
        error: function(xhr) {
            console.error(xhr.responseText);
            alert("Gagal memuat form edit. Cek Console (F12)");
        }
    });
});
    // Di sini Anda bisa menambahkan JavaScript jika ada fungsionalitas lain, 
    // seperti konfirmasi penghapusan atau lainnya. 
    // Contoh fungsionalitas modal approve tidak diperlukan di halaman ini (halaman user/karyawan), 
    // biasanya hanya di halaman admin.
</script>
@endpush