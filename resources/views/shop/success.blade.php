@extends('layouts.shop')
@section('title','Order received')
@section('content')
<h1>Order received.</h1><p>Reference: {{ $order->reference }}</p><p>Shipping: {{ $order->currency }} {{ number_format($order->shipping_minor/100,2) }}</p><p>Total: {{ $order->currency }} {{ number_format($order->total_minor/100,2) }}</p><p>Payment: Cash on delivery. Status: {{ $order->status }}</p><a href="{{ route('shop.index') }}">Continue shopping</a>
@endsection