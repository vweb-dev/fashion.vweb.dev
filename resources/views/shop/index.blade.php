@extends('layouts.shop')
@section('title','Collections')
@section('content')
<h1>Shop the collection.</h1><form method="get" action="{{ route('shop.index') }}" class="shop-filters"><label>Search<input name="q" value="{{ request('q') }}" maxlength="100"></label><label>Collection<select name="collection"><option value="">All collections</option>
@foreach($collections as $c)
<option value="{{ $c->slug }}" @selected(request('collection')===$c->slug)>{{ $c->name }}</option>
@endforeach
</select></label><label>Sort<select name="sort">
@foreach(['new'=>'Newest','name'=>'Name','price_low'=>'Price: low to high','price_high'=>'Price: high to low'] as $key=>$label)
<option value="{{ $key }}" @selected(request('sort')===$key)>{{ $label }}</option>
@endforeach
</select></label><button>Apply</button></form><div class="shop-grid">@forelse($products as $product)<article>@if($product->image_path)<img class="product-image" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" loading="lazy">@else<div class="arch" aria-hidden="true"></div>@endif<h2><a href="{{ route('shop.product',$product->slug) }}">{{ $product->name }}</a></h2>@if($product->variants->isNotEmpty())<p>From {{ config('shop.currency') }} {{ number_format($product->variants->min('price_minor')/100,2) }}</p>@endif</article>@empty<p>No published products yet.</p>@endforelse</div>{{ $products->links() }}
@endsection