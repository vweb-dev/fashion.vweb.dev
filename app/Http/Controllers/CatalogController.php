<?php
namespace App\Http\Controllers;
use App\Models\Product;
class CatalogController {
 public function index(){return view('shop.index',['products'=>Product::published()->with(['variants'=>fn($q)=>$q->where('active',true)])->orderBy('id')->paginate(24)]);}
 public function show(string $slug){return view('shop.product',['product'=>Product::published()->where('slug',$slug)->with(['variants'=>fn($q)=>$q->where('active',true)])->firstOrFail()]);}
}