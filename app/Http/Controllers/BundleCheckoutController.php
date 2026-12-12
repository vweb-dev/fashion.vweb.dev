<?php
namespace App\Http\Controllers;
use App\Models\{Order,StoreSetting,ProductVariant};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class BundleCheckoutController {
 private function resolve(int $id,bool $lock=false):array{
 $q=StoreSetting::whereKey($id);
 if($lock)$q->lockForUpdate();
 $setting=$q->first();
 $draft=$setting&&str_starts_with($setting->key,'bundle_draft_')?json_decode($setting->value,true):null;
 if(!is_array($draft)||empty($draft['published']))$this->invalid();
 $ids=$draft['variants']??[];
 if(!is_array($ids)||count($ids)<2||count($ids)>8)$this->invalid();
 $q=ProductVariant::whereIn('id',$ids)->orderBy('id');
 if($lock)$q->lockForUpdate();
 $variants=$q->get();
 if($variants->count()!==count($ids)||$variants->pluck('product_id')->unique()->count()!==count($ids))$this->invalid();
 foreach($variants as $v)if(!$v->active||$v->stock<1||!$v->product()->published()->exists())$this->invalid();
 $subtotal=$variants->sum('price_minor');$price=(int)($draft['price_minor']??0);
 if($price<1||$price>$subtotal)$this->invalid();
 $shipping=max(0,(int)config('shop.shipping_minor'));
 $quote=['id'=>$id,'name'=>$draft['name'],'price'=>$price,'shipping'=>$shipping,'items'=>$variants->map(fn($v)=>[$v->id,$v->price_minor])->all()];
 return [$quote,$variants,$subtotal];
 }
 private function invalid():never{throw ValidationException::withMessages(['bundle'=>'Bundle availability or pricing changed. Return to outfits and review.']);}
 public function start(Request $r,int $id){
 [$quote]=$this->resolve($id);
 $r->session()->put('bundle_checkout',$id);
 return redirect()->route('bundle.checkout.show');
 }
 public function cancel(Request $r){$r->session()->forget(['bundle_checkout','bundle_quote','bundle_token']);return redirect()->route('shop.bundles');}
 public function show(Request $r){
 $id=(int)$r->session()->get('bundle_checkout');
 if(!$id)return redirect()->route('shop.bundles');
 [$quote,$variants,$subtotal]=$this->resolve($id);
 $token=(string)Str::uuid();$r->session()->put(['bundle_quote'=>$quote,'bundle_token'=>$token]);
 return view('shop.bundle-checkout',compact('quote','variants','subtotal','token'));
 }
 public function store(Request $r){
 $d=$r->validate(['name'=>'required|string|max:120','email'=>'required|email|max:190','phone'=>'required|string|max:40','address'=>'required|string|max:500','city'=>'required|string|max:120','token'=>'required|uuid']);
 if(!hash_equals((string)$r->session()->get('bundle_token',''),$d['token']))$this->invalid();
 $id=(int)$r->session()->get('bundle_checkout');$expected=$r->session()->get('bundle_quote');
 $order=DB::transaction(function()use($id,$expected,$d){
 [$quote,$variants,$subtotal]=$this->resolve($id,true);
 if($quote!==$expected)$this->invalid();
 $order=Order::create(['reference'=>(string)Str::uuid(),'checkout_token'=>$d['token'],'name'=>$d['name'],'email'=>$d['email'],'phone'=>$d['phone'],'address'=>$d['address'],'city'=>$d['city'],'currency'=>config('shop.currency'),'shipping_minor'=>$quote['shipping'],'discount_minor'=>$subtotal-$quote['price'],'bundle_snapshot'=>json_encode($quote,JSON_THROW_ON_ERROR),'total_minor'=>$quote['price']+$quote['shipping'],'status'=>'pending','payment_method'=>'cod']);
 foreach($variants as $v){$order->items()->create(['product_variant_id'=>$v->id,'name'=>$v->product->name,'sku'=>$v->sku,'quantity'=>1,'price_minor'=>$v->price_minor]);$v->decrement('stock');}
 return $order;
 },3);
 $r->session()->forget(['bundle_checkout','bundle_quote','bundle_token']);$r->session()->put('last_order',$order->reference);
 return redirect()->route('checkout.success');
 }
}
