@extends('admin.layout')
@section('heading','Pengaturan Website')
@section('content')
<form class="card admin-card p-4" method="POST" action="{{ route('admin.settings.update') }}">@csrf @method('PUT')
@foreach(['company_name'=>'Nama perusahaan','whatsapp'=>'Nomor WhatsApp (format internasional, contoh 628...)','phone'=>'Nomor telepon','email'=>'Email','address'=>'Alamat','maps_embed'=>'Kode embed Google Maps (iframe)'] as $key=>$label)<div class="mb-3"><label class="form-label">{{ $label }}</label>@if($key==='address'||$key==='maps_embed')<textarea class="form-control" name="{{ $key }}" rows="3">{{ old($key,$settings[$key]??'') }}</textarea>@else<input class="form-control" name="{{ $key }}" value="{{ old($key,$settings[$key]??'') }}">@endif</div>@endforeach
<button class="btn btn-warning fw-bold">Simpan Pengaturan</button></form>
@endsection
