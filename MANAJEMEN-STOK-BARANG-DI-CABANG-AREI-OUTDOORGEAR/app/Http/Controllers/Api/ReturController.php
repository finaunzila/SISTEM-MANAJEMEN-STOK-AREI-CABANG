<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Retur;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturController extends Controller
{
    public function index()
    {
        $retur = Retur::all();
        return response()->json($retur);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang'   => 'required',
            'jumlah_retur'  => 'required|numeric|min:1',
            'tanggal_retur' => 'required|date',
            'alasan_retur'  => 'required'
        ]);

        DB::beginTransaction();

        try {
            $last = Retur::latest()->first();
            $next = $last ? $last->id_retur + 1 : 1;
            $kode = 'RTR-' . date('Ymd') . '-' . str_pad($next, 3, '0', STR_PAD_LEFT);

            $produk = Produk::where('nama_barang', $request->nama_barang)->first();

            if (!$produk) {
                return response()->json(['error' => 'Produk tidak ditemukan'], 404);
            }

            if ($produk->stok < $request->jumlah_retur) {
                return response()->json(['error' => 'Stok tidak cukup'], 400);
            }

            $retur = Retur::create([
                'id_user'       => 1, // sementara
                'sku'           => $kode,
                'nama_barang'   => $request->nama_barang,
                'jumlah_retur'  => $request->jumlah_retur,
                'satuan'        => $request->satuan,
                'tanggal_retur' => $request->tanggal_retur,
                'alasan_retur'  => $request->alasan_retur,
            ]);

            // stok berkurang
            $produk->stok -= $request->jumlah_retur;
            $produk->save();

            DB::commit();

            return response()->json([
                'message' => 'Retur berhasil',
                'data' => $retur
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}