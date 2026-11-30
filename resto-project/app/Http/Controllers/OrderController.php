<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Food;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $orders = $request->user()->orders()->with('items.food')->get();

        return response()->json(['data' => OrderResource::collection($orders)]);
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $data = $request->validated();

        $order = DB::transaction(function () use ($request, $data) {
            $order = $request->user()->orders()->create([
                'discount' => $data['discount'] ?? 0,
                'tax'      => $data['tax'] ?? 0,
                'status'   => $data['status'] ?? 'pending',
            ]);

            $this->saveItems($order, $data['items']);

            return $order;
        });

        return response()->json([
            'message' => 'سفارش با موفقیت ثبت شد',
            'data'    => new OrderResource($order->load('items.food')),
        ], 201);
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        $this->ensureOwner($request, $order);

        return response()->json([
            'data' => new OrderResource($order->load('items.food')),
        ]);
    }

    public function update(UpdateOrderRequest $request, Order $order): JsonResponse
    {
        $this->ensureOwner($request, $order);
        $data = $request->validated();

        DB::transaction(function () use ($order, $data) {
            $order->update(Arr::only($data, ['discount', 'tax', 'status']));

            if (isset($data['items'])) {
                $this->saveItems($order, $data['items']);
            } else {
                $this->recalculate($order);
            }
        });

        return response()->json([
            'message' => 'سفارش با موفقیت بروزرسانی شد',
            'data'    => new OrderResource($order->fresh()->load('items.food')),
        ]);
    }

    public function destroy(Request $request, Order $order): JsonResponse
    {
        $this->ensureOwner($request, $order);
        $order->delete();

        return response()->json(['message' => 'سفارش با موفقیت حذف شد']);
    }

    private function saveItems(Order $order, array $items): void
    {
        $order->items()->delete();

        foreach ($items as $row) {
            $food = Food::findOrFail($row['food_id']);

            $order->items()->create([
                'food_id'    => $food->id,
                'quantity'   => $row['quantity'],
                'unit_price' => $food->price,
            ]);
        }

        $this->recalculate($order);
    }

    private function recalculate(Order $order): void
    {
        $subtotal = $order->items()->get()->sum(fn ($item) => $item->quantity * $item->unit_price);

        $order->subtotal    = $subtotal;
        $order->final_price = max(0, $subtotal - $order->discount + $order->tax);
        $order->save();
    }

    private function ensureOwner(Request $request, Order $order): void
    {
        abort_unless($order->restaurant_user_id === $request->user()->id, 403, 'این سفارش متعلق به شما نیست');
    }
}
