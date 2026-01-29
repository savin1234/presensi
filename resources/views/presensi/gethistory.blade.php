@if ($history->isEmpty())
<div class="alert alert-warning">
    <p>Data belum ada</p>
</div>
@endif

@foreach ($history as $d)
    {{-- Container utama sebagai card, tambahkan class CSS baru --}}
    <div class="history-card"> 
        <div class="d-flex justify-content-between align-items-center">
            
            {{-- KOLOM KIRI (Tanggal & Keterangan) --}}
            <div class="history-info">
                {{-- Hari, Tanggal, Bulan (Contoh: Jumat, 26 Juli) --}}
                <div class="tgl-hari">
                    {{-- Asumsi Anda memiliki variabel Hari, jika tidak, tampilkan saja tanggalnya --}}
                    <strong>{{ date('l, d F', strtotime($d->tgl_presensi)) }}</strong>
                </div>

                {{-- Keterangan Libur / Masuk Normal --}}
                {{-- Anda harus menyesuaikan logika ini berdasarkan data Anda (misalnya: jika hari libur) --}}
            </div>

            {{-- KOLOM KANAN (Status & Jam Pulang) --}}
            <div class="status-right text-right">
                
                @php
                    $jam_masuk = strtotime('07:00'); // Batasan waktu masuk (Contoh)
                    $jam_presensi = strtotime($d->jam_in);
                    
                    // Logika Status: Terlambat, Masuk Kerja, atau Libur
                    $status_text = 'Tepat Waktu';
                    $status_color = '#FFFFFF'; // Default Putih (atau sesuaikan)
                    $status_bg = '#333333'; // Default Abu-abu gelap
                    
                    if ($d->jam_in == null) {
                        $status_text = 'Libur';
                        $status_bg = '#5C5C5C'; // Abu-abu gelap untuk Libur
                    } elseif ($jam_presensi > $jam_masuk) {
                        $status_text = 'Terlambat';
                        $status_bg = '#CC3333'; // Merah gelap untuk Terlambat
                    }
                @endphp
                
                {{-- Badge Status (Terlambat/Masuk Kerja/Libur) --}}
                <span class="status-badge" style="background-color: {{ $status_bg }}; color: {{ $status_color }};">
                    {{ $status_text }}
                </span>
                
                {{-- Jam Pulang (atau Jam Masuk jika Pulang Null) --}}
                <div class="jam-pulang mt-1" style="font-size: 0.9em; color: #2C2C2C;">
                    {{ $d->jam_out ?? $d->jam_in }}
                </div>
            </div>
        </div>
    </div>
@endforeach