<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminAnggotaController extends Controller
{
    // TAMPIL DATA
    public function index(Request $request)
    {
        $search = $request->search;

       $data = DB::table('anggotas')
    ->when($search, function ($query, $search) {
        return $query->where('nama', 'like', "%$search%")
                     ->orWhere('nim', 'like', "%$search%");
    })
    ->orderByRaw("
        FIELD(
            jabatan,
            'Ketua',
            'Wakil Ketua',
            'Sekretaris',
            'Bendahara',
            'Anggota'
        )
    ")
    ->get();

        return view('admin.anggota.index', compact('data'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('admin.anggota.create');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {

$request->validate([
    'nama' => 'required|max:100',
    'nim' => 'required|numeric|digits_between:8,20|unique:anggotas,nim',
    'password' => 'required|min:6',
    'angkatan' => 'required',
    'alamat' => 'required',
    'tanggal_lahir' => 'required|date',
    'no_hp' => 'required|numeric',
    'jabatan' => 'required',
    'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
],[
    'nama.required' => 'Nama wajib diisi.',
    'nim.required' => 'NIM wajib diisi.',
    'nim.numeric' => 'NIM hanya boleh angka.',
    'nim.unique' => 'NIM sudah digunakan.',
    'password.required' => 'Password wajib diisi.',
    'password.min' => 'Password minimal 6 karakter.',
    'angkatan.required' => 'Angkatan wajib dipilih.',
    'alamat.required' => 'Alamat wajib diisi.',
    'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
    'no_hp.required' => 'Nomor HP wajib diisi.',
    'no_hp.numeric' => 'Nomor HP hanya boleh angka.',
    'jabatan.required' => 'Jabatan wajib dipilih.',
    'foto.image' => 'File harus berupa gambar.',
    'foto.mimes' => 'Foto harus JPG, JPEG atau PNG.',
    'foto.max' => 'Ukuran foto maksimal 2 MB.',
]);

$jabatanUnik = [
    'Ketua',
    'Wakil Ketua',
    'Sekretaris',
    'Bendahara'
];

if (in_array($request->jabatan, $jabatanUnik)) {

    $cek = DB::table('anggotas')
        ->where('jabatan', $request->jabatan)
        ->exists();

    if ($cek) {

        return back()
            ->withInput()
            ->with('error', 'Jabatan '.$request->jabatan.' sudah terisi.');

    }

}


        $namaFile = null;

        if ($request->hasFile('foto')) {
            $namaFile = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('foto'), $namaFile);
        }

        DB::table('anggotas')->insert([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'password' => bcrypt($request->password),
            'angkatan' => $request->angkatan,
            'alamat' => $request->alamat,
            'tanggal_lahir' => $request->tanggal_lahir,
            'no_hp' => $request->no_hp,
            'jabatan' => $request->jabatan,
            'foto' => $namaFile,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('/admin/anggota')->with('success', 'Data berhasil ditambahkan');
    }

    // FORM EDIT
    public function edit($id)
    {
        $mhs = DB::table('anggotas')->where('id', $id)->first();
        return view('admin.anggota.edit', compact('mhs'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {

$request->validate([
    'nama' => 'required|max:100',
    'nim' => 'required|numeric|digits_between:8,20|unique:anggotas,nim,'.$id,
    'angkatan' => 'required',
    'alamat' => 'required',
    'tanggal_lahir' => 'required|date',
    'no_hp' => 'required|numeric',
    'jabatan' => 'required',
    'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    'password' => 'nullable|min:6',
],[
    'nama.required' => 'Nama wajib diisi.',
    'nim.required' => 'NIM wajib diisi.',
    'nim.numeric' => 'NIM hanya boleh angka.',
    'nim.unique' => 'NIM sudah digunakan.',
    'password.min' => 'Password minimal 6 karakter.',
    'no_hp.numeric' => 'Nomor HP hanya boleh angka.',
    'foto.image' => 'File harus berupa gambar.',
    'foto.mimes' => 'Foto harus JPG, JPEG atau PNG.',
    'foto.max' => 'Ukuran foto maksimal 2 MB.',
]);

        $data = DB::table('anggotas')->where('id', $id)->first();

        $namaFile = $data->foto;

        if ($request->hasFile('foto')) {

            if ($data->foto && file_exists(public_path('foto/' . $data->foto))) {
                unlink(public_path('foto/' . $data->foto));
            }

            $namaFile = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('foto'), $namaFile);
        }

$jabatanUnik = [
    'Ketua',
    'Wakil Ketua',
    'Sekretaris',
    'Bendahara'
];

if (in_array($request->jabatan, $jabatanUnik)) {

    $cek = DB::table('anggotas')
        ->where('jabatan', $request->jabatan)
        ->where('id', '!=', $id)
        ->exists();

    if ($cek) {

        return back()
            ->withInput()
            ->with('error', 'Jabatan '.$request->jabatan.' sudah terisi.');

    }

}

        $dataUpdate = [

    'nama' => $request->nama,
    'nim' => $request->nim,
    'angkatan' => $request->angkatan,
    'alamat' => $request->alamat,
    'tanggal_lahir' => $request->tanggal_lahir,
    'no_hp' => $request->no_hp,
    'jabatan' => $request->jabatan,
    'foto' => $namaFile,
    'updated_at' => now()

];

if ($request->filled('password')) {

    $dataUpdate['password'] = bcrypt($request->password);

}
DB::table('anggotas')
    ->where('id', $id)
    ->update($dataUpdate);

        return redirect('/admin/anggota')->with('success', 'Data berhasil diupdate');
    }

    // HAPUS DATA
public function destroy($id)
{
    $data = DB::table('anggotas')->where('id', $id)->first();

    if ($data->foto && file_exists(public_path('foto/'.$data->foto))) {

        unlink(public_path('foto/'.$data->foto));

    }

    DB::table('anggotas')->where('id', $id)->delete();

    return redirect('/admin/anggota')
        ->with('success', 'Data berhasil dihapus');
}

    // DETAIL
    public function show($id)
    {
        $mhs = DB::table('anggotas')->where('id', $id)->first();
        return view('admin.anggota.show', compact('mhs'));
    }
}