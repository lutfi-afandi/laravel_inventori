<?php

namespace App\Http\Controllers;

use App\Http\Requests\KategoriProdukStoreRequest;
use App\Http\Requests\KategoriProdukUpdateRequest;
use App\Models\KategoriProduk;
use Illuminate\Http\Request;

class KategoriProdukController extends Controller
{
    public $pageTitle = 'Kategori Produk';
    public function index()
    {
        $pageTitle = $this->pageTitle;
        $perPage = request()->query('perPage') ?? 10;
        $search = request()->query('search');

        $query = KategoriProduk::query();

        if ($search) {
            $query->where('nama_kategori', 'like', '%' . $search . '%');
        }

        $kategori = $query->paginate($perPage)->appends(request()->query());

        confirmDelete('Hapus Kategori Produk tidak dapat dibatalkan, apakah anda yakin?');
        return  view('master-data.kategori-produk.index', compact(
            'pageTitle',
            'kategori',
        ));
    }

    public function store(KategoriProdukStoreRequest $request)
    {
        // dd($request->all());
        $data = $request->all();
        $create = KategoriProduk::create([
            'nama_kategori' => $data['nama_kategori'],
        ]);

        toast()->success('Kategori Produk Berhasil Ditambahkan');
        return redirect()->route('master-data.kategori-produk.index');
    }

    public function update(KategoriProdukUpdateRequest $request, KategoriProduk $kategori_produk)
    {
        // dd('MASUK UPDATE', $request->all(), $kategori_produk);
        $kategori_produk->nama_kategori = $request->nama_kategori;
        $kategori_produk->save();

        toast()->success('Kategori Produk Berhasil Diubah');
        return redirect()->route('master-data.kategori-produk.index');
    }

    public function destroy(KategoriProduk $kategori_produk)
    {
        $kategori_produk->delete();
        toast()->success('Kategori Produk Berhasil Dihapus');
        return redirect()->route('master-data.kategori-produk.index');
    }
}
