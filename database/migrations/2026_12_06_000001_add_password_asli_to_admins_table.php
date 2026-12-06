<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->text('password_asli')->nullable()->after('password');
        });

        // Kalau password admin masih bawaan seeder (admin123), langsung diisi otomatis.
        // Kalau sudah pernah diganti, tidak bisa dilacak (isi lewat Password Baru).
        foreach (DB::table('admins')->get() as $a) {
            if (Hash::check('admin123', $a->password)) {
                DB::table('admins')->where('id', $a->id)->update([
                    'password_asli' => Crypt::encryptString('admin123'),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn('password_asli');
        });
    }
};