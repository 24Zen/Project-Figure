<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Employee;

class EmployeeAuthController extends Controller
{
    /**
     * POST /api/auth/employee/login
     * body: { "username": "FG-000002", "password": "890123" }
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $emp = Employee::where('username', $data['username'])->first();
        if (!$emp) {
            return response()->json(['message' => 'Invalid username or password'], 401);
        }

        if (!Hash::check($data['password'], $emp->passwordHash)) {
            return response()->json(['message' => 'Invalid username or password'], 401);
        }

        // login สำเร็จ: อัปเดต lastLoginAt
        $emp->update(['lastLoginAt' => now()]);

        // สร้างโทเคนชั่วคราวฝั่ง server (ไม่เก็บ DB เพื่อความง่ายสำหรับ dev/test)
        $sessionToken = bin2hex(random_bytes(16));

        return response()->json([
            'message' => 'login success',
            'sessionToken' => $sessionToken,
            'profile' => [
                'employeeCode' => $emp->employeeCode,
                'username'     => $emp->username,
                'firstName'    => $emp->firstName,
                'lastName'     => $emp->lastName,
                'departmentId' => $emp->departmentId,
                'status'       => $emp->status,
                'lastLoginAt'  => $emp->lastLoginAt ?? null,
            ],
        ]);
    }

    /**
     * PATCH /api/auth/employee/change-password
     * body: { "username": "FG-000002", "oldPassword": "890123", "newPassword": "NewPass123" }
     */
    public function changePassword(Request $request)
    {
        $data = $request->validate([
            'username'    => 'required|string',
            'oldPassword' => 'required|string',
            'newPassword' => 'required|string|min:6',
        ]);

        $emp = Employee::where('username', $data['username'])->first();
        if (!$emp) {
            return response()->json(['message' => 'Invalid username or password'], 401);
        }

        if (!Hash::check($data['oldPassword'], $emp->passwordHash)) {
            return response()->json(['message' => 'Invalid username or password'], 401);
        }

        $emp->update([
            'passwordHash' => bcrypt($data['newPassword']),
            'passwordChangedAt' => now(),
        ]);

        return response()->json(['message' => 'password changed']);
    }
}