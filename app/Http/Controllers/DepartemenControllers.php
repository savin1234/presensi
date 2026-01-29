<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;

class DepartemenControllers extends Controller{
    public function index(){
        $prodi = DB::table('prodi')->orderBy('kode_prodi')->get();
        return view('departemen.index', compact('prodi'));
    }

    public function store(Request $request)  {
        $kode_prodi = $request->kode_prodi;
        $nama_prodi = $request->nama_prodi;
        try{
            $data = [
                'kode_prodi' => $kode_prodi,
                'nama_prodi' => $nama_prodi
            ];

            $simpan = DB::table('prodi')->insert($data);
            return Redirect::back()->with(['success' => 'data berhasil disimpan']);
        }catch(\Exception $e){
        
        return Redirect::back()->with(['error' => 'data gagal disimpan']);
    }
    }

    public function edit(Request $request){
        $kode_prodi = $request->kode_prodi;
        $prodi = DB::table('prodi')->where('kode_prodi', $kode_prodi)->first();
        return view('departemen.edit', compact( 'prodi'));
    }

    public function update($kode_prodi, Request $request)
{
    $kode_dept_baru = $request->kode_dept;
    $nama_prodi = $request->nama_prodi;

    try {
        $data = [
            'kode_dept' => $kode_dept_baru,
            'Nama_prodi' => $nama_prodi   // gunakan nama kolom yang benar (case sensitive)
        ];

        // gunakan kode_dept lama dari route
        DB::table('prodi')->where('kode_prodi', $kode_prodi)->update($data);

        return redirect()->back()->with('success', 'Data berhasil disimpan');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Data gagal disimpan: ' . $e->getMessage());
    }
}


    public function delete($kode_prodi){
        $delete = DB::table('prodi')->where('kode_prodi', $kode_prodi)->delete();
        if ($delete){
            return Redirect::back()->with(['success' => 'data berhasil dihapus']);
        }else {
            return Redirect::back()->with(['warning' => 'data gagal dihapus']);
        }
    }

}