<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\ActivityNotificationService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::withCount('menus');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $categories = $query->latest()->get();
        $totalCategories = Category::count();
        $activeCategories = Category::where('status', 'Aktif')->count();
        $inactiveCategories = Category::where('status', 'Nonaktif')->count();

        return view('owner.categories.index', compact(
            'categories',
            'totalCategories',
            'activeCategories',
            'inactiveCategories'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'status' => 'required|in:Aktif,Nonaktif',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
            'name.unique' => 'Nama kategori sudah terdaftar.',
            'status.required' => 'Status kategori wajib dipilih.',
        ]);

        $category = Category::create($request->only('name', 'status'));
        $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';

        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $actorName,
            category: 'crud_kategori',
            action: 'create',
            title: 'Kategori Baru Ditambahkan',
            message: "{$actorName} menambahkan kategori \"{$category->name}\" ({$category->status}).",
            targetRole: 'All',
            referenceType: 'category',
            referenceId: $category->id,
            metadata: [
                'category_name' => $category->name,
                'status' => $category->status,
            ]
        );

        if ($request->input('redirect_to') === 'stock') {
            return redirect()->route('stock.index')
                ->with('success', 'Kategori berhasil ditambahkan.');
        }

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
            'status' => 'required|in:Aktif,Nonaktif',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
            'name.unique' => 'Nama kategori sudah digunakan kategori lain.',
            'status.required' => 'Status kategori wajib dipilih.',
        ]);

        $oldName = $category->name;
        $oldStatus = $category->status;

        $category->update($request->only('name', 'status'));
        $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';

        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $actorName,
            category: 'crud_kategori',
            action: 'update',
            title: 'Kategori Diperbarui',
            message: "{$actorName} memperbarui kategori \"{$oldName}\" ({$oldStatus}) menjadi \"{$category->name}\" ({$category->status}).",
            targetRole: 'All',
            referenceType: 'category',
            referenceId: $category->id,
            metadata: [
                'old_name' => $oldName,
                'new_name' => $category->name,
                'old_status' => $oldStatus,
                'new_status' => $category->status,
            ]
        );

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->menus()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori masih memiliki menu.');
        }

        $categoryName = $category->name;
        $categoryId = $category->id;
        $category->delete();

        $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';

        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $actorName,
            category: 'crud_kategori',
            action: 'delete',
            title: 'Kategori Dihapus',
            message: "{$actorName} menghapus kategori \"{$categoryName}\".",
            targetRole: 'All',
            referenceType: 'category',
            referenceId: $categoryId,
            metadata: [
                'category_name' => $categoryName,
            ]
        );

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
