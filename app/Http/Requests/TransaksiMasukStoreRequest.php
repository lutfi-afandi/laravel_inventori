<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransaksiMasukStoreRequest extends FormRequest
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
            "pengirim" => "required",
            "kontak" => "required",
            "keterangan" => "nullable|string",
            "items" => "required|array|min:1",
        ];
    }

    public function messages(): array
    {
        return [
            "pengirim.required" => "Nama pengirim harus diisi",
            "kontak.required" => "Kontak harus diisi",
            "items.required" => "Barang harus diisi",
            "items.array" => "Barang harus berupa array",
            "items.min" => "Barang harus memiliki minimal 1 item",
        ];
    }
}
