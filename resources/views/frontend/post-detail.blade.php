@extends('frontend.layout')
@section('title',$item->title)
@section('meta',$item->excerpt ?? $item->title)
@section('content')
@php($isNews=request()->routeIs('news.*'))
<main class="container post-detail-wrap">
    <nav class="post-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a><i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <a href="{{ $isNews ? route('news.index') : route('articles.index') }}">{{ $isNews ? 'Berita' : 'Artikel' }}</a><i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <span>{{ $item->title }}</span>
    </nav>
    <div class="row g-4 g-xl-5 align-items-start">
        <article class="col-lg-8 post-detail-main">
            <header class="post-detail-header">
                <h1>{{ $item->title }}</h1>
                <div class="post-detail-meta">
                    @if($item->category)<span class="post-category">{{ $item->category->name }}</span>@endif
                    @if($item->published_at)<span><i class="fa-regular fa-calendar" aria-hidden="true"></i>{{ $item->published_at->format('d M Y') }}</span>@endif
                    <span><i class="fa-regular fa-eye" aria-hidden="true"></i>{{ number_format($item->views) }} tayangan</span>
                </div>
            </header>
<<<<<<< HEAD
            @if($item->image_url)
                <figure class="post-detail-image"><img src="{{ $item->image_url }}" alt="{{ $item->title }}"></figure>
            @endif
=======
            <figure class="post-detail-image"><x-safe-image :src="$item->image" :alt="$item->title" /></figure>
>>>>>>> origin/main
            @if($item->excerpt)<p class="post-detail-excerpt">{{ $item->excerpt }}</p>@endif
            <div class="article-body post-detail-content">{!! \App\Support\RichContent::sanitize($item->content) !!}</div>
        </article>
        <aside class="col-lg-4 post-detail-sidebar">
            <section class="post-info-card">
                <h2><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Informasi</h2>
                <dl>
                    <dt>Jenis konten</dt><dd>{{ $isNews ? 'Berita' : 'Artikel' }}</dd>
                    @if($item->category)<dt>Kategori</dt><dd>{{ $item->category->name }}</dd>@endif
                    @if($item->published_at)<dt>Dipublikasikan</dt><dd>{{ $item->published_at->format('d F Y') }}</dd>@endif
                    <dt>Dilihat</dt><dd>{{ number_format($item->views) }} kali</dd>
                </dl>
            </section>
            @if($related->isNotEmpty())
                <section class="related-posts">
                    <h2>{{ $isNews ? 'Berita lainnya' : 'Artikel lainnya' }}</h2>
                    @if($item->category)<p class="related-caption">Dalam kategori {{ $item->category->name }}</p>@endif
                    <div class="related-post-list">
                        @foreach($related as $relatedItem)
                            <a class="related-post" href="{{ route($isNews ? 'news.show' : 'articles.show',$relatedItem->slug) }}">
<<<<<<< HEAD
                                @if($relatedItem->image_url)<img src="{{ $relatedItem->image_url }}" alt="" loading="lazy">@else<div class="related-post-placeholder"><i class="fa-regular fa-file-lines" aria-hidden="true"></i></div>@endif
=======
                                <x-safe-image :src="$relatedItem->image" alt="" loading="lazy" />
>>>>>>> origin/main
                                <span><strong>{{ $relatedItem->title }}</strong>@if($relatedItem->published_at)<small>{{ $relatedItem->published_at->format('d M Y') }}</small>@endif</span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </aside>
    </div>
</main>
@endsection
