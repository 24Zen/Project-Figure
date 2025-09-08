<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\EmployeeRequest;
use App\Models\Employee;
use App\Services\SeqService;
use MongoDB\BSON\ObjectId;

class AdminEmployeeController extends Controller
{
    /**
     * แปลง id ให้เป็น ObjectId แบบปลอดภัย
     * - รับค่าได้ทั้ง "68bd..." 24 ตัว หรือ "ObjectId('68bd...')"
     * - เอาอักขระที่ไม่ใช่ 0-9a-f ออกก่อน แล้วเช็คความยาว = 24
     */
    private function toObjectIdOrFail(string $id): ObjectId
    {
        $hex = strtolower(preg_replace('/[^0-9a-f]/i', '', $id));
        if (strlen($hex) !== 24) {
            throw new \InvalidArgumentException("Invalid id format: {$id}");
        }
        return new ObjectId($hex);
    }

    /**
     * อนุมัติคำขอสมัครพนักงาน
     * POST /api/employee-requests/{id}/approve
     */
    public function approve(string $id, SeqService $seq): JsonResponse
    {
        // 1) แปลงเป็น ObjectId อย่างปลอดภัย
        try {
            $oid = $this->toObjectIdOrFail($id);
        } catch (\Throwable $e) {
            return response()->json([
                'message'  => 'Invalid id format',
                'received' => $id,
            ], 400);
        }

        // 2) หา request ที่ยังค้างตรวจ
        $req = EmployeeRequest::where('_id', $oid)->first();
        if (!$req || $req->status !== 'submitted') {
            return response()->json(['message' => 'Request not found or already processed'], 404);
        }

        // 3) ออกเลขรันรหัสพนักงานตามแผนก FG-000001 / CM-000001
        $seqNo = $seq->next("employee:{$req->departmentId}");
        $code  = $req->departmentId . '-' . str_pad($seqNo, 6, '0', STR_PAD_LEFT);

        // 4) เอาเลขบัตรจาก citizenEnc (ถอดรหัส) แล้วใช้ 6 หลักท้ายเป็นรหัสชั่วคราว
        $citizenId    = decrypt($req->citizenEnc);
        $tempPassword = substr($citizenId, -6);

        // 5) สร้าง employee
        $emp = Employee::create([
            'employeeCode' => $code,
            'firstName'    => $req->firstName,
            'lastName'     => $req->lastName,
            'departmentId' => $req->departmentId,
            'username'     => $code,
            'passwordHash' => bcrypt($tempPassword),
            'status'       => 'active',
            'createdAt'    => now(),
        ]);

        // 6) ปิดคำขอ
        $req->update([
            'status'     => 'approved',
            'reviewedAt' => now(),
        ]);

        // 7) ตอบกลับ
        return response()->json([
            'employeeCode' => $emp->employeeCode,
            'username'     => $emp->username,
            'tempPassword' => $tempPassword,
            'status'       => $emp->status,
        ]);
    }

    /**
     * ปฏิเสธคำขอสมัครพนักงาน
     * POST /api/employee-requests/{id}/reject
     * Body JSON: { "reason": "..." }
     */
    public function reject(string $id, Request $request): JsonResponse
    {
        // 1) แปลงเป็น ObjectId อย่างปลอดภัย
        try {
            $oid = $this->toObjectIdOrFail($id);
        } catch (\Throwable $e) {
            return response()->json([
                'message'  => 'Invalid id format',
                'received' => $id,
            ], 400);
        }

        // 2) หา request ที่ยังค้างตรวจ
        $req = EmployeeRequest::where('_id', $oid)->first();
        if (!$req || $req->status !== 'submitted') {
            return response()->json(['message' => 'Request not found or already processed'], 404);
        }

        // 3) เก็บเหตุผลการ reject
        $reason = $request->input('reason', 'No reason provided');

        // 4) อัปเดตสถานะ
        $req->update([
            'status'       => 'rejected',
            'reviewedAt'   => now(),
            'rejectReason' => $reason,
        ]);

        // 5) ตอบกลับ
        return response()->json([
            'requestId' => (string) $req->_id,
            'status'    => 'rejected',
            'reason'    => $reason,
        ]);
    }
}