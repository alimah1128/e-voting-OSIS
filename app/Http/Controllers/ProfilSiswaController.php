<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Services\BlobStorage;
use Illuminate\Http\Request;

class ProfilSiswaController extends Controller
{
    /**
     * Tampilkan halaman profil siswa yang sedang login (read-only)
     */
    public function index()
    {
        $siswaAktif = Siswa::findOrFail(session('siswa_id'));
        $siswa = $siswaAktif;

        return view('profil-siswa', compact('siswaAktif', 'siswa'));
    }

    /**
     * Tampilkan form edit profil (foto & username)
     */
    public function edit()
    {
        $siswaAktif = Siswa::findOrFail(session('siswa_id'));
        $siswa = $siswaAktif;

        return view('edit-profil', compact('siswaAktif', 'siswa'));
    }

    /**
     * Simpan perubahan profil (foto, hapus foto, & username).
     * Password TIDAK bisa diubah siswa sendiri (hanya admin yang bisa reset).
     */
    public function update(Request $request)
    {
        $siswa = Siswa::findOrFail(session('siswa_id'));

        // Username hanya diperiksa ketat kalau memang diubah (username lama dari admin/import tetap aman)
        $inputUsername   = trim((string) $request->input('username'));
        $usernameBerubah = $inputUsername !== $siswa->username;

        if ($usernameBerubah) {
            // Username baru dibuat huruf kecil supaya konsisten
            $request->merge(['username' => strtolower($inputUsername)]);
            $aturanUsername = ['required', 'min:4', 'max:30', 'regex:/^[a-z0-9._]+$/', 'unique:siswas,username,' . $siswa->id];
        } else {
            $aturanUsername = ['required'];
        }

        $request->validate([
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'username'   => $aturanUsername,
            'hapus_foto' => 'nullable|in:0,1',
        ], [
            'foto.image'        => 'File foto harus berupa gambar.',
            'foto.mimes'        => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'foto.max'          => 'Ukuran foto maksimal 4 MB.',
            'username.required' => 'Username tidak boleh kosong.',
            'username.min'      => 'Username minimal 4 karakter.',
            'username.max'      => 'Username maksimal 30 karakter.',
            'username.regex'    => 'Username hanya boleh berisi huruf kecil, angka, titik, dan garis bawah (tanpa spasi).',
            'username.unique'   => 'Username sudah dipakai siswa lain, coba yang lain.',
        ]);

        $data = [];
        $lama = $siswa->foto;

        if ($request->hasFile('foto')) {
            // Ganti dengan foto baru: unggah dulu, file lama dihapus setelah DB diperbarui
            $data['foto'] = app(BlobStorage::class)->upload($request->file('foto'), 'siswa');
        } elseif ($request->input('hapus_foto') === '1') {
            // Tombol X ditekan dan tidak ada foto baru: kolom dikosongkan, file lama dihapus setelahnya
            $data['foto'] = null;
        }

        // Username baru langsung tersimpan di tabel siswas, jadi di halaman admin
        // (Data Siswa) otomatis ikut berubah, dan dipakai untuk login berikutnya.
        if ($usernameBerubah) {
            $data['username'] = $request->username;
        }

        if (! empty($data)) {
            $siswa->update($data);

            if (array_key_exists('foto', $data)) $this->hapusFileFoto($lama);
        }

        return redirect()->route('siswa.profil')->with('success', 'Profil berhasil diperbarui.');
    }

    /** Hapus file foto lama dari Blob (kalau ada) */
    private function hapusFileFoto(?string $namaFile): void
    {
        app(BlobStorage::class)->hapus($namaFile);
    }
}