<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PesananController extends Controller
{
public function store(Request $request)
{
    // Validasi data
    $request->validate([
        'nama' => 'required|string|max:255',
        'alamat' => 'required|string|max:255',
        'telepon' => 'required|string|max:15',
        'pesanan_details' => 'required|array',
    ]);

    // Simpan pesanan ke database
    $pesanan = new Pesanan();
    $pesanan->nama = $request->nama;
    $pesanan->alamat = $request->alamat;
    $pesanan->telepon = $request->telepon;
    $pesanan->save();

    // Simpan detail pesanan
    foreach ($request->pesanan_details as $detail) {
        $pesananDetail = new PesananDetail();
        $pesananDetail->pesanan_id = $pesanan->id;
        $pesananDetail->barang_id = $detail['barang_id'];
        $pesananDetail->jumlah = $detail['jumlah'];
        $pesananDetail->jumlah_harga = $detail['jumlah_harga'];
        $pesananDetail->save();
    }

    return response()->json(['message' => 'Pesanan berhasil disimpan!']);
}
}