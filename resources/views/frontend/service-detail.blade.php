@extends('frontend.layout')
@section('title',$service->title)
@section('content')
<section class="page-hero">
    <div class="container">
        <span>LAYANAN</span>
        <h1>{{ $service->title }}</h1>
        <p class="mb-0">@if($service->category)Kategori: {{ $service->category }} · @endif<i class="fa-regular fa-eye"></i> {{ number_format($service->views) }} tayangan</p>
    </div>
</section>
<main class="container section-pad">
    <div class="row g-5">
        <div class="col-lg-7">
            @if($service->display_image)
                <img class="detail-image" src="{{ Storage::url($service->display_image) }}" alt="Foto {{ $service->title }}">
            @else
                <div class="placeholder-img detail-image"><i class="fa-solid fa-truck-moving" aria-hidden="true"></i></div>
            @endif
            @if($service->brand_model || $service->capacity)
                <h2 class="service-brand-title mt-4">{{ $service->brand_model ?: $service->capacity }}</h2>
            @endif
            @if($service->specifications)
                <h5 class="specification-title">Spesifikasi</h5>
                <p class="specification-content">{!! nl2br(e($service->specifications)) !!}</p>
            @endif
        </div>
        <div class="col-lg-5">
            <div class="contact-box">
                <h4>Konsultasi layanan</h4>
                <p>Merek dan tipe: {{ $service->brand_model ?: ($service->capacity ?: 'Silakan konsultasikan') }}</p>
                <h5>{{ $service->price_label }}</h5>
                <a class="btn btn-warning w-100 mt-3" href="{{ route('contact') }}">Hubungi Kami</a>
            </div>
        </div>
    </div>
</main>
@endsection
