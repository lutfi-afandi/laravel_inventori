<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProdukUpdateRequest extends FormRequest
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
        return [
            'nama_produk' => 'required|unique:produks,nama_produk,' . $this->produk->id,
            'deskripsi_produk' => 'required',
            'kategori_produk_id' => 'required|exists:kategori_produks,id',
        ];
    }

    public function messages()
    {
        return [
            'nama_produk.required' => 'Nama produk harus diisi',
            'deskripsi_produk.required' => 'Deskripsi produk harus diisi',
            'kategori_produk_id.required' => 'Kategori produk harus dipilih',
        ];
    }
}
