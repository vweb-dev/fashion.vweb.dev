@extends('layouts.admin')
@section('content')
<h1>Overview</h1><div class="stats">@foreach(['Collections'=>$collections,'Products'=>$products,'Variants'=>$variants,'Orders'=>$orders] as $label=>$value)<article><p>{{ $label }}</p><strong>{{ $value }}</strong></article>@endforeach</div>
<h2>Inventory attention</h2><div class="stats">
@foreach(['Published products'=>$publishedProducts,'Low stock (1–5 units)'=>$lowStock,'Out of stock'=>$outOfStock] as $label=>$value)
<article><p>{{ $label }}</p><strong>{{ $value }}</strong></article>
@endforeach
</div><p>Stock alerts cover active variants of published products only. <a href="{{ route('admin.catalog') }}">Review inventory</a></p>
<h2>Order pipeline</h2><div class="stats">
@foreach(['pending','confirmed','shipped','delivered','cancelled'] as $status)
<article><p>{{ ucfirst($status) }}</p><strong>{{ $orderStatuses[$status]??0 }}</strong></article>
@endforeach
</div><p>Checkout: <strong>{{ $checkoutEnabled?'Enabled':'Disabled' }}</strong> · <a href="{{ route('admin.orders') }}">Review orders</a></p>
<h2>Editorial readiness</h2><div class="stats">
@foreach(['Published products missing photos'=>$missingPhotos,'Published films'=>$films,'Published reels'=>$reels] as $label=>$value)
<article><p>{{ $label }}</p><strong>{{ $value }}</strong></article>
@endforeach
</div><p>Media counts reflect published records, not verified file availability. <a href="{{ route('admin.media') }}">Review media</a></p>
<h2>Quick actions</h2><div class="admin-links"><a href="{{ route('admin.catalog') }}">Manage products and inventory</a><a href="{{ route('admin.content') }}">Edit storefront appearance</a><a href="{{ route('admin.media') }}">Upload editorial media</a><a href="{{ route('admin.orders') }}">Review orders</a></div>
@endsection