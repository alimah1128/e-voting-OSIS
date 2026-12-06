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
        Schema::table('siswas', function (Blueprint $table) {
            $table->text('password_asli')->nullable()->after('password');
        });

        // Siswa lama yang password-nya masih sama dengan NIS (password awal)
        // langsung diisi otomatis. Yang sudah pernah diganti tidak bisa dilacak.
        foreach (DB::table('siswas')->get() as $s) {
            if (Hash::check((string) $s->nis, $s->password)) {
                DB::table('siswas')->where('id', $s->id)->update([
                    'password_asli' => Crypt::encryptString((string) $s->nis),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            $table->dropColumn('password_asli');
        });
    }
};