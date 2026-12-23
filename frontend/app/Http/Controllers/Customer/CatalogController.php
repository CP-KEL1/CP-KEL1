<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Category;
use App\Models\DiningTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $table = null;

        if ($request->filled('meja')) {
            $table = DiningTable::where('qr_code', $request->meja)->first();
            if (!$table) {
                return response()->view('customer.invalid-qr', ['qrCode' => $request->meja], 404);
            }
        } else {
            $table = DiningTable::first();
        }

        $qrCode = $table?->qr_code ?? 'MEJA-01';

        $menus = Menu::with('category')
            ->where('availability_status', 'Tersedia')
            ->where('stock', '>', 0)
            ->whereHas('category', function ($query) {
                $query->where('status', 'Aktif');
            })
            ->latest()
            ->get();

        $categories = Category::where('status', 'Aktif')->orderBy('name')->get();

        // Menu terlaris berdasarkan jumlah pesanan
        $menuTerlarisIds = DB::table('order_items')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->select(
                'menus.id',
                DB::raw('SUM(order_items.quantity) as total_terjual')
            )
            ->whereIn('menus.id', $menus->pluck('id'))
            ->groupBy('menus.id')
            ->orderByDesc('total_terjual')
            ->limit(6)
            ->pluck('menus.id');

        $menuTerlaris = $menus
            ->whereIn('id', $menuTerlarisIds)
            ->sortBy(function ($menu) use ($menuTerlarisIds) {
                return $menuTerlarisIds->search($menu->id);
            })
            ->values();

        if ($menuTerlaris->isEmpty()) {
            $menuTerlaris = $menus->take(6)->values();
        }

        // Menu populer berdasarkan jumlah transaksi
        $menuPopulerIds = DB::table('order_items')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->select(
                'menus.id',
                DB::raw('COUNT(DISTINCT order_items.order_id) as jumlah_transaksi')
            )
            ->whereIn('menus.id', $menus->pluck('id'))
            ->groupBy('menus.id')
            ->orderByDesc('jumlah_transaksi')
            ->limit(6)
            ->pluck('menus.id');

        $menuPopuler = $menus
            ->whereIn('id', $menuPopulerIds)
            ->sortBy(function ($menu) use ($menuPopulerIds) {
                return $menuPopulerIds->search($menu->id);
            })
            ->values();

        if ($menuPopuler->isEmpty()) {
            $menuPopuler = $menus->take(6)->values();
        }

        // Menu promo (prioritaskan menu dengan penurunan harga dari Owner)
        $promoMenus = $menus->filter(function (Menu $menu) {
            return $menu->hasRecentPriceUpdate() && (float) $menu->previous_price > (float) $menu->price;
        })->take(6)->values();

        $cart = session()->get('customer_cart_' . $qrCode, []);
        $cartCount = (int) collect($cart)->sum('quantity');
        $customerName = (string) session()->get('customer_name_' . $qrCode, '');

        return view('customer.catalog.index', compact(
            'menus',
            'categories',
            'table',
            'menuTerlaris',
            'menuPopuler',
            'promoMenus',
            'cartCount',
            'customerName'
        ));
    }

    /**
     * Halaman Daftar Menu lengkap (Gambar 5.4, F05).
     */
    public function menuList(Request $request, string $qr_code)
    {
        $table = DiningTable::where('qr_code', $qr_code)->first();

        if (!$table) {
            return response()->view('customer.invalid-qr', ['qrCode' => $qr_code], 404);
        }

        $categories = Category::where('status', 'Aktif')->orderBy('name')->get();

        $query = Menu::with('category')
            ->whereHas('category', function ($q) {
                $q->where('status', 'Aktif');
            });

        if ($request->filled('kategori')) {
            $kat = strtolower($request->kategori);
            $query->whereHas('category', function ($q) use ($kat) {
                $q->whereRaw('LOWER(name) = ?', [$kat]);
            });
        }

        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        $menus = $query
            ->orderByRaw("CASE WHEN availability_status = 'Tersedia' AND stock > 0 THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get();

        $cart = session()->get('customer_cart_' . $table->qr_code, []);
        $cartCount = (int) collect($cart)->sum('quantity');
        $customerName = (string) session()->get('customer_name_' . $table->qr_code, '');

        return view('customer.catalog.menu-list', compact(
            'table',
            'menus',
            'categories',
            'cartCount',
            'customerName'
        ));
    }
}
