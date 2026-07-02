<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class AuthController extends Controller
{
    // TAMPILKAN FORM LOGIN
    public function loginForm()
    {
        return view('auth.login');
    }
    

    // PROSES LOGIN
public function login(Request $request)
{
    // =============================
    // LOGIN ADMIN
    // =============================

    if (
        $request->username == "admin" &&
        $request->password == "123"
    ) {

        session([
            'admin' => true
        ]);

        return redirect('/admin');
    }

    // =============================
    // LOGIN ANGGOTA
    // =============================

    $anggota = DB::table('anggotas')
        ->where('nim', $request->username)
        ->first();

    if ($anggota) {

        if (password_verify($request->password, $anggota->password)) {

            session([
                'anggota' => true,
                'anggota_id' => $anggota->id
            ]);

            return redirect('/anggota');

        }

    }

    return back()->with('error', 'Username / NIM atau Password salah');
}



    // FORM LOGIN ANGGOTA
public function loginAnggotaForm()
{
    return view('auth.login_anggota');
}

// PROSES LOGIN ANGGOTA
public function loginAnggota(Request $request)
{
    $anggota = DB::table('anggotas')
        ->where('nim', $request->nim)
        ->first();

    if (!$anggota) {
        return back()->with('error', 'NIM tidak ditemukan');
    }

    if (!password_verify($request->password, $anggota->password)) {
        return back()->with('error', 'Password salah');
    }

    session([
        'anggota' => true,
        'anggota_id' => $anggota->id
    ]);

    return redirect('/anggota');
}


    // DASHBOARD

public function dashboard()
{
    if (!session('admin')) {
        return redirect('/login');
    }

    // Statistik
    $total = DB::table('anggotas')->count();

    $totalPengurus = DB::table('anggotas')
        ->where('jabatan', '!=', 'Anggota')
        ->count();

    $totalGaleri = DB::table('galeris')->count();

    // Aktivitas terbaru
    $aktivitasTerbaru = DB::table('galeris')
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();


return view('admin.dashboard', compact(
    'total',
    'totalPengurus',
    'totalGaleri',
    'aktivitasTerbaru'
));

}


public function profil()
{
    if (!session('admin')) {
        return redirect('/login');
    }

    $profil = DB::table('profil_himpunans')->first();

    $ketua = DB::table('anggotas')
        ->where('jabatan', 'Ketua')
        ->first();

    $wakil = DB::table('anggotas')
    ->where('jabatan', 'Wakil Ketua')
    ->first();

    $sekretaris = DB::table('anggotas')
        ->where('jabatan', 'Sekretaris')
        ->first();

    $bendahara = DB::table('anggotas')
        ->where('jabatan', 'Bendahara')
        ->first();

    $total = DB::table('anggotas')->count();

    return view('admin.profil', compact(
        'profil',
        'ketua',
        'wakil',
        'sekretaris',
        'bendahara',
        'total'
    ));
}


// DASHBOARD ANGGOTA
public function dashboardAnggota()
{
    if (!session('anggota')) {
        return redirect('/login');
    }

    // Data anggota yang login
    $anggota = DB::table('anggotas')
        ->where('id', session('anggota_id'))
        ->first();

    // Statistik
    $total = DB::table('anggotas')->count();

    $totalGaleri = DB::table('galeris')->count();

    $totalPengurus = DB::table('anggotas')
        ->where('jabatan', '!=', 'Anggota')
        ->count();

    // Aktivitas Terbaru
    $aktivitasTerbaru = DB::table('galeris')
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();

    return view('anggota.dashboard', compact(
        'anggota',
        'total',
        'totalGaleri',
        'totalPengurus',
        'aktivitasTerbaru'
    ));
}

// PROFIL ANGGOTA
public function profilAnggota()
{
    if (!session('anggota')) {
        return redirect('/login');
    }

    $anggota = DB::table('anggotas')
        ->where('id', session('anggota_id'))
        ->first();

    return view('anggota.profil', compact('anggota'));
}

// DATA ANGGOTA
public function dataAnggota(Request $request)
{
    if (!session('anggota')) {
        return redirect('/login');
    }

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

    return view('anggota.data_anggota', compact('data'));
}


// DETAIL ANGGOTA
public function detailAnggota($id)
{
    if (!session('anggota')) {
        return redirect('/login');
    }

    $mhs = DB::table('anggotas')
        ->where('id', $id)
        ->first();

    return view('anggota.detail_anggota', compact('mhs'));
}


    // LOGOUT
    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }



    public function profilHimpunanAnggota()
{
    if (!session('anggota')) {
        return redirect('/login');
    }

    $profil = DB::table('profil_himpunans')->first();

    $ketua = DB::table('anggotas')
        ->where('jabatan', 'Ketua')
        ->first();

    $wakil = DB::table('anggotas')
        ->where('jabatan', 'Wakil Ketua')
        ->first();

    $sekretaris = DB::table('anggotas')
        ->where('jabatan', 'Sekretaris')
        ->first();

    $bendahara = DB::table('anggotas')
        ->where('jabatan', 'Bendahara')
        ->first();

    $total = DB::table('anggotas')->count();

    return view('anggota.profil_himpunan', compact(
        'profil',
        'ketua',
        'wakil',
        'sekretaris',
        'bendahara',
        'total'
    ));
}

public function galeriAnggota()
{
    if (!session('anggota')) {
        return redirect('/login');
    }

    $galeri = DB::table('galeris')
        ->orderBy('created_at', 'desc')
        ->get();

    return view('anggota.galeri', compact('galeri'));
}

}


