<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\{Collection,Product,ProductVariant};
class StorefrontTest extends TestCase {
use RefreshDatabase;
public function test_home_and_catalog_render():void {$this->get('/')->assertOk();$this->get('/shop')->assertOk();}
public function test_admin_requires_authentication():void {$this->get('/admin')->assertRedirect(route('admin.login'));}
public function test_unpublished_product_is_hidden():void {$c=Collection::create(['name'=>'Test','slug'=>'test','active'=>false]);Product::create(['collection_id'=>$c->id,'name'=>'Hidden','slug'=>'hidden','active'=>true]);$this->get('/shop/hidden')->assertNotFound();}
public function test_cart_rejects_excess_stock_and_uses_database_price():void {$c=Collection::create(['name'=>'Test','slug'=>'test','active'=>true]);$p=Product::create(['collection_id'=>$c->id,'name'=>'Test silk','slug'=>'test-silk','active'=>true]);$v=$p->variants()->create(['sku'=>'TEST-1','price_minor'=>123400,'stock'=>2,'active'=>true]);$this->from('/shop/test-silk')->post('/cart',['variant_id'=>$v->id,'quantity'=>3])->assertSessionHasErrors('quantity');$this->post('/cart',['variant_id'=>$v->id,'quantity'=>1,'price_minor'=>1])->assertRedirect(route('cart.index'));$this->get('/cart')->assertOk()->assertSee('1,234.00');}
public function test_wishlist_hides_unpublished_products():void {$c=Collection::create(['name'=>'Test','slug'=>'test','active'=>true]);$p=Product::create(['collection_id'=>$c->id,'name'=>'Private silk','slug'=>'private-silk','active'=>false]);$this->withSession(['wishlist'=>[$p->id]])->get('/wishlist')->assertOk()->assertDontSee('Private silk');}
public function test_sitemap_excludes_unpublished_products():void {$c=Collection::create(['name'=>'Test','slug'=>'test','active'=>true]);Product::create(['collection_id'=>$c->id,'name'=>'Visible','slug'=>'visible-silk','active'=>true]);Product::create(['collection_id'=>$c->id,'name'=>'Hidden','slug'=>'hidden-silk','active'=>false]);$this->get('/sitemap.xml')->assertOk()->assertSee('/shop/visible-silk')->assertDontSee('/shop/hidden-silk');}
}