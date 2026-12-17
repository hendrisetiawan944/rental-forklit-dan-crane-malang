@extends('frontend.layout')
@section('title','Armada & Layanan')
@section('content')
<section class="page-hero"><div class="container"><span>LAYANAN KAMI</span><h1>Armada & Layanan Kami</h1><p>Pilihan layanan rental alat berat untuk berbagai kebutuhan pekerjaan.</p></div></section>
<main class="container section-pad"><div class="row g-4">
    @forelse($services as $service)
        <div class="col-md-6 col-lg-4"><article class="service-card">
            @if($service->display_image)<img src="{{ Storage::url($service->display_image) }}" alt="{{ $service->title }}" loading="lazy">@else<div class="placeholder-img"><i class="fa-solid fa-truck-moving" aria-hidden="true"></i></div>@endif
            <div class="p-4"><h4>{{ $service->title }}</h4><p>{{ $service->excerpt }}</p><strong>{{ $service->price_label }}</strong><br><a class="text-link d-inline-block mt-3" href="{{ route('services.show',$service->slug) }}">Detail layanan <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
        </article></div>
    @empty
        <p>Belum ada layanan yang dipublikasikan.</p>
    @endforelse
</div><div class="mt-4">{{ $services->links() }}</div></main>
@endsection
