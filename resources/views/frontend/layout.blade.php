<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title', $settings['company_name'] ?? 'Rental Forklift dan Crane Malang')</title><meta name="description" content="@yield('meta','Jasa rental forklift dan crane untuk kebutuhan industri dan proyek di Malang.')"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet"><link href="{{ asset('css/site.css') }}" rel="stylesheet"><style>.navbar-brand{white-space:nowrap;display:flex;align-items:center;gap:9px}.navbar-brand .brand-mark{flex:0 0 auto;width:76px;height:76px;margin:0;object-fit:cover;object-position:center;background:transparent;border-radius:0}.brand-copy{display:flex;flex-direction:column;line-height:1.15}.navbar-brand .brand-name{font-size:1.05rem}.brand-address{font-size:.78rem;font-weight:500;color:#d7dfeb;margin-top:5px}.brand-address i{color:var(--yellow);margin-right:4px}.hero .eyebrow,.section-heading span,.page-hero span{font-size:22px}@media(max-width:575.98px){.navbar-brand .brand-name{font-size:.82rem}.navbar-brand .brand-mark{width:60px;height:60px;margin-right:0}.brand-address{font-size:.7rem;margin-top:3px}}</style></head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark main-nav sticky-top"><div class="container"><a class="navbar-brand fw-bold" href="{{ route('home') }}"><img class="brand-mark" src="{{ asset('images/logo-alat-berat.jpeg') }}" alt="Logo Rental Forklift dan Crane"><span class="brand-copy"><span class="brand-name">RENTAL FORKLIFT DAN CRANE</span><small class="brand-address"><i class="fa-solid fa-location-dot" aria-hidden="true"></i>{{ $settings['address'] ?? 'Malang, Jawa Timur' }}</small></span></a><button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="nav"><ul class="navbar-nav ms-auto align-items-lg-center"><li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li><li class="nav-item"><a class="nav-link" href="{{ route('services.index') }}">Armada & Layanan</a></li><li class="nav-item"><a class="nav-link" href="{{ route('articles.index') }}">Artikel</a></li><li class="nav-item"><a class="nav-link" href="{{ route('news.index') }}">Berita</a></li><li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Hubungi Kami</a></li></ul><form class="nav-search ms-lg-3" action="{{ route('search') }}" method="GET" role="search"><label class="visually-hidden" for="navSearch">Cari layanan, artikel, atau berita</label><input id="navSearch" type="search" name="q" value="{{ request()->routeIs('search') ? request('q') : '' }}" placeholder="Cari..." minlength="2" maxlength="100" required><button type="submit" aria-label="Cari"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button></form></div></div></nav>
@if(session('success'))<div class="site-toast" id="siteSuccessToast" role="status" aria-live="polite"><span class="site-toast-icon" aria-hidden="true"><i class="fa-solid fa-check"></i></span><span>{{ session('success') }}</span><button type="button" class="site-toast-close" aria-label="Tutup notifikasi" onclick="this.closest('.site-toast').remove()">&times;</button></div>@endif
@yield('content')
<footer class="footer site-footer mt-5">
    <div class="container">
        <div class="row g-4 g-lg-5 site-footer-main">
            <div class="col-lg-5 col-md-6">
                <span class="site-footer-eyebrow">Mitra alat berat Anda</span>
                <h2 class="site-footer-company">{{ $settings['company_name'] ?? 'Rental Forklift dan Crane Malang' }}</h2>
                <p class="site-footer-description">Mitra penyewaan alat berat untuk mendukung kebutuhan industri, pergudangan, dan proyek Anda.</p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h3 class="site-footer-title">Navigasi</h3>
                <nav class="site-footer-links" aria-label="Navigasi footer">
                    <a href="{{ route('home') }}">Beranda <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                    <a href="{{ route('services.index') }}">Armada &amp; Layanan <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                    <a href="{{ route('articles.index') }}">Artikel <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                    <a href="{{ route('news.index') }}">Berita <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </nav>
            </div>
            <div class="col-lg-4 col-md-12">
                <h3 class="site-footer-title">Hubungi Kami</h3>
                <div class="site-footer-contact">
                    <p><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>{{ $settings['address'] ?? 'Malang, Jawa Timur' }}</span></p>
                    <p><i class="fa-solid fa-phone" aria-hidden="true"></i><a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['phone'] ?? '') }}">{{ $settings['phone'] ?? 'Telepon belum tersedia' }}</a></p>
                    <p><i class="fa-solid fa-envelope" aria-hidden="true"></i><a href="mailto:{{ $settings['email'] ?? '' }}">{{ $settings['email'] ?? 'Email belum tersedia' }}</a></p>
                </div>
                <a class="site-footer-contact-link" href="{{ route('contact') }}">Kirim pertanyaan <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
        <div class="site-footer-bottom"><span>&copy; {{ date('Y') }} {{ $settings['company_name'] ?? 'Rental Forklift dan Crane Malang' }}. Hak cipta dilindungi.</span><span><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Malang, Jawa Timur</span></div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@if(session('success'))<script>
(()=>{
    const toast=document.getElementById('siteSuccessToast');
    if(!toast) return;
    window.setTimeout(()=>{toast.classList.add('is-hiding');window.setTimeout(()=>toast.remove(),300)},5000);
    try {
        const AudioContextClass=window.AudioContext||window.webkitAudioContext;
        if(!AudioContextClass) return;
        const context=new AudioContextClass();
        const play=()=>{
            const oscillator=context.createOscillator();
            const gain=context.createGain();
            oscillator.type='sine';
            oscillator.frequency.setValueAtTime(880,context.currentTime);
            oscillator.frequency.setValueAtTime(1174,context.currentTime+0.11);
            gain.gain.setValueAtTime(0.0001,context.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.12,context.currentTime+0.025);
            gain.gain.exponentialRampToValueAtTime(0.0001,context.currentTime+0.28);
            oscillator.connect(gain);gain.connect(context.destination);
            oscillator.start();oscillator.stop(context.currentTime+0.3);
            window.setTimeout(()=>context.close(),400);
        };
        if(context.state==='suspended') context.resume().then(play).catch(()=>{}); else play();
    } catch(error) { /* Notifikasi visual tetap tampil jika audio tidak tersedia. */ }
})();
</script>@endif
</body></html>







