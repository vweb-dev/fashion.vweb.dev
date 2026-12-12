@extends('layouts.shop')
@section('title','Curated outfits')
@section('content')
<h1>Curated outfits</h1>
<p>Explore complete looks. Bundle purchases are subject to current availability.</p>
@forelse($bundles as $bundle)
<article class="variant"><h2>{{ $bundle['draft']['name'] }}</h2>
@foreach($bundle['variants'] as $variant)
<p><a href="{{ route('shop.product',$variant->product->slug) }}">{{ $variant->product->name }}</a> · {{ $variant->size }} · {{ $variant->color }}</p>
@endforeach
<p>Proposed bundle price: PKR {{ number_format($bundle['draft']['price_minor']/100,2) }}</p>
@if(config('shop.checkout_enabled') && config('shop.bundle_checkout_enabled'))
<form method="post" action="{{ route('bundle.checkout.start',$bundle['id']) }}">
@csrf
<button>Buy complete outfit</button>
</form>
@else
<p>Showcase only — bundle checkout is disabled.</p>
@endif
</article>
@empty
<p>No curated outfits currently available.</p>
@endforelse
@endsection
