<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Rental Forklift Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        :root{--navy:#10233d;--gold:#f4b323}body{background:#f4f6f8;color:#172338}.sidebar{width:258px;min-height:100vh;background:var(--navy);color:white;flex-shrink:0}.brand{font-weight:800;letter-spacing:.04em}.equipment-icon{width:22px;height:22px;flex:0 0 22px;color:currentColor}.sidebar a{display:flex;align-items:center;gap:13px;color:#dce5f0;text-decoration:none;padding:11px 14px;border-radius:9px;margin:4px 0}.sidebar a:hover,.sidebar a.active{background:#263b57;color:var(--gold)}.sidebar a i{width:19px;text-align:center}.content{flex:1;min-width:0}.admin-card{border:0;border-radius:14px;box-shadow:0 5px 22px #1723380c}.table td,.table th{vertical-align:middle}.topbar{display:grid;grid-template-columns:minmax(180px,1fr) minmax(240px,420px) auto;align-items:center;gap:22px;min-height:76px;padding:12px 18px;border:1px solid #e7ebf0;border-radius:16px;background:#fff;box-shadow:0 4px 18px #17233809}.topbar-title h1{font-size:1.35rem}.admin-search{display:flex;align-items:center;gap:10px;height:44px;padding:4px 5px 4px 14px;border:1px solid #dfe5ed;border-radius:12px;background:#f8fafc;color:#8290a2}.admin-search:focus-within{border-color:#8ab4f8;box-shadow:0 0 0 3px #2b6de91a}.admin-search input{min-width:0;flex:1;border:0;outline:0;background:transparent;color:#172338;font-size:.88rem}.admin-search button{border:0;border-radius:9px;padding:8px 13px;background:#175cbe;color:#fff;font-size:.82rem;font-weight:700}.admin-search button:hover{background:#104a9c}.admin-user{display:flex;align-items:center;gap:11px;white-space:nowrap}.profile{width:38px;height:38px;display:grid;place-items:center;background:#fff0c9;color:#795400;border-radius:50%;font-weight:800}.logout{color:#ffe0e0!important}.logout:hover{background:#682f37!important;color:white!important}@media(max-width:900px){.topbar{grid-template-columns:1fr auto;gap:12px}.admin-search{grid-column:1/-1;grid-row:2;width:100%;max-width:none}.topbar-title{grid-column:1}.admin-user{grid-column:2;grid-row:1}}@media(max-width:767px){.sidebar{width:66px;padding:.75rem!important}.sidebar .nav-label,.sidebar .brand-label{display:none}.sidebar .brand{justify-content:center}.sidebar a{justify-content:center;padding:12px 4px}.sidebar a i{font-size:18px}.sidebar form button{padding:10px 0}.profile-info{display:none}}
    </style>
</head>
<body>
<div class="d-flex">
    <aside class="sidebar p-3">
        <div class="brand d-flex align-items-center gap-2 mb-4"><svg class="equipment-icon text-warning" viewBox="0 0 32 32" aria-hidden="true" focusable="false"><path d="M5 5v19h3V8h13v16h3V5H5Zm4 8v11h13V13H9Zm3 3h7v5h-7v-5Zm-1 10a3 3 0 1 0 6 0h-3a0 0 0 1 1-0 0h-3Zm9 0a3 3 0 1 0 6 0h-3a0 0 1 1-0 0h-3ZM2 26h27v2H2v-2Zm21-9h5l3 4v5h-3v-3h-5v-6Z" fill="currentColor"/></svg><span class="brand-label">RENTAL ADMIN</span></div>
        <nav aria-label="Navigasi administrator">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-gauge"></i><span class="nav-label">Dashboard</span></a>
            <div class="small text-uppercase text-white-50 px-3 mt-3 mb-1 nav-label">Kelola Konten</div>
            <a href="{{ route('admin.services.index') }}" class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}"><svg class="equipment-icon" viewBox="0 0 32 32" aria-hidden="true" focusable="false"><path d="M5 5v19h3V8h13v16h3V5H5Zm4 8v11h13V13H9Zm3 3h7v5h-7v-5Zm-1 10a3 3 0 1 0 6 0h-3a0 0 0 1 1-0 0h-3Zm9 0a3 3 0 1 0 6 0h-3a0 0 1 1-0 0h-3ZM2 26h27v2H2v-2Zm21-9h5l3 4v5h-3v-3h-5v-6Z" fill="currentColor"/></svg><span class="nav-label">Armada & Layanan</span></a>
            <a href="{{ route('admin.articles.index') }}" class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}"><i class="fa-solid fa-file-lines"></i><span class="nav-label">Artikel</span></a>
            <a href="{{ route('admin.news.index') }}" class="{{ request()->routeIs('admin.news.*') ? 'active' : '' }}"><i class="fa-solid fa-newspaper"></i><span class="nav-label">Berita</span></a>
            <a href="{{ route('admin.contacts.index') }}" class="{{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}"><i class="fa-solid fa-inbox"></i><span class="nav-label">Pesanan Masuk</span></a>
            <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><i class="fa-solid fa-gear"></i><span class="nav-label">Pengaturan</span></a>
        </nav>
        <a href="{{ route('home') }}" target="_blank" rel="noopener"><i class="fa-solid fa-globe"></i><span class="nav-label">Lihat Website</span></a>
        <form method="POST" action="{{ route('admin.logout') }}" class="mt-4">@csrf<button class="btn btn-outline-light btn-sm w-100"><i class="fa-solid fa-right-from-bracket"></i> <span class="nav-label">Keluar</span></button></form>
    </aside>
    <main class="content p-3 p-md-4">
        <header class="topbar mb-4">
            <div class="topbar-title"><div class="small text-secondary">Administrator</div><h1 class="h3 fw-bold mb-0">@yield('heading','Dashboard')</h1></div>
            <form class="admin-search" action="{{ route('admin.search') }}" method="GET" role="search">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input type="search" name="q" value="{{ request()->routeIs('admin.search') ? request('q') : '' }}" placeholder="Cari armada, konten, atau pesanan..." minlength="2" maxlength="100" aria-label="Cari di panel admin" required>
                <button type="submit">Cari</button>
            </form>
            <div class="admin-user"><div class="profile-info"><div class="fw-semibold">{{ auth()->user()->name }}</div><div class="small text-secondary">Administrator</div></div><div class="profile" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div></div>
        </header>
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>






