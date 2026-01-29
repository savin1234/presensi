<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;
use App\Helpers\CodeGenerator;

class PresensiControllers extends Controller
{
    public function create()
    {
        $hariini = date("Y-m-d");
        $nim = Auth::guard('karyawan')->user()->nim;
        $cek = DB::table('presensi')->where('tgl_presensi', $hariini)->where('nim', $nim)->count();
        $lok_kantor = DB::table('lokasi_kantor')->where('id', 1)->first();
        return view('presensi.create', compact('cek','lok_kantor'));
    }

    public function store(Request $request)
    {
        $nim = Auth::guard('karyawan')->user()->nim;
        $tgl_presensi = date('Y-m-d');
        $jam = date("H:i:s");
    
        // 🔹 Ambil lokasi kantor dari database
        $lok_kantor = DB::table('lokasi_kantor')->where('id', 1)->first();
        $lok = explode(",", $lok_kantor->lokasi);
        $latitudekantor = $lok[0];
        $longtitudekantor = $lok[1];
    
        // 🔹 Ambil lokasi user dari request
        $lokasi = $request->lokasi;
        $lokasiuser = explode(",", $lokasi);
        $latitudeuser = $lokasiuser[0];
        $longtitudeuser = $lokasiuser[1];
    
        // 🔹 Hitung jarak user ke kantor
        $jarak = $this->distance($latitudekantor, $longtitudekantor, $latitudeuser, $longtitudeuser);
        $radius = round($jarak["meters"]);
    
        // 🔹 Ambil data presensi hari ini
        $presensi = DB::table('presensi')
            ->where('tgl_presensi', $tgl_presensi)
            ->where('nim', $nim)
            ->first();
    
        // ✅ Cegah jika sudah absen masuk & pulang
        if ($presensi && $presensi->jam_in && $presensi->jam_out) {
            return response("DONE");
        }
    
        // ❌ Validasi radius kantor
        

        $radiusDariAdmin = DB::table('lokasi_kantor')->where('id', 1)->value('radius');

        if ($radius > $radiusDariAdmin) {
        return response("Error: Maaf, Anda berada di luar radius kantor.");
        }
    
        // 🔹 Tentukan status presensi (In / Out)
        $ket = $presensi ? "Out" : "In";
    
        // 🔹 Proses simpan foto absensi
        $image = $request->image;
        $folderPath = "public/uploads/absensi/";
        $formatName = $nim . "-" . $tgl_presensi . "-" . $ket;
        $image_parts = explode(";base64,", $image);
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = $formatName . ".png";
        $filePath = $folderPath . $fileName;
    
        // 🔹 Jika sudah absen masuk → update jam pulang
        if ($presensi) {
            $data_pulang = [
                'jam_out' => $jam,
                'foto_out' => $fileName,
                'lokasi_out' => $lokasi
            ];
    
            $update = DB::table('presensi')
                ->where('tgl_presensi', $tgl_presensi)
                ->where('nim', $nim)
                ->update($data_pulang);
    
            if ($update) {
                Storage::put($filePath, $image_base64);
                return response("OUT");
            } else {
                return response("ERROR");
            }
    
        } else {
            // 🔹 Jika belum absen → simpan absen masuk
            $data_masuk = [
                'nim' => $nim,
                'tgl_presensi' => $tgl_presensi,
                'jam_in' => $jam,
                'foto_in' => $fileName,
                'lokasi_in' => $lokasi
            ];
    
            $simpan = DB::table('presensi')->insert($data_masuk);
    
            if ($simpan) {
                Storage::put($filePath, $image_base64);
                return response("IN");
            } else {
                return response("ERROR");
            }
        }
    }
    



    

    public function editprofile()
    {   
        $nim = Auth::guard('karyawan')->user()->nim;
        $karyawan = DB::table('karyawan')->where('nim', $nim)->first();
        return view('presensi.editprofile', compact('karyawan'));
    }

    public function updateprofil(Request $request)
{
    $nim = Auth::guard('karyawan')->user()->nim;
    $karyawan = DB::table('karyawan')->where('nim', $nim)->first();

    $data = [
        'nama'    => $request->nama,
        'telepon' => $request->telepon,
        'email'   => $request->email,
        'alamat'  => $request->alamat,
    ];

    if (!empty($request->password)) {
        $data['password'] = Hash::make($request->password);
    }

    // Pastikan 'enctype="multipart/form-data"' sudah ada di tag <form> Blade
    if ($request->hasFile('foto')) {
        $file = $request->file('foto');
        $extension = $file->getClientOriginalExtension();
        $foto = $nim . "." . $extension;
        $folderPath = "public/uploads/karyawan/";

        // Hapus foto lama jika ada
        if (!empty($karyawan->foto) && Storage::disk('public')->exists('uploads/karyawan/' . $karyawan->foto)) {
            Storage::disk('public')->delete('uploads/karyawan/' . $karyawan->foto);
        }

        // Simpan foto baru
        $file->storeAs($folderPath, $foto);
        $data['foto'] = $foto;
    }

    try {
        $update = DB::table('karyawan')->where('nim', $nim)->update($data);

        // Berhasil jika data teks berubah ATAU ada foto baru yang diupload
        if ($update || $request->hasFile('foto')) {
            return Redirect::back()->with(['success' => 'Profil Berhasil Diperbarui']);
        } else {
            return Redirect::back()->with(['error' => 'Tidak ada perubahan data']);
        }
    } catch (\Exception $e) {
        return Redirect::back()->with(['error' => 'Gagal Update: ' . $e->getMessage()]);
    }
}

