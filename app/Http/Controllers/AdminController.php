<?php
namespace App\Http\Controllers;
use App\Models\{Collection,Product,ProductVariant,Order};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
class AdminController {
public function login(){return view('admin.login');}
public function authenticate(Request $r){$r->validate(['password'=>'required|string|max:200']);$hash=(string)config('admin.password_hash');if(!$hash||!password_verify($r->input('password'),$hash))return back()->withErrors(['password'=>'Invalid credentials.']);$r->session()->regenerate();$r->session()->put('admin_auth',hash('sha256',$hash));return redirect()->route('admin.dashboard');}
public function logout(Request $r){$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('admin.login');}
public function dashboard(){
$published=Product::published();
$stock=ProductVariant::where('active',true)->whereHas('product',fn($q)=>$q->published());
$media=\App\Models\MediaAsset::where('active',true);
return view('admin.dashboard',[
'collections'=>Collection::count(),'products'=>Product::count(),'variants'=>ProductVariant::count(),'orders'=>Order::count(),
'publishedProducts'=>(clone $published)->count(),'missingPhotos'=>(clone $published)->where(fn($q)=>$q->whereNull('image_path')->orWhere('image_path',''))->count(),
'lowStock'=>(clone $stock)->whereBetween('stock',[1,5])->count(),'outOfStock'=>(clone $stock)->where('stock',0)->count(),
'orderStatuses'=>Order::selectRaw('status, count(*) as aggregate')->groupBy('status')->pluck('aggregate','status'),
'films'=>(clone $media)->where('kind','video')->where('placement','film')->count(),'reels'=>(clone $media)->where('kind','video')->where('placement','reel')->count(),
'checkoutEnabled'=>config('shop.checkout_enabled',false)
]);}
public function catalog(){return view('admin.catalog',['collections'=>Collection::orderBy('name')->get(),'products'=>Product::with('variants')->orderByDesc('id')->paginate(20)]);}
public function collection(Request $r){$d=$r->validate(['name'=>'required|string|max:120','slug'=>'required|alpha_dash|max:120|unique:collections,slug']);Collection::create($d+['active'=>$r->boolean('active')]);return back();}
public function product(Request $r){$d=$r->validate(['collection_id'=>'required|exists:collections,id','name'=>'required|string|max:120','slug'=>'required|alpha_dash|max:120|unique:products,slug','description'=>'nullable|string|max:10000']);Product::create($d+['active'=>$r->boolean('active')]);return back();}
public function variant(Request $r,Product $product){$d=$r->validate(['sku'=>'required|string|max:100|unique:product_variants,sku','size'=>'nullable|string|max:80','color'=>'nullable|string|max:80','price_minor'=>'required|integer|min:0|max:1000000000','stock'=>'required|integer|min:0|max:1000000']);$product->variants()->create($d+['active'=>$r->boolean('active')]);return back();}
public function inventory(Request $r,ProductVariant $variant){$d=$r->validate(['price_minor'=>'required|integer|min:0|max:1000000000','stock'=>'required|integer|min:0|max:1000000','expected_stock'=>'required|integer|min:0']);DB::transaction(function()use($variant,$d,$r){$v=ProductVariant::lockForUpdate()->findOrFail($variant->id);if($v->stock!== (int)$d['expected_stock'])throw ValidationException::withMessages(['stock'=>'Stock changed. Reload before updating.']);$v->update(['stock'=>$d['stock'],'price_minor'=>$d['price_minor'],'active'=>$r->boolean('active')]);});return back();}
public function orders(){return view('admin.orders',['orders'=>Order::with('items')->latest()->paginate(20)]);}
public function status(Request $r,Order $order){$d=$r->validate(['status'=>['required',Rule::in(['confirmed','shipped','delivered','cancelled'])]]);DB::transaction(function()use($order,$d){$o=Order::lockForUpdate()->findOrFail($order->id);$allowed=['pending'=>['confirmed','cancelled'],'confirmed'=>['shipped','cancelled'],'shipped'=>['delivered']];if(!in_array($d['status'],$allowed[$o->status]??[],true))throw ValidationException::withMessages(['status'=>'Invalid order transition.']);if($d['status']==='cancelled'){foreach($o->items()->orderBy('product_variant_id')->get() as $item){if(!$item->product_variant_id)throw ValidationException::withMessages(['status'=>'Missing variant; manual reconciliation required.']);$v=ProductVariant::lockForUpdate()->findOrFail($item->product_variant_id);$v->increment('stock',$item->quantity);}}$o->update(['status'=>$d['status']]);},3);return back();}
}