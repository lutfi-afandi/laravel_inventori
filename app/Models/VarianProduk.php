<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VarianProduk extends Model
{
    //$table->string('nomor_sku');
    // $table->string('nama_varian');
    // $table->string('gambar_varian');
    // $table->integer('harga_varian');
    // $table->integer('stok_varian');
    protected $fillable = ['produk_id', 'nomor_sku', 'nama_varian', 'gambar_varian', 'harga_varian', 'stok_varian'];

    public static function generateNomorSku()
    {
        $maxId = self::max('id');
        $prefix = 'SKU';
        $nomorSku = $prefix . str_pad($maxId + 1, 6, '0', STR_PAD_LEFT);
        return $nomorSku;
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
