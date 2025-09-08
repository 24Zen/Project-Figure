<?php
namespace App\Models;

class Department extends BaseMongoModel {
  protected $collection = 'departments';
  protected $primaryKey = '_id';
  public $incrementing = false;
}