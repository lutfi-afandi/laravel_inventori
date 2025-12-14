<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KategoriProdukUpdateRequest extends FormRequest
{

    public function rules(): array
    {
        // $kategori = $this->route('kategori_produk');
        // $id = is_object($kategori) ? $kategori->id : $kategori;
        return [
            // nama kategori harus ada tapi tidak boleh sama, dan ini update bukan inssert
            'nama_kategori' => 'required|unique:kategori_produks,nama_kategori,' . $this->kategori_produk->id,
        ];
    }

    public function messages()
    {
        return [
            'nama_kategori.required' => 'Nama kategori harus diisi',
            'nama_kategori.unique' => 'Nama kategori sudah ada',
        ];
    }
}
