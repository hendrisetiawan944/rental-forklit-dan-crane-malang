@extends('frontend.layout')
@section('title',$title)
@section('content')
<section class="page-hero">
    <div class="container">
        <span>INFORMASI</span>
        <h1>{{ $title }}</h1>
        <p>Informasi dan wawasan seputar layanan serta dunia alat berat.</p>
    </div>
</section>
<style>
    .posts-list .post-card{display:flex;flex-direction:row;align-items:stretch;min-height:220px}
    .posts-list .post-image{width:34%;min-width:240px;aspect-ratio:4/3;height:auto}
    .posts-list .post-content{flex:1;min-width:0;padding:22px}
    .posts-list .post-content h5{display:block;min-height:0;margin:8px 0 10px;overflow-wrap:anywhere}
    .posts-list .post-content p{display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:3;overflow:hidden}
    @media(max-width:575.98px){.posts-list .post-card{flex-direction:column}.posts-list .post-image{width:100%;min-width:0;aspect-ratio:16/9}.posts-list .post-content{padding:17px}}
</style>
<main class="container section-pad posts-list">
    <div class="row g-4">
        @forelse($items as $item)
            <div class="col-12">
                <article class="post-card">
                    <div class="post-image">
<<<<<<< HEAD
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy">
                        @else
                            <i class="fa-regular fa-newspaper" aria-hidden="true"></i>
                        @endif
=======
                        <x-safe-image :src="$item->image" :alt="$item->title" loading="lazy" />
>>>>>>> origin/main
                    </div>
                    <div class="post-content">
                        <small>{{ optional($item->published_at)->format('d M Y') }}</small>
                        <h5>{{ $item->title }}</h5>
                        <p>{{ $item->excerpt }}</p>
                        <a href="{{ request()->routeIs('news.*') ? route('news.show',$item->slug) : route('articles.show',$item->slug) }}">Baca selengkapnya <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                    </div>
                </article>
            </div>
        @empty
            <p>Belum ada konten yang dipublikasikan.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</main>
@endsection
