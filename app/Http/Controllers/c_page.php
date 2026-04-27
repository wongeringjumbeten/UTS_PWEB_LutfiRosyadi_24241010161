<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class c_page extends Controller
{
    //Login Page
    public function login() {
        return view('v_login');
    }

    //Dashboard
    public function dashboard(Request $request) {
        $username = $request->username;
        return view('v_dashboard', compact('username'));
    }

    //Profile
    public function profile($username) {
    return view('v_profile', compact('username'));
    }

    //Pengelolaan
    public function pengelolaan() {
        $produk = [
            ["nama" => "Makanan Kucing", "harga" => 50000],
            ["nama" => "Makanan Anjing", "harga" => 70000],
            ["nama" => "Vitamin Hewan", "harga" => 30000],
        ];

        $layanan = [
            ["nama" => "Grooming", "harga" => 80000],
            ["nama" => "Pet Hotel", "harga" => 100000],
        ];

        return view('v_pengelolaan', compact('produk', 'layanan'));
    }
}
