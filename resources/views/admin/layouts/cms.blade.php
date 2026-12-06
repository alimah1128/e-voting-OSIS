@php
    $adminProfil = \App\Models\Admin::find(session('admin_id'));
    $namaAdmin   = session('admin_nama') ?: session('admin_username');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - Admin OSIS SMK Pertiwi Kuningan</title>
    <link rel="icon" type="image/png" href="{{ asset('image/logo-osis.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('image/logo-osis.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary:#05689f; --navy:#0b5a85; --soft:#e0f2fe; --bg:#f0f7ff; --line:#e2e8f0; }
        * { box-sizing:border-box; margin:0; padding:0; }
        body { font-family:'Poppins',sans-serif; background:var(--bg); color:#1e293b; min-height:100vh; }
        a { color:inherit; }
        [hidden] { display:none !important; }
        a:focus-visible, button:focus-visible, input:focus-visible, textarea:focus-visible, select:focus-visible { outline:3px solid #7dd3fc; outline-offset:2px; }

        /* ===== NAVBAR ATAS ===== */
        .topwrap { position:sticky; top:0; z-index:100; padding:10px 28px 12px; background:var(--bg); }
        .topbar { max-width:1280px; margin:0 auto; background:#fff; border-radius:999px; box-shadow:0 8px 26px rgba(7,89,133,.12);
                  display:grid; grid-template-columns:1fr auto 1fr; align-items:center; gap:12px; padding:8px 14px 8px 12px; }
        .brand { display:flex; align-items:center; gap:10px; text-decoration:none; }
        /* logo tampil utuh (tidak dipotong bulat) */
        .brand img { height:46px; width:auto; max-width:52px; object-fit:contain; flex-shrink:0; }
        .brand b { display:block; color:var(--navy); font-size:14px; line-height:1.2; }
        .brand small { display:block; color:#0284c7; font-size:12px; }
        .pills { display:flex; gap:10px; justify-content:center; }
        .pill { padding:10px 28px; border-radius:999px; border:2px solid #bae6fd; color:var(--navy); font-weight:600; font-size:14px;
                text-decoration:none; transition:.2s; background:#fff; }
        .pill:hover { background:#f0f9ff; }
        .pill.on { background:var(--primary); border-color:var(--primary); color:#fff; }
        .user { display:flex; align-items:center; gap:10px; justify-self:end; }
        .user .who { text-align:right; line-height:1.3; }
        .user .who b { display:block; font-size:13px; color:var(--navy); font-weight:600; }
        .user .who a { font-size:12px; color:#b91c1c; text-decoration:none; }
        .user .who a:hover { text-decoration:underline; }
        .avatar { width:40px; height:40px; border-radius:50%; background:var(--navy); color:#fff; font-weight:700; font-size:14px;
                  display:flex; align-items:center; justify-content:center; flex-shrink:0; border:none; padding:0; cursor:pointer;
                  overflow:hidden; font-family:inherit; transition:transform .2s ease, box-shadow .2s ease; }
        .avatar:hover { transform:scale(1.06); box-shadow:0 4px 12px rgba(7,89,133,.3); }
        .avatar img { width:100%; height:100%; object-fit:cover; }

        /* ===== SUB-TAB ===== */
        .subnav { max-width:1280px; margin:14px auto 0; background:#fff; border-radius:16px; padding:8px;
                  display:flex; gap:8px; overflow-x:auto; box-shadow:0 4px 16px rgba(2,132,199,.06); }
        .subnav a { padding:9px 18px; border-radius:12px; background:#eef3f9; color:var(--navy); font-weight:600; font-size:13.5px;
                    text-decoration:none; white-space:nowrap; transition:.2s; }
        .subnav a:hover { background:#dbeafe; }
        .subnav a.on { background:var(--primary); color:#fff; }

        .thumb-preview { position:relative; display:block; width:44px; height:44px; padding:0; border:0; background:none; border-radius:10px; cursor:zoom-in; overflow:hidden; }
        .thumb-preview img { width:100%; height:100%; object-fit:cover; }
        .thumb-preview:hover::after, .thumb-preview:focus-visible::after { content:'⌕'; position:absolute; inset:0; display:grid; place-items:center; background:#0008; color:#fff; font-size:26px; }
        .thumb-preview:focus-visible { outline:none; }
        #adminImagePreview { position:fixed; inset:0; z-index:500; display:none; align-items:center; justify-content:center; padding:24px; background:#000c; cursor:zoom-out; }
        #adminImagePreview.open { display:flex; }
        #adminImagePreview img { max-width:94vw; max-height:92vh; object-fit:contain; border-radius:12px; }

        /* ===== ISI HALAMAN ===== */
        .page { max-width:1280px; margin:0 auto; padding:22px 28px 70px; }
        .page-head { display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap; margin-bottom:20px; }
        .page-title { font-size:26px; color:var(--navy); font-weight:700; line-height:1.25; }
        .page-sub { color:#64748b; font-size:14px; margin-top:2px; }

        .card { background:#fff; border-radius:22px; padding:24px; box-shadow:0 6px 22px rgba(2,132,199,.07); }
        .card h3 { font-size:15px; color:var(--navy); font-weight:600; }
        .card-head { display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:14px; }
        .split { display:grid; grid-template-columns:minmax(0,1fr) 360px; gap:20px; align-items:start; }
        .two { display:grid; grid-template-columns:1fr 1fr; gap:28px; }

        .alert { background:#dcfce7; color:#166534; padding:12px 18px; border-radius:14px; margin-bottom:18px; font-size:14px; }
        .err { background:#fee2e2; color:#991b1b; padding:12px 18px; border-radius:14px; margin-bottom:18px; font-size:13px; }
        .toast { position:fixed; right:24px; bottom:24px; z-index:300; max-width:min(360px,calc(100vw - 32px)); padding:13px 18px; border-radius:14px; background:#166534; color:#fff; box-shadow:0 8px 28px rgba(15,23,42,.2); font-size:13px; animation:toast-in .2s ease-out; }
        .toast.error { background:#991b1b; }
        @keyframes toast-in { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:translateY(0); } }
        @media (prefers-reduced-motion:reduce) { .toast { animation:none; } }

        /* tombol */
        .btn { display:inline-flex; align-items:center; gap:6px; padding:10px 20px; border-radius:999px; border:none; cursor:pointer;
               font-family:inherit; font-size:13px; font-weight:600; text-decoration:none; background:#e2e8f0; color:#334155; transition:.2s; }
        .btn:hover { filter:brightness(.97); transform:translateY(-1px); }
        .btn:disabled { background:#e2e8f0 !important; color:#94a3b8 !important; cursor:not-allowed; filter:none; transform:none; }
        .btn-primary { background:var(--primary); color:#fff; }
        .btn-soft { background:var(--soft); color:#075985; }
        .btn-danger { background:#fee2e2; color:#b91c1c; }
        .btn-outline { background:#fff; border:1.5px solid #bae6fd; color:var(--navy); }
        .btn-sm { padding:6px 14px; font-size:12px; }
        .actions { display:flex; gap:8px; align-items:center; flex-wrap:wrap; }
        .actions form { display:inline; }

        /* tabel */
        .tbl-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; font-size:14px; }
        th { text-align:left; color:#64748b; font-size:11px; text-transform:uppercase; letter-spacing:.04em; padding:10px; border-bottom:1px solid var(--line); }
        td { padding:12px 10px; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
        tr:last-child td { border-bottom:none; }
        tr.row-on td { background:#f0f9ff; }
        .judul b { color:#0f172a; display:block; font-size:14px; }
        .judul small { color:#94a3b8; font-size:12px; }
        .thumb { width:44px; height:44px; border-radius:10px; object-fit:cover; display:flex; align-items:center; justify-content:center; font-size:20px; }
        .ph { background:repeating-linear-gradient(135deg,#d6ebfa 0 14px,#e8f4fc 14px 28px); }
        .badge { display:inline-block; padding:4px 12px; border-radius:999px; font-size:12px; font-weight:600; white-space:nowrap; }
        .b-aktif { background:#dcfce7; color:#166534; }
        .b-non { background:#e2e8f0; color:#475569; }
        .b-akan { background:#e0f2fe; color:#075985; }
        .b-selesai { background:#e2e8f0; color:#475569; }
        .kosong { text-align:center; color:#94a3b8; padding:30px 10px; }

        /* form */
        .fg { margin-bottom:16px; }
        .fg label.lb { display:block; font-size:11px; font-weight:600; color:#475569; margin-bottom:6px; text-transform:uppercase; letter-spacing:.04em; }
        .fg input[type=text], .fg input[type=email], .fg input[type=date], .fg input[type=number], .fg input[type=password], .fg select, .fg textarea {
            width:100%; padding:11px 14px; border:1px solid var(--line); border-radius:12px; font-family:inherit; font-size:14px; background:#f8fafc; color:#1e293b; }
        .fg textarea { min-height:100px; resize:vertical; line-height:1.6; }
        .fg input:focus, .fg textarea:focus, .fg select:focus { outline:none; border-color:#38bdf8; background:#fff; }
        .fg small { color:#94a3b8; font-size:12px; display:block; margin-top:5px; }
        .row2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
        .sel-on { background:#dcfce7 !important; color:#166534; font-weight:600; border-color:#bbf7d0 !important; }

        /* kotak foto */
        .photo-box { display:flex; align-items:center; justify-content:center; width:100%; aspect-ratio:16/7; border-radius:14px; cursor:pointer;
                     background-size:cover; background-position:center; margin-bottom:12px; position:relative; overflow:hidden;
                     font-family:ui-monospace,Menlo,monospace; font-size:11px; color:#0b5a85; }
        .photo-box.has-img { font-size:0; }
        .photo-box.big { aspect-ratio:4/3; }


        /* ===== MODAL KONFIRMASI LOGOUT ===== */
        .mlogout { position:fixed; inset:0; background:rgba(15,40,70,.5); display:none; align-items:center; justify-content:center; z-index:200; padding:20px; }
        .mlogout.open { display:flex; }
        .mlogout-box { background:#fff; border-radius:24px; padding:30px 34px; width:100%; max-width:380px; text-align:center; box-shadow:0 24px 60px rgba(0,0,0,.25); }
        .mlogout-ic { width:56px; height:56px; border-radius:50%; background:#dbeafe; color:var(--navy); display:flex; align-items:center; justify-content:center; font-size:22px; margin:0 auto 14px; }
        .mlogout-box h3 { color:#0f172a; font-size:17px; margin-bottom:6px; }
        .mlogout-box p { color:#64748b; font-size:13.5px; margin-bottom:20px; }
        .mlogout-box .actions { justify-content:center; }
        .mlogout-box .btn { padding:11px 26px; }

        /* ===== MODAL PROFIL ADMIN ===== */
        .mprofil { position:fixed; inset:0; background:rgba(15,40,70,.5); display:none; align-items:center; justify-content:center; z-index:210; padding:16px; }
        .mprofil.open { display:flex; }
        .mprofil-box { background:#fff; border-radius:24px; padding:28px 30px; width:100%; max-width:480px; max-height:90vh; overflow-y:auto;
                       box-shadow:0 24px 60px rgba(0,0,0,.25); }
        .mprofil-box h3 { color:var(--navy); font-size:18px; font-weight:700; }
        .mp-sub { color:#64748b; font-size:13px; margin:2px 0 18px; }
        .mp-ok { background:#f0fdf4; border:1px solid #bbf7d0; color:#16a34a; border-radius:12px; padding:11px 14px; font-size:13px; margin-bottom:14px; }
        .mp-err { background:#fef2f2; border:1px solid #fecaca; color:#dc2626; border-radius:12px; padding:11px 14px; font-size:13px; margin-bottom:14px; }
        .mp-err ul { margin:6px 0 0 18px; }
        .mp-fotowrap { text-align:center; margin-bottom:16px; }
        .mp-fotoarea { position:relative; display:inline-block; }
        .mp-foto { width:96px; height:96px; border-radius:50%; border:2px dashed #bae6fd; background:#f0f9ff; cursor:pointer;
                   display:flex; align-items:center; justify-content:center; overflow:hidden; color:#94a3b8; font-size:12px; text-align:center;
                   line-height:1.3; padding:8px; transition:.2s; }
        .mp-foto:hover { border-color:#38bdf8; background:#e0f2fe; }
        .mp-foto img { width:100%; height:100%; object-fit:cover; border-radius:50%; margin:-8px; padding:0; }
        .mp-hapus { position:absolute; top:-2px; right:-2px; width:26px; height:26px; border-radius:50%; background:#dc2626; color:#fff;
                    border:2px solid #fff; cursor:pointer; font-size:13px; line-height:1; display:flex; align-items:center; justify-content:center;
                    box-shadow:0 2px 6px rgba(0,0,0,.15); transition:.15s; }
        .mp-hapus:hover { background:#b91c1c; transform:scale(1.1); }
        .mp-hint { font-size:12px; color:#94a3b8; margin-top:8px; }
        .mp-passwrap { position:relative; }
        .mp-passwrap input { padding-right:78px !important; }
        .mp-eye { position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer;
                  color:#0284c7; font-family:inherit; font-size:12px; font-weight:600; padding:4px 6px; }
        .mp-actions { display:flex; gap:10px; margin-top:6px; }

        /* ===== MODAL PROFIL ADMIN (disamakan dengan halaman Data Siswa / Kandidat) ===== */
        .mprofil-box.pf { max-width:560px; border-radius:20px; padding:32px 30px; text-align:left; box-shadow:0 20px 50px rgba(0,0,0,.15); }
        .pf-title { font-size:18px; font-weight:700; color:#14406B; margin:0 0 4px; }
        .pf-subtitle { font-size:12px; color:#64748B; margin:0 0 18px; }

        .pf-group { margin-bottom:16px; }
        .pf-group > label { font-size:11px; font-weight:700; color:#64748B; letter-spacing:.5px; display:block; margin-bottom:6px; }

        .pf-field { position:relative; }
        .pf-field > i { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#94A3B8; font-size:14px; pointer-events:none; }
        .pf-field input { width:100%; padding:12px 14px 12px 40px; border-radius:12px; border:1px solid #E2E8F0; background:#F8FAFC;
                          font-family:inherit; font-size:13px; color:#334155; outline:none;
                          transition:border-color .2s ease, background .2s ease, box-shadow .2s ease; }
        .pf-field input::placeholder { color:#94A3B8; }
        .pf-field input:focus { border-color:#38BDF8; background:#fff; box-shadow:0 0 0 3px rgba(56,189,248,.15); }
        .pf-field.pw input { padding-right:44px; }
        .pf-eye { position:absolute; right:14px; top:50%; transform:translateY(-50%); background:none; border:none; color:#94A3B8;
                  cursor:pointer; padding:0; font-size:14px; display:flex; align-items:center; }

        .pf-fotoarea { position:relative; display:inline-block; }
        .pf-dropzone { display:block; width:100%; border:2px dashed #BAE6FD; border-radius:14px; background:#F0F9FF; text-align:center;
                       padding:36px 20px; cursor:pointer; transition:border-color .2s ease, background .2s ease, transform .2s ease; }
        .pf-dropzone:hover { border-color:#38BDF8; background:#E0F2FE; transform:translateY(-2px); }
        .pf-dz-icon { display:block; font-size:36px; color:#F0B429; margin-bottom:12px; }
        .pf-dz-sub { font-size:12px; font-weight:700; color:#94A3B8; }
        .pf-foto-img { display:block; margin:0 auto; border-radius:50%; width:90px; height:90px; object-fit:cover; }
        .pf-hapus { position:absolute; top:-4px; right:-4px; width:26px; height:26px; border-radius:50%; background:#DC2626; color:#fff;
                    border:2px solid #fff; display:flex; align-items:center; justify-content:center; font-size:12px; cursor:pointer;
                    box-shadow:0 2px 6px rgba(0,0,0,.15); transition:transform .15s ease, background .2s ease; }
        .pf-hapus:hover { background:#B91C1C; transform:scale(1.1); }

        @media (max-width:600px) { .mprofil-box.pf { padding:24px 18px; } }

        @media (max-width:960px){
            .split { grid-template-columns:1fr; }
            .two { grid-template-columns:1fr; gap:10px; }
        }
        @media (max-width:760px){
            .topwrap { padding:8px 12px 0; }
            .topbar { grid-template-columns:1fr auto; border-radius:26px; padding:8px 12px; }
            .pills { grid-column:1 / -1; grid-row:2; }
            .pills .pill { flex:1; text-align:center; padding:9px 12px; }
            .user .who b { display:none; }
            .page { padding:18px 14px 60px; }
            .page-title { font-size:22px; }
            .card { padding:18px; }
            .row2 { grid-template-columns:1fr; }
            .mprofil-box { padding:22px 18px; }
        }
        @media (prefers-reduced-motion:reduce){ *, *::before, *::after { transition-duration:.01ms !important; } }
    </style>
    @stack('styles')
    @include('admin.partials.mobile')
</head>
<body>
    <div class="topwrap">
        <header class="topbar">
            <a href="{{ route('admin.beranda') }}" class="brand">
                <img src="{{ asset('image/logo-osis.png') }}" alt="Logo OSIS">
                <div><b>OSIS SMK Pertiwi</b><small>Kuningan</small></div>
            </a>

            @php
                // halaman e-voting => tombol "Pemilihan" yang menyala
                $modePemilihan = request()->routeIs('admin.dashboard', 'admin.siswa.*', 'admin.kandidat.*', 'admin.periode.*', 'admin.hasil.*', 'admin.belumMemilih');
            @endphp
            <nav class="pills">
                <a href="{{ route('admin.beranda') }}" class="pill {{ $modePemilihan ? '' : 'on' }}">Dashboard</a>
                <a href="{{ route('admin.dashboard') }}" class="pill {{ $modePemilihan ? 'on' : '' }}">Pemilihan</a>
            </nav>

            <div class="user">
                <div class="who">
                    <b>{{ $namaAdmin }}</b>
                    <a href="#" onclick="event.preventDefault(); bukaModalLogout();">Logout</a>
                </div>
                <button type="button" class="avatar" onclick="bukaModalProfil()" title="Profil Admin" aria-label="Buka profil admin">
                    @if (session('admin_foto'))
                        <img src="{{ app(\App\Services\BlobStorage::class)->url(session('admin_foto')) }}" alt="Foto Admin">
                    @else
                        {{ strtoupper(substr($namaAdmin, 0, 1)) }}
                    @endif
                </button>
            </div>
        </header>

        @include('admin.partials.subnav')
    </div>

    <main class="page">
        @yield('content')
    </main>
    @if(session('success') || $errors->any())
        <div class="toast {{ $errors->any() ? 'error' : '' }}" role="status" aria-live="polite">
            @if(session('success')) {{ session('success') }} @else {{ $errors->first() }} @endif
        </div>
    @endif

    {{-- ===== MODAL PROFIL ADMIN ===== --}}
        <div class="mprofil" id="modalProfil" onclick="if(event.target===this)tutupModalProfil()">
        <div class="mprofil-box pf" role="dialog" aria-modal="true" aria-labelledby="judulProfil">
            <h3 id="judulProfil" class="pf-title">Profil Admin</h3>
            <p class="pf-subtitle">Kelola informasi akun admin kamu</p>

            @if (session('success_profil'))
                <div class="mp-ok">{{ session('success_profil') }}</div>
            @endif

            @if ($errors->profilForm->any())
                <div class="mp-err">
                    <strong>Ada kesalahan input:</strong>
                    <ul>
                        @foreach ($errors->profilForm->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="pf-group" style="text-align:center;">
                    <div class="pf-fotoarea">
                        <label for="inputFotoProfil" class="pf-dropzone">
                            <div id="previewFotoProfilWrapper">
                                @if ($adminProfil && $adminProfil->foto)
                                    <img src="{{ app(\App\Services\BlobStorage::class)->url($adminProfil->foto) }}" class="pf-foto-img" alt="Foto profil">
                                @else
                                    <i class="fa-regular fa-user pf-dz-icon"></i>
                                    <div class="pf-dz-sub">Klik untuk upload foto profil</div>
                                @endif
                            </div>
                        </label>
                        <button type="button" class="pf-hapus" id="btnHapusFoto" onclick="hapusFotoProfil()" title="Hapus foto profil"
                            style="{{ ($adminProfil && $adminProfil->foto) ? '' : 'display:none;' }}">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <input type="file" name="foto" id="inputFotoProfil" accept="image/*" style="display:none" onchange="previewFotoProfil(this)">
                    <input type="hidden" name="hapus_foto" id="hapusFotoFlag" value="0">
                </div>

                <div class="pf-group">
                    <label>Nama Lengkap</label>
                    <div class="pf-field">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $adminProfil->nama_lengkap ?? '') }}" placeholder="Nama lengkap admin">
                    </div>
                </div>

                <div class="pf-group">
                    <label>Username</label>
                    <div class="pf-field">
                        <i class="fa-solid fa-at"></i>
                        <input type="text" name="username" value="{{ old('username', $adminProfil->username ?? '') }}" placeholder="Username login">
                    </div>
                </div>

                <div class="pf-group">
                    <label>Password Saat Ini</label>
                    <div class="pf-field pw">
                        <i class="fa-solid fa-key"></i>
                        <input type="password" id="passwordProfilLama" readonly
                            value="{{ $adminProfil?->password_asli }}"
                            placeholder="Belum tersimpan. Isi Password Baru untuk mengatur."
                            autocomplete="off">
                        <button type="button" class="pf-eye" onclick="togglePasswordProfilField('passwordProfilLama', 'eyeProfilLama')">
                            <i class="fa-solid fa-eye" id="eyeProfilLama"></i>
                        </button>
                    </div>
                </div>

                <div class="pf-group">
                    <label>Password Baru</label>
                    <div class="pf-field pw">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" id="passwordProfil"
                            placeholder="Kosongkan jika tidak diganti" autocomplete="new-password"
                            data-lpignore="true" data-1p-ignore data-form-type="other">
                        <button type="button" class="pf-eye" onclick="togglePasswordProfilField('passwordProfil', 'eyeProfil')">
                            <i class="fa-solid fa-eye" id="eyeProfil"></i>
                        </button>
                    </div>
                </div>

                <div class="mp-actions">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <button type="button" class="btn btn-outline" onclick="tutupModalProfil()">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== MODAL KONFIRMASI LOGOUT ===== --}}
    <div class="mlogout" id="modalLogout" onclick="if(event.target===this)tutupModalLogout()">
        <div class="mlogout-box" role="dialog" aria-modal="true" aria-labelledby="judulLogout">
            <div class="mlogout-ic">⎋</div>
            <h3 id="judulLogout">Konfirmasi Logout</h3>
            <p>Yakin ingin logout dari panel admin?</p>
            <div class="actions">
                <a href="{{ route('admin.logout') }}" class="btn btn-primary">Ya, Logout</a>
                <button type="button" class="btn btn-outline" onclick="tutupModalLogout()">Batal</button>
            </div>
        </div>
    </div>

    <script>
        document.querySelector('.toast')?.addEventListener('click', function () { this.remove(); });
        if (document.querySelector('.toast')) setTimeout(function () { document.querySelector('.toast')?.remove(); }, 4000);

        function bukaModalLogout()  { document.getElementById('modalLogout').classList.add('open'); }
        function tutupModalLogout() { document.getElementById('modalLogout').classList.remove('open'); }
        function bukaModalProfil()  { document.getElementById('modalProfil').classList.add('open'); }
               
                function tutupModalProfil() {
            document.getElementById('modalProfil').classList.remove('open');

            // Sembunyikan lagi password kalau tadi sempat dilihat
            ['passwordProfilLama', 'passwordProfil'].forEach(function (id) {
                var el = document.getElementById(id);
                if (el) el.type = 'password';
            });
            ['eyeProfilLama', 'eyeProfil'].forEach(function (id) {
                var ic = document.getElementById(id);
                if (ic) ic.className = 'fa-solid fa-eye';
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { tutupModalLogout(); tutupModalProfil(); }
        });

        /* ===== Profil admin: pratinjau, hapus foto, lihat password ===== */
                /* ===== Profil admin: pratinjau, hapus foto, lihat password ===== */
        function previewFotoProfil(input) {
            if (!input.files || !input.files[0]) return;
            var reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('previewFotoProfilWrapper').innerHTML =
                    '<img src="' + e.target.result + '" class="pf-foto-img" alt="Foto profil">';
            };
            reader.readAsDataURL(input.files[0]);

            // Foto baru dipilih -> batalkan penanda hapus, tampilkan lagi tombol X
            document.getElementById('hapusFotoFlag').value = '0';
            document.getElementById('btnHapusFoto').style.display = 'flex';
        }

        function hapusFotoProfil() {
            document.getElementById('inputFotoProfil').value = '';
            document.getElementById('previewFotoProfilWrapper').innerHTML =
                '<i class="fa-regular fa-user pf-dz-icon"></i><div class="pf-dz-sub">Klik untuk upload foto profil</div>';
            // Tandai: foto beneran dihapus saat "Simpan Perubahan" diklik
            document.getElementById('hapusFotoFlag').value = '1';
            document.getElementById('btnHapusFoto').style.display = 'none';
        }

        // Ikon mata: lihat / sembunyikan isi kolom password
        function togglePasswordProfilField(inputId, iconId) {
            var input = document.getElementById(inputId);
            var ikon = document.getElementById(iconId);
            var sembunyi = input.type === 'password';
            input.type = sembunyi ? 'text' : 'password';
            ikon.className = sembunyi ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
        }

        function previewFotoTerpilih(input, imgId) {
            var img = document.getElementById(imgId);
            if (!input.files || !input.files[0] || !img) return;
            img.src = URL.createObjectURL(input.files[0]);
            img.hidden = false;
        }

        /* Pratinjau foto yang baru dipilih di dalam kotak foto (dipakai halaman konten) */
        function previewFoto(input, boxId) {
            var box = document.getElementById(boxId);
            if (!input.files || !input.files[0] || !box) return;
            var r = new FileReader();
            r.onload = function (e) {
                box.style.backgroundImage = "url('" + e.target.result + "')";
                box.classList.add('has-img');
                box.classList.remove('ph');
            };
            r.readAsDataURL(input.files[0]);
        }

        @if (session('success_profil') || $errors->profilForm->any())
            document.addEventListener('DOMContentLoaded', function () { bukaModalProfil(); });
        @endif
    </script>
    <div id="adminImagePreview" role="dialog" aria-modal="true" aria-label="Preview foto">
        <button type="button" aria-label="Tutup preview" style="position:absolute;top:20px;right:20px;border:0;border-radius:50%;width:42px;height:42px;font-size:26px;cursor:pointer">&times;</button>
        <img alt="">
    </div>
    <script>
        document.addEventListener('click', function (event) {
            var button = event.target.closest('.thumb-preview'), modal = document.getElementById('adminImagePreview');
            if (button) {
                var image = modal.querySelector('img');
                image.src = button.dataset.src;
                image.alt = button.getAttribute('aria-label') || 'Preview foto';
                modal.classList.add('open');
            } else if (modal.classList.contains('open') && (event.target === modal || event.target.closest('button'))) {
                modal.classList.remove('open');
                modal.querySelector('img').removeAttribute('src');
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                var modal = document.getElementById('adminImagePreview');
                modal.classList.remove('open');
                modal.querySelector('img').removeAttribute('src');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>