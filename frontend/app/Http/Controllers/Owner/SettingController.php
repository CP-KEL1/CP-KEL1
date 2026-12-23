<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::guard('owner')->user() ?? Auth::user();

        $query = User::query();

        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->latest('id')
            ->paginate(10)
            ->withQueryString();

        $totalUsers = User::count();
        $ownerCount = User::where('role', 'Owner')->count();
        $kasirCount = User::where('role', 'Kasir')->count();

        $requestedTab = $request->query('tab');
        $activeTab = in_array($requestedTab, ['kelola-akun', 'akun', 'notifikasi'], true)
            ? $requestedTab
            : 'kelola-akun';

        return view('owner.settings.index', compact(
            'user',
            'users',
            'totalUsers',
            'ownerCount',
            'kasirCount',
            'activeTab'
        ));
    }

    public function updateAccount(Request $request)
    {
        $user = Auth::guard('owner')->user() ?? Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
        ], [
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if ($request->filled('password')) {
            $payload['password'] = $validated['password'];
        }

        $user->forceFill($payload)->save();

        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $user->name,
            category: 'pengaturan',
            action: 'update',
            title: 'Informasi Akun Diperbarui',
            message: "{$user->name} memperbarui informasi akun ({$user->email}).",
            targetRole: 'Owner',
            referenceType: 'user',
            referenceId: $user->id
        );

        return redirect()
            ->route('settings.index', ['tab' => 'akun'])
            ->with('success', 'Informasi akun berhasil diperbarui!');
    }

    public function updateNotifications(Request $request)
    {
        $user = Auth::guard('owner')->user() ?? Auth::user();

        $validated = $request->validate([
            'notify_new_orders' => 'nullable|boolean',
            'notify_low_stock' => 'nullable|boolean',
            'notify_successful_transactions' => 'nullable|boolean',
            'notify_daily_reports' => 'nullable|boolean',
        ]);

        $user->forceFill([
            'notify_new_orders' => $request->boolean('notify_new_orders'),
            'notify_low_stock' => $request->boolean('notify_low_stock'),
            'notify_successful_transactions' => $request->boolean('notify_successful_transactions'),
            'notify_daily_reports' => $request->boolean('notify_daily_reports'),
        ])->save();

        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $user->name,
            category: 'pengaturan',
            action: 'update',
            title: 'Preferensi Notifikasi Diperbarui',
            message: "{$user->name} memperbarui pengaturan preferensi notifikasi.",
            targetRole: 'Owner',
            referenceType: 'user',
            referenceId: $user->id
        );

        return redirect()
            ->route('settings.index', ['tab' => 'notifikasi'])
            ->with('success', 'Pengaturan notifikasi berhasil disimpan!');
    }
}
