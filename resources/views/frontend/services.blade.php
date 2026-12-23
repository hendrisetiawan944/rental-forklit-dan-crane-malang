@extends('frontend.layout')
@section('title','Armada & Layanan')
@section('content')
<style>
    .services-list .service-card{height:100%;overflow:hidden;border:1px solid #e3e9f0;border-top:4px solid var(--yellow);border-radius:18px;background:#fff;box-shadow:0 12px 30px #15284612;transition:transform .22s,box-shadow .22s}
    .services-list .service-card:hover{transform:translateY(-5px);box-shadow:0 18px 38px #15284620}
    .services-list .service-card>img,.services-list .placeholder-img{height:260px}
    .services-list .service-card>img{transition:transform .3s}
    .services-list .service-card:hover>img{transform:scale(1.035)}
    .services-list .service-card-body{padding:22px!important}
    .services-list .service-card h4{margin:0 0 14px;color:var(--navy);font-size:1.35rem;font-weight:800}
    .services-list .service-specs{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px}
    .services-list .service-specs span{padding:6px 10px;border:1px solid #e5eaf0;border-radius:999px;background:#f5f7fa;color:#526176;font-size:.78rem}
    .services-list .service-specs strong{color:#a66c00}
    .services-list .service-description{min-height:72px;color:#667387;line-height:1.65}
    .services-list .service-action{display:flex!important;align-items:center;justify-content:space-between;width:100%;margin-top:18px;padding:11px 14px;border-radius:10px;background:var(--navy);color:white;text-decoration:none;font-weight:700;transition:background .2s}
    .services-list .service-action i{color:var(--yellow);transition:transform .2s}
    .services-list .service-action:hover{background:#203b60;color:white}
    .services-list .service-action:hover i{transform:translateX(4px)}
    @media(max-width:575.98px){.services-list .service-card>img,.services-list .placeholder-img{height:220px}.services-list .service-description{min-height:0}}
</style>
<section class="page-hero"><div class="container"><span>LAYANAN KAMI</span><h1>Armada & Layanan Kami</h1><p>Pilihan layanan rental alat berat untuk berbagai kebutuhan pekerjaan.</p></div></section>
<main class="container section-pad services-list"><div class="row g-4">
    @forelse($services as $service)
        <div class="col-md-6 col-lg-4"><article class="service-card">
<<<<<<< HEAD
            @if($service->image_url)<img src="{{ $service->image_url }}" alt="{{ $service->title }}" loading="lazy">@else<div class="placeholder-img"><i class="fa-solid fa-truck-moving" aria-hidden="true"></i></div>@endif
=======
            <x-safe-image :src="$service->display_image" :alt="$service->title" loading="lazy" />
>>>>>>> origin/main
            <div class="service-card-body"><h4>{{ $service->title }}</h4>
                @if($service->brand_model || $service->capacity)<div class="service-specs">@if($service->brand_model)<span><strong>Merek/tipe:</strong> {{ $service->brand_model }}</span>@endif @if($service->capacity)<span><strong>Kapasitas:</strong> {{ $service->capacity }}</span>@endif</div>@endif
                <p class="service-description">{{ \Illuminate\Support\Str::limit($service->specifications ?: ($service->description ?: $service->excerpt), 140) }}</p>
                <a class="service-action" href="{{ route('services.show',$service->slug) }}">Lihat detail unit <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </article></div>
    @empty
        <p>Belum ada layanan yang dipublikasikan.</p>
    @endforelse
</div><div class="mt-4">{{ $services->links() }}</div></main>
@endsection
