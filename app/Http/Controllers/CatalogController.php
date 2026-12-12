<?php
namespace App\Http\Controllers;
use App\Models\{Product,Collection};
use Illuminate\Http\Request;
class CatalogController {
public function index(Request $r){
$d=$r->validate(['q'=>'nullable|string|max:100','collection'=>'nullable|string|max:120','sort'=>'nullable|in:new,name,price_low,price_high']);
$q=Product::published()->with(['variants'=>fn($q)=>$q->where('active',true)])->withMin(['variants as starting_price'=>fn($q)=>$q->where('active',true)],'price_minor');
if(!empty($d['q']))$q->where('name','like','%'.$d['q'].'%');
if(!empty($d['collection']))$q->whereHas('collection',fn($q)=>$q->where('slug',$d['collection']));
match($d['sort']??'new'){'name'=>$q->orderBy('name'),'price_low'=>$q->orderByRaw('starting_price IS NULL')->orderBy('starting_price'),'price_high'=>$q->orderByRaw('starting_price IS NULL')->orderByDesc('starting_price'),default=>$q->latest('id')};
return view('shop.index',['products'=>$q->orderBy('id')->paginate(24)->withQueryString(),'collections'=>Collection::where('active',true)->orderBy('name')->get()]);
}
public function show(string $slug){$product=Product::published()->where('slug',$slug)->with(['variants'=>fn($q)=>$q->where('active',true)])->firstOrFail();return view('shop.product',['product'=>$product,'related'=>Product::published()->where('collection_id',$product->collection_id)->where('id','!=',$product->id)->limit(4)->get()]);}
}