<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model {
 protected $fillable=['collection_id','name','slug','description','active','image_path'];
 public function collection(){return $this->belongsTo(Collection::class);}
 public function variants(){return $this->hasMany(ProductVariant::class);}
 public function scopePublished($query){return $query->where('active',true)->whereHas('collection',fn($q)=>$q->where('active',true));}
}