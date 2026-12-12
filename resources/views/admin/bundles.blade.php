@extends('layouts.admin')
@section('content')
<h1>Curated outfit bundles</h1>
<p>Publish available outfits as a showcase. Bundle purchases remain disabled. Editing a bundle returns it to draft.</p>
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
<article><h2>{{ $draft['name'] }}</h2><p>{{ !empty($draft['published'])?'Published showcase':'Draft' }} · {{ count($draft['variants']) }} items · PKR {{ number_format($draft['price_minor']/100,2) }}</p>
<form method="post" action="{{ route('admin.bundles.publish',$bundle->id) }}">
@csrf
@method('PATCH')
<input type="hidden" name="published" value="{{ empty($draft['published'])?'1':'0' }}">
<button>{{ empty($draft['published'])?'Publish showcase':'Unpublish' }}</button>
</form>
<details><summary>Edit draft</summary>
<form method="post" action="{{ route('admin.bundles.update',$bundle->id) }}" class="settings-form">
@csrf
@method('PATCH')
<label>Name<input name="name" required maxlength="120" value="{{ $draft['name'] }}"></label>
<label>Variants<select name="variants[]" multiple required size="8">
@foreach($variants as $variant)
<option value="{{ $variant->id }}" @selected(in_array($variant->id,$draft['variants']))>{{ $variant->product->name }} — {{ $variant->sku }}</option>
@endforeach
</select></label>
<label>Proposed price (minor units)<input name="price_minor" type="number" min="1" max="100000000" required value="{{ $draft['price_minor'] }}"></label>
<button>Update draft</button>
</form>
<form method="post" action="{{ route('admin.bundles.destroy',$bundle->id) }}">
@csrf
@method('DELETE')
<label><input type="checkbox" name="confirm" value="1" required> Confirm deletion of this draft only</label>
<button>Delete draft</button>
</form>
</details></article>
@endif
@endforeach
{{ $bundles->links() }}
@endsection
