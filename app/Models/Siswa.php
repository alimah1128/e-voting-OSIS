<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswas';

    protected $fillable = [
        'nis',
        'nama',
        'kelas',
        'jenis_kelamin',
        'username',
        'password',
        'password_asli',
        'foto',
    ];

    // Jangan ikut tercetak saat model diubah jadi JSON (mis. json_encode($siswa) di halaman admin)
    protected $hidden = [
        'password',
        'password_asli',
    ];

    /** Simpan password_asli dalam bentuk terenkripsi */
    public function setPasswordAsliAttribute($value): void
    {
        $this->attributes['password_asli'] = ($value === null || $value === '')
            ? null
            : Crypt::encryptString((string) $value);
    }

    /** Baca password_asli (didekripsi). Kalau kosong / gagal didekripsi -> null */
    public function getPasswordAsliAttribute($value): ?string
    {
        if (! $value) {
            return null;
        }

        try {
            return Crypt::decryptString($value);
        } catch (\Throwable $e) {
            return null;
        }
    }
}