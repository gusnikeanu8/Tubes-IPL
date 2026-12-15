<?php

namespace App\Http\Requests;

use App\Models\HistoriPembayaran;
use App\Models\PerhitunganPensiun;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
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
            'no_referensi' => is_string($this->input('no_referensi')) ? trim($this->input('no_referensi')) : $this->input('no_referensi'),
            'status' => is_string($this->input('status')) ? trim($this->input('status')) : $this->input('status'),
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
            'jumlah' => ['required', 'numeric', 'gt:0'],
            'tanggal' => ['required', 'date'],
            'no_referensi' => ['required', 'string', 'max:50', 'unique:histori_pembayaran,no_referensi'],
            'status' => ['required', 'string', Rule::in(HistoriPembayaran::STATUSES)],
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
            'jumlah.required' => 'Jumlah pembayaran wajib diisi.',
            'jumlah.numeric' => 'Jumlah pembayaran harus berupa angka yang valid.',
            'jumlah.gt' => 'Jumlah pembayaran harus lebih besar dari 0.',
            'tanggal.required' => 'Tanggal pembayaran wajib diisi.',
            'tanggal.date' => 'Tanggal pembayaran harus berupa tanggal yang valid.',
            'no_referensi.required' => 'Nomor referensi pembayaran wajib diisi.',
            'no_referensi.max' => 'Nomor referensi pembayaran maksimal 50 karakter.',
            'no_referensi.unique' => 'Nomor referensi pembayaran sudah digunakan.',
            'status.required' => 'Status pembayaran wajib dipilih.',
            'status.in' => 'Status pembayaran harus berupa Berhasil, Diproses, atau Gagal.',
        ];
    }

    /**
     * Memastikan kepemilikan id_perhitungan, kesesuaian nominal persis dengan total perhitungan,
     * serta mencegah pembayaran berstatus Berhasil ganda pada id_perhitungan yang sama.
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
                            'Jumlah pembayaran harus sama persis dengan total hasil perhitungan sebesar Rp '.number_format((float) $perhitungan->total, 0, ',', '.').'.',
                        );
                    }
                }

                $sudahBerhasil = HistoriPembayaran::query()
                    ->where('id_perhitungan', $perhitungan->id_perhitungan)
                    ->where('status', HistoriPembayaran::STATUS_BERHASIL)
                    ->exists();

                if ($sudahBerhasil) {
                    $validator->errors()->add(
                        'id_perhitungan',
                        'Hasil perhitungan ini sudah memiliki catatan pembayaran berstatus Berhasil.',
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
