<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Services\ActivityNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('menus')
            ->join('categories', 'menus.category_id', '=', 'categories.id')
            ->select(
                'menus.id',
                'menus.name',
                'menus.stock',
                'menus.category_id',
                'menus.availability_status',
                'categories.name as category_name'
            );

        if ($request->filled('search')) {
            $query->where('menus.name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('menus.category_id', $request->category);
        }

        if ($request->status === 'Aman') {
            $query->where('menus.stock', '>', 100);
        } elseif ($request->status === 'Menipis') {
            $query->whereBetween('menus.stock', [1, 100]);
        } elseif ($request->status === 'Habis') {
            $query->where('menus.stock', 0);
        }

        $menus = $query->orderBy('menus.name')->get();

        $allMenus = DB::table('menus')
            ->join('categories', 'menus.category_id', '=', 'categories.id')
            ->select(
                'menus.id',
                'menus.name',
                'menus.stock',
                'menus.category_id',
                'categories.name as category_name'
            )
            ->orderBy('menus.name')
            ->get();

        $categories = DB::table('categories')
            ->orderBy('name')
            ->get();

        $totalMenus = DB::table('menus')->count();
        $safeStock = DB::table('menus')->where('stock', '>', 100)->count();
        $lowStock = DB::table('menus')->whereBetween('stock', [1, 100])->count();
        $outOfStock = DB::table('menus')->where('stock', 0)->count();

        return view('owner.stock.index', compact(
            'menus',
            'allMenus',
            'categories',
            'totalMenus',
            'safeStock',
            'lowStock',
            'outOfStock'
        ));
    }

    public function addStock(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'add_stock' => 'required|integer|min:1',
            'note' => 'nullable|string|max:255',
        ], [
            'menu_id.required' => 'Menu wajib dipilih.',
            'menu_id.exists' => 'Menu tidak ditemukan.',
            'add_stock.required' => 'Jumlah penambahan stok wajib diisi.',
            'add_stock.integer' => 'Jumlah penambahan stok harus berupa angka bulat.',
            'add_stock.min' => 'Jumlah penambahan stok minimal 1.',
            'note.max' => 'Catatan maksimal 255 karakter.',
        ]);

        $menu = Menu::with('category')->findOrFail($request->menu_id);
        $oldStock = (int) $menu->stock;
        $added = (int) $request->add_stock;
        $menu->stock = $oldStock + $added;

        if ($menu->stock > 0 && $menu->availability_status === 'Habis') {
            $menu->availability_status = 'Tersedia';
        }

        $menu->save();

        $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';
        $noteText = $request->filled('note') ? ' (' . trim($request->note) . ')' : '';

        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $actorName,
            category: 'update_stok',
            action: 'create',
            title: 'Penambahan Stok Menu',
            message: "{$actorName} menambah stok {$menu->name} sebanyak +{$added} ({$oldStock} → {$menu->stock}){$noteText}.",
            targetRole: 'All',
            referenceType: 'menu',
            referenceId: $menu->id,
            metadata: [
                'menu_id' => $menu->id,
                'menu_name' => $menu->name,
                'old_stock' => $oldStock,
                'added_stock' => $added,
                'new_stock' => $menu->stock,
                'note' => $request->note,
            ]
        );

        return redirect()
            ->route('stock.index')
            ->with('success', "Stok {$menu->name} berhasil ditambah sebanyak {$added} (total stok: {$menu->stock}).");
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
        ], [
            'stock.required' => 'Jumlah stok wajib diisi.',
            'stock.integer' => 'Jumlah stok harus berupa angka bulat.',
            'stock.min' => 'Jumlah stok tidak boleh kurang dari 0.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
        ]);

        $menu = Menu::with('category')->findOrFail($id);

        $oldStock = (int) $menu->stock;
        $oldCategoryId = (int) $menu->category_id;
        $oldCategoryName = $menu->category->name ?? '-';

        $menu->stock = (int) $request->stock;
        if ($request->filled('category_id')) {
            $menu->category_id = (int) $request->category_id;
        }

        if ($menu->stock > 0 && $menu->availability_status === 'Habis') {
            $menu->availability_status = 'Tersedia';
        } elseif ($menu->stock === 0 && $menu->availability_status === 'Tersedia') {
            $menu->availability_status = 'Habis';
        }

        $menu->save();
        $menu->load('category');

        $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';
        $categoryChanged = $oldCategoryId !== (int) $menu->category_id;
        $newCategoryName = $menu->category->name ?? '-';

        $message = "{$actorName} memperbarui stok {$menu->name} dari {$oldStock} menjadi {$menu->stock}";
        if ($categoryChanged) {
            $message .= " serta mengubah kategori dari {$oldCategoryName} menjadi {$newCategoryName}";
        }
        $message .= '.';

        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $actorName,
            category: 'update_stok',
            action: 'update',
            title: 'Stok Menu Diperbarui',
            message: $message,
            targetRole: 'All',
            referenceType: 'menu',
            referenceId: $menu->id,
            metadata: [
                'menu_id' => $menu->id,
                'menu_name' => $menu->name,
                'old_stock' => $oldStock,
                'new_stock' => $menu->stock,
                'old_category' => $oldCategoryName,
                'new_category' => $newCategoryName,
            ]
        );

        if ($menu->stock === 0) {
            ActivityNotificationService::log(
                actorRole: 'Sistem',
                actorName: 'Sistem Stok',
                category: 'stok_menipis',
                action: 'low_stock',
                title: 'Stok Menu Habis',
                message: "Stok menu {$menu->name} habis (0). Segera lakukan restok.",
                targetRole: 'All',
                referenceType: 'menu',
                referenceId: $menu->id,
                metadata: ['menu_id' => $menu->id, 'stock' => 0]
            );
        } elseif ($menu->stock <= 100) {
            ActivityNotificationService::log(
                actorRole: 'Sistem',
                actorName: 'Sistem Stok',
                category: 'stok_menipis',
                action: 'low_stock',
                title: 'Stok Menu Menipis',
                message: "Stok menu {$menu->name} menipis (tersisa {$menu->stock}).",
                targetRole: 'All',
                referenceType: 'menu',
                referenceId: $menu->id,
                metadata: ['menu_id' => $menu->id, 'stock' => $menu->stock]
            );
        }

        return redirect()
            ->route('stock.index')
            ->with('success', 'Stok menu berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        $oldStock = (int) $menu->stock;

        $menu->stock = 0;
        if ($menu->availability_status === 'Tersedia') {
            $menu->availability_status = 'Habis';
        }
        $menu->save();

        $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';

        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $actorName,
            category: 'update_stok',
            action: 'delete',
            title: 'Stok Menu Dikosongkan',
            message: "{$actorName} mengosongkan stok {$menu->name} dari {$oldStock} menjadi 0.",
            targetRole: 'All',
            referenceType: 'menu',
            referenceId: $menu->id,
            metadata: [
                'menu_id' => $menu->id,
                'menu_name' => $menu->name,
                'old_stock' => $oldStock,
                'new_stock' => 0,
            ]
        );

        ActivityNotificationService::log(
            actorRole: 'Sistem',
            actorName: 'Sistem Stok',
            category: 'stok_menipis',
            action: 'low_stock',
            title: 'Stok Menu Habis',
            message: "Stok menu {$menu->name} habis (0). Segera lakukan restok.",
            targetRole: 'All',
            referenceType: 'menu',
            referenceId: $menu->id,
            metadata: ['menu_id' => $menu->id, 'stock' => 0]
        );

        return redirect()
            ->route('stock.index')
            ->with('success', "Stok {$menu->name} berhasil dikosongkan menjadi 0.");
    }
}
