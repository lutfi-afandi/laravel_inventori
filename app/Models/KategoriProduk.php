<?php

namespace App\Models;

use App\Http\Requests\KategoriProdukStoreRequest;
use Illuminate\Database\Eloquent\Model;

class KategoriProduk extends Model
{

    // protected $table = 'kategori_produks';
    protected $fillable = ['nama_kategori'];

    public function produks()
    {
        return $this->hasMany(Produk::class);
    }
}
