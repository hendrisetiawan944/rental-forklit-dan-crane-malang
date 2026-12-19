<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Administrator | Rental Forklift</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{--navy:#10233d;--gold:#f4b323;--muted:#697586}*{box-sizing:border-box}
        body{min-height:100vh;margin:0;background:#f4f6f8;color:var(--navy);font-family:"Plus Jakarta Sans","Instrument Sans",system-ui,sans-serif;font-size:15px}
        .shell{min-height:100vh;display:grid;grid-template-columns:minmax(0,1.05fr) minmax(380px,.95fr)}
        .visual{position:relative;display:flex;align-items:flex-end;overflow:hidden;padding:clamp(32px,7vw,88px);background:linear-gradient(145deg,#0a1728e8,#102b49c9),url('https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=85') center/cover;color:white}
        .visual:after{position:absolute;inset:auto 0 0;height:45%;content:"";background:linear-gradient(transparent,#09152599)}.visual-copy{z-index:1;max-width:580px}.eyebrow{color:var(--gold);font-size:.76rem;font-weight:800;letter-spacing:.17em;text-transform:uppercase}.visual h1{font-size:clamp(2.2rem,4.6vw,4.3rem);line-height:1.06;font-weight:800;letter-spacing:-.045em;margin:16px 0}.visual p{max-width:470px;color:#d4dfeb;font-size:1.05rem;line-height:1.7}
        .panel{display:grid;place-items:center;padding:32px}.card-login{width:min(440px,100%)}.brand{display:flex;align-items:center;gap:12px;margin-bottom:54px;font-weight:800;letter-spacing:.02em}.brand-mark{width:64px;height:64px;display:block;object-fit:cover;flex:0 0 64px;border-radius:10px}.brand small{display:block;margin-top:2px;color:var(--muted);font-weight:500;letter-spacing:0}
        h2{font-size:2rem;font-weight:800;letter-spacing:-.04em}.sub{color:var(--muted);margin:8px 0 30px}.form-label{font-size:.88rem;font-weight:700}.form-control{min-height:50px;border-color:#dce2e9;border-radius:10px;padding:12px 14px}.form-control:focus{border-color:var(--gold);box-shadow:0 0 0 .22rem #f4b32330}.input-group .form-control{border-right:0}.input-group-text{background:#fff;border-color:#dce2e9;border-left:0;border-radius:0 10px 10px 0;cursor:pointer;color:#667487}.btn-login{min-height:51px;border:0;border-radius:10px;background:var(--navy);color:#fff;font-weight:750;transition:.2s}.btn-login:hover{background:#1a385e;color:white;transform:translateY(-1px)}.btn-login:disabled{opacity:.7;transform:none}.return{color:#637184;text-decoration:none;font-size:.9rem}.return:hover{color:var(--navy)}.security{font-size:.8rem;color:#768394}.alert{border-radius:10px}
        @media(max-width:850px){.shell{grid-template-columns:1fr}.visual{display:none}.panel{min-height:100vh;padding:28px 22px}.brand{margin-bottom:42px}}
    </style>
</head>
<body>
<main class="shell">
    <section class="visual" aria-label="Rental Forklift">
        <div class="visual-copy"><div class="eyebrow">Rental Forklift &amp; Crane Malang</div><h1>Kelola bisnis lebih mudah.</h1><p>Masuk ke ruang administrator untuk mengelola konten website dan melayani pelanggan.</p></div>
    </section>
    <section class="panel">
        <div class="card-login">
            <div class="brand"><img class="brand-mark" src="{{ asset('images/logo-alat-berat.jpeg') }}" alt="Logo Rental Forklift dan Crane"><span>RENTAL FORKLIFT<small>ADMINISTRATOR</small></span></div>
            <h2>Selamat datang</h2><p class="sub">Masuk dengan akun administrator Anda.</p>
            @if(session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif
            @if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
            <form id="login-form" method="POST" action="{{ route('admin.login.submit') }}">
                @csrf
                <div class="mb-3"><label for="identity" class="form-label">Email atau username</label><input id="identity" class="form-control @error('identity') is-invalid @enderror" type="text" name="identity" value="{{ old('identity') }}" autocomplete="username" placeholder="admin@perusahaan.com" required autofocus></div>
                <div class="mb-3"><label for="password" class="form-label">Password</label><div class="input-group"><input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" autocomplete="current-password" placeholder="Masukkan password" required><button class="input-group-text" id="toggle-password" type="button" aria-label="Tampilkan password" aria-pressed="false">Tampilkan</button></div></div>
                <div class="d-flex justify-content-between align-items-center mb-4"><label class="form-check d-flex gap-2 align-items-center mb-0"><input class="form-check-input mt-0" type="checkbox" name="remember" value="1"><span class="form-check-label small">Ingat saya</span></label><span class="security">Akses khusus admin</span></div>
                <button id="submit-button" class="btn btn-login w-100" type="submit"><span class="button-label">Masuk ke Dashboard</span></button>
            </form>
            <div class="text-center mt-4"><a class="return" href="{{ route('home') }}">â† Kembali ke website</a></div>
        </div>
    </section>
</main>
<script>
    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('toggle-password');
    toggleButton.addEventListener('click', () => {
        const visible = passwordInput.type === 'password';
        passwordInput.type = visible ? 'text' : 'password';
        toggleButton.textContent = visible ? 'Sembunyikan' : 'Tampilkan';
        toggleButton.setAttribute('aria-label', visible ? 'Sembunyikan password' : 'Tampilkan password');
        toggleButton.setAttribute('aria-pressed', String(visible));
    });
    document.getElementById('login-form').addEventListener('submit', () => {
        const button = document.getElementById('submit-button');
        button.disabled = true;
        button.querySelector('.button-label').textContent = 'Memeriksa akunâ€¦';
    });
</script>
</body>
</html>




