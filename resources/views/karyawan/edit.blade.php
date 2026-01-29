<form action="/karyawan/{{ $karyawan->nim }}/update" method="POST" id="formkaryawan" enctype="multipart/form-data">
    @csrf
    {{-- NIM & NAMA --}}
    <div class="row">
        <div class="col-lg-6">
            <div class="form-label">NIM</div>
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler-id-badge-2"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 12h3v4h-3z" /><path d="M10 6h-6a1 1 0 0 0 -1 1v12a1 1 0 0 0 1 1h16a1 1 0 0 0 1 -1v-12a1 1 0 0 0 -1 -1h-6" /><path d="M10 3m0 1a1 1 0 0 1 1 -1h2a1 1 0 0 1 1 1v3a1 1 0 0 1 -1 1h-2a1 1 0 0 1 -1 -1z" /><path d="M14 16h2" /><path d="M14 12h4" /></svg>
                </span>
                <input type="text" readonly name="nim" id="nim" value="{{ $karyawan->nim }}" class="form-control bg-light">
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-label">Nama Lengkap</div>
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M12 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"></path><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path></svg>
                </span>
                <input type="text" name="nama" id="nama" value="{{ $karyawan->nama }}" class="form-control">
            </div>
        </div>
    </div>

    {{-- TTL & PRODI --}}
    <div class="row">
        <div class="col-lg-6">
            <div class="form-label">Tempat, Tgl Lahir</div>
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z"></path><path d="M16 3l0 4"></path><path d="M8 3l0 4"></path><path d="M4 11l16 0"></path><path d="M8 15l2 2l4 -4"></path></svg>
                </span>
                <input type="text" name="ttl" id="ttl" value="{{ $karyawan->ttl }}" class="form-control">
            </div>
        </div>
        <div class="col-lg-6">
            <div class="mb-3">
                <label class="form-label">Program Studi</label>
                <select name="prodi" id="prodi" class="form-select">
                    <option value="">Pilih Prodi</option>
                    @foreach ($prodi_list as $p) 
                        <option value="{{ $p->Nama_prodi }}" {{ $karyawan->prodi == $p->Nama_prodi ? 'selected' : '' }}>
                            {{ $p->Nama_prodi }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- ANGKATAN, POSISI, KAKI KUAT, NO PUNGGUNG --}}
    <div class="row">
        <div class="col-lg-3">
            <div class="mb-3">
                <label class="form-label">Angkatan</label>
                <input type="text" name="angkatan" id="angkatan" value="{{ $karyawan->angkatan }}" class="form-control">
            </div>
        </div>
        <div class="col-lg-3">
            <div class="mb-3">
                <label class="form-label">Posisi</label>
                <select name="posisi" id="posisi" class="form-select">
                    <option value="Kiper" {{ $karyawan->posisi == 'Kiper' ? 'selected' : '' }}>Kiper</option>
                    <option value="Anchor" {{ $karyawan->posisi == 'Anchor' ? 'selected' : '' }}>Anchor</option>
                    <option value="Flank" {{ $karyawan->posisi == 'Flank' ? 'selected' : '' }}>Flank</option>
                    <option value="Pivot" {{ $karyawan->posisi == 'Pivot' ? 'selected' : '' }}>Pivot</option>
                </select>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="mb-3">
                <label class="form-label">Kaki Kuat</label>
                <select name="kaki_kuat" id="kaki_kuat" class="form-select">
                    <option value="Kanan" {{ $karyawan->kaki_kuat == 'Kanan' ? 'selected' : '' }}>Kanan</option>
                    <option value="Kiri" {{ $karyawan->kaki_kuat == 'Kiri' ? 'selected' : '' }}>Kiri</option>
                    <option value="Keduanya" {{ $karyawan->kaki_kuat == 'Keduanya' ? 'selected' : '' }}>Keduanya</option>
                </select>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="mb-3">
                <label class="form-label">No. Punggung</label>
                <input type="number" name="no_punggung" id="no_punggung" value="{{ $karyawan->no_punggung }}" class="form-control">
            </div>
        </div>
    </div>

    {{-- EMAIL & TELEPON --}}
    <div class="row">
        <div class="col-lg-6">
            <div class="form-label">Email</div>
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z"></path><path d="M3 7l9 6l9 -6"></path></svg>
                </span>
                <input type="email" name="email" id="email" value="{{ $karyawan->email }}" class="form-control">
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-label">Telepon</div>
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"></path></svg>
                </span>
                <input type="text" name="telepon" id="telepon" value="{{ $karyawan->telepon }}" class="form-control">
            </div>
        </div>
    </div>

    {{-- ALAMAT --}}
    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" id="alamat" class="form-control" rows="3">{{ $karyawan->alamat }}</textarea>
    </div>

    <div class="row mt-3">
        <div class="col">
            <button type="submit" class="btn btn-primary w-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2"></path><path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path><path d="M14 4l0 4l-4 0l0 -4"></path></svg>
                Update Data
            </button>
        </div>
    </div>
</form>