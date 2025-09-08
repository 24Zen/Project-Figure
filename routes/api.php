<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    EmployeeRequestController,
    AdminEmployeeController,
    CustomerController,
    ProductController,
    AuthController,
    EmployeeAuthController // เพิ่มพนักงาน (ไม่มีคอมมาต่อท้าย)
};
use App\Services\SeqService;

// ----- Public -----
Route::get('/products', [ProductController::class, 'index']);
Route::post('/employee-requests', [EmployeeRequestController::class, 'store']);
Route::post('/customers/register', [CustomerController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']); // ถ้าใช้สำหรับ customer/public

// ----- Admin (ยังไม่ใส่ JWT) -----
Route::get('/employee-requests', [EmployeeRequestController::class, 'index']);
Route::post('/employee-requests/{id}/approve', [AdminEmployeeController::class, 'approve']);
Route::post('/employee-requests/{id}/reject',  [AdminEmployeeController::class, 'reject']);

// ----- Employee (ยังไม่ใส่ JWT) -----
// สินค้า
Route::post('/products', [ProductController::class, 'store']);
Route::patch('/products/{id}/stock', [ProductController::class, 'updateStock']);
Route::delete('/products/{id}', [ProductController::class, 'destroy']);

// ล็อกอินพนักงาน + เปลี่ยนรหัสผ่าน
Route::post('/auth/employee/login', [EmployeeAuthController::class, 'login']);
Route::patch('/auth/employee/change-password', [EmployeeAuthController::class, 'changePassword']);

// ----- Test Seq (ชั่วคราว) -----
Route::get('/_test/next/{key}', function ($key, SeqService $seq) {
    return [
        'key'  => $key,
        'next' => $seq->next($key),
    ];
})->where('key', '.*');

// ตัวอย่าง: /api/_test/next/customer:CTM
// ตัวอย่าง: /api/_test/next/employee:FG
// ตัวอย่าง: /api/_test/next/employee:CM