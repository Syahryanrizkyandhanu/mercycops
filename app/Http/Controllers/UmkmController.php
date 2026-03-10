<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UmkmController extends Controller
{
    // menampilkan form register
    public function create()
    {
        $kecamatan = DB::table('kecamatan')->get();

        return view('register', compact('kecamatan'));
    }

    // menyimpan data UMKM
    public function store(Request $request)
    {
        // membuat token UMKM-0001
        $last = DB::table('umkm')->orderBy('id','desc')->first();

        if($last){
            $number = intval(substr($last->token,5)) + 1;
        }else{
            $number = 1;
        }

        $token = 'UMKM-' . str_pad($number,4,'0',STR_PAD_LEFT);

        // simpan data utama UMKM
        $umkm_id = DB::table('umkm')->insertGetId([
            'token' => $token,
            'nik' => $request->nik,
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'kecamatan' => $request->kecamatan,
            'kelurahan' => $request->kelurahan,
            'nama_usaha' => $request->nama_usaha,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // simpan data legalitas
        DB::table('umkm_legalitas')->insert([
            'umkm_id' => $umkm_id,

            'status_rumah' => $request->status_rumah,

            'npwp_nomor' => $request->npwp_nomor,
            'akta_nomor' => $request->akta_nomor,
            'sk_kemenkumham_nomor' => $request->sk_kemenkumham_nomor,
            'surat_domisili_nomor' => $request->surat_domisili_nomor,

            'sertifikat_merek_nomor' => $request->sertifikat_merek_nomor,
            'sertifikat_halal_nomor' => $request->sertifikat_halal_nomor,
            'sertifikat_pirt_nomor' => $request->sertifikat_pirt_nomor,
            'sertifikat_laik_hygiene_nomor' => $request->sertifikat_laik_hygiene_nomor,
            'sertifikat_sni_nomor' => $request->sertifikat_sni_nomor,
            'sertifikat_bppom_nomor' => $request->sertifikat_bppom_nomor,
            'sertifikat_haccp_nomor' => $request->sertifikat_haccp_nomor,
            'sertifikat_uji_nutrisi_nomor' => $request->sertifikat_uji_nutrisi_nomor,

            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('umkm_produksi_permodalan')->insert([
            'umkm_id' => $umkm_id,

            'jenis_mesin' => $request->jenis_mesin,
            'jumlah_mesin' => $request->jumlah_mesin,
            'bahan_bakar' => $request->bahan_bakar,
            'intensitas_produksi' => $request->intensitas_produksi,
            'volume_produksi' => $request->volume_produksi,
            'komoditas' => $request->komoditas,
            'kebutuhan_bulanan' => $request->kebutuhan_bulanan,

            'modal_usaha' => $request->modal_usaha,
            'sumber_permodalan' => $request->sumber_permodalan,
            'jenis_permodalan' => $request->jenis_permodalan,

            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->back()->with('data_umkm',[
        'nama' => $request->nama,
        'nama_usaha' => $request->nama_usaha,
        'alamat' => $request->alamat,
        'token' => $token
        ]);
    }

    // halaman cek UMKM (form)
    public function cekForm()
    {
        return view('umkm.cek');
    }

    // halaman cek UMKM
    public function cekUmkm(Request $request)
    {
        $keyword = $request->keyword;

        $data = DB::table('umkm')
            ->where('nik', $keyword)
            ->orWhere('nama', 'like', '%'.$keyword.'%')
            ->orWhere('nama_usaha', 'like', '%'.$keyword.'%')
            ->first();

        if($data){
            return back()->with('data_umkm', $data);
        }else{
            return back()->with('error',"Data tidak ditemukan");
        }
    }
    
    
}