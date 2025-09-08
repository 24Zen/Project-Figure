<?php
namespace App\Models;

class Customer extends BaseMongoModel
{
    protected $collection = 'customers';
    // code (CTM-000001), firstName,lastName,email?,phone,addresses[], auth{username,passwordHash}, createdAt
}
