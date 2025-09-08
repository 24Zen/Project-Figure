<?php

namespace App\Models;

class EmployeeRequest extends BaseMongoModel
{
    protected $collection  = 'employee_requests';
    protected $primaryKey  = '_id';
    public $incrementing   = false;
    protected $guarded     = []; // เปิดให้ create()/update() ได้ตามฟิลด์

    // เผื่ออยากกำหนด hidden เพิ่ม
    protected $hidden = [
        'citizenEnc',  // เก็บเข้ารหัส—ไม่ต้องโชว์ออก API
        'citizenHash', // ถ้ามี
    ];
}