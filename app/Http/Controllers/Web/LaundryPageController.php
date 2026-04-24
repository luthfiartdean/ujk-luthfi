<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\LaundryOrder;
use Illuminate\Http\Request;

class LaundryPageController extends Controller
{
    public function index()
    {
        // auth('api') sudah bisa load user berkat middleware SetJWTTokenFromSession
        $user = auth('api')->user();

        if (!$user) {
            session()->forget('jwt_token');
            return redirect('/login')->with('error', 'Token tidak valid, silakan login ulang.');
        }

        $orders = LaundryOrder::where('user_id', $user->id)->get();

        return view('laundry.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $user = auth('api')->user();

        $data = $request->validate([
            'customer_name' => ['required','string','max:120'],
            'phone' => ['nullable','string','max:30'],
            'weight_kg' => ['required','numeric','min:0.01'],
            'status' => ['required','in:baru,proses,selesai,diambil'],
            'notes' => ['nullable','string'],
        ]);

        $total = (int)($data['weight_kg'] * 7000);

        LaundryOrder::create([
            'user_id' => $user->id,
            'customer_name' => $data['customer_name'],
            'phone' => $data['phone'],
            'weight_kg' => $data['weight_kg'],
            'price_per_kg' => 7000,
            'total_price' => $total,
            'status' => $data['status'],
            'notes' => $data['notes'],
        ]);

        return redirect('/laundry-orders')->with('success', 'Order berhasil ditambahkan');
    }

    public function update(Request $request, int $id)
    {
        $user = auth('api')->user();
        $order = LaundryOrder::find($id);

        if (!$order || $order->user_id !== $user->id) {
            return redirect('/laundry-orders')->with('error', 'Order tidak ditemukan');
        }

        $data = $request->validate([
            'customer_name' => ['required','string','max:120'],
            'phone' => ['nullable','string','max:30'],
            'weight_kg' => ['required','numeric','min:0.01'],
            'status' => ['required','in:baru,proses,selesai,diambil'],
            'notes' => ['nullable','string'],
        ]);

        $total = (int)($data['weight_kg'] * 7000);

        $order->update([
            'customer_name' => $data['customer_name'],
            'phone' => $data['phone'],
            'weight_kg' => $data['weight_kg'],
            'total_price' => $total,
            'status' => $data['status'],
            'notes' => $data['notes'],
        ]);

        return redirect('/laundry-orders')->with('success', 'Order berhasil diupdate');
    }

    public function destroy(int $id)
    {
        $user = auth('api')->user();
        $order = LaundryOrder::find($id);

        if (!$order || $order->user_id !== $user->id) {
            return redirect('/laundry-orders')->with('error', 'Order tidak ditemukan');
        }

        $order->delete();

        return redirect('/laundry-orders')->with('success', 'Order berhasil dihapus');
    }
}