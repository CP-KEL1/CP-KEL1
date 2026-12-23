<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use App\Services\AiRecommendationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiRecommendationController extends Controller
{
    public function index(string $qr_code)
    {
        $table = DiningTable::where('qr_code', $qr_code)->first();

        if (!$table) {
            return response()->view('customer.invalid-qr', ['qrCode' => $qr_code], 404);
        }

        $cart = session()->get('customer_cart_' . $qr_code, []);
        $cartMenuIds = array_keys($cart);
        $cartCount = (int) collect($cart)->sum('quantity');

        $recommendation = AiRecommendationService::recommendByPrompt(null, $cartMenuIds, 6);

        return view('customer.ai.index', compact('table', 'recommendation', 'cartCount'));
    }

    public function ask(Request $request, string $qr_code): JsonResponse
    {
        $table = DiningTable::where('qr_code', $qr_code)->first();

        if (!$table) {
            return response()->json([
                'ok' => false,
                'message' => 'QR Code meja tidak valid.',
            ], 404);
        }

        $validated = $request->validate([
            'prompt' => 'required|string|max:300',
        ], [
            'prompt.required' => 'Pertanyaan wajib diisi.',
        ]);

        $cart = session()->get('customer_cart_' . $qr_code, []);
        $cartMenuIds = array_keys($cart);

        $recommendation = AiRecommendationService::recommendByPrompt($validated['prompt'], $cartMenuIds, 6);

        $mapMenu = function ($menu) use ($qr_code) {
            return [
                'id' => $menu->id,
                'name' => $menu->name,
                'price' => (float) $menu->price,
                'price_formatted' => 'Rp. ' . number_format((float) $menu->price, 0, ',', '.'),
                'image_url' => $menu->image_path ? asset('storage/' . $menu->image_path) : null,
                'detail_url' => route('customer.menu.detail', ['qr_code' => $qr_code, 'menu' => $menu->id]),
                'category_name' => $menu->category?->name ?? 'Menu',
            ];
        };

        return response()->json([
            'ok' => true,
            'reply' => $recommendation['reply'],
            'featured' => $recommendation['featured']->map($mapMenu)->values(),
            'others' => $recommendation['others']->map($mapMenu)->values(),
            'disclaimer' => $recommendation['disclaimer'],
        ]);
    }
}
