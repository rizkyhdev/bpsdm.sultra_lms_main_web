<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
{
    /**
     * Akses sudah dibatasi oleh middleware role:admin pada grup rute.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'judul' => trim((string) $this->input('judul')),
            'is_published' => $this->boolean('is_published'),
            'tautan_eksternal' => trim((string) $this->input('tautan_eksternal')) ?: null,
            'ringkasan' => trim((string) $this->input('ringkasan')) ?: null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:200'],
            'ringkasan' => ['nullable', 'string', 'max:300'],
            'isi' => ['required', 'string', 'max:50000'],
            // Gambar sampul wajib saat membuat artikel baru, opsional saat mengedit.
            'gambar' => [$this->isMethod('post') ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=400,min_height=200'],
            'tautan_eksternal' => ['nullable', 'url:http,https', 'max:500'],
            'is_published' => ['boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul artikel wajib diisi.',
            'isi.required' => 'Isi artikel wajib diisi.',
            'gambar.required' => 'Gambar sampul wajib diunggah.',
            'gambar.image' => 'File sampul harus berupa gambar.',
            'gambar.mimes' => 'Gambar sampul harus berformat JPG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar sampul maksimal 2 MB.',
            'gambar.dimensions' => 'Gambar sampul minimal berukuran 400 x 200 piksel.',
            'tautan_eksternal.url' => 'Tautan eksternal harus berupa URL lengkap, mis. https://bpsdmsultra.my.id/…',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'judul' => 'judul',
            'ringkasan' => 'ringkasan',
            'isi' => 'isi artikel',
            'gambar' => 'gambar sampul',
            'tautan_eksternal' => 'tautan eksternal',
            'published_at' => 'tanggal terbit',
        ];
    }
}
