@props(['settings'=>[]])
@if(($settings['show_silks']??'1')==='1')
<section class="editorial" id="silks">
<p class="eyebrow">05 / Textile studies</p><h2>{{ $settings['silks_title']??'Pick your palette.' }}</h2>
@php($paletteProducts=\App\Models\Product::published()->when(!empty($settings['silks_collection']),fn($q)=>$q->whereHas('collection',fn($q)=>$q->where('slug',$settings['silks_collection'])))->with(['variants'=>fn($q)=>$q->where('active',true)])->orderBy('id')->limit(5)->get())
<div class="silk-fan" aria-label="Textile selection">
@if($paletteProducts->isNotEmpty())
@foreach($paletteProducts as $i=>$product)
<a href="{{ route('shop.product',$product->slug) }}" class="fan-card tone-{{ $i }}" style="--tilt:{{ ($i-2)*5 }}deg;position:relative;isolation:isolate">
@if($product->image_path)
<img src="{{ asset('storage/'.$product->image_path) }}" alt="" loading="lazy" decoding="async" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:-2">
<span aria-hidden="true" style="position:absolute;inset:0;background:linear-gradient(transparent,#201018e8);z-index:-1"></span>
@endif
<span>{{ $product->name }}</span>
@php($minimum=$product->variants->min('price_minor'))
<small>
@if($minimum!==null)
From {{ config('shop.currency','PKR') }} {{ number_format($minimum/100,2) }}
@else
View details
@endif
</small>
</a>
@endforeach
@else
@foreach(['Wine','Emerald','Copper','Plum','Amber'] as $i=>$name)
<a href="#rack" class="fan-card tone-{{ $i }}" style="--tilt:{{ ($i-2)*5 }}deg"><span>{{ $name }}</span><small>Explore the rack</small></a>
@endforeach
@endif
</div><p style="text-align:center"><a href="{{ route('shop.index') }}">Explore all textiles →</a></p>
</section>
@endif
@if(($settings['show_film']??'1')==='1')
<section class="film" id="film"><p class="eyebrow">06 / Muse film</p><h2>{{ $settings['film_title']??'Movement in every thread.' }}</h2>@php($film=\App\Models\MediaAsset::where('active',true)->where('kind','video')->where('placement','film')->orderBy('position')->orderBy('id')->first())
<div class="film-frame">
@if($film)
<video controls playsinline preload="none" aria-label="{{ $film->title }}" src="{{ asset('storage/'.$film->path) }}"></video>
@else
<p>Editorial film coming soon</p><span>Concept edition · No video available yet</span>
@endif
</div></section>
@endif
@php($reels=\App\Models\MediaAsset::where('active',true)->where('kind','video')->where('placement','reel')->orderBy('position')->orderBy('id')->limit(12)->get())
@if(($settings['show_reels']??'1')==='1' && $reels->isNotEmpty())
<section class="editorial" id="reels"><p class="eyebrow">Muse reels</p><h2>{{ $settings['reels_title']??'Stories in motion.' }}</h2><div class="reel-track" tabindex="0" aria-label="Editorial reels">
@foreach($reels as $reel)
<article><video controls playsinline preload="none" aria-label="{{ $reel->title }}" src="{{ asset('storage/'.$reel->path) }}"></video><h3>{{ $reel->title }}</h3></article>
@endforeach
</div></section>
@endif
@if(($settings['show_bridal']??'1')==='1')
<section class="editorial bridal" id="bridal">
<p class="eyebrow">07 / Bridal edit</p><h2>{{ $settings['bridal_title']??'For the extraordinary day.' }}</h2>
@php($bridalProducts=\App\Models\Product::published()->whereHas('collection',fn($q)=>$q->where('slug',($settings['bridal_collection']??'')?:'bridal'))->with(['variants'=>fn($q)=>$q->where('active',true)])->orderBy('id')->limit(12)->get())
<div class="bridal-track" tabindex="0" aria-label="Bridal collections">
@if($bridalProducts->isNotEmpty())
@foreach($bridalProducts as $product)
<article>
<a href="{{ route('shop.product',$product->slug) }}" style="color:inherit;text-decoration:none">
<div class="arch tone-{{ $loop->index % 6 }}" style="overflow:hidden">
@if($product->image_path)
<img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" loading="lazy" decoding="async" style="width:100%;height:100%;object-fit:cover">
@endif
</div>
<h3>{{ $product->name }}</h3>
@php($available=$product->variants->where('stock','>',0))
@if($available->isNotEmpty())
<p>From {{ config('shop.currency','PKR') }} {{ number_format($available->min('price_minor')/100,2) }}</p>
@else
<p>{{ $product->variants->isEmpty()?'View details':'Sold out' }}</p>
@endif
</a>
<form method="post" action="{{ route('wishlist.toggle',$product) }}">
@csrf
<button type="submit" aria-label="Toggle wishlist for {{ $product->name }}">♡ Wishlist</button>
</form>
</article>
@endforeach
@else
@foreach(['Crimson','Antique gold','Ivory','Rose','Emerald'] as $i=>$name)
<article><div class="arch tone-{{ $i }}" aria-hidden="true"></div><h3>{{ $name }}</h3><p>Bridal concept palette</p></article>
@endforeach
@endif
</div>
<div class="look-controls"><button type="button" data-bridal="-1" aria-label="Previous bridal collection">←</button><button type="button" data-bridal="1" aria-label="Next bridal collection">→</button></div>
@if($bridalProducts->isNotEmpty())
<p style="text-align:center"><a href="{{ route('shop.index',['collection'=>$settings['bridal_collection']??'bridal']) }}">Explore the bridal edit →</a></p>
@endif
</section>

@endif
