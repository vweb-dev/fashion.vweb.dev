@extends('layouts.shop')
@section('title','Collections')
@section('content')
<h1>Shop the collection.</h1><div class="shop-grid">@forelse($products as $product)<article>@if($product->image_path)<img class="product-image" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" loading="lazy">@else<div class="arch" aria-hidden="true"></div>@endif<h2><a href="{{ route('shop.product',$product->slug) }}">{{ $product->name }}</a></h2>@if($product->variants->isNotEmpty())<p>From {{ config('shop.currency') }} {{ number_format($product->variants->min('price_minor')/100,2) }}</p>@endif</article>@empty<p>No published products yet.</p>@endforelse</div>{{ $products->links() }}
@endsection