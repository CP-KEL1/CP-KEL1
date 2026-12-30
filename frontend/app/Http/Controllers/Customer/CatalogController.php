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

        $menuIds = $menus->pluck('id');

        $salesByMenuId = DB::table('order_items')
            ->select('menu_id', DB::raw('SUM(quantity) as total_terjual'))
            ->whereIn('menu_id', $menuIds)
            ->groupBy('menu_id')
            ->pluck('total_terjual', 'menu_id');

        $txCountByMenuId = DB::table('order_items')
            ->select('menu_id', DB::raw('COUNT(DISTINCT order_id) as jumlah_transaksi'))
            ->whereIn('menu_id', $menuIds)
            ->groupBy('menu_id')
            ->pluck('jumlah_transaksi', 'menu_id');

        $menusByCategory = $menus->groupBy('category_id');

        $pickRoundRobin = function ($groups, int $limit = 6) {
            $queues = $groups->map(fn ($items) => $items->values()->all())->values()->all();
            $picked = collect();
            $seen = [];
            $round = 0;

            while ($picked->count() < $limit) {
                $addedInRound = false;

                foreach ($queues as $items) {
                    if (isset($items[$round])) {
                        $menu = $items[$round];
                        if (!isset($seen[$menu->id])) {
                            $seen[$menu->id] = true;
                            $picked->push($menu);
                            $addedInRound = true;

                            if ($picked->count() >= $limit) {
                                break 2;
                            }
                        }
                    }
                }

                if (!$addedInRound) {
                    break;
                }

                $round++;
            }

            return $picked;
        };

        // Menu terlaris berdasarkan jumlah pesanan (global + per kategori agar Cemilan/Minuman/Makanan selalu tampil)
        $terlarisByCat = $menusByCategory->map(function ($catMenus) use ($salesByMenuId) {
            return $catMenus
                ->sort(function (Menu $a, Menu $b) use ($salesByMenuId) {
                    $salesA = (int) ($salesByMenuId[$a->id] ?? 0);
                    $salesB = (int) ($salesByMenuId[$b->id] ?? 0);
                    if ($salesA !== $salesB) {
                        return $salesB <=> $salesA;
                    }
                    return $a->id <=> $b->id;
                })
                ->take(6)
                ->values();
        });

        $hasSales = $salesByMenuId->sum() > 0;
        $terlarisAll = $hasSales
            ? $menus->sort(function (Menu $a, Menu $b) use ($salesByMenuId) {
                $salesA = (int) ($salesByMenuId[$a->id] ?? 0);
                $salesB = (int) ($salesByMenuId[$b->id] ?? 0);
                if ($salesA !== $salesB) {
                    return $salesB <=> $salesA;
                }
                return $a->id <=> $b->id;
            })->take(6)->values()
            : $pickRoundRobin($terlarisByCat, 6);

        $terlarisAllIds = $terlarisAll->pluck('id')->all();
        $menuTerlaris = $terlarisAll
            ->concat($terlarisByCat->flatten(1))
            ->unique('id')
            ->values();

        // Menu populer berdasarkan jumlah transaksi (global + per kategori)
        $populerByCat = $menusByCategory->map(function ($catMenus) use ($txCountByMenuId) {
            return $catMenus
                ->sort(function (Menu $a, Menu $b) use ($txCountByMenuId) {
                    $txA = (int) ($txCountByMenuId[$a->id] ?? 0);
                    $txB = (int) ($txCountByMenuId[$b->id] ?? 0);
                    if ($txA !== $txB) {
                        return $txB <=> $txA;
                    }
                    $priceCmp = (float) $a->price <=> (float) $b->price;
                    if ($priceCmp !== 0) {
                        return $priceCmp;
                    }
                    return $b->id <=> $a->id;
                })
                ->take(6)
                ->values();
        });

        $hasTransactions = $txCountByMenuId->sum() > 0;
        $populerAll = $hasTransactions
            ? $menus->sort(function (Menu $a, Menu $b) use ($txCountByMenuId) {
                $txA = (int) ($txCountByMenuId[$a->id] ?? 0);
                $txB = (int) ($txCountByMenuId[$b->id] ?? 0);
                if ($txA !== $txB) {
                    return $txB <=> $txA;
                }
                return $a->id <=> $b->id;
            })->take(6)->values()
            : $pickRoundRobin($populerByCat, 6);

        $populerAllIds = $populerAll->pluck('id')->all();
        $menuPopuler = $populerAll
            ->concat($populerByCat->flatten(1))
            ->unique('id')
            ->values();

        // Menu promo (prioritaskan penurunan harga nyata dari Owner, lengkapi Promo Hemat per kategori)
        $isPriceDrop = fn (Menu $menu): bool =>
            $menu->hasRecentPriceUpdate() && (float) $menu->previous_price > (float) $menu->price;

        $promoByCat = $menusByCategory->map(function ($catMenus) use ($isPriceDrop) {
            $drops = $catMenus->filter($isPriceDrop)->values();
            $featured = $catMenus
                ->reject($isPriceDrop)
                ->sortBy('price')
                ->values();

            return $drops->concat($featured)->take(3)->values();
        });

        $allPriceDrops = $menus->filter($isPriceDrop)->take(6)->values();
        $promoAll = $allPriceDrops
            ->concat($pickRoundRobin($promoByCat, 6))
            ->unique('id')
            ->take(6)
            ->values();

        $promoAllIds = $promoAll->pluck('id')->all();
        $promoMenus = $promoAll
            ->concat($promoByCat->flatten(1))
            ->unique('id')
            ->values();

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
            'terlarisAllIds',
            'populerAllIds',
            'promoAllIds',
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
