<?php
namespace App\Models;

class Product extends BaseMongoModel
{
    protected $collection = 'products';
    // sku(unique), name, category(figure|comic), price, stock, images[], createdAt
}
