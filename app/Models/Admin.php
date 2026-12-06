<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Admin extends Model
{
    protected $table = 'admins';

    protected $fillable = [
        'username',
        'password',
        'password_asli',
        'nama_lengkap',
        'foto',
    ];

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