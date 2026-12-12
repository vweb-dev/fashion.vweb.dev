@extends('layouts.shop')
@section('title','Wishlist')
@section('content')
<h1>Your wishlist.</h1><div class="shop-grid">
@forelse($products as $product)
<article><h2><a href="{{ route('shop.product',$product->slug) }}">{{ $product->name }}</a></h2><form method="post" action="{{ route('wishlist.toggle',$product) }}">@csrf<button>Remove</button></form></article>
@empty
<p>No saved products yet.</p>
@endforelse
</div>
@endsection