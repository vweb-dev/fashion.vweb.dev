<?php
namespace App\Console\Commands;
use App\Models\{Collection,Product,ProductVariant};
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class ImportDemoCatalog extends Command {
 protected $signature='fashion:demo-catalog {--apply : Insert inactive demo records}';
 protected $description='Preview or insert a non-destructive draft fashion catalog';
 public function handle(): int {
 $themes=['ceremony'=>['Wine','Gold'],'heritage'=>['Emerald','Copper'],'everyday'=>['Ivory','Sand'],'evening'=>['Plum','Midnight'],'festive'=>['Amber','Rose'],'bridal'=>['Crimson','Antique Gold']];
 $this->info('Plan: 6 collections, 12 products, 36 variants. All new records inactive; zero stock.');
 if(!$this->option('apply'))return self::SUCCESS;
 if(app()->environment('production')){$this->error('Demo import is blocked in production. Use a separate demo database.');return self::FAILURE;}
 DB::transaction(function()use($themes){
 foreach($themes as $theme=>$colors){
 $slug='demo-'.$theme;
 $collection=Collection::firstOrCreate(['slug'=>$slug],['name'=>'Demo '.ucfirst($theme),'active'=>false]);
 foreach($colors as $i=>$color){
 $key=$slug.'-'.($i+1);
 $product=Product::firstOrCreate(['slug'=>$key],['collection_id'=>$collection->id,'name'=>'Demo '.$color.' Textile','description'=>'Illustrative concept only. Not actual merchandise. Sample price.','active'=>false]);
 if($product->collection_id!=$collection->id)throw new \RuntimeException('Demo slug collision: '.$key);
 foreach(['S','M','L'] as $size){
 $sku=strtoupper($key.'-'.$size);
 $variant=ProductVariant::firstOrCreate(['sku'=>$sku],['product_id'=>$product->id,'size'=>$size,'color'=>$color,'price_minor'=>1250000+$i*250000,'stock'=>0,'active'=>false]);
 if($variant->product_id!=$product->id)throw new \RuntimeException('Demo SKU collision: '.$sku);
 }
 }
 }
 });
 $this->info('Draft demo catalog inserted; existing records unchanged.');
 return self::SUCCESS;
 }
}
