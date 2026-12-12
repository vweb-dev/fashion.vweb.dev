<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class OrderItem extends Model {
protected $fillable=['product_variant_id','name','sku','quantity','price_minor'];
}