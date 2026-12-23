<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\DiningTable;

class MenuDetailController extends Controller
{
    public function show($qr_code, $menu)
    {
        $table = DiningTable::where('qr_code', $qr_code)
            ->first();

        if (!$table) {
            return response()->view('customer.invalid-qr', ['qrCode' => $qr_code], 404);
        }

        $menu = Menu::with('category')
            ->whereHas('category', function ($query) {
                $query->where('status', 'Aktif');
            })
            ->findOrFail($menu);

        $variants = $menu->resolvedVariants();
        $addons = $menu->resolvedAddons();

        $cart = session()->get('customer_cart_' . $table->qr_code, []);
        $cartCount = (int) collect($cart)->sum('quantity');

        return view('customer.menu.detail', compact(
            'menu',
            'table',
            'variants',
            'addons',
            'cartCount'
        ));
    }
}
