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
<main class="container section-pad">
    <div class="row g-4">
        @forelse($items as $item)
            <div class="col-12 col-sm-6 col-lg-4">
                <article class="post-card">
                    <div class="post-image">
                        @if($item->image)
                            <img src="{{ Storage::url($item->image) }}" alt="{{ $item->title }}" loading="lazy">
                        @else
                            <i class="fa-regular fa-newspaper" aria-hidden="true"></i>
                        @endif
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
