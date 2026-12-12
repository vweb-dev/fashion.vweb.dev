<?php
namespace App\Http\Controllers;
use App\Models\{StoreSetting,ProductVariant};
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class BundleController {
 public function index(){
 $bundles=StoreSetting::where('key','like','bundle_draft_%')->orderBy('id','desc')->paginate(20);
 $variants=ProductVariant::with('product')->where('active',true)->whereHas('product',fn($q)=>$q->published())->orderBy('sku')->get();
 return view('admin.bundles',compact('bundles','variants'));
 }
 public function store(Request $r){
 $d=$r->validate(['name'=>'required|string|max:120','variants'=>'required|array|min:2|max:8','variants.*'=>'required|integer|distinct','price_minor'=>'required|integer|min:1|max:100000000']);
 $variants=ProductVariant::whereIn('id',$d['variants'])->where('active',true)->whereHas('product',fn($q)=>$q->published())->get();
 if($variants->count()!==count($d['variants'])||$variants->pluck('product_id')->unique()->count()!==count($d['variants'])||$d['price_minor']>$variants->sum('price_minor'))throw ValidationException::withMessages(['variants'=>'Choose distinct published products and a price no greater than their combined price.']);
 StoreSetting::create(['key'=>'bundle_draft_'.Str::uuid(),'value'=>json_encode(['name'=>$d['name'],'variants'=>$variants->pluck('id')->all(),'price_minor'=>(int)$d['price_minor']],JSON_THROW_ON_ERROR)]);
 return redirect()->route('admin.bundles')->with('saved','Draft saved. Not available for purchase.');
 }
}
