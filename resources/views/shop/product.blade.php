@extends('layouts.shop')
@section('title',$product->name)
@section('content')
<h1>{{ $product->name }}</h1>@if($product->image_path)<img class="product-image" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">@endif<p>{{ $product->description }}</p>@foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
@forelse($product->variants as $variant)<form method="post" action="{{ route('cart.add') }}" class="variant">@csrf<input type="hidden" name="variant_id" value="{{ $variant->id }}"><p>{{ $variant->size }} {{ $variant->color }} · {{ config('shop.currency') }} {{ number_format($variant->price_minor/100,2) }}</p>@if($variant->stock>0)<label>Quantity <input type="number" name="quantity" min="1" max="{{ min(20,$variant->stock) }}" value="1" required></label><button>Add to bag</button>@else<p>Out of stock</p>@endif</form>@empty<p>No available variants.</p>@endforelse
@endsection