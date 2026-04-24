<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LaundryOrder;
use Illuminate\Http\Request;

class LaundryOrderController extends Controller
{
    private const PRICE_PER_KG = 7000;

    public function index()
    {
        $userId = auth('api')->id();

        return LaundryOrder::where('user_id', $userId)
            ->orderByDesc('id')
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required','string','max:120'],
            'phone' => ['nullable','string','max:30'],
            'weight_kg' => ['required','numeric','min:0.01'],
            'status' => ['nullable','in:baru,proses,selesai,diambil'],
            'notes' => ['nullable','string'],
        ]);

        $weight = (float) $data['weight_kg'];
        $total = (int) round($weight * self::PRICE_PER_KG);

        $order = LaundryOrder::create([
            'user_id' => auth('api')->id(),
            'customer_name' => $data['customer_name'],
            'phone' => $data['phone'] ?? null,
            'weight_kg' => $weight,
            'price_per_kg' => self::PRICE_PER_KG,
            'total_price' => $total,
            'status' => $data['status'] ?? 'baru',
            'notes' => $data['notes'] ?? null,
        ]);

        return response()->json($order, 201);
    }

    public function show(LaundryOrder $laundryOrder)
    {
        $this->authorizeOwner($laundryOrder);
        return $laundryOrder;
    }

    public function update(Request $request, LaundryOrder $laundryOrder)
    {
        $this->authorizeOwner($laundryOrder);

        $data = $request->validate([
            'customer_name' => ['sometimes','string','max:120'],
            'phone' => ['sometimes','nullable','string','max:30'],
            'weight_kg' => ['sometimes','numeric','min:0.01'],
            'status' => ['sometimes','in:baru,proses,selesai,diambil'],
            'notes' => ['sometimes','nullable','string'],
        ]);

        if (array_key_exists('weight_kg', $data)) {
            $weight = (float) $data['weight_kg'];
            $data['weight_kg'] = $weight;
            $data['price_per_kg'] = self::PRICE_PER_KG;
            $data['total_price'] = (int) round($weight * self::PRICE_PER_KG);
        }

        $laundryOrder->update($data);

        return $laundryOrder;
    }

    public function destroy(LaundryOrder $laundryOrder)
    {
        $this->authorizeOwner($laundryOrder);
        $laundryOrder->delete();
        return response()->json(['message' => 'deleted']);
    }

    private function authorizeOwner(LaundryOrder $order): void
    {
        if ($order->user_id !== auth('api')->id()) {
            abort(403, 'Forbidden');
        }
    }
}