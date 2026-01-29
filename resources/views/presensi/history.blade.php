@extends('layouts.presensi')
@section('header')
<div class="appHeader ">
        <div class="left">
            <a href="javascript:;" class="headerButton goBack">
                <ion-icon name="chevron-back-outline"></ion-icon>
            </a>
        </div>
        <div class="pageTitle">History Kehadiran</div>
        <div class="right"></div>
    </div>

    @endsection

    @section('content')
<div class="appContent">
<div class="row" style="margin-top: 70px;"> 
    <div class="col-6"> <div class="form-group select-icon">
            <select name="bulan" id="bulan" class="form-control">
                <option value="">Bulan</option>
                @for ($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ date('m') == $i ? 'selected' : '' }}>
                        {{ $namabulan[$i] }}
                    </option>
                @endfor
            </select>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icon-tabler-chevron-down">
                <path d="M6 9l6 6l6 -6" />
            </svg>
        </div>
    </div>
    
    <div class="col-6"> 
        <div class="form-group select-icon">
            <select name="tahun" id="tahun" class="form-control">
                <option value="">Tahun</option>
                @php
                $tahunmulai = 2024;
                $tahunsekarang = date("Y");
                @endphp
                @for ($tahun=$tahunmulai; $tahun <= $tahunsekarang; $tahun++)
                    <option value="{{ $tahun }}" {{ date('Y') == $tahun ? 'selected' :'' }}>{{ $tahun }}</option>
                @endfor
            </select>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icon-tabler-chevron-down">
                <path d="M6 9l6 6l6 -6" />
            </svg>
        </div>
    </div>
    
</div> 
<div class="row">
    <div class="col-12">
        <div class="form-group">
            <button class="btn-primary btn-block" id="getdata">Submit</button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col" id="showhistory"></div>
</div>
</div>
@endsection

@push('myscript')
<script>
    $(function(){
        $("#getdata").click(function(e){
            var bulan = $("#bulan").val();
            var tahun = $("#tahun").val();
            $.ajax({
                type: 'POST'
                , url: '/gethistory'
                ,data: {
                    _token: "{{ csrf_token() }}"
                    , bulan: bulan
                    , tahun: tahun
                }
                , cache: false
                , success: function(respond){
                    $("#showhistory").html(respond);
                }
            });
        });
    });
</script>
@endpush