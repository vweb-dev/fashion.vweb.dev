<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>VWD Fashion Admin</title><link rel="stylesheet" href="{{ asset('css/admin.css') }}"></head><body class="{{ session('admin_auth')?'authenticated':'guest' }}"><a class="skip" href="#main">Skip to content</a>
@if(session('admin_auth'))
<aside class="sidebar"><a class="admin-brand" href="{{ route('admin.dashboard') }}">VWD / FASHION<small>Control center</small></a><nav aria-label="Administration">
@foreach(['admin.dashboard'=>'Overview','admin.catalog'=>'Catalog & inventory','admin.orders'=>'Orders','admin.content'=>'Visual CMS & SEO','admin.media'=>'Media library','admin.bundles'=>'Outfit bundles'] as $route=>$label)
<a href="{{ route($route) }}" @if(request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
@endforeach
<a href="{{ route('home') }}" target="_blank" rel="noopener">View storefront ↗</a></nav><form method="post" action="{{ route('admin.logout') }}">@csrf<button>Sign out</button></form></aside>
@endif
<main id="main"><div class="admin-top"><span>VWD Fashion / Administration</span><span>Concept edition</span></div>
@foreach($errors->all() as $error)
<p role="alert">{{ $error }}</p>
@endforeach
@yield('content')</main></body></html>