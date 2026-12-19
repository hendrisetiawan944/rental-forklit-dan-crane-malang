@extends('frontend.layout')
@section('title','Hubungi Kami')
@section('content')
<style>
    .contact-page{background:linear-gradient(180deg,#f6f8fb 0,#fff 75%)}
    .contact-wrap{padding-top:64px;padding-bottom:76px}
    .contact-intro{padding:18px 8px 20px 0}
    .contact-kicker{display:inline-flex;align-items:center;gap:8px;margin-bottom:15px;color:#a66c00;font-size:.78rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
    .contact-kicker:before{width:24px;height:2px;background:var(--yellow);content:""}
    .contact-intro h2{max-width:440px;margin-bottom:14px;color:var(--navy);font-size:clamp(1.8rem,3vw,2.45rem);font-weight:850;line-height:1.15}
    .contact-intro>p{max-width:470px;color:#68768a;line-height:1.75}
    .contact-info-card{margin-top:28px;padding:8px 20px;border:1px solid #e7ecf2;border-radius:16px;background:white;box-shadow:0 12px 32px #1528460a}
    .contact-info-item{display:flex;align-items:flex-start;gap:14px;padding:16px 0}
    .contact-info-item+.contact-info-item{border-top:1px solid #edf0f4}
    .contact-info-icon{display:grid;flex:0 0 42px;width:42px;height:42px;place-items:center;border-radius:12px;background:#fff5d8;color:#a66c00}
    .contact-info-item strong{display:block;margin:1px 0 3px;color:var(--navy);font-size:.9rem}
    .contact-info-item span,.contact-info-item a{color:#667387;font-size:.92rem;text-decoration:none;overflow-wrap:anywhere}
    .contact-info-item a:hover{color:#a66c00}
    .contact-message-box{padding:clamp(22px,4vw,36px);border:1px solid #e6ebf1;border-radius:20px;background:white;box-shadow:0 20px 55px #15284612}
    .contact-form-heading{display:flex;align-items:flex-start;gap:14px;margin-bottom:24px}
    .contact-form-icon{display:grid;flex:0 0 48px;width:48px;height:48px;place-items:center;border-radius:14px;background:#e8f8ee;color:#159b50;font-size:1.35rem}
    .contact-form-heading h3{margin:0 0 5px;color:var(--navy);font-size:1.45rem;font-weight:850}
    .contact-form-heading p{margin:0;color:#758196;font-size:.9rem;line-height:1.55}
    .contact-message-box .form-label{margin-bottom:7px;color:#34435a;font-size:.88rem;font-weight:700}
    .contact-message-box .form-control{min-height:48px;border:1px solid #dce3ec;border-radius:10px;background:#fbfcfe;color:#172338;font-size:.94rem;transition:border-color .18s,box-shadow .18s,background .18s}
    .contact-message-box .form-control:focus{border-color:#26b968;background:#fff;box-shadow:0 0 0 3px #20bd651c}
    .contact-message-box textarea.form-control{min-height:148px;resize:vertical}
    .whatsapp-submit{display:flex;width:100%;align-items:center;justify-content:center;gap:10px;margin-top:5px;padding:14px 18px;border:0;border-radius:11px;background:#20bd65;color:white;font-size:.98rem;font-weight:800;box-shadow:0 7px 16px #20bd6530;transition:transform .18s,background .18s,box-shadow .18s}
    .whatsapp-submit:hover,.whatsapp-submit:focus-visible{transform:translateY(-1px);background:#159b50;color:white;box-shadow:0 10px 20px #20bd6540}
    .whatsapp-submit i{font-size:1.2rem}
    .contact-form-note{margin:12px 0 0;color:#8993a2;font-size:.78rem;text-align:center}
    @media(max-width:991.98px){.contact-wrap{padding-top:42px;padding-bottom:54px}.contact-intro{padding-right:0}.contact-info-card{margin-top:22px}}
    @media(max-width:575.98px){.contact-wrap{padding-top:32px}.contact-info-card{padding:5px 16px}.contact-message-box{border-radius:16px}.contact-form-heading h3{font-size:1.25rem}}
</style>
<section class="page-hero"><div class="container"><span>HUBUNGI KAMI</span><h1>Mari diskusikan kebutuhan Anda</h1><p>Kami siap membantu memilih unit yang tepat untuk pekerjaan Anda.</p></div></section>
<main class="contact-page"><div class="container contact-wrap"><div class="row g-4 g-xl-5 align-items-start">
    <div class="col-lg-5">
        <div class="contact-intro"><span class="contact-kicker">Kami siap membantu</span><h2>Mulai konsultasi kebutuhan alat berat Anda</h2><p>Ceritakan kebutuhan proyek atau rental Anda. Tim kami akan membantu memberikan informasi layanan dan pilihan unit yang sesuai.</p></div>
        <div class="contact-info-card">
            <div class="contact-info-item"><span class="contact-info-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span><div><strong>Lokasi</strong><span>{{ $settings['address'] ?? 'Malang, Jawa Timur' }}</span></div></div>
            <div class="contact-info-item"><span class="contact-info-icon"><i class="fa-solid fa-phone" aria-hidden="true"></i></span><div><strong>Telepon</strong><a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['phone'] ?? '') }}">{{ $settings['phone'] ?? 'Hubungi melalui WhatsApp' }}</a></div></div>
            <div class="contact-info-item"><span class="contact-info-icon"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span><div><strong>Email</strong><a href="mailto:{{ $settings['email'] ?? '' }}">{{ $settings['email'] ?? 'Email belum tersedia' }}</a></div></div>
        </div>
        @if(!empty($settings['maps_embed']))<div class="ratio ratio-4x3 mt-4 overflow-hidden rounded-4 border">{!! $settings['maps_embed'] !!}</div>@endif
    </div>
    <div class="col-lg-7"><div class="contact-message-box">
        <div class="contact-form-heading"><span class="contact-form-icon"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span><div><h3>Kirim pesan via WhatsApp</h3><p>Isi formulir berikut. Pesan akan disiapkan di WhatsApp untuk dikirim ke tim kami.</p></div></div>
        <form id="whatsappContactForm">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="contactName">Nama</label><input class="form-control" id="contactName" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" autocomplete="name" required></div>
                <div class="col-md-6"><label class="form-label" for="contactEmail">Email</label><input class="form-control" id="contactEmail" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required></div>
                <div class="col-md-6"><label class="form-label" for="contactPhone">Nomor WhatsApp</label><input class="form-control" id="contactPhone" name="phone" value="{{ old('phone') }}" placeholder="Contoh: 08xxxxxxxxxx" autocomplete="tel"></div>
                <div class="col-md-6"><label class="form-label" for="contactSubject">Subjek</label><input class="form-control" id="contactSubject" name="subject" value="{{ old('subject') }}" placeholder="Contoh: Sewa forklift"></div>
                <div class="col-12"><label class="form-label" for="contactMessage">Pesan</label><textarea class="form-control" id="contactMessage" rows="5" name="message" placeholder="Ceritakan kebutuhan unit, lokasi, atau jadwal proyek Anda..." required>{{ old('message') }}</textarea></div>
                <div class="col-12"><button class="whatsapp-submit" type="submit"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Lanjutkan ke WhatsApp</button><p class="contact-form-note">WhatsApp akan terbuka dengan pesan yang sudah terisi.</p></div>
            </div>
        </form>
    </div></div>
</div></div></main>
<script>
(()=>{
    const form=document.getElementById('whatsappContactForm');
    if(!form)return;
    form.addEventListener('submit',event=>{
        event.preventDefault();
        if(!form.reportValidity())return;
        let number=@json(preg_replace('/\D+/', '', (string) ($settings['whatsapp'] ?? $settings['phone'] ?? '')));
        if(number.startsWith('0'))number='62'+number.slice(1);
        if(!number){window.alert('Nomor WhatsApp belum diatur. Silakan hubungi kami melalui informasi kontak.');return;}
        const value=name=>form.elements[name].value.trim();
        const message=[
            'Halo, saya ingin menghubungi '+@json((string) ($settings['company_name'] ?? 'Rental Forklift dan Crane Malang'))+'.',
            '',
            'Nama: '+value('name'),
            'Email: '+value('email'),
            'Nomor WhatsApp: '+(value('phone')||'-'),
            'Subjek: '+(value('subject')||'-'),
            '',
            'Pesan:',
            value('message')
        ].join('\n');
        window.location.href='https://wa.me/'+number+'?text='+encodeURIComponent(message);
    });
})();
</script>
@endsection
