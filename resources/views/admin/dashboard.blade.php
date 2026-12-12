@extends('layouts.admin')
@section('content')
<h1>Overview</h1><div class="stats">@foreach(['Collections'=>$collections,'Products'=>$products,'Variants'=>$variants,'Orders'=>$orders] as $label=>$value)<article><p>{{ $label }}</p><strong>{{ $value }}</strong></article>@endforeach</div>
<h2>Quick actions</h2><div class="admin-links"><a href="{{ route('admin.catalog') }}">Manage products and inventory</a><a href="{{ route('admin.content') }}">Edit storefront appearance</a><a href="{{ route('admin.media') }}">Upload editorial media</a><a href="{{ route('admin.orders') }}">Review orders</a></div>
@endsection