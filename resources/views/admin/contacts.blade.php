@extends('admin.layout')
@section('heading','Pesanan Masuk')
@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div><h2 class="h5 fw-bold mb-1">Daftar pesanan masuk</h2><p class="text-secondary small mb-0">Tinjau kebutuhan rental, hubungi pemesan, dan perbarui tindak lanjutnya.</p></div>
</div>
<form class="admin-inline-search mb-3" method="GET" action="{{ route('admin.contacts.index') }}"><div class="input-group"><span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-secondary"></i></span><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, WhatsApp, unit, atau lokasi"><button class="btn btn-primary" type="submit">Cari</button>@if(request('q'))<a class="btn btn-outline-secondary" href="{{ route('admin.contacts.index') }}">Reset</a>@endif</div></form>
<div class="card admin-card p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Pemesan</th><th>Kontak</th><th>Rincian pesanan</th><th>Waktu masuk</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($items as $item)
    @php($waNumber = preg_replace('/\D+/', '', (string) $item->phone))
    @if(str_starts_with($waNumber, '0')) @php($waNumber = '62'.substr($waNumber, 1)) @endif
    <tr>
        <td><strong>{{ $item->name }}</strong><br><small class="text-secondary">{{ $item->subject ?: 'Permintaan pemesanan' }}</small></td>
        <td><a href="mailto:{{ $item->email }}">{{ $item->email }}</a><br><span>{{ $item->phone ?: '—' }}</span></td>
        <td class="order-details" style="min-width:280px;max-width:440px"><div class="small text-secondary" style="white-space:pre-line">{{ $item->message }}</div></td>
        <td class="text-nowrap">{{ $item->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</td>
        <td><form method="POST" action="{{ route('admin.contacts.update',$item) }}">@csrf @method('PATCH')<select class="form-select form-select-sm" name="status" onchange="this.form.submit()"><option value="new" @selected($item->status==='new')>Baru</option><option value="read" @selected($item->status==='read')>Diproses</option><option value="replied" @selected($item->status==='replied')>Dihubungi</option></select></form></td>
        <td><div class="d-flex gap-1">@if($waNumber)<a class="btn btn-sm btn-success" href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener" aria-label="Hubungi {{ $item->name }} via WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>@endif<form method="POST" action="{{ route('admin.contacts.destroy',$item) }}" onsubmit="return confirm('Hapus pesanan ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" aria-label="Hapus pesanan"><i class="fa-solid fa-trash"></i></button></form></div></td>
    </tr>
@empty
    <tr><td colspan="6" class="py-4 text-center text-secondary">Belum ada pesanan masuk.</td></tr>
@endforelse
</tbody></table></div>{{ $items->links() }}</div>
@endsection
