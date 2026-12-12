@extends('layouts.shop')
@section('title','Curated outfits')
@section('content')
<h1>Curated outfits</h1>
<p>Explore complete looks. Bundle purchasing is not yet available.</p>
@forelse($bundles as $bundle)
<article class="variant"><h2>{{ $bundle['draft']['name'] }}</h2>
@foreach($bundle['variants'] as $variant)
<p><a href="{{ route('shop.product',$variant->product->slug) }}">{{ $variant->product->name }}</a> · {{ $variant->size }} · {{ $variant->color }}</p>
@endforeach
<p>Proposed bundle price: PKR {{ number_format($bundle['draft']['price_minor']/100,2) }}</p>
<p>Showcase only — individual product purchases do not guarantee bundle pricing.</p>
</article>
@empty
<p>No curated outfits currently available.</p>
@endforelse
@endsection
