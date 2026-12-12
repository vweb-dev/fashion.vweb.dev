@extends('layouts.shop')
@section('title','Shopping bag')
@section('content')
<h1>Your bag.</h1>@if($unavailable)<p role="status">Some items are no longer available.</p>@endif
@forelse($lines as $line)<article class="variant"><h2>{{ $line['variant']->product->name }}</h2><p>{{ $line['variant']->sku }} · Quantity {{ $line['quantity'] }} · {{ config('shop.currency') }} {{ number_format($line['subtotal']/100,2) }}</p>@if($line['quantity']>$line['variant']->stock)<p role="alert">Insufficient stock. Remove this item before proceeding.</p>@endif<form method="post" action="{{ route('cart.remove',$line['variant']->id) }}">@csrf @method('DELETE')<button>Remove</button></form></article>@empty<p>Your bag is empty.</p>@endforelse
<p>Subtotal: {{ config('shop.currency') }} {{ number_format($total/100,2) }}</p><form method="post" action="{{ route('cart.clear') }}">@csrf @method('DELETE')<button>Clear bag</button></form><p>Checkout is not yet enabled. Items are not reserved.</p><a href="{{ route('shop.index') }}">Continue shopping</a>
@endsection