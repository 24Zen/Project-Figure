<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeRequest;
use App\Models\Employee;

class EmployeeRequestController extends Controller
{
    /**
     * พนักงานใหม่ส่งคำขอสมัคร
     * POST /api/employee-requests
     */
    public function store(Request $req)
    {
        $data = $req->validate([
            'firstName'    => ['required','string','max:100'],
            'lastName'     => ['required','string','max:100'],
            'citizenId'    => ['required','digits:13'],
            'departmentId' => ['required','in:FG,CM'],
        ]);

        // สร้าง hash ไว้กันสมัครซ้ำ (ค้นหาได้โดยไม่ต้องเก็บเลขจริงแบบ plaintext)
        $citizenHash = hash('sha256', $data['citizenId']);

        // กันกรณีคนเดิมมีอยู่แล้วใน employees
        if (Employee::where('citizenHash', $citizenHash)->exists()) {
            return response()->json(['message' => 'Employee already exists'], 409);
        }

        // กันกรณีมีคำขอค้างอยู่
        if (EmployeeRequest::where('citizenHash', $citizenHash)->where('status','submitted')->exists()) {
            return response()->json(['message' => 'Duplicate pending request'], 409);
        }

        // ทำ mask ไว้โชว์แอดมิน เช่น X***********1234
        $masked = substr($data['citizenId'], 0, 1) . str_repeat('*', 9) . substr($data['citizenId'], -3);

        $doc = EmployeeRequest::create([
            'firstName'     => $data['firstName'],
            'lastName'      => $data['lastName'],
            'departmentId'  => $data['departmentId'],
            // security fields
            'citizenEnc'    => encrypt($data['citizenId']),
            'citizenHash'   => $citizenHash,
            'citizenMasked' => $masked,

            'status'        => 'submitted',
            'createdAt'     => now(),
        ]);

        // ตอบกลับแบบไม่ส่งข้อมูลอ่อนไหว
        return response()->json([
            '_id'           => (string)$doc->_id,
            'firstName'     => $doc->firstName,
            'lastName'      => $doc->lastName,
            'departmentId'  => $doc->departmentId,
            'citizenMasked' => $doc->citizenMasked,
            'status'        => $doc->status,
            'createdAt'     => $doc->createdAt,
        ], 201);
    }

    /**
     * แอดมินดูคิวคำขอ
     * GET /api/employee-requests?status=submitted
     */
    public function index(Request $req)
    {
        $status = $req->query('status', 'submitted');

        $list = EmployeeRequest::where('status', $status)
            ->orderBy('_id', 'desc')
            ->get()
            ->map(function ($r) {
                return [
                    '_id'           => (string)$r->_id,
                    'firstName'     => $r->firstName,
                    'lastName'      => $r->lastName,
                    'departmentId'  => $r->departmentId,
                    'citizenMasked' => $r->citizenMasked, // โชว์เฉพาะแบบ mask
                    'status'        => $r->status,
                    'createdAt'     => $r->createdAt,
                ];
            });

        return response()->json($list);
    }
}