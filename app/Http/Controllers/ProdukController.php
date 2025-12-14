<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProdukStoreRequest;
use App\Http\Requests\ProdukUpdateRequest;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    //

    public $oageTitel = 'Data Produk';
    public function index()
    {
        $query = Produk::query();
        $perPage = request()->query('perPage') ?? 10;
        $pageTitle = $this->oageTitel;
        $search = request()->query('search');

        $query->with('kategori:id,nama_kategori');
        if ($search) {
            $query->where('nama_produk', 'like', '%' . $search . '%');
        }

        $produks = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends(request()->query());
        // dd($produks);

        confirmDelete('Hapus Produk akan menghapus semua varian produk, apakah anda yakin?');

        return view('produk.index', compact(
            'produks',
            'pageTitle',

        ));
    }

    public function store(ProdukStoreRequest $request)
    {
        // dd($request->all());
        $data = $request->all();
        $produk = Produk::create([
            'nama_produk' => $data['nama_produk'],
            'deskripsi_produk' => $data['deskripsi_produk'],
            'kategori_produk_id' => $data['kategori_produk_id'],
        ]);

        toast()->success('Produk Berhasil Ditambahkan');
        return redirect()->route('master-data.produk.show', $produk->id);
    }

    public function show(Produk $produk)
    {
        $pageTitle = 'Detail Produk';
        return view('produk.show', compact('produk', 'pageTitle'));
    }

    public function update(ProdukUpdateRequest $request, Produk $produk)
    {
        $produk->update([
            'nama_produk' => $request->nama_produk,
            'deskripsi_produk' => $request->deskripsi_produk,
            'kategori_produk_id' => $request->kategori_produk_id
        ]);

        toast()->success('Produk Berhasil Diubah');
        return redirect()->route('master-data.produk.index');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();
        toast()->success('Produk Berhasil Dihapus');
        return redirect()->route('master-data.produk.index');
    }
}
