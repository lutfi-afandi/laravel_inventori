<?php

namespace App\Http\Controllers;

use App\Http\Requests\VarianStoreRequest;
use App\Http\Requests\VarianUpdateRequest;
use App\Models\KartuStok;
use App\Models\VarianProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VarianProdukController extends Controller
{
    public function store(VarianStoreRequest $request)
    {
        $fileName = time() . '.' . $request->file('gambar_varian')->getClientOriginalName();
        Storage::disk('public')->putFileAs('varian-produk', $request->file('gambar_varian'), $fileName);

        $varianProduk = VarianProduk::create([
            'produk_id' => $request->produk_id,
            'nomor_sku' => VarianProduk::generateNomorSku(),
            'nama_varian' => $request->nama_varian,
            'harga_varian' => $request->harga_varian,
            'stok_varian' => $request->stok_varian,
            'gambar_varian' => $fileName,
        ]);

        return response()->json([
            'message' => 'Varian produk berhasil ditambahkan',
            // 'varianProduk' => $varianProduk
        ]);
    }

    public function update(VarianUpdateRequest $request, $varian_produk)
    {
        $isAdjustment = false;
        $varian = VarianProduk::findOrFail($varian_produk);

        if ($request->stok_varian != $varian->stok_varian) {
            $isAdjustment = true;
        }

        $fileName = $varian->gambar_varian;

        if ($request->hasFile('gambar_varian')) {
            Storage::disk('public')->delete('varian-produk/' . $varian->gambar_varian);
            $fileName = time() . '.' . $request->file('gambar_varian')->getClientOriginalName();
            Storage::disk('public')->putFileAs('varian-produk', $request->file('gambar_varian'), $fileName);
        }

        $varian->update([
            'nama_varian' => $request->nama_varian,
            'harga_varian' => $request->harga_varian,
            'stok_varian' => $request->stok_varian,
            'gambar_varian' => $fileName,
        ]);

        if ($isAdjustment) {
            $kartuStok = new KartuStok();
            $kartuStok->jenis_transaksi = 'adjustment';
            $kartuStok->nomor_sku = $varian->nomor_sku;
            $kartuStok->stok_akhir = $request->stok_varian;
            $kartuStok->petugas = Auth::user()->name;
            $kartuStok->save();
        }
        // dd($isAdjustment, $kartuStok);


        return response()->json([
            'message' => 'Varian produk berhasil diperbarui',
        ]);
    }

    public function destroy($varian_produk)
    {
        $varian = VarianProduk::findOrFail($varian_produk);
        Storage::disk('public')->delete('varian-produk/' . $varian->gambar_varian);
        $varian->delete();

        toast()->success('Varian Produk Berhasil Dihapus');
        return redirect()->route('master-data.produk.show', $varian->produk_id);
    }

    public function getVarianProduk()
    {
        //
        $search = request()->query('search');
        $varians = VarianProduk::with('produk')
            ->where(function ($query) use ($search) {
                $query->where('nama_varian', 'like', '%' . $search . '%')
                    ->orWhere('nomor_sku', 'like', '%' . $search . '%')
                    ->orWhereHas('produk', function ($q) use ($search) {
                        $q->where('nama_produk', 'like', '%' . $search . '%');
                    });
            })->get()->map(function ($q) {
                return [
                    'id' => $q->id,
                    'text' => $q->produk->nama_produk . ' - ' . $q->nama_varian,
                    'harga' => $q->harga,
                    'stok' => $q->stok_varian,
                    'nomor_sku' => $q->nomor_sku
                ];
            });

        return response()->json($varians);
    }
}
