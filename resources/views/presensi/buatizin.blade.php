@extends('layouts.presensi')
@section('header')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0-beta/css/materialize.min.css">
<style>
    .datepicker-modal {
        max-height: 430px !important;
    }
    .datepicker-date-display{
        background-color: blue !important;
    }
    
</style>
<div class="appHeader bg-primary text-light">
    <div class="left">
    <a href="javascript:;" class="headerButton goback" onclick="history.back()">
    <ion-icon name="chevron-back-outline"></ion-icon>
    </a>
    </div>
    <div class="PageTitle">Form IZIN</div>
    <div class="right"></div>
</div>

@endsection

@section('content')
<div class="row" style="margin-top:70px;">
  <div class="col-md-8 offset-md-2">
    <form method="POST" action="/presensi/storeizin" id="izin">
      @csrf

      <!-- Baris input tanggal -->
      <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap">
        <div class="flex-fill me-3">
          <label for="dari_tanggal" class="form-label">Dari Tanggal</label>
          <input type="text" id="dari_tanggal" name="dari_tanggal"
            class="form-control datepicker" placeholder="Pilih tanggal awal">
        </div>
        <div class="flex-fill">
          <label for="sampai_tanggal" class="form-label">Sampai Tanggal</label>
          <input type="text" id="sampai_tanggal" name="sampai_tanggal"
            class="form-control datepicker" placeholder="Pilih tanggal akhir">
        </div>
      </div>

      <!-- Dropdown Status -->
      <div class="form-group mb-3 select-wrapper">
  <label for="status" class="form-label">Izin / Cuti</label>
  <select name="status" id="status" class="form-control">
    <option value="">Pilih Izin/Cuti</option>
    <option value="1">Izin Sakit</option>
    <option value="2">Cuti Keluarga Meninggal</option>
    <option value="3">Cuti Melahirkan</option>
    <option value="4">Cuti Ibadah</option>
    <option value="5">Cuti Belajar</option>
    <option value="6">Izin Tidak Masuk Kerja</option>
  </select>

  <!-- Ikon Dropdown -->
  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
       viewBox="0 0 24 24" fill="none" stroke="currentColor"
       stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
       class="icon icon-tabler icon-tabler-chevron-down">
    <path d="M6 9l6 6l6 -6" />
  </svg>
</div>
      <!-- Keterangan -->
      <div class="form-group mb-3">
        <label for="keterangan" class="form-label">Keterangan</label>
        <textarea name="keterangan" id="keterangan" cols="30" rows="4"
          class="form-control" placeholder="Tulis keterangan di sini..."></textarea>
      </div>

      <!-- Tombol Kirim -->
      <div class="form-group">
        <button type="submit" class="btn btn-primary w-100">Kirim</button>
      </div>
    </form>
  </div>
</div>





@endsection
@push('myscript')
<script>
    var currYear = (new Date()).getFullYear();

$(document).ready(function() {
  $(".datepicker").datepicker({
    
    
    format: "yyyy/mm/dd"    
  });
  $("#izin").submit(function(){
    var dari_tanggal = $("#dari_tanggal").val();
    var sampai_tanggal = $("#sampai_tanggal").val();
    var status = $("#status").val();
    var keterangan = $("#keterangan").val();
    if (dari_tanggal == ""){
        Swal.fire({
                title: 'Opss',
                text: 'mohon data diisi',
                icon: 'Warning',
                confirmButtonText: 'OK'
                })
        return false;
    } else if (sampai_tanggal == ""){
        Swal.fire({
                title: 'Opss',
                text: 'mohon data diisi',
                icon: 'Warning',
                confirmButtonText: 'OK'
                })
        return false;
    } else if (status == ""){
        Swal.fire({
                title: 'Opss',
                text: 'mohon data diisi',
                icon: 'Warning',
                confirmButtonText: 'OK'
                })
        return false;
    } else if (keterangan == ""){
        Swal.fire({
                title: 'Opss',
                text: 'mohon data diisi',
                icon: 'Warning',
                confirmButtonText: 'OK'
                })
        return false;
    }
  })
});
</script>
@endpush