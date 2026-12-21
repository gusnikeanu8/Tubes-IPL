<?php

namespace App\Http\Requests;

use App\Models\PerhitunganPensiun;
use App\Models\RekapPencairan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StorePembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->role === 'keuangan';
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nip' => is_string($this->input('nip')) ? trim($this->input('nip')) : $this->input('nip'),
            'periode_bulan' => is_string($this->input('periode_bulan')) ? trim($this->input('periode_bulan')) : $this->input('periode_bulan'),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'nip' => ['required', 'string', 'max:30', 'exists:pensiunan,nip'],
            'id_perhitungan' => ['required', 'integer', 'exists:perhitungan_pensiun,id_perhitungan'],
            'periode_bulan' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'tanggal_disetujui' => ['required', 'date'],
            'jumlah' => ['required', 'numeric', 'gt:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nip.required' => 'NIP pensiunan wajib dipilih.',
            'nip.exists' => 'Data pensiunan dengan NIP tersebut tidak ditemukan.',
            'id_perhitungan.required' => 'Hasil perhitungan pensiun wajib dipilih.',
            'id_perhitungan.integer' => 'ID perhitungan pensiun tidak valid.',
            'id_perhitungan.exists' => 'Data hasil perhitungan pensiun tidak ditemukan.',
            'periode_bulan.required' => 'Periode bulan pencairan wajib dipilih.',
            'periode_bulan.regex' => 'Format periode bulan pencairan harus YYYY-MM.',
            'tanggal_disetujui.required' => 'Tanggal persetujuan wajib diisi.',
            'tanggal_disetujui.date' => 'Tanggal persetujuan harus berupa tanggal yang valid.',
            'jumlah.required' => 'Nominal pencairan wajib diisi.',
            'jumlah.numeric' => 'Nominal pencairan harus berupa angka yang valid.',
            'jumlah.gt' => 'Nominal pencairan harus lebih besar dari 0.',
        ];
    }

    /**
     * Memastikan kepemilikan id_perhitungan, kesesuaian nominal persis dengan total perhitungan,
     * serta mencegah persetujuan ganda pada id_perhitungan yang sama.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $idPerhitungan = $this->input('id_perhitungan');

                if (! is_numeric($idPerhitungan)) {
                    return;
                }

                $perhitungan = PerhitunganPensiun::query()->find((int) $idPerhitungan);

                if (! $perhitungan) {
                    return;
                }

                if ($this->filled('nip') && (string) $perhitungan->nip !== (string) $this->input('nip')) {
                    $validator->errors()->add(
                        'id_perhitungan',
                        'Hasil perhitungan yang dipilih tidak sesuai dengan NIP pensiunan.',
                    );

                    return;
                }

                if (is_numeric($this->input('jumlah')) && (float) $this->input('jumlah') > 0) {
                    if (! $this->nominalSesuaiTotal($this->input('jumlah'), $perhitungan->total)) {
                        $validator->errors()->add(
                            'jumlah',
                            'Nominal pencairan harus sama persis dengan total hasil perhitungan sebesar Rp '.number_format((float) $perhitungan->total, 0, ',', '.').'.',
                        );
                    }
                }

                $sudahDisetujui = RekapPencairan::query()
                    ->where('id_perhitungan', $perhitungan->id_perhitungan)
                    ->exists();

                if ($sudahDisetujui) {
                    $validator->errors()->add(
                        'id_perhitungan',
                        'Hasil perhitungan ini sudah disetujui dan masuk daftar rekap pencairan.',
                    );
                }
            },
        ];
    }

    private function nominalSesuaiTotal(mixed $jumlah, mixed $totalPerhitungan): bool
    {
        if (function_exists('bccomp')) {
            $jumlahFormatted = number_format((float) $jumlah, 2, '.', '');
            $totalFormatted = number_format((float) $totalPerhitungan, 2, '.', '');

            return bccomp($jumlahFormatted, $totalFormatted, 2) === 0;
        }

        return round((float) $jumlah, 2) === round((float) $totalPerhitungan, 2);
    }
}
