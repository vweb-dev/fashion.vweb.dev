@extends('layouts.shop')
@section('title','Collections')
@section('content')
<h1>Shop the collection.</h1><div class="shop-grid">@forelse($products as $product)<article><div class="arch" aria-hidden="true"></div><h2><a href="{{ route('shop.product',$product->slug) }}">{{ $product->name }}</a></h2>@if($product->variants->isNotEmpty())<p>From {{ config('shop.currency') }} {{ number_format($product->variants->min('price_minor')/100,2) }}</p>@endif</article>@empty<p>No published products yet.</p>@endforelse</div>{{ $products->links() }}
@endsection