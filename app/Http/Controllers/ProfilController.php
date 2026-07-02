<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfilController extends Controller
{
    // Tampilkan form edit profil
    public function edit()
    {
        if (!session('admin')) {
            return redirect('/login');
        }

        $profil = DB::table('profil_himpunans')->first();

        return view('admin.kelola_profil', compact('profil'));
    }

    // Simpan perubahan profil
    public function update(Request $request)
    {
        $profil = DB::table('profil_himpunans')->first();

        $logo = $profil->logo;

        if ($request->hasFile('logo')) {

            if ($logo && file_exists(public_path('logo/' . $logo))) {
                unlink(public_path('logo/' . $logo));
            }

            $logo = time() . '.' . $request->logo->extension();
            $request->logo->move(public_path('logo'), $logo);
        }

        DB::table('profil_himpunans')
            ->where('id', 1)
            ->update([
                'nama_himpunan' => $request->nama_himpunan,
                'visi' => $request->visi,
                'misi' => $request->misi,
                'tahun_berdiri' => $request->tahun_berdiri,
                'logo' => $logo,
                'updated_at' => now()
            ]);

        return redirect('/admin/kelola-profil')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}