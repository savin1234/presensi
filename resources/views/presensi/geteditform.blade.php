<form method="POST" action="/presensi/updateizin/{{ $izin->id }}" id="formEditIzin">
    @csrf
    <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap">
        <div class="flex-fill me-3">
            <label for="dari_tanggal_edit" class="form-label">Dari Tanggal</label>
            <input type="text" id="dari_tanggal_edit" name="dari_tanggal"
                class="form-control datepicker" value="{{ $izin->dari_tanggal }}">
        </div>
        <div class="flex-fill">
            <label for="sampai_tanggal_edit" class="form-label">Sampai Tanggal</label>
            <input type="text" id="sampai_tanggal_edit" name="sampai_tanggal"
                class="form-control datepicker" value="{{ $izin->sampai_tanggal }}">
        </div>
    </div>

    <div class="form-group mb-3 select-wrapper">
        <label for="status_edit" class="form-label">Izin / Cuti</label>
        <select name="status" id="status_edit" class="form-control">
            <option value="1" {{ $izin->status == "1" ? 'selected' : '' }}>Izin Sakit</option>
            <option value="2" {{ $izin->status == "2" ? 'selected' : '' }}>Cuti Keluarga Meninggal</option>
            <option value="3" {{ $izin->status == "3" ? 'selected' : '' }}>Cuti Melahirkan</option>
            <option value="4" {{ $izin->status == "4" ? 'selected' : '' }}>Cuti Ibadah</option>
            <option value="5" {{ $izin->status == "5" ? 'selected' : '' }}>Cuti Belajar</option>
            <option value="6" {{ $izin->status == "6" ? 'selected' : '' }}>Izin Tidak Masuk Kerja</option>
        </select>
    </div>

    <div class="form-group mb-3">
        <label for="keterangan_edit" class="form-label">Keterangan</label>
        <textarea name="keterangan" id="keterangan_edit" cols="30" rows="4"
            class="form-control">{{ $izin->keterangan }}</textarea>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary w-100">Update Data</button>
    </div>
</form>

<script>
    // Inisialisasi ulang datepicker untuk form yang baru dimuat
    $(".datepicker").datepicker({
        format: "yyyy-mm-dd"    
    });
</script>