<?php

namespace App\Http\Requests;

use App\Models\BerkasPensiunan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBerkasPensiunanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'pensiunan';
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'jenis_berkas' => ['required', 'string', Rule::in(BerkasPensiunan::JENIS_OPTIONS)],
            'file' => [
                'required',
                'file',
                'mimes:'.implode(',', BerkasPensiunan::ALLOWED_EXTENSIONS),
                'max:'.BerkasPensiunan::MAX_SIZE_KB,
            ],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'jenis_berkas.required' => 'Jenis berkas wajib dipilih.',
            'jenis_berkas.in' => 'Jenis berkas yang dipilih tidak valid.',
            'file.required' => 'File berkas wajib dipilih untuk diunggah.',
            'file.file' => 'File yang diunggah tidak valid.',
            'file.mimes' => 'Format file harus PDF, JPG, JPEG, atau PNG.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
            'keterangan.max' => 'Keterangan maksimal 500 karakter.',
        ];
    }
}
