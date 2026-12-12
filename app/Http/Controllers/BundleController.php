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
 private function validatedDraft(Request $r):array{
 $d=$r->validate(['name'=>'required|string|max:120','variants'=>'required|array|min:2|max:8','variants.*'=>'required|integer|distinct','price_minor'=>'required|integer|min:1|max:100000000']);
 $variants=ProductVariant::whereIn('id',$d['variants'])->where('active',true)->whereHas('product',fn($q)=>$q->published())->get();
 if($variants->count()!==count($d['variants'])||$variants->pluck('product_id')->unique()->count()!==count($d['variants'])||$d['price_minor']>$variants->sum('price_minor'))throw ValidationException::withMessages(['variants'=>'Choose distinct published products and a price no greater than their combined price.']);
 return ['name'=>$d['name'],'variants'=>$variants->pluck('id')->all(),'price_minor'=>(int)$d['price_minor']];
 }
 public function store(Request $r){
 StoreSetting::create(['key'=>'bundle_draft_'.Str::uuid(),'value'=>json_encode($this->validatedDraft($r),JSON_THROW_ON_ERROR)]);
 return redirect()->route('admin.bundles')->with('saved','Draft saved. Not available for purchase.');
 }
 private function draft(int $id):StoreSetting{
 $setting=StoreSetting::findOrFail($id);
 abort_unless(preg_match('/^bundle_draft_[0-9a-f-]{36}$/D',$setting->key),404);
 return $setting;
 }
 public function update(Request $r,int $id){
 $setting=$this->draft($id);
 $setting->update(['value'=>json_encode($this->validatedDraft($r),JSON_THROW_ON_ERROR)]);
 return redirect()->route('admin.bundles')->with('saved','Draft updated.');
 }
 public function destroy(Request $r,int $id){
 $r->validate(['confirm'=>'accepted']);
 $this->draft($id)->delete();
 return redirect()->route('admin.bundles')->with('saved','Draft deleted.');
 }
 public function publish(Request $r,int $id){
 $setting=$this->draft($id);
 $draft=json_decode($setting->value,true,512,JSON_THROW_ON_ERROR);
 if($r->boolean('published') && !\App\Support\BundleAvailability::resolve($draft))throw ValidationException::withMessages(['bundle'=>'Bundle products or price are no longer available.']);
 $draft['published']=$r->boolean('published');
 $setting->update(['value'=>json_encode($draft,JSON_THROW_ON_ERROR)]);
 return redirect()->route('admin.bundles')->with('saved','Showcase visibility updated.');
 }
 public function showcase(){
 $bundles=[];
 foreach(StoreSetting::where('key','like','bundle_draft_%')->orderByDesc('id')->cursor() as $setting){
 $draft=json_decode($setting->value,true);
 if(!is_array($draft)||empty($draft['published']))continue;
 $variants=\App\Support\BundleAvailability::resolve($draft);
 if($variants)$bundles[]=['id'=>$setting->id,'draft'=>$draft,'variants'=>$variants];
 if(count($bundles)>=24)break;
 }
 return view('shop.bundles',compact('bundles'));
 }
}
