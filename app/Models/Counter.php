<?php
namespace App\Models;

class Counter extends BaseMongoModel {
  protected $collection = 'counters';
  protected $primaryKey = '_id';
  public $incrementing = false;
}