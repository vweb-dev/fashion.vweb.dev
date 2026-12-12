<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ProductVariant extends Model {
 protected $fillable=['product_id','sku','size','color','price_minor','stock','active'];
 protected $casts=['price_minor'=>'integer','stock'=>'integer','active'=>'boolean'];
 public function product(){return $this->belongsTo(Product::class);}
}