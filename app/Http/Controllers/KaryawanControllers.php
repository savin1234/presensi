<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;

class KaryawanControllers extends Controller
{
    public function index(Request $request){
        
        $query = Karyawan::query();
        $query->select('karyawan.*', 'nim');
        $prodi = DB::table('prodi')->get();
        $query->orderBy('nim');
        if (!empty($request->nim)){
            $query->where('nim', 'like','%' . $request->nim . '%');
        }
        $karyawan = $query->paginate(10);
        
        return view('karyawan.index', compact('karyawan','prodi'));
    }

    public function store(Request $request)  {
        $nim = str_pad($request->nim, 5, '0', STR_PAD_LEFT);
        $nim = $request->nim;
        $nama = $request->nama;
        $ttl = $request->ttl;
        $prodi = $request->prodi;
        $angkatan = $request->angkatan;
        $posisi = $request->posisi;
        $kaki_kuat = $request->kaki_kuat;
        $no_punggung = $request->no_punggung;
        $alamat = $request->alamat;
        $email = $request->email;
        $telepon = $request->telepon;
        $password = hash::make(12345);
        $karyawan = DB::table('karyawan')->where('nim',$nim)->first();
        try{
            $data = [
                'nim' => $nim,
                'nama' => $nama,
                'ttl' => $ttl,
                'prodi' => $prodi,
                'angkatan' => $angkatan,
                'posisi' => $posisi,
                'kaki_kuat' => $kaki_kuat,
                'no_punggung' => $no_punggung,
                'alamat' => $alamat,
                'email' => $email,
                'password' => $password,
                'telepon' => $telepon,
            ];

            $simpan = DB::table('karyawan')->insert($data);
            return Redirect::back()->with(['success' => 'data berhasil disimpan']);
        }catch(\Exception $e){
        
        return Redirect::back()->with(['error' => 'data gagal disimpan']);
    }
    }


    public function edit(Request $request) {
        $nim = $request->nim;
        // Mengambil data prodi untuk dropdown jika diperlukan (mirip departemen sebelumnya)
        $prodi_list = DB::table('prodi')->get(); 
        $karyawan = DB::table('karyawan')->where('nim', $nim)->first();
        
        return view('karyawan.edit', compact('karyawan', 'prodi_list'));
    }
    
    public function update($nim, Request $request) {
        // Menyesuaikan variabel dengan fungsi store kamu
        $nim = $request->nim;
        $nama = $request->nama;
        $ttl = $request->ttl;
        $prodi = $request->prodi;
        $angkatan = $request->angkatan; // Perbaikan typo dari 'angakatan'
        $posisi = $request->posisi;
        $kaki_kuat = $request->kaki_kuat;
        $no_punggung = $request->no_punggung;
        $alamat = $request->alamat;
        $email = $request->email;
        $telepon = $request->telepon;
        // Password biasanya tidak diupdate di sini kecuali ada input khusus, 
        // tapi saya masukkan sesuai contoh store kamu
        $password = Hash::make(12345); 
    
        try {
            $data = [
                'nim' => $nim,
                'nama' => $nama,
                'ttl' => $ttl,
                'prodi' => $prodi,
                'angkatan' => $angkatan,
                'posisi' => $posisi,
                'kaki_kuat' => $kaki_kuat,
                'no_punggung' => $no_punggung,
                'alamat' => $alamat,
                'email' => $email,
                'password' => $password,
                'telepon' => $telepon,
            ];
    
            // Update berdasarkan nim
            DB::table('karyawan')->where('nim', $nim)->update($data);
            
            return Redirect::back()->with(['success' => 'data berhasil diupdate']);
        } catch (\Exception $e) {
            return Redirect::back()->with(['error' => 'data gagal diupdate']);
        }
    }
    
    public function delete($nim) {
        try {
            $delete = DB::table('karyawan')->where('nim', $nim)->delete();
            if ($delete) {
                return Redirect::back()->with(['success' => 'data berhasil dihapus']);
            } else {
                return Redirect::back()->with(['warning' => 'data tidak ditemukan']);
            }
        } catch (\Exception $e) {
            return Redirect::back()->with(['error' => 'terjadi kesalahan saat menghapus data']);
        }
    }


    
}