<?php
namespace App\Support;
class LookDiscount {
 public static function calculate($variants,array $cart):int {
 $percent=max(0,min(30,(int)config('shop.look_discount_percent',0)));
 if(!$percent||$variants->count()!==count($cart)||$variants->pluck('product_id')->unique()->count()<2)return 0;
 $subtotal=0;
 foreach($variants as $variant){$qty=(int)($cart[$variant->id]??0);if($qty<1||$qty>20||$qty>$variant->stock)return 0;$subtotal+=$variant->price_minor*$qty;}
 return (int)floor($subtotal*$percent/100);
 }
}
