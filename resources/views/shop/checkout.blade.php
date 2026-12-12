@extends('layouts.shop')
@section('title','Checkout')
@section('content')
<h1>Checkout.</h1><p>Cash on delivery. Review your bag before placing your order. No shipping charge is configured for this concept store.</p><a href="{{ route('cart.index') }}">Review bag</a>
@foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
<form method="post" action="{{ route('checkout.store') }}" class="checkout-form">@csrf<input type="hidden" name="token" value="{{ $token }}">
@foreach(['name'=>'Full name','email'=>'Email','phone'=>'Phone','city'=>'City','address'=>'Delivery address'] as $field=>$label)<label>{{ $label }}<input name="{{ $field }}" type="{{ $field==='email'?'email':($field==='phone'?'tel':'text') }}" value="{{ old($field) }}" required></label>@endforeach
<button>Place cash-on-delivery order</button></form>
@endsection