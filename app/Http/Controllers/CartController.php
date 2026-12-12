<?php
namespace App\Http\Controllers;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
class CartController {
 public function index(Request $request){
 $cart=$request->session()->get('cart',[]);
 $variants=ProductVariant::with('product')->whereIn('id',array_keys($cart))->where('active',true)->whereHas('product',fn($q)=>$q->published())->get();
 $lines=$variants->map(fn($v)=>['variant'=>$v,'quantity'=>(int)$cart[$v->id],'subtotal'=>$v->price_minor*(int)$cart[$v->id]]);
 return view('shop.cart',['lines'=>$lines,'total'=>$lines->sum('subtotal'),'unavailable'=>count($cart)-$lines->count()]);
 }
 public function add(Request $request){
 $data=$request->validate(['variant_id'=>'required|integer|min:1','quantity'=>'required|integer|min:1|max:20']);
 $v=ProductVariant::where('active',true)->whereHas('product',fn($q)=>$q->published())->findOrFail($data['variant_id']);
 $cart=$request->session()->get('cart',[]);$qty=($cart[$v->id]??0)+$data['quantity'];
 if($qty>min(20,$v->stock))return back()->withErrors(['quantity'=>'Requested quantity is unavailable.']);
 $cart[$v->id]=$qty;$request->session()->put('cart',$cart);return redirect()->route('cart.index');
 }
 public function remove(Request $request,int $id){$cart=$request->session()->get('cart',[]);unset($cart[$id]);$request->session()->put('cart',$cart);return redirect()->route('cart.index');}
 public function clear(Request $request){$request->session()->forget('cart');return redirect()->route('cart.index');}
public function update(Request $r,int $id){$d=$r->validate(['quantity'=>'required|integer|min:1|max:20']);$cart=$r->session()->get('cart',[]);abort_unless(isset($cart[$id]),404);$v=ProductVariant::where('active',true)->whereHas('product',fn($q)=>$q->published())->findOrFail($id);if($d['quantity']>$v->stock)return back()->withErrors(['quantity'=>'Requested quantity is unavailable.']);$cart[$id]=(int)$d['quantity'];$r->session()->put('cart',$cart);return redirect()->route('cart.index');}
}