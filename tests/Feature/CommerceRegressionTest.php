<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\{Collection,Product,StoreSetting,Order};
use App\Support\{LookDiscount,BundleAvailability};
use App\Http\Controllers\BundleCheckoutController;
use Illuminate\Support\Facades\Route;
class CommerceRegressionTest extends TestCase {
 use RefreshDatabase;
 private function items():array {
 $c=Collection::create(['name'=>'Test','slug'=>'commerce','active'=>true]);
 $items=[];
 foreach([1,2] as $i){$p=Product::create(['collection_id'=>$c->id,'name'=>'Silk '.$i,'slug'=>'silk-'.$i,'active'=>true]);$items[]=$p->variants()->create(['sku'=>'COM-'.$i,'price_minor'=>100000,'stock'=>2,'active'=>true]);}
 return $items;
 }
 public function test_discount_defaults_off_and_checks_stock():void {
 [$a,$b]=$this->items();$variants=\App\Models\ProductVariant::whereIn('id',[$a->id,$b->id])->get();$cart=[$a->id=>1,$b->id=>1];
 $this->assertSame(0,LookDiscount::calculate($variants,$cart));
 foreach(['look_discount_enabled'=>'1','look_discount_percent'=>'10','look_discount_min_products'=>'2','look_discount_min_minor'=>'150000'] as $key=>$value)StoreSetting::create(compact('key','value'));
 $this->assertSame(20000,LookDiscount::calculate($variants,$cart));
 $this->assertSame(0,LookDiscount::calculate($variants,[$a->id=>3,$b->id=>1]));
 }
 public function test_bundle_availability_rejects_stock_and_excess_price():void {
 [$a,$b]=$this->items();$draft=['variants'=>[$a->id,$b->id],'price_minor'=>180000];
 $this->assertNotNull(BundleAvailability::resolve($draft));
 $this->assertNull(BundleAvailability::resolve(array_replace($draft,['price_minor'=>210000])));
 $b->update(['stock'=>0]);$this->assertNull(BundleAvailability::resolve($draft));
 }
 public function test_bundle_admin_is_protected():void {
 $this->get('/admin/bundles')->assertRedirect(route('admin.login'));
 }
 public function test_bundle_checkout_is_disabled_by_default():void {
 $this->assertFalse((bool)config('shop.bundle_checkout_enabled'));
 $this->get('/bundle-checkout')->assertNotFound();
 }
 public function test_bundle_checkout_records_price_and_deducts_stock():void {
 [$a,$b]=$this->items();
 $setting=StoreSetting::create(['key'=>'bundle_draft_test','value'=>json_encode(['name'=>'Test outfit','published'=>true,'variants'=>[$a->id,$b->id],'price_minor'=>180000])]);
 config(['shop.shipping_minor'=>5000]);
 // Register isolated test routes; production feature gates remain disabled.
 Route::middleware('web')->post('/test-bundle-start/{id}',[BundleCheckoutController::class,'start']);
 Route::middleware('web')->get('/test-bundle-show',[BundleCheckoutController::class,'show'])->name('bundle.checkout.show');
 Route::middleware('web')->post('/test-bundle-store',[BundleCheckoutController::class,'store'])->name('bundle.checkout.store');
 Route::middleware('web')->delete('/test-bundle-cancel',[BundleCheckoutController::class,'cancel'])->name('bundle.checkout.cancel');
 Route::middleware('web')->get('/test-bundle-success',fn()=> 'ok')->name('checkout.success');
 app('router')->getRoutes()->refreshNameLookups();
 $this->withSession(['cart'=>[$a->id=>1]])->post('/test-bundle-start/'.$setting->id)->assertRedirect('/test-bundle-show');
 $this->get('/test-bundle-show')->assertOk();
 $token=session('bundle_token');
 $this->post('/test-bundle-store',['name'=>'Test Buyer','email'=>'buyer@example.com','phone'=>'03000000000','city'=>'Lahore','address'=>'Test address','token'=>$token])->assertRedirect('/test-bundle-success')->assertSessionHas('cart',[$a->id=>1]);
 $order=Order::firstOrFail();$this->assertEquals(185000,$order->total_minor);$this->assertEquals(20000,$order->discount_minor);$this->assertEquals(2,$order->items()->count());$this->assertEquals(1,$a->fresh()->stock);$this->assertEquals(1,$b->fresh()->stock);
 }

