@extends('layouts.shop')
@section('title','Outfit checkout')
@section('content')
<h1>{{ $quote['name'] }}</h1>
<p>Separate outfit order. Your regular shopping bag is preserved. General cart promotions do not apply.</p>
@foreach($errors->all() as $error)
<p role="alert">{{ $error }}</p>
@endforeach
@foreach($variants as $variant)
<p>{{ $variant->product->name }} · {{ $variant->sku }}</p>
@endforeach
<p>Bundle price: PKR {{ number_format($quote['price']/100,2) }}</p>
<p>Shipping: PKR {{ number_format($quote['shipping']/100,2) }}</p>
<p>Total: PKR {{ number_format(($quote['price']+$quote['shipping'])/100,2) }}</p>
<form method="post" action="{{ route('bundle.checkout.store') }}" class="checkout-form">
@csrf
<input type="hidden" name="token" value="{{ $token }}">
@foreach(['name'=>'Full name','email'=>'Email','phone'=>'Phone','city'=>'City','address'=>'Delivery address'] as $field=>$label)
<label>{{ $label }}<input name="{{ $field }}" value="{{ old($field) }}" required></label>
@endforeach
<button>Confirm cash on delivery order</button>
</form>
<form method="post" action="{{ route('bundle.checkout.cancel') }}">
@csrf
@method('DELETE')
<button>Cancel outfit checkout</button>
</form>
@endsection
