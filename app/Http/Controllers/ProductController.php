<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // ลูกค้า/สาธารณะดูสินค้าได้ (เห็น stock)
    public function index()
    {
        return response()->json(Product::orderBy('_id','desc')->get());
    }

    // เพิ่มสินค้า (สิทธิ์พนักงาน/แอดมิน — ตอนนี้ยังไม่ครอบ JWT)
    public function store(Request $req)
    {
        $data = $req->validate([
            'sku'      => ['required','string','max:50'],
            'name'     => ['required','string','max:200'],
            'category' => ['required','in:figure,comic'],
            'price'    => ['required','numeric','min:0'],
            'stock'    => ['required','integer','min:0'],
        ]);

        if (Product::where('sku',$data['sku'])->exists()) {
            return response()->json(['message'=>'SKU exists'], 409);
        }

        $p = Product::create([
            ...$data,
            'images'   => [],
            'createdAt'=> now(),
        ]);

        return response()->json($p, 201);
    }

    // เติม/ลดสต็อก (delta = จำนวนเพิ่ม/ลด)
    public function updateStock(string $id, Request $req)
    {
        $delta = (int)$req->validate(['delta'=>['required','integer']])['delta'];
        $p = Product::findOrFail($id);
        $p->update(['stock' => max(0, (int)$p->stock + $delta)]);
        return response()->json($p);
    }

    // ลบสินค้า
    public function destroy(string $id)
    {
        $p = Product::findOrFail($id);
        $p->delete();
        return response()->json(['ok'=>true]);
    }
}
