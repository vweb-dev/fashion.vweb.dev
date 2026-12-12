@props(['product'])
@php
$schema=['@context'=>'https://schema.org','@type'=>'Product','name'=>$product->name,'url'=>route('shop.product',$product->slug)];
if($product->description)$schema['description']=strip_tags($product->description);
if($product->image_path)$schema['image']=asset('storage/'.$product->image_path);
$offers=$product->variants->map(fn($v)=>['@type'=>'Offer','sku'=>$v->sku,'price'=>number_format($v->price_minor/100,2,'.',''),'priceCurrency'=>config('shop.currency'),'availability'=>'https://schema.org/'.($v->stock>0?'InStock':'OutOfStock'),'url'=>route('shop.product',$product->slug)])->values()->all();
if($offers && config('shop.checkout_enabled'))$schema['offers']=$offers;
@endphp
<script type="application/ld+json">{!! json_encode($schema,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_INVALID_UTF8_SUBSTITUTE) !!}</script>