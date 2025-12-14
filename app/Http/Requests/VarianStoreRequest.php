<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VarianStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // ['produk_id', 'nomor_sku', 'nama_varian', 'gambar_varian', 'harga_varian', 'stok_varian']
        return [
            'produk_id' => 'required|exists:produks,id',
            'nama_varian' => 'required',
            'harga_varian' => 'required|numeric|min:0',
            'stok_varian' => 'required|numeric|min:0',
            'gambar_varian' => 'required|mimes:png,jpg|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'gambar_varian.mimes' => 'Format gambar tidak didukung',
            'gambar_varian.max' => 'Ukuran gambar maksimal 2MB',
            'harga_varian.numeric' => 'Harga harus berupa angka',
            'stok_varian.numeric' => 'Stok harus berupa angka',
            'stok_varian.min' => 'Stok minimal harus lebih besar dari 0',
            'harga_varian.min' => 'Harga minimal harus lebih besar dari 0',
            'nama_varian.required' => 'Nama varian harus diisi',
            'produk_id.required' => 'Produk harus dipilih',
        ];
    }
}
