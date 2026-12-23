@extends('frontend.layout')
@section('title','Armada & Layanan: '.$service->title)
@section('content')
@php
    $hasRentalRates = $service->daily_rate !== null;
    $whatsappNumber = preg_replace('/\D+/', '', (string) ($settings['whatsapp'] ?? ''));
@endphp
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">
<style>
    .unit-breadcrumb{font-size:.85rem;color:#78879a}.unit-breadcrumb a{color:#3569bc;text-decoration:none}
    .unit-heading{border-bottom:1px solid #e4eaf2;padding-bottom:18px;margin-bottom:24px}
    .unit-heading h1{font-weight:850;letter-spacing:-.035em;color:#10294b}
    .unit-meta{display:flex;flex-wrap:wrap;gap:10px 18px;color:#718198;font-size:.8rem}
    .unit-meta i{color:#4678bd;margin-right:5px}
    .unit-detail-card{overflow:hidden;border:1px solid #e2e9f1;border-radius:16px;background:#fff;box-shadow:0 6px 22px #1528460b}
    .unit-image-wrap{height:clamp(270px,35vw,430px);display:grid;place-items:center;overflow:hidden;border:0;border-bottom:1px solid #e8edf3;border-radius:0;background:#fff}
    .unit-image-wrap img{width:100%;height:100%;object-fit:contain}.unit-image-wrap .placeholder-img{display:grid;place-items:center;color:#8190a5}
    .unit-detail-content{padding:20px 22px 22px}
    .unit-info-section+.unit-info-section{margin-top:18px;padding-top:18px;border-top:1px solid #e8edf3}
    .unit-info-title{display:flex;align-items:center;gap:9px;margin:0 0 10px;color:#1768e8;font-size:1rem;font-weight:800;text-transform:uppercase;letter-spacing:.015em}
    .unit-info-title i{font-size:.95rem}
    .unit-info-section p,.unit-specification-text{color:#52647c;line-height:1.7}
    .unit-specs{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin:0 0 12px}
    .unit-specs div{padding:10px 12px;border:1px solid #e7edf4;border-radius:10px;background:#f8fafc}
    .unit-specs dt{margin-bottom:3px;color:#78879a;font-size:.75rem;font-weight:600}
    .unit-specs dd{margin:0;color:#243b5a;font-weight:700}
    .unit-specification-text{font-size:.92rem}
    @media(max-width:575px){.unit-image-wrap{height:260px}.unit-detail-content{padding:16px}.unit-specs{grid-template-columns:1fr}}
    .booking-card{overflow:hidden;border:1px solid #e2e9f1;border-radius:16px;background:white;box-shadow:0 5px 18px #15284612}
    .booking-head{display:flex;align-items:center;gap:12px;padding:15px 18px;background:linear-gradient(105deg,#10223e,#2861d7);color:#fff}
    .booking-head-icon{width:40px;height:40px;display:grid;place-items:center;border:1px solid #ffffff45;border-radius:12px;background:#ffffff20}
    .booking-body{padding:18px}
    .booking-label{font-size:.78rem;font-weight:700;color:#52627a;margin-bottom:6px}
    .booking-input{border:1px solid #d8e1ed;border-radius:10px;font-size:.9rem}
    .booking-input:focus{border-color:#3778ef;box-shadow:0 0 0 .18rem #3778ef20}
    .duration-panel{padding:13px;border:1px solid #e0e8f2;border-radius:12px;background:#f9fbfe}
    .duration-price-summary{display:flex;justify-content:space-between;gap:8px;margin-top:10px;padding-top:10px;border-top:1px solid #e0e8f2;color:#52627a;font-size:.76rem}
    .duration-price-summary strong{color:#175cbe}
    .duration-buttons{display:flex;gap:6px;flex-wrap:wrap}
    .duration-button{flex:1;min-width:58px;padding:6px 8px;border:1px solid #d9e2ee;border-radius:8px;background:#fff;color:#58677e;font-size:.75rem}
    .duration-button.active{border-color:#2868ef;color:#1558d4;background:#eef4ff}
    .booking-addon{height:100%;padding:10px;border:1px solid #dce5ef;border-radius:10px;font-size:.8rem}
    .booking-addon small{display:block;color:#77869b}
    .estimate-box{padding:13px;border:1px solid #e0e8f2;border-radius:12px;background:#f7f9fc;font-size:.8rem}
    .estimate-line{display:flex;justify-content:space-between;gap:10px;margin:7px 0;color:#68778c}
    .estimate-total{display:flex;justify-content:space-between;align-items:center;gap:10px;border-top:1px solid #dce4ef;margin-top:12px;padding-top:12px;color:#213957;font-weight:800}
    .estimate-total strong{color:#2464eb;font-size:1.35rem}
    .delivery-map-frame{height:190px;overflow:hidden;border:1px solid #dce5ef;border-radius:10px;margin:0 0 7px;background:#f3f6fa}
    .delivery-map-frame{position:relative}
    .delivery-map-frame #delivery-map{display:block;width:100%;height:100%;z-index:1}
    .delivery-map-fullscreen{position:absolute;right:10px;top:10px;z-index:1000;width:38px;height:38px;border:0;border-radius:7px;background:#fff;color:#24364c;box-shadow:0 1px 7px #0003;font-size:15px}
    .delivery-map-fullscreen:hover{background:#f1f5f9}
    .delivery-map-frame:fullscreen,.delivery-map-frame.is-fullscreen{position:fixed!important;inset:0;z-index:3000;width:100vw;height:100vh;height:100dvh;border:0;border-radius:0;margin:0;background:#fff}
    .delivery-map-frame:fullscreen #delivery-map,.delivery-map-frame.is-fullscreen #delivery-map{height:100%;width:100%}
    .booking-note{font-size:.7rem;color:#8491a2;line-height:1.5}

</style>
<main class="container py-4 py-lg-5">
    <nav class="unit-breadcrumb mb-3" aria-label="Breadcrumb"><a href="{{ route('home') }}">Beranda</a> <span class="mx-1">/</span> <a href="{{ route('services.index') }}">Armada & Layanan</a> <span class="mx-1">/</span> <span>{{ $service->title }}</span></nav>
    <header class="unit-heading">
        @if($service->category)<span class="badge rounded-pill text-bg-light border text-primary mb-2">{{ $service->category }}</span>@endif
        <h1 class="h2 mb-2">{{ $service->title }}</h1>
        <div class="unit-meta"><span><i class="fa-regular fa-building"></i>{{ $settings['company_name'] ?? 'Rental Forklift dan Crane Malang' }}</span><span><i class="fa-regular fa-calendar"></i>{{ optional($service->created_at)->timezone('Asia/Jakarta')->translatedFormat('d F Y') }}</span><span><i class="fa-regular fa-eye"></i>{{ number_format($service->views) }} pembaca</span></div>
    </header>
    <div class="row g-4 align-items-start">
        <div class="col-lg-7">
            <article class="unit-detail-card">
                <div class="unit-image-wrap">
<<<<<<< HEAD
                    @if($service->image_url)<img src="{{ $service->image_url }}" alt="Foto {{ $service->title }}">@else<div class="placeholder-img w-100 h-100 d-grid place-items-center"><i class="fa-solid fa-truck-moving fa-3x" aria-hidden="true"></i></div>@endif
=======
                    <x-safe-image :src="$service->display_image" :alt="'Foto '.$service->title" />
>>>>>>> origin/main
                </div>
                <div class="unit-detail-content">
                    @if($service->brand_model || $service->capacity || $service->specifications)
                        <section class="unit-info-section">
                            <h2 class="unit-info-title"><i class="fa-solid fa-list-check" aria-hidden="true"></i> Spesifikasi Unit</h2>
                            @if($service->brand_model || $service->capacity)
                                <dl class="unit-specs">
                                    @if($service->brand_model)<div><dt>Merek dan tipe</dt><dd>{{ $service->brand_model }}</dd></div>@endif
                                    @if($service->capacity)<div><dt>Kapasitas</dt><dd>{{ $service->capacity }}</dd></div>@endif
                                </dl>
                            @endif
                            @if($service->specifications)<div class="unit-specification-text">{!! nl2br(e($service->specifications)) !!}</div>@endif
                        </section>
                    @endif
                    <section class="unit-info-section">
                        <h2 class="unit-info-title"><i class="fa-regular fa-file-lines" aria-hidden="true"></i> Deskripsi Unit</h2>
                        <p class="mb-0">{!! nl2br(e($service->description ?: $service->excerpt ?: 'Unit '.($service->brand_model ?: $service->title).' tersedia untuk mendukung kebutuhan pekerjaan sesuai jenis unit dan spesifikasi yang tercantum di atas. Kami dapat membantu mencocokkan kebutuhan kapasitas, kondisi lokasi, dan durasi penggunaan dengan unit yang sesuai. Hubungi kami untuk konsultasi lebih lanjut.')) !!}</p>
                    </section>
                    @if($service->description || $service->excerpt || str_contains(strtolower((string) $service->category), 'crane'))
                        <section class="unit-info-section">
                            <h2 class="unit-info-title"><i class="fa-regular fa-file-lines" aria-hidden="true"></i> Ringkasan Unit</h2>
                            <p class="mb-0">{!! nl2br(e($service->description ?: $service->excerpt ?: 'Unit crane ini mendukung kebutuhan pengangkatan dan pemindahan material di area proyek. Hubungi kami untuk konsultasi kapasitas dan kebutuhan crane.')) !!}</p>
                        </section>
                    @endif
                </div>
            </article>
        </div>
        <div class="col-lg-5">
            <section class="booking-card" aria-labelledby="booking-title">
                <div class="booking-head"><span class="booking-head-icon"><i class="fa-regular fa-calendar-check"></i></span><span><strong id="booking-title" class="d-block">Estimasi & Pemesanan</strong><small class="text-white-50">Perkiraan biaya sewa unit</small></span></div>
                <div class="booking-body">
                    @if($errors->any())<div class="alert alert-danger py-2 small"><strong>Pesanan belum terkirim.</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                    @if($hasRentalRates)
                        <form id="rental-estimator" method="POST" action="{{ route('booking.store') }}" data-daily-rate="{{ $service->daily_rate }}">@csrf<input type="hidden" name="service_id" value="{{ $service->id }}"><input type="hidden" id="rental-coordinates" name="coordinates">
                            <div class="row g-2 mb-3"><div class="col-12"><label class="booking-label" for="booking-order-name">Nama pesanan / unit</label><input id="booking-order-name" class="form-control booking-input" name="order_name" value="{{ old('order_name', $service->brand_model ?: $service->title) }}" maxlength="120" required></div><div class="col-12"><label class="booking-label" for="booking-name">Nama pemesan</label><input id="booking-name" class="form-control booking-input" name="name" value="{{ old('name') }}" maxlength="120" autocomplete="name" required></div><div class="col-12"><label class="booking-label" for="rental-quantity">Jumlah unit dipesan</label><input id="rental-quantity" class="form-control booking-input" type="number" name="quantity" min="1" max="100" step="1" value="{{ old('quantity', 1) }}" required></div><div class="col-12"><label class="booking-label" for="booking-email">Email</label><input id="booking-email" class="form-control booking-input" type="email" name="email" value="{{ old('email') }}" maxlength="190" autocomplete="email" required></div><div class="col-12"><label class="booking-label" for="booking-phone">Nomor WhatsApp</label><input id="booking-phone" class="form-control booking-input" name="phone" value="{{ old('phone') }}" maxlength="40" autocomplete="tel" required></div><div class="col-12"><label class="booking-label" for="booking-description">Deskripsi / catatan tambahan (opsional)</label><textarea id="booking-description" class="form-control booking-input" name="description" rows="3" maxlength="1000" placeholder="Tambahkan kebutuhan khusus jika ada">{{ old('description') }}</textarea></div></div>
                            <div class="mb-3"><span class="booking-label d-block">Tarif sewa</span><div class="form-control booking-input bg-light">Harian — Rp {{ number_format($service->daily_rate, 0, ',', '.') }} / hari</div></div>
                            <div class="duration-panel mb-3">
    <label class="booking-label" for="rental-days-input">Durasi sewa (hari)</label>
    <input id="rental-days-input" class="form-control booking-input" type="number" name="days" min="1" step="1" value="{{ old('days', 1) }}" required>
    <div class="duration-price-summary"><span>Estimasi sewa unit (<span id="duration-price-label">1 hari × 1 unit</span>)</span><strong id="duration-price">Rp 0</strong></div>
</div>                            <div class="row g-2 mb-3">
                                <div class="col-6"><label class="booking-label" for="rental-date">Tanggal mulai</label><input id="rental-date" name="start_date" class="form-control booking-input" type="date" min="{{ now('Asia/Jakarta')->format('Y-m-d') }}" value="{{ now('Asia/Jakarta')->format('Y-m-d') }}" required></div>
                                <div class="col-6"><label class="booking-label" for="rental-location">Lokasi pengiriman</label><div class="input-group"><input id="rental-location" name="location" value="{{ old('location') }}" class="form-control booking-input" type="text" maxlength="160" placeholder="Ketik alamat atau pilih titik di peta" autocomplete="street-address" required><button id="search-delivery-location" class="btn btn-outline-primary" type="button" aria-label="Cari alamat di peta" title="Cari alamat di peta"><i class="fa-solid fa-magnifying-glass"></i></button></div></div>
                            <div class="col-12">
                                <div class="delivery-map-frame" id="delivery-map-frame"><div id="delivery-map" role="application" aria-label="Peta pemilihan lokasi pengiriman"></div><button id="delivery-map-fullscreen" class="delivery-map-fullscreen" type="button" aria-label="Buka peta layar penuh" title="Buka peta layar penuh"><i class="fa-solid fa-expand" aria-hidden="true"></i></button></div>
                                <p id="delivery-map-hint" class="booking-note mb-1">Klik peta untuk menentukan titik lokasi pengiriman.</p>
                                <a id="delivery-map-link" class="small text-primary text-decoration-none" href="https://www.google.com/maps/search/?api=1&query=Malang%2C%20Jawa%20Timur" target="_blank" rel="noopener"><i class="fa-solid fa-map-location-dot me-1"></i>Buka titik pilihan di Google Maps</a>
                            </div>
                            </div>
                            @if($service->operator_daily_rate !== null || $service->delivery_fee !== null || $service->pickup_fee !== null)
                                <div class="booking-label mb-2">Tambahan (opsional)</div>
                                <div class="row g-2 mb-3">
                                    @if($service->operator_daily_rate !== null)<div class="col-12"><label class="booking-addon d-block"><input class="form-check-input me-1" type="checkbox" id="rental-operator" name="operator" value="1" data-rate="{{ $service->operator_daily_rate }}"> Operator<small>+ Rp {{ number_format($service->operator_daily_rate,0,',','.') }} / hari</small></label></div>@endif
                                    @if($service->delivery_fee !== null || $service->pickup_fee !== null)<div class="col-12"><label class="booking-addon d-block"><input class="form-check-input me-1" type="checkbox" id="rental-delivery-return" name="delivery_return" value="1" data-rate="{{ (float) ($service->delivery_fee ?? 0) + (float) ($service->pickup_fee ?? 0) }}"> Pengiriman/Pengembalian<small>+ Rp {{ number_format((float) ($service->delivery_fee ?? 0) + (float) ($service->pickup_fee ?? 0),0,',','.') }} / pesanan</small></label></div>@endif
                                </div>
                            @endif
                            <div class="estimate-box mb-3" aria-live="polite">
                                <strong>Ringkasan estimasi sewa</strong>
                                <div class="estimate-line"><span>Jumlah unit</span><strong id="rental-quantity-summary">1 unit</strong></div><div class="estimate-line"><span>Sewa unit</span><strong id="rental-base">—</strong></div>
                                <div class="estimate-line"><span>Operator</span><strong id="rental-operator-total">Rp 0</strong></div>
                                <div class="estimate-line"><span>Pengiriman/Pengembalian</span><strong id="rental-delivery-return-total">Rp 0</strong></div>
                                <div class="estimate-total"><span>Total estimasi</span><strong id="rental-total">—</strong></div>
                            </div>
                            <button id="submit-rental-order" class="btn btn-success w-100 fw-bold py-2" type="submit"><i class="fa-solid fa-clipboard-check me-1"></i> Kirim Pesanan</button>
                            <p class="booking-note text-center mt-2 mb-0">Pesanan akan masuk ke admin untuk dikonfirmasi.</p>
                        </form>
                    @else
                        <p class="text-secondary">Tarif pemesanan online untuk unit ini belum tersedia. Silakan hubungi kami untuk konsultasi harga dan ketersediaan.</p>
                        <div class="mb-2"><label class="booking-label" for="rental-location">Lokasi pengiriman</label><div class="input-group"><input id="rental-location" class="form-control booking-input" type="text" maxlength="160" placeholder="Ketik alamat atau pilih titik di peta" autocomplete="street-address"><button id="search-delivery-location" class="btn btn-outline-primary" type="button" aria-label="Cari alamat di peta" title="Cari alamat di peta"><i class="fa-solid fa-magnifying-glass"></i></button></div></div>
                        <div class="delivery-map-frame" id="delivery-map-frame"><div id="delivery-map" role="application" aria-label="Peta pemilihan lokasi pengiriman"></div><button id="delivery-map-fullscreen" class="delivery-map-fullscreen" type="button" aria-label="Buka peta layar penuh" title="Buka peta layar penuh"><i class="fa-solid fa-expand" aria-hidden="true"></i></button></div>
                        <p id="delivery-map-hint" class="booking-note mb-1">Klik peta untuk menentukan alamat pengiriman.</p>
                        <a id="delivery-map-link" class="small text-primary text-decoration-none d-inline-block mb-3" href="https://www.google.com/maps/search/?api=1&query=Malang%2C%20Jawa%20Timur" target="_blank" rel="noopener"><i class="fa-solid fa-map-location-dot me-1"></i>Buka titik pilihan di Google Maps</a>
                        @if($whatsappNumber)<a class="btn btn-success w-100 fw-bold" href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode('Halo, saya ingin konsultasi tentang '.$service->title) }}" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp me-1"></i> Tanya via WhatsApp</a>@else<a class="btn btn-primary w-100 fw-bold" href="{{ route('contact') }}">Hubungi Kami</a>@endif
                    @endif
                </div>
            </section>
        </div>
    </div>
</main>
@if(!empty($settings['google_maps_api_key']))<script src="https://maps.googleapis.com/maps/api/js?key={{ urlencode($settings['google_maps_api_key']) }}"></script>@endif
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" onerror="document.getElementById('delivery-map-hint').textContent='Library peta gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.'"></script>
<script>
(() => {
    const form = document.getElementById('rental-estimator');
    const daysInput = document.getElementById('rental-days-input');
    const quantityInput = document.getElementById('rental-quantity');
    const quantityOutput = document.getElementById('rental-quantity-summary');
    const durationPriceLabel = document.getElementById('duration-price-label');
    const durationPriceOutput = document.getElementById('duration-price');
    const baseOutput = document.getElementById('rental-base');
    const operatorOutput = document.getElementById('rental-operator-total');
    const deliveryOutput = document.getElementById('rental-delivery-return-total');
    const totalOutput = document.getElementById('rental-total');
    const locationInput = document.getElementById('rental-location');
    const mapLink = document.getElementById('delivery-map-link');
    const mapHint = document.getElementById('delivery-map-hint');
    const mapFrame = document.getElementById('delivery-map-frame');
    const fullscreenButton = document.getElementById('delivery-map-fullscreen');
    const useGoogleMap = Boolean(window.google?.maps);
    if (!useGoogleMap && !window.L) {
        const openManualAddress = () => {
            const query = encodeURIComponent(locationInput.value.trim() || 'Malang, Jawa Timur');
            mapLink.href = 'https://www.google.com/maps/search/?api=1&query=' + query;
            mapHint.textContent = 'Alamat dapat diketik manual dan dibuka melalui Google Maps. Peta interaktif gagal dimuat.';
        };
        locationInput.addEventListener('input', openManualAddress);
        document.getElementById('search-delivery-location')?.addEventListener('click', () => {
            openManualAddress();
            window.open(mapLink.href, '_blank', 'noopener');
        });
        mapHint.textContent = 'Peta gagal dimuat. Alamat tetap dapat diketik manual dan dibuka melalui Google Maps.';
        fullscreenButton.hidden = true;
        return;
    }
    const malangCenter = { lat: -7.9666, lng: 112.6326 };
    let deliveryMap;
    if (useGoogleMap) {
        deliveryMap = new google.maps.Map(document.getElementById('delivery-map'), {
            center: malangCenter,
            zoom: 16,
            mapTypeId: google.maps.MapTypeId.HYBRID,
            mapTypeControl: true,
            mapTypeControlOptions: { mapTypeIds: [google.maps.MapTypeId.ROADMAP, google.maps.MapTypeId.HYBRID] },
            fullscreenControl: false,
            streetViewControl: true,
            clickableIcons: true
        });
    } else {
        deliveryMap = L.map('delivery-map').setView([malangCenter.lat, malangCenter.lng], 16);
        let imageryTileErrors = 0;
        let streetFallbackAdded = false;
        const imageryLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            attribution: 'Imagery &copy; Esri, Vantor, Earthstar Geographics, and the GIS User Community'
        }).addTo(deliveryMap);
        imageryLayer.on('tileerror', () => {
            imageryTileErrors += 1;
            if (imageryTileErrors >= 3 && !streetFallbackAdded) {
                streetFallbackAdded = true;
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                }).addTo(deliveryMap);
                mapHint.textContent = 'Citra satelit tidak tersedia. Peta jalan ditampilkan sebagai cadangan.';
            }
        });
        const referenceAttribution = 'Reference &copy; Esri, HERE, Garmin, OpenStreetMap contributors, and the GIS User Community';
        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            attribution: referenceAttribution
        }).addTo(deliveryMap);
        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            attribution: referenceAttribution
        }).addTo(deliveryMap);
    }
    const refreshMapSize = () => {
        if (useGoogleMap) {
            const center = deliveryMap.getCenter();
            google.maps.event.trigger(deliveryMap, 'resize');
            if (center) deliveryMap.setCenter(center);
        } else {
            deliveryMap.invalidateSize();
        }
    };
    fullscreenButton.addEventListener('click', async () => {
        if (document.fullscreenElement === mapFrame) {
            await document.exitFullscreen();
            return;
        }
        if (mapFrame.requestFullscreen) {
            try {
                await mapFrame.requestFullscreen();
                return;
            } catch (error) {
                // Use the page-level fallback if fullscreen is blocked by the browser.
            }
        }
        const isFullscreen = mapFrame.classList.toggle('is-fullscreen');
        fullscreenButton.setAttribute('aria-label', isFullscreen ? 'Tutup layar penuh' : 'Buka peta layar penuh');
        fullscreenButton.title = isFullscreen ? 'Tutup layar penuh' : 'Buka peta layar penuh';
        fullscreenButton.innerHTML = isFullscreen
            ? '<i class="fa-solid fa-compress" aria-hidden="true"></i>'
            : '<i class="fa-solid fa-expand" aria-hidden="true"></i>';
        refreshMapSize();
    });
    document.addEventListener('fullscreenchange', () => {
        const isFullscreen = document.fullscreenElement === mapFrame;
        fullscreenButton.setAttribute('aria-label', isFullscreen ? 'Tutup layar penuh' : 'Buka peta layar penuh');
        fullscreenButton.title = isFullscreen ? 'Tutup layar penuh' : 'Buka peta layar penuh';
        fullscreenButton.innerHTML = isFullscreen
            ? '<i class="fa-solid fa-compress" aria-hidden="true"></i>'
            : '<i class="fa-solid fa-expand" aria-hidden="true"></i>';
        window.setTimeout(refreshMapSize, 100);
    });
    let selectedMarker = null;
    let selectedCoordinates = null;
    let geocodeRequest = 0;
    const addressGeocoder = useGoogleMap ? new google.maps.Geocoder() : null;
    locationInput.addEventListener('input', () => {
        selectedCoordinates = null;
        if (selectedMarker) {
            if (useGoogleMap) selectedMarker.setMap(null);
            else selectedMarker.remove();
            selectedMarker = null;
        }
        mapLink.href = 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(locationInput.value.trim() || 'Malang, Jawa Timur');
        mapHint.textContent = 'Alamat dapat diketik manual, atau pilih titik pada peta untuk mengisi koordinat.';
    });
    const selectDeliveryPoint = (latitudeValue, longitudeValue) => {
        const latitude = Number(latitudeValue).toFixed(6);
        const longitude = Number(longitudeValue).toFixed(6);
        selectedCoordinates = latitude + ', ' + longitude;
        const position = { lat: Number(latitude), lng: Number(longitude) };
        if (useGoogleMap) {
            if (selectedMarker) selectedMarker.setPosition(position);
            else selectedMarker = new google.maps.Marker({ position, map: deliveryMap });
        } else {
            if (selectedMarker) selectedMarker.setLatLng([position.lat, position.lng]);
            else selectedMarker = L.marker([position.lat, position.lng]).addTo(deliveryMap);
        }
        locationInput.value = selectedCoordinates;
        mapLink.href = 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(latitude + ',' + longitude);
        const requestNumber = ++geocodeRequest;
        mapHint.textContent = 'Mencari nama alamat untuk titik yang dipilih…';
        if (!addressGeocoder) {
            mapHint.textContent = 'Titik lokasi dipilih: ' + latitude + ', ' + longitude;
            return;
        }
        addressGeocoder.geocode({ location: position })
            .then(({ results }) => {
                if (requestNumber !== geocodeRequest) return;
                if (results?.length) {
                    locationInput.value = results[0].formatted_address;
                    mapHint.textContent = 'Alamat terpilih: ' + results[0].formatted_address;
                } else {
                    mapHint.textContent = 'Alamat tidak ditemukan. Koordinat titik tetap tersimpan.';
                }
            })
            .catch(() => {
                if (requestNumber === geocodeRequest) {
                    mapHint.textContent = 'Nama alamat tidak tersedia. Koordinat titik tetap tersimpan.';
                }
            });
    };
    if (useGoogleMap) {
        deliveryMap.addListener('click', (event) => selectDeliveryPoint(event.latLng.lat(), event.latLng.lng()));
    } else {
        deliveryMap.on('click', (event) => selectDeliveryPoint(event.latlng.lat, event.latlng.lng));
    }
    document.getElementById('search-delivery-location')?.addEventListener('click', () => {
        const query = locationInput.value.trim();
        if (!query) {
            locationInput.focus();
            return;
        }
        const coordinates = query.match(/^\s*(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)\s*$/);
        if (addressGeocoder) {
            mapHint.textContent = 'Mencari alamat di peta…';
            const request = coordinates
                ? addressGeocoder.geocode({ location: { lat: Number(coordinates[1]), lng: Number(coordinates[2]) } })
                : addressGeocoder.geocode({ address: query });
            request.then(({ results }) => {
                if (!results?.length) {
                    mapHint.textContent = 'Alamat tidak ditemukan. Coba masukkan nama jalan atau kecamatan.';
                    return;
                }
                const point = results[0].geometry.location;
                deliveryMap.setCenter(point);
                deliveryMap.setZoom(16);
                selectDeliveryPoint(point.lat(), point.lng());
            }).catch(() => {
                mapHint.textContent = 'Alamat tidak dapat dicari. Periksa API key Google Maps atau pilih titik langsung pada peta.';
            });
        } else if (coordinates) {
            const latitude = Number(coordinates[1]);
            const longitude = Number(coordinates[2]);
            deliveryMap.setView([latitude, longitude], 16);
            selectDeliveryPoint(latitude, longitude);
        } else {
            mapLink.href = 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(query);
            mapHint.textContent = 'Alamat manual tersimpan. Lokasi dibuka di Google Maps; isi API key untuk mencari alamat langsung di peta ini.';
            window.open(mapLink.href, '_blank', 'noopener');
        }
    });
    if (!form) return;
    const money = (amount) => 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
    const calculate = () => {
        const duration = Number(daysInput.value);
        daysInput.value = duration;
        const quantity = Number(quantityInput.value);
        quantityOutput.textContent = quantity + ' unit';
        const rate = Number(form.dataset.dailyRate);
        const base = duration * rate * quantity;
        durationPriceLabel.textContent = duration + ' hari × ' + quantity + ' unit';
        durationPriceOutput.textContent = money(base);
        const operatorRate = Number(document.getElementById('rental-operator')?.dataset.rate || 0);
        const deliveryReturnRate = Number(document.getElementById('rental-delivery-return')?.dataset.rate || 0);
        const operator = document.getElementById('rental-operator')?.checked ? operatorRate * duration * quantity : 0;
        const deliveryReturn = document.getElementById('rental-delivery-return')?.checked ? deliveryReturnRate : 0;
        baseOutput.textContent = money(base);
        operatorOutput.textContent = money(operator);
        deliveryOutput.textContent = money(deliveryReturn);
        totalOutput.textContent = money(base + operator + deliveryReturn);
    };
    daysInput.addEventListener('input', () => {
        const value = Number(daysInput.value);
        if (Number.isInteger(value) && value >= 1 && value <= 36500) calculate();
    });
    quantityInput.addEventListener('input', calculate);

    document.getElementById('rental-operator')?.addEventListener('change', calculate);
    document.getElementById('rental-delivery-return')?.addEventListener('change', calculate);
    form.addEventListener('submit', () => {
        document.getElementById('rental-coordinates').value = selectedCoordinates;
        const submitButton = document.getElementById('submit-rental-order');
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Mengirim pesanan...';
        }
    });
    calculate();
})();
</script>
@endsection



