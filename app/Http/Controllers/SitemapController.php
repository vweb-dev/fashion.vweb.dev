<?php
namespace App\Http\Controllers;
use App\Models\Product;
class SitemapController {
public function index(){return response()->view('seo.sitemap',['products'=>Product::published()->select('id','slug','updated_at')->orderBy('id')->cursor()])->header('Content-Type','application/xml; charset=UTF-8');}
public function robots(){return response("User-agent: *\nDisallow: /admin\nDisallow: /cart\nDisallow: /checkout\nDisallow: /wishlist\nDisallow: /order-received\nSitemap: ".route('seo.sitemap')."\n")->header('Content-Type','text/plain');}
}