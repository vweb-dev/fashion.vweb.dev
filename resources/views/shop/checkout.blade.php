@extends('layouts.shop')
@section('title','Checkout')
@section('content')
<h1>Checkout.</h1><p>Cash on delivery. Review your bag before placing your order. Review the final payable amount below.</p><a href="{{ route('cart.index') }}">Review bag</a>
@foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
<section aria-label="Order summary"><h2>Order summary</h2>
@foreach($lines as $line)
<p>{{ $line['name'] }} × {{ $line['quantity'] }} — {{ config('shop.currency') }} {{ number_format($line['subtotal']/100,2) }}</p>
@endforeach
<p>Subtotal: {{ config('shop.currency') }} {{ number_format($subtotal/100,2) }}</p><p>Multi-product discount: {{ config('shop.currency') }} {{ number_format($discount/100,2) }}</p><p>Shipping: {{ config('shop.currency') }} {{ number_format($shipping/100,2) }}</p><p><strong>Total payable: {{ config('shop.currency') }} {{ number_format($total/100,2) }}</strong></p></section>
<form method="post" action="{{ route('checkout.store') }}" class="checkout-form">@csrf<input type="hidden" name="token" value="{{ $token }}">
@foreach(['name'=>'Full name','email'=>'Email','phone'=>'Phone','city'=>'City','address'=>'Delivery address'] as $field=>$label)<label>{{ $label }}<input name="{{ $field }}" type="{{ $field==='email'?'email':($field==='phone'?'tel':'text') }}" value="{{ old($field) }}" required></label>@endforeach
<button>Confirm order · {{ config('shop.currency') }} {{ number_format($total/100,2) }}</button></form>
@endsection