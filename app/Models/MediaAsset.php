<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MediaAsset extends Model {
protected $fillable=['path','kind','title','alt','placement','position','active'];
protected $casts=['active'=>'boolean'];
}