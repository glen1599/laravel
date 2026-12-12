<?php
// Validasi formulir tambah pesanan (pelanggan dan petugas)

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanPesananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    // Buang spasi awal/akhir dan terima koma sebagai pemisah desimal (2,5 kg)
    protected function prepareForValidation(): void
    {
        $catatan = $this->bersihkan($this->input('catatan'));
        $berat = $this->bersihkan($this->input('berat_kg'));

        $this->merge([
            'catatan' => $catatan === '' ? null : $catatan,
            'berat_kg' => is_string($berat) ? str_replace(',', '.', $berat) : $berat,
        ]);
    }

    public function rules(): array
    {
        $aturan = [
            'layanan_id' => ['required', 'integer', Rule::exists('layanan', 'id')],
            'berat_kg' => ['required', 'numeric', 'min:0.5', 'max:50'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];

        // Petugas mencatat pesanan langsung (walk-in) untuk pelanggan terdaftar
        if ($this->user()->isPetugas()) {
            $aturan['pelanggan_id'] = [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('peran', User::PERAN_PELANGGAN),
            ];
        }

        return $aturan;
    }

    public function messages(): array
    {
        return [
            'layanan_id.required' => 'Jenis layanan wajib dipilih.',
            'layanan_id.integer' => 'Jenis layanan tidak terdaftar.',
            'layanan_id.exists' => 'Jenis layanan tidak terdaftar.',
            'berat_kg.required' => 'Berat cucian wajib diisi.',
            'berat_kg.numeric' => 'Berat cucian harus berupa angka.',
            'berat_kg.min' => 'Berat minimal :min kg.',
            'berat_kg.max' => 'Berat maksimal :max kg per pesanan.',
            'catatan.max' => 'Catatan maksimal :max karakter.',
            'pelanggan_id.required' => 'Pelanggan wajib dipilih.',
            'pelanggan_id.integer' => 'Pelanggan tidak terdaftar.',
            'pelanggan_id.exists' => 'Pelanggan tidak terdaftar.',
        ];
    }

    private function bersihkan(mixed $nilai): mixed
    {
        return is_string($nilai) ? preg_replace('/^[\s\x{00A0}\x{200B}]+|[\s\x{00A0}\x{200B}]+$/u', '', $nilai) : $nilai;
    }
}
