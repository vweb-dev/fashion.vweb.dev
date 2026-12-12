<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Collection extends Model {
 protected $fillable=['name','slug','active','image_path'];
 public function products(){return $this->hasMany(Product::class);}
}