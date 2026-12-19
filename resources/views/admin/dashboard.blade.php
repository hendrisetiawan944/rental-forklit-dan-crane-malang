@extends('admin.layout')
@section('heading','Dashboard')
@section('content')
<style>
    .dashboard-hero{position:relative;overflow:hidden;border:0;border-radius:20px;background:linear-gradient(90deg,rgba(13,38,72,.96) 0%,rgba(18,66,120,.86) 55%,rgba(13,38,72,.54) 100%),url("https://images.unsplash.com/photo-1740914994657-f1cdffdc418e?auto=format&fit=crop&w=1800&q=85") center 52%/cover no-repeat;color:#fff;box-shadow:0 12px 32px #102b5025}
    .dashboard-hero:after{content:"";position:absolute;width:300px;height:300px;border:1px solid #ffffff25;border-radius:50%;right:-70px;top:-145px;box-shadow:0 0 0 32px #ffffff0b,0 0 0 68px #ffffff08}
    .dashboard-hero-content{position:relative;z-index:1;max-width:720px}
    .dashboard-hero h2{font-size:clamp(1.7rem,3vw,2.6rem);font-weight:850;letter-spacing:-.04em}
    .dashboard-hero .hero-icon{position:absolute;right:6%;bottom:-18px;font-size:clamp(7rem,17vw,13rem);color:#ffffff18;transform:rotate(-12deg)}
    .dashboard-stat{height:100%;display:flex;align-items:center;gap:15px;padding:18px;border:1px solid #e9eef5;border-radius:16px;background:#fff;color:inherit;text-decoration:none;box-shadow:0 5px 20px #17233809;transition:transform .18s,box-shadow .18s}
    .dashboard-stat:hover{transform:translateY(-3px);box-shadow:0 12px 25px #17233815}
    .dashboard-stat-icon{width:52px;height:52px;display:grid;place-items:center;flex:0 0 52px;border-radius:16px;background:#edf4ff;color:#1769d2;font-size:1.25rem}
    .dashboard-stat:nth-child(2) .dashboard-stat-icon{background:#fff4df;color:#e69000}
    .dashboard-stat:nth-child(3) .dashboard-stat-icon{background:#e5fbf2;color:#05a76b}
    .dashboard-stat:nth-child(4) .dashboard-stat-icon{background:#f2eaff;color:#7950dc}
    .dashboard-stat .stat-value{font-size:1.8rem;line-height:1.1;font-weight:850;color:#142a4a}
    .dashboard-unread{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 20px;border-left:4px solid #f4b323;color:inherit;text-decoration:none;transition:transform .2s,box-shadow .2s}
    .dashboard-unread:hover{transform:translateY(-2px);box-shadow:0 10px 28px #17233816}
    .dashboard-unread-icon{width:46px;height:46px;display:grid;place-items:center;border-radius:13px;background:#fff3d2;color:#9a6a00;font-size:1.25rem}
    .dashboard-chart{position:relative;width:100%;height:270px;margin-top:8px;padding:10px 8px 0;border-radius:14px;background:linear-gradient(180deg,#f8faff 0%,#fff 82%)}
    .dashboard-chart svg{display:block;width:100%;height:238px;overflow:visible}
    .dashboard-chart-grid{stroke:#e6ebf3;stroke-width:1;stroke-dasharray:3 5}
    .dashboard-chart-axis-label{fill:#8490a0;font-size:11px;text-anchor:end}
    .dashboard-chart-area{fill:url(#dashboardChartFill)}
    .dashboard-chart-line{fill:none;stroke:#1680f8;stroke-width:3;stroke-linejoin:round;stroke-linecap:round;vector-effect:non-scaling-stroke;filter:drop-shadow(0 2px 3px #3267df30)}
    .dashboard-chart-point{fill:#1680f8;stroke:#fff;stroke-width:2;vector-effect:non-scaling-stroke}
    .dashboard-chart-x-label{position:absolute;top:246px;transform:translateX(-50%);white-space:nowrap;color:#8490a0;font-size:.68rem}
    .dashboard-chart-summary{display:inline-flex;align-items:center;gap:7px;padding:7px 10px;border-radius:999px;background:#eef3ff;color:#315ec2;font-size:.8rem;font-weight:700}
    .popular-service{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 0;border-bottom:1px solid #e9edf2}
    .popular-service:last-child{border-bottom:0}.popular-service a{color:#243753;font-weight:700;text-decoration:none}.popular-service a:hover{color:#a66c00}
    @media(max-width:575px){.dashboard-chart{height:245px}.dashboard-chart svg{height:210px}.dashboard-chart-x-label{top:220px;font-size:.58rem}.dashboard-stat{padding:13px;gap:10px}.dashboard-stat-icon{width:44px;height:44px;flex-basis:44px}.dashboard-stat .stat-value{font-size:1.45rem}}
</style>

<section class="dashboard-hero p-4 p-lg-5 mb-4">
    <div class="dashboard-hero-content">
        <span class="badge rounded-pill text-bg-warning text-dark mb-3"><i class="fa-solid fa-gauge-high me-1"></i> Ringkasan pengelolaan</span>
        <h2 class="mb-2">Rental Forklift dan Crane <span class="text-warning">Malang</span></h2>
        <p class="mb-4 text-white-50">Pantau armada, konten, dan pesanan pelanggan dari satu tempat.</p>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-warning fw-bold rounded-pill px-4">Lihat Website <i class="fa-solid fa-arrow-up-right-from-square ms-1"></i></a>
            <span class="small text-white-50 ms-sm-2"><i class="fa-regular fa-calendar me-1"></i>{{ now('Asia/Jakarta')->translatedFormat('l, d F Y') }}</span>
        </div>
    </div>

</section>

<div class="row g-3 mb-4">
    @php($statRoutes=['Armada & Layanan'=>'admin.services.index','Artikel'=>'admin.articles.index','Berita'=>'admin.news.index','Pesanan masuk'=>'admin.contacts.index'])
    @php($statIcons=['Armada & Layanan'=>'fa-truck-moving','Artikel'=>'fa-file-lines','Berita'=>'fa-newspaper','Pesanan masuk'=>'fa-clipboard-list'])
    @foreach($counts as $label => $count)
        <div class="col-6 col-xl-3">
            <a class="dashboard-stat" href="{{ route($statRoutes[$label]) }}">
                <span class="dashboard-stat-icon"><i class="fa-solid {{ $statIcons[$label] }}" aria-hidden="true"></i></span>
                <span><small class="text-secondary d-block">{{ $label }}</small><span class="stat-value">{{ number_format($count) }}</span><small class="d-block text-primary mt-1">Kelola <i class="fa-solid fa-arrow-right ms-1"></i></small></span>
            </a>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-xl-7">
        <section class="card admin-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div><h2 class="h5 fw-bold mb-1">Grafik pesanan masuk</h2><p class="text-secondary small mb-2">Jumlah pesanan harian selama 30 hari terakhir.</p><span class="dashboard-chart-summary"><i class="fa-regular fa-envelope" aria-hidden="true"></i>{{ number_format($chartTotal) }} pesanan</span></div>
                <span class="dashboard-unread-icon" aria-hidden="true"><i class="fa-solid fa-chart-line"></i></span>
            </div>
            <div class="dashboard-chart" role="img" aria-label="Grafik garis jumlah pesanan harian selama 30 hari terakhir">
                <svg viewBox="0 0 940 230" preserveAspectRatio="none" aria-hidden="true">
                    <defs><linearGradient id="dashboardChartFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0%" stop-color="#1680f8" stop-opacity=".22"/><stop offset="75%" stop-color="#1680f8" stop-opacity=".07"/><stop offset="100%" stop-color="#1680f8" stop-opacity=".01"/></linearGradient></defs>
                    @for($tick=0;$tick<=4;$tick++)
                        @php($tickY=210-($tick/4*190))
                        @php($tickValue=(int)round($chartMax*$tick/4))
                        <line class="dashboard-chart-grid" x1="42" x2="930" y1="{{ $tickY }}" y2="{{ $tickY }}"/>
                        <text class="dashboard-chart-axis-label" x="34" y="{{ $tickY+4 }}">{{ $tickValue }}</text>
                    @endfor
                    <path class="dashboard-chart-area" d="{{ $chartAreaPath }}"/>
                    <path class="dashboard-chart-line" d="{{ $chartLinePath }}"/>
                    @foreach($dailyMessages as $point)
                        @if($point['count']>0)<circle class="dashboard-chart-point" cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="4"><title>{{ $point['label'] }}: {{ $point['count'] }} pesanan</title></circle>@endif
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
            <a href="{{ route('admin.contacts.index') }}" class="card admin-card dashboard-unread mb-3">
                <span class="d-flex align-items-center gap-3"><span class="dashboard-unread-icon"><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i></span><span><strong class="d-block">Pesanan baru</strong><small class="text-secondary">Pesanan yang perlu ditindaklanjuti</small></span></span>
                <span class="d-flex align-items-center gap-2"><span class="fs-2 fw-bold">{{ number_format($unreadCount) }}</span><i class="fa-solid fa-arrow-right text-secondary" aria-hidden="true"></i></span>
            </a>
            <div class="d-flex justify-content-between align-items-center mb-2"><div><h2 class="h5 fw-bold mb-0">Armada & Layanan populer</h2><small class="text-secondary">Diurutkan menurut tayangan</small></div><i class="fa-solid fa-ranking-star text-warning fs-4" aria-hidden="true"></i></div>
            @forelse($popularServices as $service)
                <div class="popular-service"><a href="{{ route('services.show',$service->slug) }}" target="_blank" rel="noopener">{{ $service->title }}</a><span class="badge text-bg-light"><i class="fa-regular fa-eye me-1" aria-hidden="true"></i>{{ number_format($service->views) }}</span></div>
            @empty
                <p class="text-secondary small mb-0 py-3">Belum ada armada atau layanan yang dipublikasikan.</p>
            @endforelse
            <a class="btn btn-outline-primary btn-sm rounded-pill mt-3 align-self-start" href="{{ route('admin.services.index') }}">Kelola Armada & Layanan <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </section>
    </div>
</div>

<section class="card admin-card p-3 p-md-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
        <div><h2 class="h5 fw-bold mb-1">Pesanan terbaru</h2><p class="text-secondary small mb-0">Permintaan pemesanan dari halaman armada dan layanan.</p></div>
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-primary rounded-pill px-3 d-inline-flex align-items-center justify-content-center gap-2"><span>Lihat semua pesanan</span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Pemesan</th><th>Email</th><th>Unit / Subjek</th><th>Status</th><th>Waktu masuk</th></tr></thead>
            <tbody>
                @forelse($contacts as $c)
                    <tr><td class="fw-semibold">{{ $c->name }}</td><td>{{ $c->email }}</td><td>{{ $c->subject }}</td><td><span class="badge {{ $c->status === 'new' ? 'text-bg-primary' : 'text-bg-light' }}">{{ $c->status === 'new' ? 'Baru' : ($c->status === 'read' ? 'Diproses' : 'Dihubungi') }}</span></td><td class="text-nowrap">{{ $c->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td></tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada pesanan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection





