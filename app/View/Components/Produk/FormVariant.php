<?php

namespace App\View\Components\Produk;

use App\Models\VarianProduk;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormVariant extends Component
{
    /**
     * Create a new component instance.
     */
    public  $id, $produk_id, $nama_varian, $nomor_sku, $harga_varian, $stok_varian, $action;
    public function __construct($id = null)
    {
        $this->produk_id = request()->route('produk')->id;
        if ($id) {
            $variant = VarianProduk::findOrFail($id);
            $this->id = $variant->id;
            $this->nomor_sku = $variant->nomor_sku;
            $this->nama_varian = $variant->nama_varian;
            $this->harga_varian = $variant->harga_varian;
            $this->stok_varian = $variant->stok_varian;
            $this->action = route('master-data.varian-produk.update', $variant->id);
        } else {
            $this->action = route('master-data.varian-produk.store');
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.produk.form-variant');
    }
}
