@php
    function selisih($jam_masuk, $jam_keluar)
    {
        list($h, $m, $s) = explode(":", $jam_masuk);
        $dtAwal = mktime($h, $m, $s, "1", "1", "1");
        list($h, $m, $s) = explode(":", $jam_keluar);
        $dtAkhir = mktime($h, $m, $s, "1", "1", "1");
        $dtSelisih = $dtAkhir - $dtAwal;
        $totalmenit = $dtSelisih / 60;
        $jam = explode(".", $totalmenit / 60);
        $sisamenit = ($totalmenit / 60) - $jam[0];
        $sisamenit2 = $sisamenit * 60;
        $jml_jam = $jam[0];

        return $jml_jam . ":" . round($sisamenit2);
    }

    // Variabel untuk menghitung total & rata-rata keterlambatan
    $totalTerlambatMenit = 0;
    $jumlahTerlambat = 0;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Laporan Presensi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/7.0.0/normalize.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/paper-css/0.4.1/paper.css">
    <style>
        @page { size: A4; margin: 10mm 10mm 10mm 10mm; }

        /* ---- layout dasar ---- */
        body { font-family: Arial, Helvetica, sans-serif; color: #111; }
        .tabelpresensi {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            table-layout: fixed; /* agar sel proporsional dan tidak meluber */
            word-wrap: break-word;
        }

        .tabelpresensi th,
        .tabelpresensi td {
            border: 1px solid #000;
            padding: 6px 4px;
            text-align: center;
            vertical-align: middle;
            font-size: 12px;
        }

        .tabelpresensi th { background: #f0f0f0; font-weight: 600; }

        .tabeldatakaryawan {
            margin-top: 10px;
            margin-bottom: 8px;
            width: 100%;
            border-collapse: collapse;
        }

        .tabeldatakaryawan td {
            padding: 3px 8px;
            font-size: 13px;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            color: white;
            font-size: 11px;
            display: inline-block;
        }

        .bg-danger { background-color: red; }
        .bg-success { background-color: green; }

        /* ---- aturan cetak supaya tabel bisa terpotong dengan rapi ---- */
        .tabelpresensi {
            page-break-inside: auto; /* izinkan pecah antar halaman */
        }
        .tabelpresensi thead {
            display: table-header-group; /* ulangi header tiap halaman */
        }
        .tabelpresensi tfoot {
            display: table-footer-group; /* jika pakai footer, tampilkan di tiap halaman atau di akhir */
        }
        .tabelpresensi tr {
            page-break-inside: avoid; /* usahakan baris tidak terpotong */
            page-break-after: auto;
        }

        /* pastikan gambar tidak terlalu besar sehingga memaksa pecah buruk */
        .tabelpresensi img {
            max-width: 80px;
            max-height: 80px;
            object-fit: cover;
            display: block;
            margin: 0 auto;
        }

        /* jika ingin ringkasan berada selalu di halaman baru, pakai class ini */
        .page-break { page-break-before: always; }

        /* styling ringkasan */
        .summary-table {
            margin-top: 12px;
            width: 60%;
            border-collapse: collapse;
            font-size: 13px;
        }
        .summary-table th, .summary-table td {
            padding: 4px 6px;
            text-align: left;
            border: none;
        }

        /* optional: kecilkan font saat banyak baris (jika ingin muat lebih banyak) */
        /* .compact .tabelpresensi td { font-size: 11px; padding:4px; } */

    </style>
</head>

<body class="A4">
<section class="sheet padding-10mm">
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="width: 30px; vertical-align: top;">
                <img src="{{ asset('assets/img/sample/photo/logo.png') }}" width="100" height="100" alt="">
            </td>
            <td style="vertical-align: top;">
                <h3 style="margin:0; padding:0;">
                    Laporan Presensi Karyawan<br>
                    Periode {{ strtoupper($namabulan[$bulan]) }} {{ $tahun }}<br>
                    PT Winnicode Garuda Teknologi
                </h3>
            </td>
        </tr>
    </table>

    <table class="tabeldatakaryawan">
        <tr>
            <td rowspan="6" style="width:120px; vertical-align: top;">
                @php
                    $path = Storage::url('uploads/karyawan/' . $karyawan->foto);
                @endphp
                <img src="{{ url($path) }}" alt="" width="100" height="100">
            </td>
        </tr>
        <tr><td>NIK</td><td>:</td><td>{{ $karyawan->nik }}</td></tr>
        <tr><td>Nama</td><td>:</td><td>{{ $karyawan->nama }}</td></tr>
        <tr><td>Jabatan</td><td>:</td><td>{{ $karyawan->jabatan }}</td></tr>
        <tr><td>Departemen</td><td>:</td><td>{{ $karyawan->kode_dept }}</td></tr>
        <tr><td>Telepon</td><td>:</td><td>{{ $karyawan->telepon }}</td></tr>
    </table>

    <table class="tabelpresensi">
        <thead>
            <tr>
                <th style="width:4%;">No</th>
                <th style="width:14%;">Tanggal</th>
                <th style="width:12%;">Jam Masuk</th>
                <th style="width:16%;">Foto</th>
                <th style="width:12%;">Jam Pulang</th>
                <th style="width:16%;">Foto</th>
                <th style="width:26%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($presensi as $d)
                @php
                    $path_in = Storage::url('uploads/absensi/' . $d->foto_in);
                    $path_out = Storage::url('uploads/absensi/' . $d->foto_out);
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ date('d-m-Y', strtotime($d->tgl_presensi)) }}</td>
                    <td>{{ $d->jam_in ?? 'Belum Absen Masuk' }}</td>
                    <td><img src="{{ url($path_in) }}" alt="foto in"></td>
                    <td>{{ $d->jam_out ?? 'Belum Absen Pulang' }}</td>
                    <td><img src="{{ url($path_out) }}" alt="foto out"></td>
                    <td>
                        @if ($d->jam_in > '07:00')
                            @php
                                $jamterlambat = selisih('07:00:00', $d->jam_in);
                                list($j, $m) = explode(':', $jamterlambat);
                                $totalTerlambatMenit += ($j * 60) + $m;
                                $jumlahTerlambat++;
                            @endphp
                            <span class="badge bg-danger">Terlambat {{ $jamterlambat }}</span>
                        @else
                            <span class="badge bg-success">Tepat Waktu</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
        {{-- optional: footer di tabel jika ingin ringkasan muncul di akhir tabel --}}
        {{-- <tfoot>
            <tr>
                <td colspan="7"></td>
            </tr>
        </tfoot> --}}
    </table>

    {{-- jika tabel panjang, ringkasan tetap akan berada setelah tabel (bisa muncul di halaman berikutnya) --}}
    @php
        if ($jumlahTerlambat > 0) {
            $rataRataTerlambat = $totalTerlambatMenit / $jumlahTerlambat;
            $jamRata = floor($rataRataTerlambat / 60);
            $menitRata = $rataRataTerlambat % 60;

            $jamTotal = floor($totalTerlambatMenit / 60);
            $menitTotal = $totalTerlambatMenit % 60;
        } else {
            $jamRata = $menitRata = $jamTotal = $menitTotal = 0;
        }
    @endphp

    <div class="page-break"></div> {{-- jika ingin ringkasan selalu mulai di halaman baru; hapus jika tidak perlu --}}

    <table class="summary-table">
        <tr>
            <th>Jumlah Terlambat</th>
            <td>: {{ $jumlahTerlambat }} kali</td>
        </tr>
        <tr>
            <th>Total Waktu Terlambat</th>
            <td>: {{ $jamTotal }} Jam {{ round($menitTotal) }} Menit</td>
        </tr>
        <tr>
            <th>Rata-rata Keterlambatan</th>
            <td>: {{ $jamRata }} Jam {{ round($menitRata) }} Menit</td>
        </tr>
    </table>
</section>
</body>
</html>
