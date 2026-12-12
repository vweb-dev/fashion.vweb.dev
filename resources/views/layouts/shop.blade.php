<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>@yield('title') | VWD Fashion</title><link rel="stylesheet" href="{{ asset('css/storefront.css') }}"><link rel="stylesheet" href="{{ asset('css/shop.css') }}"><meta name="description" content="@yield('description','Explore the VWD Fashion concept collection.')">
@if(request()->routeIs('shop.product','shop.index') && !request()->query())
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:title" content="@yield('title') | VWD Fashion">
<meta property="og:description" content="@yield('description','Explore the VWD Fashion concept collection.')">
@else
<meta name="robots" content="noindex,follow">
@endif
@yield('seo')
</head><body><header><a class="brand" href="/">VWD FASHION</a><nav><a href="{{ route('shop.index') }}">Shop</a><a href="{{ route('shop.bundles') }}">Outfits</a><a href="{{ route('cart.index') }}">Bag</a><a href="{{ route('wishlist.index') }}">Wishlist</a></nav></header><main class="shop-main">@yield('content')</main><footer>VWD Fashion · Concept storefront</footer></body></html>