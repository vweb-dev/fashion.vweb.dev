<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model {
protected $fillable=['reference','checkout_token','name','email','phone','address','city','currency','shipping_minor','discount_minor','bundle_snapshot','total_minor','status','payment_method'];
protected $hidden=['checkout_token'];
public function items(){return $this->hasMany(OrderItem::class);}
}