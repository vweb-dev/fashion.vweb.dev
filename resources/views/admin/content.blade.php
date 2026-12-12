@extends('layouts.admin')
@section('content')
<h1>Storefront settings</h1>@if(session('saved'))<p role="status">{{ session('saved') }}</p>@endif
<form method="post" enctype="multipart/form-data" action="{{ route('admin.content.save') }}">@csrf
@foreach(['hero_title'=>'Hero title','hero_description'=>'Hero description','seo_title'=>'SEO title','seo_description'=>'SEO description','contact_email'=>'Contact email','whatsapp'=>'WhatsApp (international digits only)'] as $key=>$label)<label>{{ $label }}<input name="{{ $key }}" value="{{ old($key,$settings[$key]??(['hero_title'=>'The art of draping.','hero_description'=>'Timeless silhouettes. Rich textures.','seo_title'=>'VWD Fashion','seo_description'=>'A concept luxury textile collection.'][$key]??'')) }}" @if(!in_array($key,['contact_email','whatsapp'])) required @endif></label>@endforeach
<label>Hero image<input type="file" name="hero_image" accept="image/jpeg,image/png,image/webp"></label>
@foreach(['looks','rack','editorial'] as $section)<label><input type="checkbox" name="show_{{ $section }}" value="1" @checked(($settings['show_'.$section]??'1')==='1')> Show {{ $section }}</label>@endforeach
<button>Save settings</button></form>
@endsection