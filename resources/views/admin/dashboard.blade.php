@extends('admin.layout')
@section('heading','Dashboard')
@section('content')
<div class="row g-3 mb-4">
    @foreach($counts as $label => $count)
        <div class="col-6 col-xl-3"><div class="card admin-card p-3"><small class="text-secondary">{{ $label }}</small><div class="display-6 fw-bold">{{ $count }}</div></div></div>
    @endforeach
</div>

<style>
    .dashboard-unread{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:20px 22px;border-left:4px solid #f4b323;color:inherit;text-decoration:none;transition:transform .2s,box-shadow .2s}
    .dashboard-unread:hover{transform:translateY(-2px);box-shadow:0 10px 28px #17233816}
    .dashboard-unread-icon{width:46px;height:46px;display:grid;place-items:center;border-radius:13px;background:#fff3d2;color:#9a6a00;font-size:1.25rem}
    .dashboard-chart{position:relative;width:100%;height:270px;margin-top:8px;padding:10px 8px 0;border-radius:14px;background:linear-gradient(180deg,#f8faff 0%,#fff 82%)}
    .dashboard-chart svg{display:block;width:100%;height:238px;overflow:visible}
    .dashboard-chart-grid{stroke:#e6ebf3;stroke-width:1;stroke-dasharray:3 5}
    .dashboard-chart-axis-label{fill:#8490a0;font-size:11px;text-anchor:end}
    .dashboard-chart-area{fill:url(#dashboardChartFill)}
    .dashboard-chart-line{fill:none;stroke:#3267df;stroke-width:3;stroke-linejoin:round;stroke-linecap:round;vector-effect:non-scaling-stroke;filter:drop-shadow(0 2px 3px #3267df30)}
    .dashboard-chart-point{fill:#3267df;stroke:#fff;stroke-width:2;vector-effect:non-scaling-stroke}
    .dashboard-chart-x-label{position:absolute;top:246px;transform:translateX(-50%);white-space:nowrap;color:#8490a0;font-size:.68rem}
    .dashboard-chart-summary{display:inline-flex;align-items:center;gap:7px;padding:7px 10px;border-radius:999px;background:#eef3ff;color:#315ec2;font-size:.8rem;font-weight:700}
    .popular-service{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:13px 0;border-bottom:1px solid #e9edf2}
    .popular-service:last-child{border-bottom:0}.popular-service a{color:#243753;font-weight:700;text-decoration:none}.popular-service a:hover{color:#a66c00}
</style>

<div class="row g-3 mb-4">
    <div class="col-12">
        <a href="{{ route('admin.contacts.index') }}" class="card admin-card dashboard-unread">
            <span class="d-flex align-items-center gap-3"><span class="dashboard-unread-icon"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span><span><strong class="d-block">Pesan belum dibaca</strong><small class="text-secondary">Pesan baru yang perlu ditindaklanjuti</small></span></span>
            <span class="d-flex align-items-center gap-2"><span class="fs-2 fw-bold">{{ $unreadCount }}</span><i class="fa-solid fa-arrow-right text-secondary" aria-hidden="true"></i></span>
        </a>
    </div>
    <div class="col-12 col-xl-7">
        <section class="card admin-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start gap-3"><div><h2 class="h5 fw-bold mb-1">Pesan masuk</h2><p class="text-secondary small mb-2">Jumlah pesan harian selama 30 hari terakhir.</p><span class="dashboard-chart-summary"><i class="fa-regular fa-envelope" aria-hidden="true"></i>{{ number_format($chartTotal) }} pesan</span></div><span class="dashboard-unread-icon" aria-hidden="true"><i class="fa-solid fa-chart-line"></i></span></div>
            <div class="dashboard-chart" role="img" aria-label="Grafik garis jumlah pesan harian selama 30 hari terakhir">
                <svg viewBox="0 0 940 230" preserveAspectRatio="none" aria-hidden="true">
                    <defs><linearGradient id="dashboardChartFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0%" stop-color="#3267df" stop-opacity=".22"/><stop offset="75%" stop-color="#3267df" stop-opacity=".07"/><stop offset="100%" stop-color="#3267df" stop-opacity=".01"/></linearGradient></defs>
                    @for($tick=0;$tick<=4;$tick++)
                        @php($tickY=210-($tick/4*190))
                        @php($tickValue=(int)round($chartMax*$tick/4))
                        <line class="dashboard-chart-grid" x1="42" x2="930" y1="{{ $tickY }}" y2="{{ $tickY }}"/>
                        <text class="dashboard-chart-axis-label" x="34" y="{{ $tickY+4 }}">{{ $tickValue }}</text>
                    @endfor
                    <path class="dashboard-chart-area" d="{{ $chartAreaPath }}"/>
                    <path class="dashboard-chart-line" d="{{ $chartLinePath }}"/>
                    @foreach($dailyMessages as $index=>$point)
                        @if($point['count']>0)<circle class="dashboard-chart-point" cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="4"><title>{{ $point['label'] }}: {{ $point['count'] }} pesan</title></circle>@endif
                    @endforeach
                </svg>
                @foreach($dailyMessages as $index=>$point)
                    @if($index%5===0||$loop->last)<span class="dashboard-chart-x-label" style="left:{{ $point['x']/940*100 }}%">{{ $point['label'] }}</span>@endif
                @endforeach
            </div>
        </section>
    </div>
    <div class="col-12 col-xl-5">
        <section class="card admin-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-2"><div><h2 class="h5 fw-bold mb-1">Layanan paling banyak dilihat</h2><p class="text-secondary small mb-0">Berdasarkan jumlah tayangan.</p></div><i class="fa-solid fa-ranking-star text-warning fs-4" aria-hidden="true"></i></div>
            @forelse($popularServices as $service)
                <div class="popular-service"><a href="{{ route('services.show',$service->slug) }}" target="_blank" rel="noopener">{{ $service->title }}</a><span class="badge text-bg-light"><i class="fa-regular fa-eye me-1" aria-hidden="true"></i>{{ number_format($service->views) }}</span></div>
            @empty
                <p class="text-secondary small mb-0">Belum ada layanan yang dipublikasikan.</p>
            @endforelse
        </section>
    </div>
</div>

<section class="card admin-card p-3 p-md-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
        <div><h2 class="h5 fw-bold mb-1">Pesan terbaru</h2><p class="text-secondary small mb-0">Pesan yang dikirim melalui formulir website.</p></div>
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-primary rounded-pill px-3 d-inline-flex align-items-center justify-content-center gap-2">
            <span>Lihat semua pesan</span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Nama</th><th>Email</th><th>Subjek</th><th>Status</th><th>Tanggal</th></tr></thead>
            <tbody>
                @forelse($contacts as $c)
                    <tr><td>{{ $c->name }}</td><td>{{ $c->email }}</td><td>{{ $c->subject }}</td><td>{{ $c->status }}</td><td class="text-nowrap">{{ $c->created_at->format('d/m/Y') }}</td></tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada pesan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
