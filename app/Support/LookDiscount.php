<?php
namespace App\Support;
class LookDiscount {
 public static function calculate($variants,array $cart):int {
 $rules=\App\Models\StoreSetting::whereIn('key',['look_discount_enabled','look_discount_percent','look_discount_min_products','look_discount_min_minor'])->pluck('value','key');
 if(($rules['look_discount_enabled']??'0')!=='1')return 0;
 $percent=max(0,min(30,(int)($rules['look_discount_percent']??0)));
 $minimum=max(2,min(8,(int)($rules['look_discount_min_products']??2)));
 if(!$percent||$variants->count()!==count($cart)||$variants->pluck('product_id')->unique()->count()<$minimum)return 0;
 $subtotal=0;
 foreach($variants as $variant){$qty=(int)($cart[$variant->id]??0);if($qty<1||$qty>20||$qty>$variant->stock)return 0;$subtotal+=$variant->price_minor*$qty;}
 if($subtotal<max(0,(int)($rules['look_discount_min_minor']??0)))return 0;
 return (int)floor($subtotal*$percent/100);
 }
}
