@extends('admin.layout')
@section('heading', ($item?'Edit ':'Tambah ').($type==='services'?'Armada & Layanan':($type==='articles'?'Artikel':'Berita')))
@section('content')
@php($isService=$type==='services')
@if($isService)
<style>.service-photo-preview{width:min(600px,100%);aspect-ratio:2/1;border:1px dashed #cbd4df;border-radius:12px;overflow:hidden;background:#edf1f5;display:grid;place-items:center;color:#758397}.service-photo-preview img{display:block;width:100%;height:100%;object-fit:cover}.service-photo-placeholder{text-align:center;padding:20px}.service-photo-placeholder i{font-size:2rem;color:#aab5c2;margin-bottom:10px}</style>
@endif
<form class="card admin-card p-4" method="POST" enctype="multipart/form-data" action="{{ $item ? route('admin.'.$type.'.update',$item->id) : route('admin.'.$type.'.store') }}">@csrf @if($item) @method('PUT') @endif
<div class="mb-3"><label class="form-label" for="content-title">Judul</label><input id="content-title" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title',$item->title??'') }}" required>@error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label" for="content-slug">Slug URL <span class="text-secondary fw-normal">(otomatis dari judul, tetap bisa diedit)</span></label><input id="content-slug" class="form-control @error('slug') is-invalid @enderror" name="slug" value="{{ old('slug',$item->slug??'') }}">@error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label">Ringkasan</label><textarea class="form-control @error('excerpt') is-invalid @enderror" name="excerpt" rows="2">{{ old('excerpt',$item->excerpt??'') }}</textarea>@error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
@if(in_array($type,['articles','news'],true))
<div class="row"><div class="col-md-6 mb-3"><label class="form-label" for="category_id">Kategori {{ $type==='articles'?'artikel':'berita' }}</label><select id="category_id" class="form-select @error('category_id') is-invalid @enderror" name="category_id"><option value="">Pilih kategori (opsional)</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string)old('category_id',$item->category_id??'')===(string)$category->id)>{{ $category->name }}</option>@endforeach</select>@error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div><div class="col-md-6 mb-3"><label class="form-label" for="new_category">Atau buat kategori baru</label><input id="new_category" class="form-control" name="new_category" value="{{ old('new_category') }}" maxlength="120" placeholder="Nama kategori"></div></div>
@endif
@if($isService)
<div class="mb-3"><label class="form-label" for="category">Kategori armada / layanan</label><input id="category" class="form-control @error('category') is-invalid @enderror" name="category" value="{{ old('category',$item->category??'') }}" list="service-categories" placeholder="Contoh: Forklift, Crane, Sewa Harian"><datalist id="service-categories"><option value="Forklift"><option value="Crane"><option value="Mobile Crane"><option value="Truck Crane"></datalist><div class="form-text">Isi kategori armada. Anda juga bisa mengetik kategori baru.</div>@error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label">Deskripsi</label><textarea class="form-control" name="description" rows="5">{{ old('description',$item->description??'') }}</textarea></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label" for="brand_model">Merek dan tipe</label><input id="brand_model" class="form-control @error('brand_model') is-invalid @enderror" name="brand_model" value="{{ old('brand_model',$item->brand_model??$item->capacity??'') }}" placeholder="Contoh: Toyota 8FD30"><div class="form-text">Tuliskan merek dan tipe unit.</div>@error('brand_model')<div class="invalid-feedback">{{ $message }}</div>@enderror</div><div class="col-md-6 mb-3"><label class="form-label">Harga / keterangan</label><input class="form-control" name="price_label" value="{{ old('price_label',$item->price_label??'Hubungi kami') }}"></div></div><div class="mb-2"><h3 class="h6 fw-bold">Tarif pemesanan online</h3><p class="form-text">Isi tarif untuk mengaktifkan estimasi sewa dan pemesanan WhatsApp pada halaman unit. Kosongkan tarif harian jika unit hanya menerima konsultasi.</p></div>
<div class="row">
<div class="col-md-4 mb-3"><label class="form-label">Tarif harian (Rp)</label><input class="form-control @error('daily_rate') is-invalid @enderror" type="number" min="0" step="1000" name="daily_rate" value="{{ old('daily_rate',$item->daily_rate??'') }}">@error('daily_rate')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="col-md-6 mb-3"><label class="form-label">Biaya operator per hari (Rp)</label><input class="form-control @error('operator_daily_rate') is-invalid @enderror" type="number" min="0" step="1000" name="operator_daily_rate" value="{{ old('operator_daily_rate',$item->operator_daily_rate??'') }}">@error('operator_daily_rate')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="col-md-6 mb-3"><label class="form-label">Biaya pengiriman (Rp)</label><input class="form-control @error('delivery_fee') is-invalid @enderror" type="number" min="0" step="1000" name="delivery_fee" value="{{ old('delivery_fee',$item->delivery_fee??'') }}">@error('delivery_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror</div><div class="col-md-6 mb-3"><label class="form-label">Biaya pengambilan (Rp)</label><input class="form-control @error('pickup_fee') is-invalid @enderror" type="number" min="0" step="1000" name="pickup_fee" value="{{ old('pickup_fee',$item->pickup_fee??'') }}">@error('pickup_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
</div>
<div class="mb-3"><label class="form-label">Spesifikasi</label><textarea class="form-control" name="specifications" rows="3">{{ old('specifications',$item->specifications??'') }}</textarea></div>
<div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_published" value="1" @checked(old('is_published',$item->is_published??true))><label class="form-check-label">Publikasikan layanan</label></div>
@else
<div class="mb-3"><label class="form-label" for="rich-content-editor">Isi artikel / berita</label><div class="rich-editor border rounded-3 overflow-hidden"><div class="rich-editor-toolbar d-flex flex-wrap gap-1 p-2 bg-light border-bottom" role="toolbar" aria-label="Pemformatan artikel"><button type="button" class="btn btn-sm btn-outline-secondary" data-command="bold"><b>Tebal</b></button><button type="button" class="btn btn-sm btn-outline-secondary" data-command="italic"><i>Miring</i></button><button type="button" class="btn btn-sm btn-outline-secondary" data-command="underline"><u>Garis bawah</u></button><select class="form-select form-select-sm w-auto" id="rich-format"><option value="p">Paragraf</option><option value="h2">Judul besar</option><option value="h3">Subjudul</option><option value="h4">Judul kecil</option></select><button type="button" class="btn btn-sm btn-outline-secondary" data-command="insertUnorderedList">• Daftar</button><button type="button" class="btn btn-sm btn-outline-secondary" data-command="insertOrderedList">1. Daftar</button><button type="button" class="btn btn-sm btn-outline-secondary" data-command="formatBlock" data-value="blockquote">Kutipan</button><button type="button" class="btn btn-sm btn-outline-secondary" id="rich-insert-link">Tambah tautan</button><button type="button" class="btn btn-sm btn-outline-secondary" data-command="removeFormat">Hapus format</button></div><div id="rich-content-editor" class="p-3" contenteditable="true" role="textbox" aria-multiline="true" aria-required="true">{!! \App\Support\RichContent::sanitize(old('content',$item->content??'')) !!}</div></div><textarea id="rich-content-value" class="d-none" name="content" aria-hidden="true" tabindex="-1">{{ old('content',$item->content??'') }}</textarea><div class="form-text">Gunakan toolbar untuk menyusun judul, paragraf, daftar, kutipan, dan tautan. Foto utama dapat ditambahkan di bagian thumbnail.</div>@error('content')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Status</label><select class="form-select" name="status"><option value="draft" @selected(old('status',$item->status??'draft')==='draft')>Draft</option><option value="published" @selected(old('status',$item->status??'draft')==='published')>Published</option></select></div><div class="col-md-6 mb-3"><label class="form-label">Tanggal publikasi</label><input class="form-control" type="datetime-local" name="published_at" value="{{ old('published_at',isset($item->published_at)?$item->published_at->format('Y-m-d\TH:i'):now()->format('Y-m-d\TH:i')) }}"></div></div>
<div class="mb-3"><label class="form-label">SEO title</label><input class="form-control" name="seo_title" value="{{ old('seo_title',$item->seo_title??'') }}"></div><div class="mb-3"><label class="form-label">Meta description</label><input class="form-control" name="meta_description" value="{{ old('meta_description',$item->meta_description??'') }}"></div>
@endif
<div class="mb-3">
    <label class="form-label" for="image">Foto {{ $isService ? 'armada / layanan' : 'thumbnail' }}</label>
    @if($isService)
        <div class="service-photo-preview mb-3" id="service-photo-preview">
<<<<<<< HEAD
            @if($item?->image_url)<img src="{{ $item->image_url }}" alt="Pratinjau foto {{ $item->title }}" id="service-photo-preview-image">
=======
            @if($item?->image)<img src="{{ $item->display_image_url }}" alt="Pratinjau foto {{ $item->title }}" id="service-photo-preview-image" onerror="this.onerror=null;this.src='{{ asset('images/image-placeholder.svg') }}';">
>>>>>>> origin/main
            @else<div class="service-photo-placeholder" id="service-photo-placeholder"><i class="fa-regular fa-image d-block"></i><span>Pratinjau foto 1200 × 600</span></div>@endif
        </div>
        <input id="image" class="form-control @error('image') is-invalid @enderror" type="file" name="image" accept="image/jpeg,image/png,image/webp">
        <label class="form-label mt-3" for="image_url">Atau URL foto eksternal</label>
        <input id="image_url" class="form-control @error('image_url') is-invalid @enderror" type="url" name="image_url" value="{{ old('image_url', isset($item?->image) && filter_var($item->image, FILTER_VALIDATE_URL) ? $item->image : '') }}" placeholder="https://...">
        <div class="form-text">Gunakan URL publik dari S3-compatible storage, Supabase Storage, atau Cloudinary. Unggah file perlu disk persisten di server.</div>
        @error('image_url')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        <small class="text-secondary d-block mt-1">Pilih foto JPG, PNG, atau WEBP. Seluruh foto dipertahankan dan disimpan dalam kanvas 1200 × 600 piksel tanpa pemotongan. Kosongkan jika ingin mempertahankan foto saat ini.</small>
    @else
        <div class="article-photo-preview mb-3" id="article-photo-preview">
<<<<<<< HEAD
            @if($item?->image_url)
                <img src="{{ $item->image_url }}" alt="Pratinjau foto {{ $item->title }}" id="article-photo-preview-image">
=======
            @if($item?->image)
                <img src="{{ $item->image_url }}" alt="Pratinjau foto {{ $item->title }}" id="article-photo-preview-image" onerror="this.onerror=null;this.src='{{ asset('images/image-placeholder.svg') }}';">
>>>>>>> origin/main
            @else
                <div class="article-photo-placeholder" id="article-photo-placeholder"><i class="fa-regular fa-image d-block"></i><span>Pratinjau foto 1200 × 600</span></div>
            @endif
        </div>
        <input id="image" class="form-control @error('image') is-invalid @enderror" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
        <label class="form-label mt-3" for="image_url">Atau URL foto eksternal</label>
        <input id="image_url" class="form-control @error('image_url') is-invalid @enderror" type="url" name="image_url" value="{{ old('image_url', isset($item?->image) && filter_var($item->image, FILTER_VALIDATE_URL) ? $item->image : '') }}" placeholder="https://...">
        <div class="form-text">Gunakan URL publik dari S3-compatible storage, Supabase Storage, atau Cloudinary. Foto yang diunggah lewat file memerlukan disk persisten di server.</div>
        @error('image_url')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        <small class="text-secondary d-block mt-1">Format JPG, PNG, WEBP, atau GIF. Maksimal 3 MB. Area thumbnail berasio 1200 × 600; gambar ditampilkan utuh.</small>
    @endif
    @error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
</div>
<button id="save-content-button" class="btn btn-warning fw-bold" type="submit"><span id="save-content-label">Simpan</span></button> <a class="btn btn-light" href="{{ route('admin.'.$type.'.index') }}">Batal</a>
</form>
@if($isService)
<script>
(() => {
    const input = document.getElementById('image');
    const form = input?.closest('form');
    const preview = document.getElementById('service-photo-preview');
    if (!input || !form || !preview) return;

    let imageProcessing = false;
    const saveButton = document.getElementById('save-content-button');
    const saveLabel = document.getElementById('save-content-label');
    const showPreview = (file) => {
        const imageUrl = URL.createObjectURL(file);
        let image = document.getElementById('service-photo-preview-image');
        if (!image) {
            preview.replaceChildren();
            image = document.createElement('img');
            image.id = 'service-photo-preview-image';
            image.alt = 'Pratinjau foto armada / layanan';
            preview.appendChild(image);
        }
        image.onload = () => URL.revokeObjectURL(imageUrl);
        image.src = imageUrl;
    };

    input.addEventListener('change', async () => {
        const file = input.files?.[0];
        if (!file) return;

        showPreview(file);
        imageProcessing = true;
        saveButton.disabled = true;
        saveLabel.textContent = 'Menyiapkan foto…';

        try {
            const bitmap = await createImageBitmap(file);
            const canvas = document.createElement('canvas');
            canvas.width = 1200;
            canvas.height = 600;
            const context = canvas.getContext('2d');
            const scale = Math.max(1200 / bitmap.width, 600 / bitmap.height);
            const width = bitmap.width * scale;
            const height = bitmap.height * scale;
            context.fillStyle = '#edf1f5';
            context.fillRect(0, 0, 1200, 600);
            context.drawImage(bitmap, (1200 - width) / 2, (600 - height) / 2, width, height);
            bitmap.close();

            const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.82));
            if (blob) {
                const resizedFile = new File([blob], 'foto-layanan.jpg', { type: 'image/jpeg' });
                const transfer = new DataTransfer();
                transfer.items.add(resizedFile);
                input.files = transfer.files;
                showPreview(resizedFile);
            }
        } catch (error) {
            // Keep the selected original if the browser cannot resize it.
        } finally {
            imageProcessing = false;
            saveButton.disabled = false;
            saveLabel.textContent = 'Simpan';
        }
    });

    form.addEventListener('submit', (event) => {
        if (imageProcessing) {
            event.preventDefault();
            return;
        }
        saveButton.disabled = true;
        saveLabel.textContent = 'Menyimpan…';
    });
})();
</script>
@else
<style>.article-photo-preview{width:min(600px,100%);aspect-ratio:2/1;border:1px dashed #cbd4df;border-radius:12px;overflow:hidden;background:#f3f6f9;display:grid;place-items:center;color:#758397}.article-photo-preview img{display:block;width:100%;height:100%;object-fit:cover}.article-photo-placeholder{text-align:center;padding:20px}.article-photo-placeholder i{font-size:2rem;color:#aab5c2;margin-bottom:10px}</style>
<script>
(() => {
    const input = document.getElementById('image');
    const preview = document.getElementById('article-photo-preview');
    if (!input || !preview) return;

    let currentUrl;
    input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file) return;
        if (currentUrl) URL.revokeObjectURL(currentUrl);
        currentUrl = URL.createObjectURL(file);
        let image = document.getElementById('article-photo-preview-image');
        if (!image) {
            preview.replaceChildren();
            image = document.createElement('img');
            image.id = 'article-photo-preview-image';
            image.alt = 'Pratinjau foto thumbnail artikel atau berita';
            preview.appendChild(image);
        }
        image.src = currentUrl;
    });
})();
</script>
@endif
<script>
(() => {
    const title = document.getElementById('content-title');
    const slug = document.getElementById('content-slug');
    if (!title || !slug) return;

    const makeSlug = (value) => value
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    let lastGenerated = makeSlug(title.value);
    let manuallyEdited = slug.value.trim() !== '' && slug.value.trim() !== lastGenerated;
    const syncSlug = () => {
        if (manuallyEdited) return;
        lastGenerated = makeSlug(title.value);
        slug.value = lastGenerated;
    };
    slug.addEventListener('input', () => {
        manuallyEdited = slug.value.trim() !== '' && slug.value.trim() !== lastGenerated;
    });
    title.addEventListener('input', syncSlug);
    title.addEventListener('change', syncSlug);
    if (!slug.value.trim() && title.value.trim()) syncSlug();
})();
</script>
@if(!$isService)
<style>.rich-editor #rich-content-editor{min-height:360px;outline:none;line-height:1.75}.rich-editor #rich-content-editor:focus{box-shadow:inset 0 0 0 2px rgba(13,110,253,.18)}.rich-editor #rich-content-editor h2,.rich-editor #rich-content-editor h3,.rich-editor #rich-content-editor h4{margin:1.25rem 0 .6rem}.rich-editor #rich-content-editor blockquote{border-left:4px solid #e2a900;margin:1rem 0;padding:.5rem 1rem;color:#5b6470;background:#f8f9fa}</style>
<script>
(() => {
    const editor = document.getElementById('rich-content-editor');
    const value = document.getElementById('rich-content-value');
    const form = editor?.closest('form');
    if (!editor || !value || !form) return;

    document.querySelectorAll('.rich-editor-toolbar [data-command]').forEach((button) => {
        button.addEventListener('mousedown', (event) => event.preventDefault());
        button.addEventListener('click', () => {
            editor.focus();
            document.execCommand(button.dataset.command, false, button.dataset.value || null);
        });
    });

    document.getElementById('rich-format')?.addEventListener('change', (event) => {
        editor.focus();
        document.execCommand('formatBlock', false, event.target.value);
        event.target.value = 'p';
    });

    document.getElementById('rich-insert-link')?.addEventListener('mousedown', (event) => event.preventDefault());
    document.getElementById('rich-insert-link')?.addEventListener('click', () => {
        const url = window.prompt('Masukkan URL tautan (https:// atau mailto:)');
        if (!url) return;
        editor.focus();
        document.execCommand('createLink', false, url.trim());
    });

    form.addEventListener('submit', (event) => {
        if (!editor.innerText.trim()) {
            event.preventDefault();
            window.alert('Isi berita atau artikel belum diisi.');
            editor.focus();
            return;
        }
        value.value = editor.innerHTML;
    });
})();
</script>
@endif
@endsection
