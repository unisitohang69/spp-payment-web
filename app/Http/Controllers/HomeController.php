<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $kepalaSekolah = User::select('users.*')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->where('roles.name', 'Kepala Sekolah')
            ->first();

        $siswa = User::select('users.*')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->where('roles.name', 'Siswa')
            ->count();

        $pengguna = User::select('users.*')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->where('roles.name', '!=', 'Siswa')
            ->where('roles.name', '!=', 'Super Admin')
            ->count();

        return view('home', compact('kepalaSekolah', 'siswa', 'pengguna'));
    }
}
