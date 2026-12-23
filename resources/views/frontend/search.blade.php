@extends('frontend.layout')
@section('title','Hasil Pencarian: '.$term)
@section('content')
<section class="page-hero"><div class="container"><span>PENCARIAN</span><h1>Hasil pencarian</h1><p>Menampilkan hasil untuk “{{ $term }}”.</p></div></section>
<main class="container section-pad">
    @php($hasResults=$services->isNotEmpty()||$articles->isNotEmpty()||$news->isNotEmpty())
    @if(!$hasResults)<div class="alert alert-light border">Belum ada hasil untuk pencarian “{{ $term }}”. Coba kata kunci lain.</div>@endif
    @foreach([['label'=>'Armada & Layanan','items'=>$services,'route'=>'services.show'],['label'=>'Artikel','items'=>$articles,'route'=>'articles.show'],['label'=>'Berita','items'=>$news,'route'=>'news.show']] as $group)
        @if($group['items']->isNotEmpty())
            <section class="search-results mb-5"><div class="section-heading"><span>HASIL PENCARIAN</span><h2>{{ $group['label'] }}</h2></div><div class="row g-4">
                @foreach($group['items'] as $item)
                    @php($resultImage=$item->image_url)
                    <div class="col-12 col-sm-6 col-lg-4"><article class="post-card h-100">
<<<<<<< HEAD
                        <div class="post-image">@if($resultImage)<img src="{{ $resultImage }}" alt="{{ $item->title }}" loading="lazy">@else<i class="fa-regular fa-file-lines" aria-hidden="true"></i>@endif</div>
=======
                        <div class="post-image"><x-safe-image :src="$resultImage" :alt="$item->title" loading="lazy" /></div>
>>>>>>> origin/main
                        <div class="post-content">@if(isset($item->published_at))<small>{{ optional($item->published_at)->format('d M Y') }}</small>@else<small>{{ $group['label'] }}</small>@endif<h5>{{ $item->title }}</h5><p>{{ $item->excerpt }}</p><a href="{{ route($group['route'],$item->slug) }}">Lihat selengkapnya <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
                    </article></div>
                @endforeach
            </div></section>
        @endif
    @endforeach
</main>
@endsection
