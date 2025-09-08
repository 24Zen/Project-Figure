<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Customer;
use App\Services\SeqService;

class CustomerController extends Controller
{
    public function register(Request $req, SeqService $seq)
    {
        $data = $req->validate([
            'firstName' => ['required','string','max:100'],
            'lastName'  => ['required','string','max:100'],
            'phone'     => ['required','string','max:20'],
            'email'     => ['nullable','email'],
            'password'  => ['required','string','min:6'],
            'address'   => ['nullable','array'],
        ]);

        if (Customer::where('phone',$data['phone'])->exists()) {
            return response()->json(['message'=>'Phone in use'], 409);
        }

        $num  = $seq->next('customer:CTM');
        $code = "CTM-{$num}";

        $cust = Customer::create([
            'code'      => $code,
            'firstName' => $data['firstName'],
            'lastName'  => $data['lastName'],
            'email'     => $data['email'] ?? null,
            'phone'     => $data['phone'],
            'addresses' => $data['address'] ? [$data['address']] : [],
            'auth'      => [
                'username'     => $code, // จะเลือก phone/email ก็ได้ ตามใจออกแบบ
                'passwordHash' => Hash::make($data['password']),
            ],
            'createdAt' => now(),
        ]);

        return response()->json($cust, 201);
    }
}