    public function history()
    {
        $namabulan = ["", "Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","OKtober","November","Desember"];
        return view('presensi.history', compact('namabulan'));
    }

    public function gethistory(Request $request) {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $nim = Auth::guard('karyawan')->user()->nim;

        $history = DB::table('presensi')
        ->whereRaw('MONTH(tgl_presensi)="' .$bulan . '"')
        ->whereRaw('YEAR(tgl_presensi)="' .$tahun . '"')
        ->where('nim', $nim)
        ->orderBy('tgl_presensi')
        ->get();

        return view('presensi.gethistory', compact('history'));
    }

    public function izin() {
        $nim = Auth::guard('karyawan')->user()->nim;
        $dataizin = DB::table('izin')->where('nim', $nim)->get();
        return view('presensi.izin', compact( 'dataizin'));
    }

    public function buatizin() {
        return view('presensi.buatizin');
    }

    public function storeizin(Request $request) {
        $nim = Auth::guard('karyawan')->user()->nim;
        $dari_tanggal = now(); // gunakan timestamp lengkap
        $sampai_tanggal = $request->sampai_tanggal;
        $status = $request->status;
        $keterangan = $request->keterangan;
    
        $data = [
            'nim' => $nim,
            'dari_tanggal' => $dari_tanggal,
            'sampai_tanggal' => $sampai_tanggal,
            'status' => $status,
            'keterangan' => $keterangan,
            'status_approve' => 0
        ];
    
        $simpan = DB::table('izin')->insert($data);
    
        if ($simpan){
            return redirect('/izin')->with(['success' => "Data berhasil disimpan"]);
        } else {
            return redirect('/izin')->with(['success' => "Data gagal disimpan"]);
        }
    }

    public function editizin(Request $request)
{
    $id = $request->id;
    
    // Gunakan tabel 'izin' (karena 'pengajuan_izin' menyebabkan error sebelumnya)
    $izin = DB::table('izin')->where('id', $id)->first();
    
    // Jika data tidak ditemukan, kirim error agar Ajax mendeteksinya
    if (!$izin) {
        return response()->json(['message' => 'Data tidak ditemukan'], 404);
    }

    return view('presensi.geteditform', compact('izin'));
}

public function updateizin(Request $request, $id)
{
    try {
        DB::table('izin')->where('id', $id)->update([
            'tgl_izin_dari'   => $request->dari_tanggal,
            'tgl_izin_sampai' => $request->sampai_tanggal,
            'status'          => $request->status,
            'keterangan'      => $request->keterangan,
        ]);
        return redirect()->back()->with(['success' => 'Data Berhasil Diupdate']);
    } catch (\Exception $e) {
        return redirect()->back()->with(['error' => 'Gagal Update: ' . $e->getMessage()]);
    }
}
    
    public function deleteizin($id)
    {
        DB::table('izin')->where('id', $id)->delete();
        return redirect('/presensi/izin')->with(['success' => 'Data Berhasil Dihapus']);
    }
    

    public function monitoring(){
        return view('presensi.monitoring');
    }

    public function getpresensi(Request $request) {
    $tanggal = $request->tanggal;
    $presensi = DB::table('presensi')
    ->select('presensi.*','nama','nama_dept')
    ->leftJoin('karyawan', 'presensi.nik', '=','karyawan.nik')      // DIUBAH MENJADI LEFT JOIN
    ->leftJoin('departemen','karyawan.kode_dept','=','departemen.kode_dept') // DIUBAH MENJADI LEFT JOIN
    ->where('tgl_presensi',$tanggal)
    ->get();
    
    return view('presensi.getpresensi', compact('presensi'));
}

    public function laporan()  {
        $karyawan = DB::table('karyawan')->orderBy('nama')->get();
        $namabulan = ["", "Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","OKtober","November","Desember"];
        return view('presensi.laporan', compact('namabulan', 'karyawan'));
    }

