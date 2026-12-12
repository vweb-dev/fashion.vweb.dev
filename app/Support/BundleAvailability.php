<?php
namespace App\Support;
use App\Models\ProductVariant;
class BundleAvailability {
 public static function resolve(array $draft):?\Illuminate\Database\Eloquent\Collection {
 $ids=$draft['variants']??[];
 $price=$draft['price_minor']??0;
 if(!is_array($ids)||count($ids)<2||count($ids)>8||$price<=0)return null;
 $variants=ProductVariant::with('product')->whereIn('id',$ids)->where('active',true)->where('stock','>',0)->whereHas('product',fn($q)=>$q->published())->get();
 if($variants->count()!==count($ids)||$variants->pluck('product_id')->unique()->count()!==count($ids)||$price>$variants->sum('price_minor'))return null;
 return $variants;
 }
}
