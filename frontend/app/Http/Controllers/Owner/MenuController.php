<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Menu;
use App\Services\ActivityNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    // Menampilkan daftar menu
    public function index()
    {
        $menus = Menu::with('category')->orderByDesc('created_at')->orderByDesc('id')->get();
        $categories = Category::where('status', 'Aktif')->orderBy('name')->get();
        $allCategories = Category::orderBy('name')->get();
        $previewTable = DiningTable::first();

        return view('owner.menus.index', compact('menus', 'categories', 'allCategories', 'previewTable'));
    }

    private function normalizeVariants(Request $request): array
    {
        $raw = $request->input('variants', []);

        if (is_string($raw)) {
            $raw = explode(',', $raw);
        }

        if (!is_array($raw)) {
            return [];
        }

        $result = [];
        $seen = [];

        foreach ($raw as $item) {
            if (!is_string($item)) {
                continue;
            }

            $trimmed = trim($item);
            if ($trimmed === '') {
                continue;
            }

            $key = mb_strtolower($trimmed);
            if (isset($seen[$key])) {
                continue;
            }

            $seen[$key] = true;
            $result[] = mb_substr($trimmed, 0, 60);
        }

        return array_values(array_slice($result, 0, 20));
    }

    private function normalizeAddons(Request $request): ?array
    {
        if ($request->boolean('disable_addons')) {
            return [];
        }

        $names = $request->input('addon_names', []);
        $prices = $request->input('addon_prices', []);

        if (!is_array($names)) {
            return null;
        }

        $result = [];
        $seen = [];

        foreach ($names as $index => $rawName) {
            if (!is_string($rawName)) {
                continue;
            }

            $name = trim($rawName);
            if ($name === '') {
                continue;
            }

            $key = mb_strtolower($name);
            if (isset($seen[$key])) {
                continue;
            }

            $rawPrice = is_array($prices) ? ($prices[$index] ?? 0) : 0;
            $price = is_numeric($rawPrice) ? max(0, (int) round((float) $rawPrice)) : 0;

            $seen[$key] = true;
            $result[] = [
                'name' => mb_substr($name, 0, 60),
                'price' => $price,
            ];
        }

        if (empty($result)) {
            return null;
        }

        return array_values(array_slice($result, 0, 20));
    }

    // Menambahkan menu
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'variants' => 'nullable|array|max:20',
            'variants.*' => 'nullable|string|max:60',
            'addon_names' => 'nullable|array|max:20',
            'addon_names.*' => 'nullable|string|max:60',
            'addon_prices' => 'nullable|array|max:20',
            'addon_prices.*' => 'nullable|numeric|min:0',
            'disable_addons' => 'nullable|boolean',
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'availability_status' => 'required|in:Tersedia,Tidak Tersedia,Habis',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')
                ->store('menus', 'public');
        }

        unset($validated['image'], $validated['addon_names'], $validated['addon_prices'], $validated['disable_addons']);
        $validated['stock'] = (int) ($validated['stock'] ?? 0);

        $variants = $this->normalizeVariants($request);
        if (Schema::hasColumn('menus', 'variants')) {
            $validated['variants'] = !empty($variants) ? $variants : null;
        } else {
            unset($validated['variants']);
        }

        $addons = $this->normalizeAddons($request);
        if (Schema::hasColumn('menus', 'addons')) {
            $validated['addons'] = $addons;
        } else {
            unset($validated['addons']);
        }

        $menu = Menu::create($validated);
        $menu->load('category');

        $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';
        $categoryName = $menu->category->name ?? '-';
        $formattedPrice = ActivityNotificationService::formatRupiah($menu->price);

        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $actorName,
            category: 'crud_menu',
            action: 'create',
            title: 'Menu Baru Ditambahkan',
            message: "{$actorName} menambahkan menu \"{$menu->name}\" (kategori {$categoryName}) dengan harga {$formattedPrice}.",
            targetRole: 'All',
            referenceType: 'menu',
            referenceId: $menu->id,
            metadata: [
                'menu_id' => $menu->id,
                'menu_name' => $menu->name,
                'category_name' => $categoryName,
                'price' => (float) $menu->price,
                'variants' => $variants,
            ]
        );

        return redirect()->route('menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    // Mengedit menu
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'variants' => 'nullable|array|max:20',
            'variants.*' => 'nullable|string|max:60',
            'addon_names' => 'nullable|array|max:20',
            'addon_names.*' => 'nullable|string|max:60',
            'addon_prices' => 'nullable|array|max:20',
            'addon_prices.*' => 'nullable|numeric|min:0',
            'disable_addons' => 'nullable|boolean',
            'price' => 'required|numeric|min:0',
            'availability_status' => 'required|in:Tersedia,Tidak Tersedia,Habis',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($menu->image_path) {
                Storage::disk('public')->delete($menu->image_path);
            }

            $validated['image_path'] = $request->file('image')
                ->store('menus', 'public');
        }

        unset($validated['image'], $validated['addon_names'], $validated['addon_prices'], $validated['disable_addons']);

        $variants = $this->normalizeVariants($request);
        $variantsChanged = $menu->normalizedVariants() !== $variants;
        if (Schema::hasColumn('menus', 'variants')) {
            $validated['variants'] = !empty($variants) ? $variants : null;
        } else {
            unset($validated['variants']);
        }

        $addons = $this->normalizeAddons($request);
        $addonsChanged = $menu->addons !== $addons;
        if (Schema::hasColumn('menus', 'addons')) {
            $validated['addons'] = $addons;
        } else {
            unset($validated['addons']);
        }

        $oldPrice = (float) $menu->price;
        $newPrice = (float) $validated['price'];
        $priceChanged = abs($oldPrice - $newPrice) > 0.001;

        $otherDetailsChanged = $menu->name !== $validated['name']
            || (int) $menu->category_id !== (int) $validated['category_id']
            || $menu->availability_status !== $validated['availability_status']
            || ($menu->description ?? '') !== ($validated['description'] ?? '')
            || $variantsChanged
            || $addonsChanged
            || isset($validated['image_path']);

        if ($priceChanged) {
            $validated['previous_price'] = $oldPrice;
            $validated['price_updated_at'] = now();
        }

        // Stok tidak ikut diperbarui
        $menu->update($validated);
        $menu->load('category');

        $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';

        if ($priceChanged) {
            $directionText = $newPrice > $oldPrice ? 'naik' : 'turun';
            $oldFormatted = ActivityNotificationService::formatRupiah($oldPrice);
            $newFormatted = ActivityNotificationService::formatRupiah($newPrice);

            ActivityNotificationService::log(
                actorRole: 'Owner',
                actorName: $actorName,
                category: 'update_harga',
                action: 'price_update',
                title: 'Update Harga Menu',
                message: "{$actorName} memperbarui harga {$menu->name} dari {$oldFormatted} menjadi {$newFormatted} ({$directionText}).",
                targetRole: 'All',
                referenceType: 'menu',
                referenceId: $menu->id,
                metadata: [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'old_price' => $oldPrice,
                    'new_price' => $newPrice,
                    'direction' => $newPrice > $oldPrice ? 'up' : 'down',
                ]
            );
        }

        if (!$priceChanged || $otherDetailsChanged) {
            ActivityNotificationService::log(
                actorRole: 'Owner',
                actorName: $actorName,
                category: 'crud_menu',
                action: 'update',
                title: 'Menu Diperbarui',
                message: "{$actorName} memperbarui detail menu \"{$menu->name}\" (status: {$menu->availability_status}).",
                targetRole: 'All',
                referenceType: 'menu',
                referenceId: $menu->id,
                metadata: [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'availability_status' => $menu->availability_status,
                    'variants' => $variants,
                ]
            );
        }

        return redirect()->route('menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    // Edit cepat harga menu dari tab Harga
    public function updatePrice(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'price' => 'required|numeric|min:0',
        ], [
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh kurang dari 0.',
        ]);

        $oldPrice = (float) $menu->price;
        $newPrice = (float) $validated['price'];

        if (abs($oldPrice - $newPrice) > 0.001) {
            $menu->update([
                'price' => $newPrice,
                'previous_price' => $oldPrice,
                'price_updated_at' => now(),
            ]);

            $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';
            $directionText = $newPrice > $oldPrice ? 'naik' : 'turun';
            $oldFormatted = ActivityNotificationService::formatRupiah($oldPrice);
            $newFormatted = ActivityNotificationService::formatRupiah($newPrice);

            ActivityNotificationService::log(
                actorRole: 'Owner',
                actorName: $actorName,
                category: 'update_harga',
                action: 'price_update',
                title: 'Update Harga Menu',
                message: "{$actorName} memperbarui harga {$menu->name} dari {$oldFormatted} menjadi {$newFormatted} ({$directionText}).",
                targetRole: 'All',
                referenceType: 'menu',
                referenceId: $menu->id,
                metadata: [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'old_price' => $oldPrice,
                    'new_price' => $newPrice,
                    'direction' => $newPrice > $oldPrice ? 'up' : 'down',
                ]
            );
        }

        return redirect()->route('menus.index')
            ->with('success', "Harga menu {$menu->name} berhasil diperbarui.");
    }

    // Menghapus menu
    public function destroy(Menu $menu)
    {
        // Periksa apakah menu pernah digunakan dalam pesanan
        $hasOrders = DB::table('order_items')
            ->where('menu_id', $menu->id)
            ->exists();

        if ($hasOrders) {
            return redirect()->route('menus.index')
                ->with('error', 'Menu sudah pernah digunakan dalam pesanan dan tidak dapat dihapus.');
        }

        // Simpan info menu dan lokasi foto
        $menuId = $menu->id;
        $menuName = $menu->name;
        $imagePath = $menu->image_path;

        // Hapus data menu
        $menu->delete();

        // Hapus foto setelah data berhasil dihapus
        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';

        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $actorName,
            category: 'crud_menu',
            action: 'delete',
            title: 'Menu Dihapus',
            message: "{$actorName} menghapus menu \"{$menuName}\".",
            targetRole: 'All',
            referenceType: 'menu',
            referenceId: $menuId,
            metadata: [
                'menu_name' => $menuName,
            ]
        );

        return redirect()->route('menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
