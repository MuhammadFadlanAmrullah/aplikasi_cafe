<?php

namespace App\Http\Controllers;

use App\Models\Barang; // pastikan ada model Barang
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil semua barang dari database
        $barangs = Barang::all();

        // Kirim data ke view
        return view('dashboard', compact('barangs'));
    }
}
