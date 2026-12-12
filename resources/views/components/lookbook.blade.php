@props(['settings'=>[]])
@if(($settings['show_looks']??'1')==='1')<section class="lookbook" id="looks">
@php($featured=\App\Models\Product::published()->with(['collection','variants'=>fn($q)=>$q->where('active',true)->where('stock','>',0)])->orderBy('id')->limit(8)->get())
@if($featured->isNotEmpty())
<p class="eyebrow">03 / Style journal</p><h2>Shop the look.</h2>
<p>Discover pieces from our published collections.</p>
<div class="reel-track" tabindex="0" aria-label="Shoppable editorial products">
@foreach($featured as $product)
<article>
<a href="{{ route('shop.product',$product->slug) }}" style="color:inherit;text-decoration:none">
<div class="look-stage tone-{{ $loop->index % 6 }}">
@if($product->image_path)
<img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" loading="lazy" decoding="async">
@endif
</div>
<h3>{{ $product->name }}</h3><p>{{ $product->collection->name }}</p><span>View product →</span>
</a>
<form method="post" action="{{ route('wishlist.toggle',$product) }}">
@csrf
<button type="submit" aria-label="Toggle wishlist for {{ $product->name }}">♡ Wishlist</button>
</form>
</article>
@endforeach
</div>
@if($featured->filter(fn($p)=>$p->variants->isNotEmpty())->count()>=2)
<form method="post" action="{{ route('cart.look') }}" style="max-width:680px;margin:2rem auto">
@csrf
<h3>Build your complete look</h3><p>Choose at least two different pieces. Prices are calculated by the store.</p>
@foreach($featured as $product)
@if($product->variants->isNotEmpty())
<label style="display:block;margin:.75rem 0">{{ $product->name }}
<select name="variants[]" disabled data-look-choice style="display:block;width:100%;color:#351b22;background:#fff">
@foreach($product->variants as $variant)
<option value="{{ $variant->id }}">{{ $variant->size }} {{ $variant->color }} — {{ config('shop.currency') }} {{ number_format($variant->price_minor/100,2) }}</option>
@endforeach
</select></label>
<label><input type="checkbox" data-look-select> Include {{ $product->name }}</label>
@endif
@endforeach
<button type="submit" class="cta">Add selected look to bag</button>
</form>
@endif
@else
<p class="eyebrow">03 / Style journal</p><h2>Try the look.</h2><p>Explore six concept silhouettes. Photography and inventory are not yet available.</p><div class="look-layout" data-lookbook><div class="look-stage" data-stage aria-hidden="true"></div><div><p class="eyebrow" data-count>01 / 06</p><h3 data-name>Ceremony</h3><p data-description>Rich wine and antique gold.</p><div class="look-controls"><button type="button" data-prev aria-label="Previous look">←</button><button type="button" data-next aria-label="Next look">→</button></div><p role="status" data-announcement class="sr-only"></p></div></div>
@endif
</section>
@endif @if(($settings['show_rack']??'1')==='1')<section class="rack" id="rack" data-rack><p class="eyebrow">04 / The rack</p><h2>Discover the palette.</h2>@if(!\App\Models\Product::published()->exists())
<div class="filters" aria-label="Filter concept collection"><button type="button" data-filter="all" aria-pressed="true">All</button><button type="button" data-filter="occasion" aria-pressed="false">Occasion</button><button type="button" data-filter="everyday" aria-pressed="false">Everyday</button></div>
@endif
@php($rackProducts=\App\Models\Product::published()->with(['collection','variants'=>fn($q)=>$q->where('active',true)])->orderBy('id')->limit(24)->get())
@if($rackProducts->isNotEmpty())
<div class="rack-grid">
@foreach($rackProducts as $product)
<article><a class="rack-item" href="{{ route('shop.product',$product->slug) }}" style="display:block;text-decoration:none;text-align:center">
<span class="fabric" style="display:block;overflow:hidden">
@if($product->image_path)
<img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" loading="lazy" decoding="async" style="width:100%;height:100%;object-fit:cover">
@endif
</span><span>{{ $product->name }}</span><small style="display:block">{{ $product->collection->name }}</small>
</a>
<button type="button" hidden data-quick-view="{{ $product->id }}" aria-haspopup="dialog">Quick view</button>
<dialog id="quick-product-{{ $product->id }}" aria-labelledby="quick-title-{{ $product->id }}">
<form method="dialog"><button aria-label="Close product details">Close ×</button></form>
<h3 id="quick-title-{{ $product->id }}">{{ $product->name }}</h3>
@if($product->image_path)
<img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" loading="lazy" style="max-width:100%;max-height:45vh;object-fit:contain">
@endif
<p>{{ $product->description }}</p>
@foreach($product->variants as $variant)
<p>{{ $variant->size }} {{ $variant->color }} · {{ config('shop.currency','PKR') }} {{ number_format($variant->price_minor/100,2) }} · {{ $variant->stock>0?'In stock':'Sold out' }}</p>
@endforeach
<a href="{{ route('shop.product',$product->slug) }}">Select options &amp; shop →</a>
</dialog></article>
@endforeach
</div>
@else
<div class="rack-grid">
@foreach([['Ceremony','occasion'],['Heritage','everyday'],['Everyday','everyday'],['Evening','occasion'],['Festive','occasion'],['Bridal','occasion']] as $i=>$item)<button class="rack-item" type="button" data-category="{{ $item[1] }}" data-title="{{ $item[0] }}"><span class="fabric tone-{{ $i }}" aria-hidden="true"></span><span>{{ $item[0] }}</span></button>
@endforeach
</div>
@endif
<dialog data-detail aria-labelledby="detail-title"><form method="dialog"><button aria-label="Close details">Close ×</button></form><h3 id="detail-title"></h3><p>Concept textile palette. Product specifications, prices and stock will be added after catalog setup.</p></dialog></section>
@endif