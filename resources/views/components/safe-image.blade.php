@props(['src' => null, 'alt' => '', 'class' => null, 'loading' => null, 'style' => null])
<img src="{{ \App\Support\ImageUrl::resolve($src) }}" alt="{{ $alt }}" @if($class)class="{{ $class }}"@endif @if($loading)loading="{{ $loading }}"@endif @if($style)style="{{ $style }}"@endif onerror="this.onerror=null;this.src='{{ asset('images/image-placeholder.svg') }}';">
