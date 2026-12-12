@extends('layouts.shop')
@section('title',$product->name)
@section('description',\Illuminate\Support\Str::limit(strip_tags($product->description??$product->name),160))
@section('seo')
<x-product-schema :product="$product"/>
@if($product->image_path)
<meta property="og:image" content="{{ asset('storage/'.$product->image_path) }}">
@endif
@endsection
@section('content')
<h1>{{ $product->name }}</h1>@if($product->image_path)<img class="product-image" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">@endif<p>{{ $product->description }}</p>@foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
@forelse($product->variants as $variant)<form method="post" action="{{ route('cart.add') }}" class="variant">@csrf<input type="hidden" name="variant_id" value="{{ $variant->id }}"><p>{{ $variant->size }} {{ $variant->color }} · {{ config('shop.currency') }} {{ number_format($variant->price_minor/100,2) }}</p>@if($variant->stock>0)<label>Quantity <input type="number" name="quantity" min="1" max="{{ min(20,$variant->stock) }}" value="1" required></label><button>Add to bag</button>@else<p>Out of stock</p>@endif</form>@empty<p>No available variants.</p>@endforelse
<form method="post" action="{{ route('wishlist.toggle',$product) }}">@csrf<button>{{ in_array($product->id,session('wishlist',[]),true)?'Remove from wishlist':'Save to wishlist' }}</button></form>
@if($related->isNotEmpty())
<h2>Related products</h2><div class="shop-grid">
@foreach($related as $item)
<article><a href="{{ route('shop.product',$item->slug) }}">{{ $item->name }}</a></article>
@endforeach
</div>
@endif
@endsection