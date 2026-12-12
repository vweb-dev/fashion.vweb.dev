<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
class WishlistController {
public function index(Request $r){return view('shop.wishlist',['products'=>Product::published()->whereIn('id',$r->session()->get('wishlist',[]))->get()]);}
public function toggle(Request $r,Product $product){$ids=$r->session()->get('wishlist',[]);if(in_array($product->id,$ids,true))$ids=array_values(array_diff($ids,[$product->id]));else{abort_unless(Product::published()->whereKey($product->id)->exists(),404);if(count($ids)>=100)return back()->withErrors(['wishlist'=>'Wishlist is full.']);$ids[]=$product->id;}$r->session()->put('wishlist',$ids);return back();}
}