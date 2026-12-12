<?php
namespace App\Http\Controllers;
use App\Models\{StoreSetting,Product,Collection};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
class ContentController {
public function index(){return view('admin.content',['settings'=>StoreSetting::values(),'collections'=>Collection::orderBy('name')->get()]);}
public function save(Request $r){
$d=$r->validate(['hero_title'=>'required|string|max:120','hero_description'=>'required|string|max:500','seo_title'=>'required|string|max:120','seo_description'=>'required|string|max:320','contact_email'=>'nullable|email|max:190','whatsapp'=>'nullable|regex:/^[1-9][0-9]{7,14}$/','hero_image'=>'nullable|image|mimes:jpeg,png,webp|max:4096']);
if($r->has('commercial_rules_present')){
 $rules=$r->validate(['look_discount_percent'=>'required|integer|min:0|max:30','look_discount_min_products'=>'required|integer|min:2|max:8','look_discount_min_minor'=>'required|integer|min:0|max:100000000']);
 foreach($rules as $key=>$value)$d[$key]=(string)$value;
 $d['look_discount_enabled']=$r->boolean('look_discount_enabled')?'1':'0';
}
$mobile=$r->validate(['hero_mobile_image'=>'nullable|image|mimes:jpeg,png,webp|max:4096','hero_image_alt'=>'nullable|string|max:255']);
if($r->hasFile('hero_mobile_image')){$path=$r->file('hero_mobile_image')->store('fashion','public');abort_unless($path,500);$d['hero_mobile_image']=$path;}
$d['hero_image_alt']=$mobile['hero_image_alt']??'';
foreach(['theme_wine','theme_gold','theme_paper'] as $key){$color=$r->validate([$key=>'nullable|regex:/^#[0-9a-fA-F]{6}$/']);if(!empty($color[$key]))$d[$key]=$color[$key];}
if($r->hasFile('hero_image'))$d['hero_image']=$r->file('hero_image')->store('fashion','public');else unset($d['hero_image']);
$editorial=$r->validate(['silks_title'=>'sometimes|required|string|max:120','film_title'=>'sometimes|required|string|max:120','reels_title'=>'sometimes|required|string|max:120','bridal_title'=>'sometimes|required|string|max:120','collections_title'=>'sometimes|required|string|max:120','silks_collection'=>'nullable|exists:collections,slug','bridal_collection'=>'nullable|exists:collections,slug']);
foreach($editorial as $key=>$value)$d[$key]=$value??'';
foreach(['looks','rack','editorial','silks','film','reels','bridal'] as $section)$d['show_'.$section]=$r->boolean('show_'.$section)?'1':'0';
DB::transaction(function()use($d){foreach($d as $key=>$value)StoreSetting::updateOrCreate(['key'=>$key],['value'=>$value]);});return back()->with('saved','Settings saved.');
}
public function product(Request $r,Product $product){$d=$r->validate(['name'=>'required|string|max:120','slug'=>['required','alpha_dash','max:120',Rule::unique('products')->ignore($product->id)],'description'=>'nullable|string|max:10000','collection_id'=>'required|exists:collections,id','image'=>'nullable|image|mimes:jpeg,png,webp|max:4096']);if($r->hasFile('image'))$d['image_path']=$r->file('image')->store('fashion','public');unset($d['image']);$product->update($d+['active'=>$r->boolean('active')]);return back();}
public function collection(Request $r,Collection $collection){$d=$r->validate(['name'=>'required|string|max:120','slug'=>['required','alpha_dash','max:120',Rule::unique('collections')->ignore($collection->id)],'image'=>'nullable|image|mimes:jpeg,png,webp|max:4096']);if($r->hasFile('image'))$d['image_path']=$r->file('image')->store('fashion','public');unset($d['image']);$collection->update($d+['active'=>$r->boolean('active')]);return back();}
}