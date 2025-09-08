<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Firebase\JWT\JWT;
use App\Models\Employee;
use App\Models\Customer;

class AuthController extends Controller
{
    private function signToken(array $payload)
    {
        $key = env('APP_KEY', 'base64:devkey'); // ปกติ Laravel มี APP_KEY แล้ว
        $payload['iat'] = time();
        $payload['exp'] = time() + 3600*24;
        return JWT::encode($payload, $key, 'HS256');
    }

    public function login(Request $req)
    {
        $data = $req->validate([
            'username' => ['required','string'],
            'password' => ['required','string'],
            'role'     => ['required','in:admin,employee,customer'],
        ]);

        if ($data['role'] !== 'customer') {
            // สมมุติ admin ก็อยู่ใน employees (ภายหลังแยก role ใน field)
            $emp = Employee::where('auth.username', $data['username'])->first();
            if (!$emp) return response()->json(['message'=>'Not found'], 404);
            if (!Hash::check($data['password'], $emp->auth['passwordHash'] ?? '')) {
                return response()->json(['message'=>'Invalid'], 401);
            }
            $roles = ($data['role']==='admin') ? ['admin'] : ['employee'];
            $token = $this->signToken([
                'sub' => (string)$emp->_id,
                'roles' => $roles,
                'username' => $emp->auth['username'],
            ]);
            return response()->json(['token'=>$token, 'roles'=>$roles]);
        }

        // customer
        $cust = Customer::where('auth.username',$data['username'])
            ->orWhere('phone',$data['username'])
            ->orWhere('email',$data['username'])
            ->first();

        if (!$cust) return response()->json(['message'=>'Not found'], 404);
        if (!Hash::check($data['password'], $cust->auth['passwordHash'] ?? '')) {
            return response()->json(['message'=>'Invalid'], 401);
        }
        $token = $this->signToken([
            'sub' => (string)$cust->_id,
            'roles' => ['customer'],
            'username' => $cust->auth['username'],
        ]);
        return response()->json(['token'=>$token, 'roles'=>['customer']]);
    }
}
