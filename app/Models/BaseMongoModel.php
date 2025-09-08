<?php
namespace App\Models;

// เปลี่ยนจาก Jenssegers เป็นของทางการ
use MongoDB\Laravel\Eloquent\Model;

class BaseMongoModel extends Model {
  protected $connection = 'mongodb';
  public $timestamps = false;
  protected $guarded = [];
}
