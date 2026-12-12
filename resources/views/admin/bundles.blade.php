@extends('layouts.admin')
@section('content')
<h1>Curated outfit bundles</h1>
<p>Draft only. Bundle checkout and publishing are not enabled.</p>
@if(session('saved'))
<p role="status">{{ session('saved') }}</p>
@endif
<form method="post" action="{{ route('admin.bundles.store') }}" class="settings-form">
@csrf
<label>Bundle name<input name="name" maxlength="120" required value="{{ old('name') }}"></label>
<label>Choose 2–8 variants from distinct products<select name="variants[]" multiple required size="8">
@foreach($variants as $variant)
<option value="{{ $variant->id }}">{{ $variant->product->name }} — {{ $variant->sku }} — {{ number_format($variant->price_minor/100,2) }}</option>
@endforeach
</select></label>
<label>Proposed bundle price (100 minor units = PKR 1)<input name="price_minor" type="number" min="1" max="100000000" required value="{{ old('price_minor') }}"></label>
<button>Save draft</button>
</form>
@foreach($bundles as $bundle)
@php($draft=json_decode($bundle->value,true))
@if(is_array($draft))
<article><h2>{{ $draft['name'] }}</h2><p>Draft · {{ count($draft['variants']) }} items · PKR {{ number_format($draft['price_minor']/100,2) }}</p></article>
@endif
@endforeach
{{ $bundles->links() }}
@endsection