    public function cetaklaporan(Request $request)  {
        $nik = $request->nik;
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $karyawan =  DB::table('karyawan')->where('nik', $nik)
        ->join('departemen', 'karyawan.kode_dept','=','departemen.kode_dept')
        ->first();
        $namabulan = ["", "Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","OKtober","November","Desember"];
        $presensi = DB::table('presensi')
        ->where('nik',$nik)
        ->whereRaw('MONTH(tgl_presensi)="' . $bulan . '"')
        ->whereRaw('YEAR(tgl_presensi)="'. $tahun . '"')
        ->get();

        return view('presensi.cetaklaporan', compact('bulan', 'tahun','namabulan', 'karyawan' , 'presensi'));
    }

    Public function rekap(){
        $namabulan = ["", "Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","OKtober","November","Desember"];
        return view('presensi.rekap', compact('namabulan'));
    }

    public function cetakrekap(Request $request)
    {
    $bulan = $request->bulan;
    $tahun = $request->tahun;

    $namabulan = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", 
                  "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

    $selects = 'presensi.nik, nama';
    for ($i = 1; $i <= 31; $i++) {
        $selects .= ', MAX(IF(DAY(tgl_presensi) = ' . $i . 
                    ', CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")), "")) as tgl_' . $i;
    }

    $rekap = DB::table('presensi')
        ->selectRaw($selects)
        ->join('karyawan', 'presensi.nik', '=', 'karyawan.nik')
        ->whereRaw('MONTH(tgl_presensi) = ?', [$bulan])
        ->whereRaw('YEAR(tgl_presensi) = ?', [$tahun])
        ->groupByRaw('presensi.nik, nama')
        ->get();

    return view('presensi.cetakrekap', compact('bulan', 'tahun', 'rekap', 'namabulan'));
    }

    public function izinsakit(){
        $izinsakit = DB::table('izin')
            ->leftJoin('karyawan','izin.nik','=','karyawan.nik')
            ->select(
                'izin.*',
                'karyawan.nama as nama',
                'karyawan.jabatan as jabatan'
            )
            ->orderBy('izin.dari_tanggal', 'desc')
            ->orderBy('izin.id', 'desc')
            ->get();
    
        return view('presensi.izinsakit', compact('izinsakit'));
    }
    

    public function approveizinsakit(Request $request) {
        $status_approve = $request->status_approve;
        $id_izinsakit_form = $request->id_izinsakit_form;
        $update = DB::table('izin')->where('id', $id_izinsakit_form)->update([
            'status_approve' => $status_approve
        ]);
        if ($update){
            return Redirect::back()->with(['success'=>'Data berhasil disimpan']);
        }else{
            return Redirect::back()->with(['warning'=>'Data gagal disimpan']);
        }
    }

    public function batalkanizinsakit($id){
        $update = DB::table('izin')->where('id', $id)->update([
            'status_approve' => 0
        ]);
        if ($update){
            return Redirect::back()->with(['success'=>'Data berhasil disimpan']);
        }else{
            return Redirect::back()->with(['warning'=>'Data gagal disimpan']);
        }
    }

    public function lokasi(){
        $lok_kantor = DB::table('lokasi_kantor')->where('id', 1)->first();
        return view('presensi.lokasi', compact('lok_kantor'));
    }

    public function updatelokasikantor(Request $request) {
        $lokasi = $request->lokasi;
        $radius = $request->radius;
        $update = DB::table('lokasi_kantor')->where('id',1)->update([
            'lokasi' => $lokasi,
            'radius' => $radius
        ]);
        if($update){
            return Redirect::back()->with(['success'=>'Data berhasil disimpan']);
        }else{
            return Redirect::back()->with(['warning'=>'Data gagal disimpan']);
        }
    }

    public function buatkode() {
        $kode = CodeGenerator::generate(); // Ambil kode acak
        return view('presensi.buatkode', compact('kode'));
    }

    public function show()
    {
        $code = CodeGenerator::generate();
        return response()->json([
            'code' => $code,
            'valid_for_minutes' => 3
        ]);
    }
    public function inputkode() {

        return view('presensi.inputkode');
    }
    
    public function tampilpeta(Request $request)  {
        $lokasi_in = $request->lokasi_in;
        $presensi = DB::table('presensi')->where('lokasi_in', $lokasi_in)->first();
        return view('presensi.showmaps', compact('presensi'));
    }

    function distance($lat1, $lon1, $lat2, $lon2)
    {
        $theta = $lon1 - $lon2;
        $miles = (sin(deg2rad($lat1)) * sin(deg2rad($lat2))) + (cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta)));
        $miles = acos($miles);
        $miles = rad2deg($miles);
        $miles = $miles * 60 * 1.1515;
        $feet = $miles * 5280;
        $yards = $feet / 3;
        $kilometers = $miles * 1.609344;
        $meters = $kilometers * 1000;
        return compact('meters');
    }

} 
