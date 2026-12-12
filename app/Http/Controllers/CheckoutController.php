<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class CheckoutController {
public function show(Request $request){
if(!$request->session()->get('cart'))return redirect()->route('cart.index');
$token=(string)Str::uuid();$request->session()->put('checkout_token',$token);
$cart=$request->session()->get('cart',[]);
$variants=ProductVariant::with('product')->whereIn('id',array_keys($cart))->where('active',true)->whereHas('product',fn($q)=>$q->published())->get();
if($variants->count()!==count($cart))return redirect()->route('cart.index')->withErrors(['cart'=>'Some items are unavailable.']);
$lines=[];$subtotal=0;$prices=[];
foreach($variants as $v){$qty=(int)$cart[$v->id];if($qty<1||$qty>20||$qty>$v->stock)return redirect()->route('cart.index')->withErrors(['cart'=>'Review stock availability.']);$lines[]=['name'=>$v->product->name,'quantity'=>$qty,'subtotal'=>$v->price_minor*$qty];$subtotal+=$v->price_minor*$qty;$prices[$v->id]=[$qty,$v->price_minor];}
$shipping=max(0,(int)config('shop.shipping_minor'));$discount=\App\Support\LookDiscount::calculate($variants,$cart);$total=$subtotal+$shipping-$discount;
$request->session()->put('checkout_quote',['prices'=>$prices,'shipping'=>$shipping,'discount'=>$discount]);
return view('shop.checkout',compact('token','lines','subtotal','shipping','discount','total'));
}
public function store(Request $request){
$data=$request->validate(['name'=>'required|string|max:120','email'=>'required|email|max:190','phone'=>'required|string|max:40','address'=>'required|string|max:500','city'=>'required|string|max:120','token'=>'required|uuid']);
if(!hash_equals((string)$request->session()->get('checkout_token',''),$data['token']))throw ValidationException::withMessages(['token'=>'Checkout expired. Please reopen checkout.']);
$cart=$request->session()->get('cart',[]);
if(!$cart)throw ValidationException::withMessages(['cart'=>'Your bag is empty.']);
$quote=$request->session()->get('checkout_quote',[]);
$order=DB::transaction(function()use($cart,$data,$quote){
$variants=ProductVariant::whereIn('id',array_keys($cart))->orderBy('id')->lockForUpdate()->get();
if($variants->count()!==count($cart))throw ValidationException::withMessages(['cart'=>'Some items are unavailable.']);
$total=0;
foreach($variants as $v){$qty=(int)$cart[$v->id];if(!$v->active||!$v->product()->published()->exists()||$qty<1||$qty>20||$qty>$v->stock)throw ValidationException::withMessages(['cart'=>'Stock or availability changed. Review your bag.']);$total+=$v->price_minor*$qty;}
$prices=[];foreach($variants as $v)$prices[$v->id]=[(int)$cart[$v->id],$v->price_minor];
$shipping=max(0,(int)config('shop.shipping_minor'));
if($prices!=($quote['prices']??null)||$shipping!==($quote['shipping']??null))throw ValidationException::withMessages(['cart'=>'Price, quantity or shipping changed. Please review the new total.']);
$discount=\App\Support\LookDiscount::calculate($variants,$cart);
if($discount!==($quote['discount']??null))throw ValidationException::withMessages(['cart'=>'Discount changed. Please review checkout.']);
$total+=$shipping-$discount;
$order=Order::create(['reference'=>(string)Str::uuid(),'checkout_token'=>$data['token'],'name'=>$data['name'],'email'=>$data['email'],'phone'=>$data['phone'],'address'=>$data['address'],'city'=>$data['city'],'currency'=>config('shop.currency'),'shipping_minor'=>$shipping,'discount_minor'=>$discount,'total_minor'=>$total,'status'=>'pending','payment_method'=>'cod']);
foreach($variants as $v){$qty=(int)$cart[$v->id];$order->items()->create(['product_variant_id'=>$v->id,'name'=>$v->product->name,'sku'=>$v->sku,'quantity'=>$qty,'price_minor'=>$v->price_minor]);$v->decrement('stock',$qty);}
return $order;
},3);
$request->session()->forget(['cart','checkout_token','checkout_quote']);$request->session()->put('last_order',$order->reference);
return redirect()->route('checkout.success');
}
public function success(Request $request){$reference=$request->session()->get('last_order');abort_unless($reference,404);return view('shop.success',['order'=>Order::where('reference',$reference)->firstOrFail()]);}
}