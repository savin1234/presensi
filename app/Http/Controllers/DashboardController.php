<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

class DashboardController extends Controller
{
    public function index()
    {
        $hariini = date("Y-m-d");
        $bulanini = date("m") * 1;
        $tahunini = date("Y");
        $nim = Auth::guard('karyawan')->user()->nim;
        $presensihariini = DB::table('presensi')->where('nim', $nim)->where('tgl_presensi', $hariini)->first();
        $historibulanini = DB::table('presensi')->whereRaw('MONTH(tgl_presensi)="' . $bulanini . '"')
            ->where('nim', $nim)
            ->whereRaw('MONTH(tgl_presensi)="' . $bulanini. '"')
            ->whereRaw('YEAR(tgl_presensi)="' . $tahunini . '"')
            ->orderBy('tgl_presensi')
            ->get();


        $profil = DB::table('karyawan')
            ->where('nim', $nim)
            ->get();

        $rekapabsen = DB::table('presensi')
        ->selectRaw('COUNT(nim) as jmlhadir , SUM(IF(jam_in > "07:00",1,0)) as jmlhtelat')
        ->where('nim', $nim)
        ->whereRaw('MONTH(tgl_presensi)="' . $bulanini . '"')
        ->whereRaw('YEAR(tgl_presensi)="' . $tahunini . '"')
        ->first();

        $leaderboard = DB::table('presensi')
        ->join('karyawan', 'presensi.nim', '=','karyawan.nim')
        ->where('tgl_presensi',$hariini)
        ->get();
        $namabulan = ["", "Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","OKtober","November","Desember"];

        $rekapizin = DB::table('izin')
        ->selectRaw('
        SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) AS jml_izin,
        SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) AS jml_cuti,
        SUM(CASE WHEN status = 3 THEN 1 ELSE 0 END) AS jml_cuti,
        SUM(CASE WHEN status = 4 THEN 1 ELSE 0 END) AS jml_cuti,
        SUM(CASE WHEN status = 5 THEN 1 ELSE 0 END) AS jml_cuti,
        SUM(CASE WHEN status = 6 THEN 1 ELSE 0 END) AS jml_izin
    ')   
            ->where('nim', $nim)
            ->whereRaw('MONTH(dari_tanggal)="' . $bulanini .'"')
            ->whereRaw('YEAR(dari_tanggal)="' . $tahunini .'"')
            ->where('status_approve', 1)
            ->first();
        return view('dashboard.dashboard', compact('presensihariini', 'historibulanini','namabulan', 'bulanini', 'tahunini', 'rekapabsen', 'leaderboard', 'profil', 'rekapizin'));
    }

    public function dashboardadmin()
{
    // di dalam method sebelum return view(...)
$tanggal_hari_ini = date('d-m-Y'); // format: 17-11-2025, ubah format kalau perlu

    $hariini = date('Y-m-d');
    $bulanini = date('m') * 1;
    $tahunini = date('Y');

    // 1) Rekap hadir & terlambat hari ini
    $rekapHari = DB::table('presensi')
        ->selectRaw('
            COUNT(*) as hadir,
            SUM(CASE WHEN jam_in > "07:00" THEN 1 ELSE 0 END) as terlambat
        ')
        ->where('tgl_presensi', $hariini)
        ->first();

    $hadir_hari_ini = $rekapHari->hadir ?? 0;
    $terlambat_hari_ini = $rekapHari->terlambat ?? 0;

    // 2) Rekap izin & cuti hari ini (status: 1 & 6 => izin, 2-5 => cuti)
    $rekapIzin = DB::table('izin')
    ->selectRaw('
        SUM(CASE WHEN status IN (1,6) THEN 1 ELSE 0 END) AS jml_izin,
        SUM(CASE WHEN status IN (2,3,4,5) THEN 1 ELSE 0 END) AS jml_cuti
    ')
    ->where(function ($q) use ($hariini) {
        $q->whereDate('dari_tanggal', '<=', $hariini)
          ->whereDate('sampai_tanggal', '>=', $hariini);
    })
    ->whereIn('status_approve', [0, 1])
    ->first();

$izin_hari_ini = $rekapIzin->jml_izin ?? 0;
$cuti_hari_ini = $rekapIzin->jml_cuti ?? 0;

    // 3) Total karyawan & pending izin
    $totalKaryawan = DB::table('karyawan')->count();
    $pendingIzin = DB::table('izin')->where('status_approve', 0)->count();

    // 4) Aktivitas terbaru (misal 10 aktivitas terakhir dari presensi + izin)
    $aktivitasPresensi = DB::table('presensi')
        ->join('karyawan','presensi.nim','karyawan.nim')
        ->select('karyawan.nama', 'presensi.jam_in as waktu', DB::raw('"Presensi Masuk" as aksi'))
        ->where('tgl_presensi', $hariini)
        ->orderBy('presensi.tgl_presensi', 'desc')
        ->orderBy('presensi.jam_in', 'desc')
        ->limit(10)
        ->get();

    $aktivitasIzin = DB::table('izin')
        ->join('karyawan','izin.nim','karyawan.nim')
        ->select('karyawan.nama', 'izin.dari_tanggal as waktu', DB::raw('"Pengajuan Izin" as aksi'))
        ->orderBy('izin.id','desc')
        ->limit(10)
        ->get();

    // Gabungkan dan urutkan (sederhana)
    $aktivitas = $aktivitasPresensi->concat($aktivitasIzin)
        ->sortByDesc('waktu')
        ->values()
        ->take(10);

    // 5) Data untuk chart bulanan (contoh: hari 1..N -> jumlah hadir/terlambat)
    $daysInMonth = date('t', strtotime("$tahunini-$bulanini-01"));
    $tanggal = [];
    $hadir = [];
    $telat = [];
    $izin_cuti = [];

    for ($d = 1; $d <= $daysInMonth; $d++) {
        $tgl = sprintf('%04d-%02d-%02d', $tahunini, $bulanini, $d);
        $tanggal[] = $d;
        $row = DB::table('presensi')
            ->selectRaw('COUNT(*) as hadir, SUM(CASE WHEN jam_in > "07:00" THEN 1 ELSE 0 END) as telat')
            ->where('tgl_presensi', $tgl)
            ->first();

        $row2 = DB::table('izin')
            ->selectRaw('SUM(CASE WHEN status_approve = 1 THEN 1 ELSE 0 END) as izin')
            ->whereRaw("DATE(dari_tanggal) = ?", [$tgl])
            ->first();

        $hadir[] = (int)($row->hadir ?? 0);
        $telat[] = (int)($row->telat ?? 0);
        $izin_cuti[] = (int)($row2->izin ?? 0);
    }

    // 6) Daftar 5 izin terbaru pending (untuk panel pending)
    $pendingList = DB::table('izin')
        ->join('karyawan','izin.nim','karyawan.nim')
        ->select('izin.*', 'karyawan.nama')
        ->where('status_approve', 0)
        ->orderBy('izin.id','desc')
        ->limit(5)
        ->get();
        
        $rekapabsen = (object) [
            'hadir_hari_ini' => $rekapHari->hadir ?? 0,
            'terlambat_hari_ini' => $rekapHari->terlambat ?? 0,
        ];
        $rekapizin = (object) [
            'jml_sakit' => $rekapIzin->jml_izin ?? 0, // Mengubah nama menjadi jml_sakit agar sesuai Blade
            'cuti_hari_ini' => $rekapIzin->jml_cuti ?? 0,
            
        ];
    // Kirim semua variabel ke view dashboard admin
    return view('dashboard.dashboardadmin', compact(
        'hadir_hari_ini',
        'terlambat_hari_ini',
        'izin_hari_ini',
        'cuti_hari_ini',
        'totalKaryawan',
        'pendingIzin',
        'aktivitas',
        'tanggal',
        'hadir',
        'telat',
        'izin_cuti',
        'pendingList',
        'tanggal_hari_ini',
        'rekapabsen',
        'rekapizin'
    ));
}

    
}
