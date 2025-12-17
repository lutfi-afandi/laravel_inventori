<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KartuStok extends Model
{
    protected $guarded = ['id'];

    //   $table->string("nomor_transaksi")->nullable();
    // $table->enum("jenis_transaksi", [
    //     "in",
    //     "out",
    //     "adjustment",
    //     "retur",
    // ]);
    // $table->string("nomor_sku");
    // $table->integer("jumlah_masuk")->nullable();
    // $table->integer("jumlah_keluar")->nullable();
    // $table->integer("stok_akhir");
    // $table->string("petugas");
    protected $fillable = ['nomor_transaksi', 'jenis_transaksi', 'nomor_sku', 'jumlah_masuk', 'jumlah_keluar', 'stok_akhir', 'petugas'];
}
