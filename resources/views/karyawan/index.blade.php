@extends('layouts.admin.tabler')
@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    Data Mahasiswa
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="#" class="btn btn-primary d-none d-sm-inline-block" id="tambahkaryawan">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M12 5l0 14"></path><path d="M5 12l14 0"></path></svg>
                        Tambah Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-12">
                @if (Session::get('success'))
                    <div class="alert alert-success">
                        {{ Session::get('success') }}
                    </div>
                @endif
                @if (Session::get('error'))
                    <div class="alert alert-danger">
                        {{ Session::get('error') }}
                    </div>
                @endif
            </div>
        </div>
        
        <div class="card mt-2">
            <div class="table-responsive">
                <table class="table table-vcenter card-table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>TTL</th>
                            <th>Prodi</th>
                            <th>Angkatan</th>
                            <th>Posisi</th>
                            <th>Kaki</th>
                            <th>No. Punggung</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th class="w-1">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($karyawan->count() > 0)
                            @foreach ($karyawan as $d)
                            <tr>
                                {{-- Nomor urut tetap sinkron dengan pagination --}}
                                <td>{{ $loop->iteration + $karyawan->firstItem() - 1 }}</td>
                                <td class="text-muted">{{ $d->nim }}</td>
                                <td class="font-weight-medium">{{ $d->nama }}</td>
                                <td>{{ $d->ttl }}</td>
                                <td>{{ $d->prodi }}</td>
                                <td>{{ $d->angkatan }}</td>
                                <td>{{ $d->posisi }}</td>
                                <td>{{ $d->kaki_kuat }}</td>
                                <td>
                                    <span class="badge bg-blue-lt">#{{ $d->no_punggung }}</span>
                                </td>
                                <td>{{ $d->email }}</td>
                                <td>{{ Str::limit($d->alamat, 20) }}</td>
                                <td>{{ $d->telepon }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="#" class="btn btn-primary btn-icon btn-sm edit" nim="{{ $d->nim }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4"></path><path d="M13.5 6.5l4 4"></path></svg>
                                        </a>
                                        <form action="/karyawan/{{ $d->nim }}/delete" method="POST">
                                            @csrf
                                            <a class="btn btn-danger btn-icon btn-sm delete-confirm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M4 7l16 0"></path><path d="M10 11l0 6"></path><path d="M14 11l0 6"></path><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"></path></svg>
                                            </a>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="13" class="text-center">Data tidak ditemukan</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex align-items-center">
                {{ $karyawan->links() }}
            </div>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH DATA --}}
<div class="modal modal-blur fade" id="modal-tambahdata" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Data Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="/karyawan/store" method="POST" id="formkaryawan">
                    @csrf
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">NIM</label>
                            <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM">
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Tempat, Tgl Lahir</label>
                            <input type="text" name="ttl" class="form-control" placeholder="Contoh: Yogyakarta, 16 Maret 2003">
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Program Studi</label>
                            <select name="prodi" class="form-select">
                                <option value="">Pilih Prodi</option>
                                @foreach ($prodi as $p) 
                                    <option value="{{ $p->Nama_prodi }}">{{ $p->Nama_prodi }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 mb-3">
                            <label class="form-label">Angkatan</label>
                            <input type="text" name="angkatan" class="form-control" placeholder="2022">
                        </div>
                        <div class="col-lg-3 mb-3">
                            <label class="form-label">Posisi</label>
                            <select name="posisi" class="form-select">
                                <option value="Kiper">Kiper</option>
                                <option value="Anchor">Anchor</option>
                                <option value="Flank">Flank</option>
                                <option value="Pivot">Pivot</option>
                            </select>
                        </div>
                        <div class="col-lg-3 mb-3">
                            <label class="form-label">Kaki Kuat</label>
                            <select name="kaki_kuat" class="form-select">
                                <option value="Kanan">Kanan</option>
                                <option value="Kiri">Kiri</option>
                                <option value="Keduanya">Keduanya</option>
                            </select>
                        </div>
                        <div class="col-lg-3 mb-3">
                            <label class="form-label">No. Punggung</label>
                            <input type="number" name="no_punggung" class="form-control" placeholder="00">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="email@domain.com">
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="telepon" class="form-control" placeholder="0812...">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary w-100">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- MODAL EDIT DATA --}}
<div class="modal modal-blur fade" id="modal-editdata" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Data Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="loadeditform">
            </div>
        </div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function(){
        $("#tambahkaryawan").click(function(){
            $("#modal-tambahdata").modal("show");
        });

        $(".edit").click(function(){
            var nim = $(this).attr('nim');
            $.ajax({
                type : 'POST',
                url: '/karyawan/edit',
                cache :false,
                data: {
                    _token: "{{ csrf_token() }}",
                    nim: nim
                },
                success: function(respond){
                    $("#loadeditform").html(respond);
                    $("#modal-editdata").modal("show");
                }
            });
        });

        $(".delete-confirm").click(function(e){
            var form = $(this).closest('form');
            Swal.fire({
                title: "Apakah anda yakin?",
                text: "Data ini akan dihapus permanen!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result)=>{
                if (result.isConfirmed){
                    form.submit();
                }
            })
        });
    });
</script>
@endpush