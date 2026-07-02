<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GaleriController extends Controller
{

    // TAMPILKAN DATA
    public function index()
    {
        if (!session('admin')) {
            return redirect('/login');
        }

        $galeri = DB::table('galeris')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.galeri.kelola_galeri', compact('galeri'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('admin.galeri.tambah_galeri');
    }

    // SIMPAN
    public function store(Request $request)
    {
        $namaFoto = null;

        if ($request->hasFile('foto')) {

            $namaFoto = time().'.'.$request->foto->extension();

            $request->foto->move(public_path('galeri'), $namaFoto);

        }

        DB::table('galeris')->insert([

            'judul'=>$request->judul,
            'deskripsi'=>$request->deskripsi,
            'foto'=>$namaFoto,
            'created_at'=>now(),
            'updated_at'=>now()

        ]);

        return redirect('/admin/galeri/kelola-galeri')
            ->with('success','Galeri berhasil ditambahkan');
    }

    // HAPUS
    public function destroy($id)
    {
        $data = DB::table('galeris')->where('id',$id)->first();

        if($data->foto && file_exists(public_path('galeri/'.$data->foto))){

            unlink(public_path('galeri/'.$data->foto));

        }

        DB::table('galeris')->where('id',$id)->delete();

        return back()->with('success','Galeri berhasil dihapus');
    }

    // HALAMAN GALERI
public function tampil()
{
    if (!session('admin')) {
        return redirect('/login');
    }

    $galeri = DB::table('galeris')
        ->orderBy('id', 'desc')
        ->get();

    return view('admin.galeri', compact('galeri'));
}

// FORM EDIT
public function edit($id)
{
    $galeri = DB::table('galeris')->where('id', $id)->first();

    return view('admin.galeri.edit_galeri', compact('galeri'));
}

// UPDATE
public function update(Request $request, $id)
{
    $data = DB::table('galeris')->where('id', $id)->first();

    $namaFoto = $data->foto;

    if ($request->hasFile('foto')) {

        if ($data->foto && file_exists(public_path('galeri/' . $data->foto))) {
            unlink(public_path('galeri/' . $data->foto));
        }

        $namaFoto = time() . '.' . $request->foto->extension();

        $request->foto->move(public_path('galeri'), $namaFoto);
    }

    DB::table('galeris')->where('id', $id)->update([

        'judul' => $request->judul,
        'deskripsi' => $request->deskripsi,
        'foto' => $namaFoto,
        'updated_at' => now()

    ]);

    return redirect('/admin/galeri/kelola-galeri')
        ->with('success', 'Galeri berhasil diperbarui');
}

}