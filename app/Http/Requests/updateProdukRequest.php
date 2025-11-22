<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class updateProdukRequest extends FormRequest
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
            'deskripsi_produk' => 'required|min:10',
            'kategori_produk_id' => 'required|exists:kategori_produks,id',
        ];
    }

    public function messages():array
    {
        return[
            'nama_produk.required' => 'Nama Produk wajib diisi',
            'deskripsi_produk.required' => 'Deskripsi Produk wajib diisi',
            'deskripsi_produk.min' => 'Deskripsi Produk minimal 10 karakter',
            'kategori_produk_id.required' => 'Kategori Produk wajib diisi',
            'k]tegori_produk_id.exists' => 'Kategori Produk tidak ditemukan',
        ];
    }


}
