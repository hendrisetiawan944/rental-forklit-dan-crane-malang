@extends('frontend.layout')
@section('title','Rental Forklift dan Crane Malang | Beranda')
@section('content')
<style>
    .home-hero .hero-copy{max-width:700px;padding:72px 0}
    .home-hero .hero-copy p{font-size:1.08rem;line-height:1.75}
    .home-hero-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:26px}
    .home-hero-actions .btn{margin:0!important}
    .home-section-head{display:flex;align-items:flex-end;justify-content:space-between;gap:20px;margin-bottom:30px}
    .home-section-head .section-heading{margin:0}
    .home-section-head .section-heading h2{max-width:720px;margin-bottom:0;line-height:1.2}
    .home-services .service-card{height:100%;overflow:hidden;border:1px solid #e3e9f0;border-top:4px solid var(--yellow);border-radius:18px;background:#fff;box-shadow:0 12px 30px #15284612;transition:transform .22s,box-shadow .22s}
    .home-services .service-card:hover{transform:translateY(-5px);box-shadow:0 18px 38px #15284620}
    .home-services .service-card>img,.home-services .placeholder-img{height:250px}
    .home-services .service-card>img{transition:transform .3s}
    .home-services .service-card:hover>img{transform:scale(1.035)}
    .home-services .service-card-body{display:flex;flex-direction:column;height:calc(100% - 250px);padding:22px!important}
    .home-services .service-card h3{margin:0 0 14px;color:var(--navy);font-size:1.3rem;font-weight:800}
    .home-services .service-specs{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px}
    .home-services .service-specs span{padding:6px 10px;border:1px solid #e5eaf0;border-radius:999px;background:#f5f7fa;color:#526176;font-size:.78rem}
    .home-services .service-specs strong{color:#a66c00}
    .home-services .service-description{flex:1;min-height:70px;color:#667387;line-height:1.65}
    .home-services .service-action{display:flex;align-items:center;justify-content:space-between;width:100%;margin-top:16px;padding:11px 14px;border-radius:10px;background:var(--navy);color:white;text-decoration:none;font-weight:700;transition:background .2s}
    .home-services .service-action i{color:var(--yellow);transition:transform .2s}
    .home-services .service-action:hover{background:#203b60;color:white}
    .home-services .service-action:hover i{transform:translateX(4px)}
    .home-view-all{display:inline-flex;align-items:center;gap:9px;padding:10px 16px;border:1px solid #dbe2ea;border-radius:999px;background:#fff;color:#10233d;font-weight:700;text-decoration:none;white-space:nowrap;transition:all .2s}
    .home-view-all i{color:#d99808;transition:transform .2s}
    .home-view-all:hover,.home-view-all:focus-visible{transform:translateY(-2px);border-color:#10233d;background:#10233d;color:#fff}
    .home-view-all:hover i,.home-view-all:focus-visible i{transform:translateX(3px);color:#f4b323}
    .home-why .section-heading{margin-bottom:30px}
    .home-why-item{height:100%;padding:24px;border:1px solid #ffffff1c;border-radius:14px;background:#ffffff08}
    .home-why-item h3{display:flex;align-items:center;gap:10px;margin-bottom:10px;font-size:1.05rem;font-weight:800}
    .home-why-item h3 i{color:var(--yellow)}
    .home-why-item p{margin:0;color:#bdc8d6;line-height:1.7}
    .home-testimonial{height:100%;padding:26px;border:1px solid #e8edf2;border-radius:16px;background:#f7f9fc;box-shadow:0 8px 24px #17233808}
    .home-testimonial-stars{margin-bottom:13px;color:#e8a900;letter-spacing:3px}
    .home-testimonial blockquote{margin:0;color:#59677b;line-height:1.75}
    .home-testimonial h3{margin:18px 0 2px;color:var(--navy);font-size:1rem;font-weight:800}
    .home-testimonial small{color:#778396}
    .home-post-section{background:#f7f9fc}
    .home-post-section .post-card{height:100%}
    .home-cta{padding:54px 0;background:#fff3d2}
    .home-cta h2{margin-bottom:8px;color:var(--navy);font-size:clamp(1.5rem,3vw,2rem);font-weight:850}
    .home-cta p{margin:0;color:#626f82;line-height:1.65}
    @media(max-width:767.98px){
        .home-hero .hero-copy{padding:58px 0}
        .home-hero .hero-copy p{font-size:1rem}
        .home-section-head{align-items:flex-start;flex-direction:column;gap:14px}
        .home-services .service-card>img,.home-services .placeholder-img{height:220px}
        .home-services .service-card-body{height:calc(100% - 220px);padding:18px!important}
        .home-services .service-description{min-height:0}
        .home-why-item{padding:20px}
    }
    @media(max-width:575.98px){.home-hero-actions{flex-direction:column;align-items:stretch}.home-hero-actions .btn{width:100%}.home-view-all{padding:8px 13px;font-size:.88rem}}
</style>
<div class="home-page">
    <section class="hero home-hero">
        <div class="container">
            <div class="row align-items-center min-vh-75">
                <div class="col-lg-8">
                    <div class="hero-copy">
                        <span class="eyebrow">MITRA ALAT BERAT ANDA</span>
                        <h1>Rental Forklift dan Crane <span>Malang</span></h1>
                        <p class="lead">Solusi penyewaan alat berat untuk kebutuhan industri, pergudangan, dan proyek. Kami membantu Anda memilih unit yang sesuai dengan kebutuhan pekerjaan.</p>
                        <div class="home-hero-actions">
                            <a class="btn btn-warning btn-lg" href="{{ route('contact') }}">Hubungi Kami <i class="fa-solid fa-arrow-right ms-1" aria-hidden="true"></i></a>
                            <a class="btn btn-outline-light btn-lg" href="{{ route('services.index') }}">Lihat Armada &amp; Layanan</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container section-pad home-services">
        <div class="home-section-head">
            <div class="section-heading"><span>ARMADA KAMI</span><h2>Solusi alat berat untuk pekerjaan Anda</h2></div>
            <a class="home-view-all" href="{{ route('services.index') }}">Semua armada <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="row g-4">
            @forelse($services as $service)
                <div class="col-md-6 col-lg-4">
                    <article class="service-card">
<<<<<<< HEAD
                        @if($service->image_url)
                            <img src="{{ $service->image_url }}" alt="{{ $service->title }}" loading="lazy">
                        @else
                            <div class="placeholder-img"><i class="fa-solid fa-truck-moving" aria-hidden="true"></i></div>
                        @endif
=======
                        <x-safe-image :src="$service->display_image" :alt="$service->title" loading="lazy" />
>>>>>>> origin/main
                        <div class="service-card-body">
                            <h3>{{ $service->title }}</h3>
                            @if($service->brand_model || $service->capacity)
                                <div class="service-specs">
                                    @if($service->brand_model)<span><strong>Merek/tipe:</strong> {{ $service->brand_model }}</span>@endif
                                    @if($service->capacity)<span><strong>Kapasitas:</strong> {{ $service->capacity }}</span>@endif
                                </div>
                            @endif
                            <p class="service-description">{{ \Illuminate\Support\Str::limit($service->specifications ?: ($service->description ?: $service->excerpt), 140) }}</p>
                            <a class="service-action" href="{{ route('services.show',$service->slug) }}">Lihat detail unit <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12"><p class="text-secondary mb-0">Informasi armada sedang disiapkan.</p></div>
            @endforelse
        </div>
    </section>

    <section class="why home-why">
        <div class="container section-pad">
            <div class="section-heading text-white"><span>MENGAPA MEMILIH KAMI</span><h2>Dukungan untuk kelancaran pekerjaan</h2></div>
            <div class="row g-3 g-lg-4">
                <div class="col-md-4"><article class="home-why-item h-100"><h3><i class="fa-solid fa-helmet-safety" aria-hidden="true"></i> Mengutamakan keselamatan</h3><p>Perencanaan kebutuhan alat dengan memperhatikan kondisi dan keselamatan kerja.</p></article></div>
                <div class="col-md-4"><article class="home-why-item h-100"><h3><i class="fa-solid fa-gears" aria-hidden="true"></i> Pilihan unit</h3><p>Konsultasikan jenis dan kapasitas unit sesuai kebutuhan pekerjaan Anda.</p></article></div>
                <div class="col-md-4"><article class="home-why-item h-100"><h3><i class="fa-solid fa-headset" aria-hidden="true"></i> Respons konsultasi</h3><p>Tim siap membantu memberikan informasi layanan dan ketersediaan unit.</p></article></div>
            </div>
        </div>
    </section>

    @if($testimonials->isNotEmpty())
        <section class="container section-pad">
            <div class="section-heading"><span>TESTIMONI</span><h2>Dipercaya untuk mendukung pekerjaan</h2></div>
            <div class="row g-4">
                @foreach($testimonials as $testimonial)
                    <div class="col-md-4"><article class="home-testimonial">
                        <div class="home-testimonial-stars" role="img" aria-label="5 dari 5 bintang">★★★★★</div>
                        <blockquote>“{{ $testimonial->content }}”</blockquote>
                        <h3>{{ $testimonial->name }}</h3>
                        @if($testimonial->company)<small>{{ $testimonial->company }}</small>@endif
                    </article></div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="home-post-section">
        <div class="container section-pad">
            <div class="home-section-head">
                <div class="section-heading"><span>WAWASAN</span><h2>Artikel terbaru</h2></div>
                <a class="home-view-all" href="{{ route('articles.index') }}">Semua artikel <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="row g-4">
                @forelse($articles as $item)
                    <div class="col-12 col-sm-6 col-lg-4"><article class="post-card">
                        <div class="post-image">
<<<<<<< HEAD
                            @if($item->image_url)<img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy">@else<i class="fa-regular fa-file-lines" aria-hidden="true"></i>@endif
=======
                            <x-safe-image :src="$item->image" :alt="$item->title" loading="lazy" />
>>>>>>> origin/main
                        </div>
                        <div class="post-content"><small>{{ optional($item->published_at)->format('d M Y') }}</small><h5>{{ $item->title }}</h5><p>{{ $item->excerpt }}</p><a href="{{ route('articles.show',$item->slug) }}">Baca selengkapnya <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
                    </article></div>
                @empty
                    <div class="col-12"><p class="text-secondary mb-0">Artikel terbaru akan segera hadir.</p></div>
                @endforelse
            </div>
        </div>
    </section>

    @if($news->isNotEmpty())
        <section class="container section-pad">
            <div class="home-section-head">
                <div class="section-heading"><span>UPDATE TERBARU</span><h2>Berita perusahaan</h2></div>
                <a class="home-view-all" href="{{ route('news.index') }}">Semua berita <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="row g-4">
                @foreach($news as $item)
                    <div class="col-12 col-sm-6 col-lg-4"><article class="post-card">
                        <div class="post-image">
<<<<<<< HEAD
                            @if($item->image_url)<img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy">@else<i class="fa-regular fa-newspaper" aria-hidden="true"></i>@endif
=======
                            <x-safe-image :src="$item->image" :alt="$item->title" loading="lazy" />
>>>>>>> origin/main
                        </div>
                        <div class="post-content"><small>{{ optional($item->published_at)->format('d M Y') }}</small><h5>{{ $item->title }}</h5><p>{{ $item->excerpt }}</p><a href="{{ route('news.show',$item->slug) }}">Baca selengkapnya <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
                    </article></div>
                @endforeach
            </div>
        </section>
    @endif

    
</div>
@endsection
