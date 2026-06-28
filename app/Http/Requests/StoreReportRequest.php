<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isMasyarakat() ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'min:10'],
            'address' => ['required', 'string', 'max:500'],
            'photo' => ['required', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'title.required' => 'Judul laporan wajib diisi.',
            'description.min' => 'Deskripsi minimal 10 karakter.',
            'address.required' => 'Alamat lokasi wajib diisi.',
            'photo.required' => 'Foto kerusakan wajib diupload.',
            'photo.max' => 'Ukuran foto maksimal 2MB.',
        ];
    }
}
