@extends('admin.layout')
@section('heading', $type === 'services' ? 'Armada & Layanan' : ucfirst($type))
@section('content')
@php($label = $type === 'services' ? 'Armada & Layanan' : ($type === 'articles' ? 'Artikel' : 'Berita'))
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-secondary mb-0">Kelola {{ strtolower($label) }} yang ditampilkan pada website.</p>
    <a class="btn btn-warning fw-bold" href="{{ route('admin.'.$type.'.create') }}"><i class="fa fa-plus me-1"></i> Tambah {{ $label }}</a>
</div>
<div class="card admin-card p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="text-center"><tr>@if($type === 'services')<th>Foto</th>@endif<th>Judul</th><th>Kategori</th><th>Tayangan</th><th>Slug</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($items as $item)
                <tr>
<<<<<<< HEAD
                    @if($type === 'services')<td>@if($item->image_url)<img src="{{ $item->image_url }}" alt="{{ $item->title }}" style="width:64px;height:48px;object-fit:cover;background:#edf1f5;border-radius:7px">@else<span class="text-secondary small">Belum ada foto</span>@endif</td>@endif
=======
                    @if($type === 'services')<td><x-safe-image :src="$item->display_image" :alt="$item->title" style="width:64px;height:48px;object-fit:cover;background:#edf1f5;border-radius:7px" /></td>@endif
>>>>>>> origin/main
                    <td class="fw-semibold">{{ $item->title }}</td>
                    <td>{{ $type === 'services' ? ($item->category ?: '—') : ($item->category?->name ?: '—') }}</td>
                    <td><i class="fa-regular fa-eye me-1"></i>{{ number_format($item->views ?? 0) }}</td>
                    <td><span class="text-secondary small">{{ $item->slug }}</span></td>
                    <td>@if($type === 'services')<span class="badge {{ $item->is_published ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $item->is_published ? 'Dipublikasikan' : 'Draft' }}</span>@else<span class="badge {{ $item->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $item->status === 'published' ? 'Dipublikasikan' : 'Draft' }}</span>@endif</td>
                    <td class="text-nowrap">{{ $item->created_at->format('d/m/Y') }}</td>
                    <td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="{{ route($type === 'services' ? 'services.show' : ($type === 'articles' ? 'articles.show' : 'news.show'),$item->slug) }}" target="_blank" rel="noopener"><i class="fa fa-eye me-1"></i>Lihat</a> <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.'.$type.'.edit',$item->id) }}"><i class="fa fa-pen me-1"></i>Edit</a> <form class="d-inline" method="POST" action="{{ route('admin.'.$type.'.destroy',$item->id) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="fa fa-trash me-1"></i>Hapus</button></form></td>
                </tr>
            @empty
                <tr><td colspan="{{ $type === 'services' ? 8 : 7 }}" class="text-center text-secondary py-4">Belum ada {{ strtolower($label) }}. Klik tombol “Tambah {{ $label }}” untuk membuat data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}
</div>
@endsection
