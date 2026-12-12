@extends('layouts.admin')
@section('content')
<h1>Visual CMS & SEO</h1>
@if(session('saved'))
<p role="status">{{ session('saved') }}</p>
@endif
<form class="settings-form" method="post" enctype="multipart/form-data" action="{{ route('admin.content.save') }}">@csrf
<section><h2>Hero & branding</h2><label>Hero title<input name="hero_title" maxlength="120" required value="{{ old('hero_title',$settings['hero_title']??'The art of draping.') }}"></label><label>Hero description<textarea name="hero_description" maxlength="500" required>{{ old('hero_description',$settings['hero_description']??'Timeless silhouettes. Rich textures.') }}</textarea></label>
@if(!empty($settings['hero_image']))
<img src="{{ asset('storage/'.$settings['hero_image']) }}" alt="Current hero image">
@endif
@if(!empty($settings['hero_mobile_image']))
<img src="{{ asset('storage/'.$settings['hero_mobile_image']) }}" alt="Current mobile hero">
@endif
<label>Mobile hero (portrait)<input type="file" name="hero_mobile_image" accept="image/jpeg,image/png,image/webp"></label>
<label>Hero image alternative text (leave empty if decorative)<input name="hero_image_alt" maxlength="255" value="{{ old('hero_image_alt',$settings['hero_image_alt']??'') }}"></label>
<label>Replace hero image<input type="file" name="hero_image" accept="image/jpeg,image/png,image/webp"></label>
@foreach(['theme_wine'=>'Primary color','theme_gold'=>'Accent color','theme_paper'=>'Background color'] as $key=>$label)
<label>{{ $label }}<input type="color" name="{{ $key }}" value="{{ old($key,$settings[$key]??(['theme_wine'=>'#431b29','theme_gold'=>'#b68a48','theme_paper'=>'#f8f3e9'][$key])) }}"></label>
@endforeach
</section><section><h2>Section visibility</h2>
@foreach(['looks','rack','editorial','silks','film','reels','bridal'] as $section)
<label class="toggle"><input type="checkbox" name="show_{{ $section }}" value="1" @checked(($settings['show_'.$section]??'1')==='1')> Show {{ $section }}</label>
@endforeach
</section><section><h2>Editorial content</h2>
<label>silks title<input name="silks_title" maxlength="120" required value="{{ old('silks_title',$settings['silks_title']??'Pick your palette.') }}"></label>
<label>film title<input name="film_title" maxlength="120" required value="{{ old('film_title',$settings['film_title']??'Movement in every thread.') }}"></label>
<label>reels title<input name="reels_title" maxlength="120" required value="{{ old('reels_title',$settings['reels_title']??'Stories in motion.') }}"></label>
<label>bridal title<input name="bridal_title" maxlength="120" required value="{{ old('bridal_title',$settings['bridal_title']??'For the extraordinary day.') }}"></label>
<label>collections title<input name="collections_title" maxlength="120" required value="{{ old('collections_title',$settings['collections_title']??'Six expressions of elegance.') }}"></label>
@foreach(['silks_collection'=>'Textile collection','bridal_collection'=>'Bridal collection'] as $key=>$label)
<label>{{ $label }}<select name="{{ $key }}"><option value="">Automatic default</option>
@foreach($collections as $collection)
<option value="{{ $collection->slug }}" @selected(old($key,$settings[$key]??'')===$collection->slug)>{{ $collection->name }}</option>
@endforeach
</select></label>
@endforeach
</section><section><h2>Commercial rules</h2>
<input type="hidden" name="commercial_rules_present" value="1">
<p>Applies to all eligible cart items, not curated bundles. Existing orders are unchanged.</p>
<label class="toggle"><input type="checkbox" name="look_discount_enabled" value="1" @checked(old('look_discount_enabled',$settings['look_discount_enabled']??'0')==='1')> Enable multi-product discount</label>
<label>Discount percent (0–30)<input type="number" name="look_discount_percent" min="0" max="30" required value="{{ old('look_discount_percent',$settings['look_discount_percent']??0) }}"></label>
<label>Minimum distinct products (2–8)<input type="number" name="look_discount_min_products" min="2" max="8" required value="{{ old('look_discount_min_products',$settings['look_discount_min_products']??2) }}"></label>
<label>Minimum subtotal in minor units (100 = PKR 1)<input type="number" name="look_discount_min_minor" min="0" max="100000000" required value="{{ old('look_discount_min_minor',$settings['look_discount_min_minor']??0) }}"></label>
</section><section><h2>Search & contact</h2><label>SEO title<input name="seo_title" maxlength="120" required value="{{ old('seo_title',$settings['seo_title']??'VWD Fashion') }}"></label><label>SEO description<textarea name="seo_description" maxlength="320" required>{{ old('seo_description',$settings['seo_description']??'A concept luxury textile collection.') }}</textarea></label><label>Contact email<input type="email" name="contact_email" value="{{ old('contact_email',$settings['contact_email']??'') }}"></label><label>WhatsApp (international digits only)<input name="whatsapp" value="{{ old('whatsapp',$settings['whatsapp']??'') }}"></label></section><button>Save settings</button></form>
@endsection