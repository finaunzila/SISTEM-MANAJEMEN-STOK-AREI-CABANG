<?php

namespace App\Http\Controllers;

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
        return view('retur.index', compact('retur'));
    }

    public function create()
    {
        return view('retur.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang'   => 'nullable',
            'jumlah_retur'  => 'required|numeric|min:1',
            'satuan'        => 'nullable',
            'tanggal_retur' => 'required|date',
            'alasan_retur'  => 'required'
        ]);

        DB::beginTransaction();

        try {

            $last = Retur::latest()->first();
            $next = $last ? $last->id + 1 : 1;
            $kode = 'RTR-' . date('Ymd') . '-' . str_pad($next, 3, '0', STR_PAD_LEFT);

            $produk = Produk::where('nama_barang', $request->nama_barang)->first();

            if (!$produk) {
                return back()->with('error', 'Produk tidak ditemukan!');
            }

            if ($produk->stok < $request->jumlah_retur) {
                return back()->with('error', 'Stok tidak cukup untuk retur!');
            }

            $retur = Retur::create([
                'id_user'       => auth()->id(),
                'sku'           => $kode,
                'nama_barang'   => $request->nama_barang,
                'jumlah_retur'  => $request->jumlah_retur,
                'satuan'        => $request->satuan,
                'tanggal_retur' => $request->tanggal_retur,
                'alasan_retur'  => $request->alasan_retur,
            ]);

            $produk->stok -= $request->jumlah_retur;
            $produk->save();

            DB::commit();

            return redirect()->route('retur.index')->with('success', 'Retur berhasil dikirim ke pusat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $retur = Retur::findOrFail($id);
        return view('retur.edit', compact('retur'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah_retur' => 'required|numeric|min:1',
            'alasan_retur' => 'required'
        ]);

        DB::beginTransaction();

        try {
            $retur = Retur::findOrFail($id);

            $produk = Produk::where('nama_barang', $retur->nama_barang)->first();

            if (!$produk) {
                return back()->with('error', 'Produk tidak ditemukan!');
            }

            $selisih = $request->jumlah_retur - $retur->jumlah_retur;

            // kalau nambah jumlah retur → stok harus cukup
            if ($selisih > 0 && $produk->stok < $selisih) {
                return back()->with('error', 'Stok tidak cukup untuk update retur!');
            }

            $produk->stok -= $selisih;
            $produk->save();

            $retur->update([
                'jumlah_retur' => $request->jumlah_retur,
                'alasan_retur' => $request->alasan_retur,
            ]);

            DB::commit();

            return redirect()->route('retur.index')->with('success', 'Retur berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $retur = Retur::findOrFail($id);

            $produk = Produk::where('nama_barang', $retur->nama_barang)->first();

            if ($produk) {
                $produk->stok += $retur->jumlah_retur;
                $produk->save();
            }

            $retur->delete();

            DB::commit();

            return redirect()->route('retur.index')->with('success', 'Retur berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}