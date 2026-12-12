<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="description" content="{{ $settings['seo_description']??'VWD Fashion — a concept luxury textile collection.' }}"><title>{{ $settings['seo_title']??'VWD Fashion | The Art of Draping' }}</title><link rel="stylesheet" href="{{ asset('css/storefront.css') }}"><link rel="stylesheet" href="{{ asset('css/experience.css') }}">
@php
if (file_exists(public_path('build/manifest.json'))) {
    echo app(\Illuminate\Foundation\Vite::class)(['resources/css/app.css','resources/js/app.js'])->toHtml();
}
@endphp

<script defer src="{{ asset('js/storefront.js') }}"></script><link rel="stylesheet" href="{{ asset('css/editorial.css') }}"><script defer src="{{ asset('js/editorial.js') }}"></script><link rel="canonical" href="{{ route('home') }}"><meta property="og:type" content="website"><meta property="og:url" content="{{ route('home') }}"><meta property="og:title" content="{{ $settings['seo_title']??'VWD Fashion' }}"><meta property="og:description" content="{{ $settings['seo_description']??'A concept luxury textile collection.' }}">
@if(!empty($settings['hero_image']))
<meta property="og:image" content="{{ asset('storage/'.$settings['hero_image']) }}">
@endif
<link rel="stylesheet" href="{{ asset('css/premium.css') }}"><script defer src="{{ asset('js/premium.js') }}"></script><style>
@php
$palette=['theme_wine'=>['--wine','#431b29'],'theme_gold'=>['--gold','#b68a48'],'theme_paper'=>['--paper','#f8f3e9']];
@endphp
:root{
@foreach($palette as $key=>[$var,$fallback])
{{ $var }}:{{ preg_match('/^#[0-9a-fA-F]{6}$/',$settings[$key]??'')?$settings[$key]:$fallback }};
@endforeach
}
body{background:var(--paper)}.lookbook,.brand-strip{background:var(--wine)}.collections .arch,.look-stage{border-color:var(--gold)}
</style></head><body><a class="skip" href="#main">Skip to content</a><header><a class="brand" href="/">VWD <span>FASHION</span></a><nav aria-label="Main navigation"><a href="#collections">Collections</a><a href="#looks">Looks</a><a href="#rack">Rack</a><a href="#atelier">Atelier</a><a href="{{ route('shop.index') }}">Shop</a><a href="{{ route('cart.index') }}">Bag</a></nav></header><main id="main"><section class="hero"><div class="hero-copy"><p class="eyebrow">The textile atelier · Concept edition</p><h1>{{ $settings['hero_title']??'The art of draping.' }}</h1><p>{{ $settings['hero_description']??'Timeless silhouettes. Rich textures. A new expression of heritage.' }}</p><a class="cta" href="#collections">Explore collections <span aria-hidden="true">↗</span></a><a class="cta secondary" href="{{ route('shop.index') }}">Browse the rack</a></div>
@if(!empty($settings['hero_image']) || is_file(public_path('images/editorial/hero-desktop.webp')))
<picture class="hero-image">
@if(!empty($settings['hero_mobile_image']))
<source media="(max-width: 600px)" srcset="{{ asset('storage/'.$settings['hero_mobile_image']) }}">
@elseif(empty($settings['hero_image']) && is_file(public_path('images/editorial/hero-mobile.webp')))
<source media="(max-width: 600px)" srcset="{{ asset('images/editorial/hero-mobile.webp') }}">
@endif
<img src="{{ !empty($settings['hero_image']) ? asset('storage/'.$settings['hero_image']) : asset('images/editorial/hero-desktop.webp') }}" alt="{{ $settings['hero_image_alt']??'' }}" fetchpriority="high" style="width:100%;height:100%;object-fit:cover">
</picture>
@else
<div class="silk" aria-hidden="true"></div>
@endif
</section><div class="brand-strip" aria-label="Collection themes"><span>Heritage textiles</span><span>Contemporary silhouettes</span><span>Editorial collections</span></div><section id="collections" class="collections"><p class="eyebrow">01 / The collection</p><h2>{{ $settings['collections_title']??'Six expressions of elegance.' }}</h2><div class="grid">
@php($collections=\App\Models\Collection::where('active',true)->orderBy('id')->limit(6)->get())
@forelse($collections as $index=>$collection)
<article><a href="{{ route('shop.index',['collection'=>$collection->slug]) }}"><div class="arch tone-{{ $index }}">
@if($collection->image_path)
<img src="{{ asset('storage/'.$collection->image_path) }}" alt="" loading="lazy" decoding="async">
@elseif(in_array($collection->slug,['ceremony','heritage','everyday','evening','festive','bridal'],true) && is_file(public_path('images/editorial/collections/'.$collection->slug.'.webp')))
<img src="{{ asset('images/editorial/collections/'.$collection->slug.'.webp') }}" alt="" loading="lazy" decoding="async" width="800" height="1200">
@endif
</div><h3>{{ $collection->name }}</h3><p>Explore collection</p></a></article>
@empty
@foreach(['Ceremony','Heritage','Everyday','Evening','Festive','Bridal'] as $index=>$mood)
@php($editorialPath='images/editorial/collections/'.strtolower($mood).'.webp')
<article><div class="arch tone-{{ $index }}" aria-hidden="true">
@if(is_file(public_path($editorialPath)))
<img src="{{ asset($editorialPath) }}" alt="" loading="lazy" decoding="async" width="800" height="1200">
@endif
</div><h3>{{ $mood }}</h3><p>Concept collection</p></article>
@endforeach
@endforelse
</div></section>
@if(($settings['show_looks']??'1')==='1'||($settings['show_rack']??'1')==='1')<x-lookbook :settings="$settings"/>
@endif
@if(($settings['show_editorial']??'1')==='1')<x-editorial :settings="$settings"/>
@endif
<section id="atelier" class="atelier"><p class="eyebrow">02 / Our atelier</p><h2>Craft meets contemporary design.</h2><p>A digital fashion concept by VWEB.DEV. Product photography and commerce are forthcoming.</p></section></main><footer>VWD Fashion · Concept storefront by VWEB.DEV @if(!empty($settings['contact_email']))<a href="mailto:{{ $settings['contact_email'] }}">Email us</a>
@endif @if(!empty($settings['whatsapp']))<a href="https://wa.me/{{ $settings['whatsapp'] }}">WhatsApp</a>
@endif
</footer></body></html>