 public function test_admin_operational_pages_require_authentication():void {
 foreach(['/admin','/admin/media','/admin/orders','/admin/content','/admin/catalog'] as $path)$this->get($path)->assertRedirect(route('admin.login'));
 }
 private function regularCheckoutRoutes():void {
 Route::middleware('web')->get('/test-checkout',[\App\Http\Controllers\CheckoutController::class,'show'])->name('checkout.show');
 Route::middleware('web')->post('/test-checkout',[\App\Http\Controllers\CheckoutController::class,'store'])->name('checkout.store');
 Route::middleware('web')->get('/test-order-success',fn()=> 'ok')->name('checkout.success');
 app('router')->getRoutes()->refreshNameLookups();
 }
 private function buyer(string $token):array {
 return ['name'=>'Test Buyer','email'=>'buyer@example.com','phone'=>'03000000000','city'=>'Lahore','address'=>'Test address','token'=>$token];
 }
 public function test_regular_checkout_rejects_changed_price_without_stock_loss():void {
 [$a,$b]=$this->items();$this->regularCheckoutRoutes();
 $this->withSession(['cart'=>[$a->id=>1]])->get('/test-checkout')->assertOk();
 $token=session('checkout_token');$a->update(['price_minor'=>120000]);
 $this->from('/test-checkout')->post('/test-checkout',$this->buyer($token))->assertSessionHasErrors('cart');
 $this->assertSame(0,Order::count());$this->assertEquals(2,$a->fresh()->stock);
 }
 public function test_regular_checkout_sequential_replay_cannot_create_second_order():void {
 [$a,$b]=$this->items();$this->regularCheckoutRoutes();
 $this->withSession(['cart'=>[$a->id=>1]])->get('/test-checkout')->assertOk();
 $data=$this->buyer(session('checkout_token'));
 $this->post('/test-checkout',$data)->assertRedirect('/test-order-success');
 $this->from('/test-checkout')->post('/test-checkout',$data)->assertSessionHasErrors('token');
 $this->assertSame(1,Order::count());$this->assertEquals(1,$a->fresh()->stock);
 }

 public function test_cancellation_restores_stock_only_once():void {
 [$a,$b]=$this->items();$this->regularCheckoutRoutes();
 $this->withSession(['cart'=>[$a->id=>1,$b->id=>2]])->get('/test-checkout')->assertOk();
 $this->post('/test-checkout',$this->buyer(session('checkout_token')))->assertRedirect('/test-order-success');
 $order=Order::firstOrFail();
 $this->assertEquals(1,$a->fresh()->stock);$this->assertEquals(0,$b->fresh()->stock);
 $hash=password_hash('isolated-test-password',PASSWORD_DEFAULT);config(['admin.password_hash'=>$hash]);
 $this->withSession(['admin_auth'=>hash('sha256',$hash)])->from('/admin/orders')->patch(route('admin.status',$order),['status'=>'cancelled'])->assertRedirect('/admin/orders')->assertSessionHasNoErrors();
 $this->assertSame('cancelled',$order->fresh()->status);$this->assertEquals(2,$a->fresh()->stock);$this->assertEquals(2,$b->fresh()->stock);
 $this->from('/admin/orders')->patch(route('admin.status',$order),['status'=>'cancelled'])->assertSessionHasErrors('status');
 $this->assertEquals(2,$a->fresh()->stock);$this->assertEquals(2,$b->fresh()->stock);
 }
 public function test_invalid_order_transition_preserves_stock():void {
 [$a,$b]=$this->items();$this->regularCheckoutRoutes();
 $this->withSession(['cart'=>[$a->id=>1]])->get('/test-checkout')->assertOk();
 $this->post('/test-checkout',$this->buyer(session('checkout_token')))->assertRedirect('/test-order-success');
 $order=Order::firstOrFail();$hash=password_hash('isolated-test-password',PASSWORD_DEFAULT);config(['admin.password_hash'=>$hash]);
 $this->withSession(['admin_auth'=>hash('sha256',$hash)])->from('/admin/orders')->patch(route('admin.status',$order),['status'=>'delivered'])->assertSessionHasErrors('status');
 $this->assertSame('pending',$order->fresh()->status);$this->assertEquals(1,$a->fresh()->stock);
 }
}
