@extends('admin.layout')
@section('heading','Hasil Pencarian')
@section('content')
<div class="mb-4"><p class="text-secondary mb-0">Hasil untuk <strong class="text-dark">“{{ $term }}”</strong></p></div>
@php
    $total = $services->count() + $articles->count() + $news->count() + $contacts->count();
@endphp
@if($total===0)
    <div class="card admin-card p-4 text-center"><i class="fa-solid fa-magnifying-glass text-secondary fs-3 mb-2"></i><h2 class="h5">Tidak ada hasil ditemukan</h2><p class="text-secondary mb-0">Coba kata kunci lain atau periksa ejaan pencarian.</p></div>
@else
<div class="row g-3">
    @foreach([['Armada & Layanan',$services,'fa-truck-moving','services'],['Artikel',$articles,'fa-file-lines','articles'],['Berita',$news,'fa-newspaper','news'],['Pesanan Masuk',$contacts,'fa-inbox','contacts']] as [$label,$items,$icon,$type])
        @if($items->isNotEmpty())
            <div class="col-12"><section class="card admin-card p-3 p-md-4">
                <h2 class="h5 fw-bold mb-3"><i class="fa-solid {{ $icon }} text-primary me-2"></i>{{ $label }} <span class="badge text-bg-light">{{ $items->count() }}</span></h2>
                <div class="list-group list-group-flush">
                    @foreach($items as $item)
                        @php
                            $title = $type==='contacts' ? $item->name : $item->title;
                            $description = $type==='contacts' ? trim($item->subject.' — '.$item->email) : ($item->excerpt ?: $item->slug);
                            $url = match($type) {
                                'services' => route('admin.services.edit',$item->id),
                                'articles' => route('admin.articles.edit',$item->id),
                                'news' => route('admin.news.edit',$item->id),
                                default => route('admin.contacts.index',['q'=>$term]),
                            };
                        @endphp
                        <a class="list-group-item list-group-item-action px-0 py-3 d-flex justify-content-between gap-3 align-items-center" href="{{ $url }}">
                            <span class="min-w-0"><strong class="d-block text-dark">{{ $title }}</strong><small class="text-secondary text-break">{{ $description }}</small></span>
                            <i class="fa-solid fa-arrow-right text-secondary"></i>
                        </a>
                    @endforeach
                </div>
            </section></div>
        @endif
    @endforeach
</div>
@endif
@endsection


