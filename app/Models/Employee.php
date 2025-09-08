<?php

namespace App\Models;

class Employee extends BaseMongoModel
{
    protected $collection  = 'employees';
    protected $primaryKey  = '_id';
    public $incrementing   = false;
    protected $guarded     = [];

    protected $hidden = [
        'passwordHash',
    ];
}
    // code (FG-000001), firstName, lastName, citizenId(encrypted), departmentId, status, auth{username,passwordHash,mustChangePassword}, createdAt