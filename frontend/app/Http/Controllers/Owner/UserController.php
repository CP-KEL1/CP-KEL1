<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('settings.index', ['tab' => 'kelola-akun']);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => 'required|in:Owner,Kasir',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role harus Owner atau Kasir.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $newUser = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => $validated['password'],
        ]);

        $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';

        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $actorName,
            category: 'crud_pengguna',
            action: 'create',
            title: 'Pengguna Baru Ditambahkan',
            message: "{$actorName} menambahkan akun {$newUser->role} baru: {$newUser->name} ({$newUser->email}).",
            targetRole: 'Owner',
            referenceType: 'user',
            referenceId: $newUser->id,
            metadata: [
                'user_name' => $newUser->name,
                'email' => $newUser->email,
                'role' => $newUser->role,
            ]
        );

        return redirect()->route('settings.index', ['tab' => 'kelola-akun'])
            ->with('success', "Akun {$newUser->name} ({$newUser->role}) berhasil ditambahkan.");
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => 'required|in:Owner,Kasir',
            'password' => 'nullable|string|min:6|confirmed',
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan pengguna lain.',
            'role.required' => 'Role wajib dipilih.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        if ($user->role === 'Owner' && $validated['role'] !== 'Owner' && User::where('role', 'Owner')->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu akun Owner aktif.');
        }

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if ($request->filled('password')) {
            $payload['password'] = $validated['password'];
        }

        $user->update($payload);

        $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';

        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $actorName,
            category: 'crud_pengguna',
            action: 'update',
            title: 'Data Pengguna Diperbarui',
            message: "{$actorName} memperbarui data akun {$user->name} ({$user->role}).",
            targetRole: 'Owner',
            referenceType: 'user',
            referenceId: $user->id,
            metadata: [
                'user_name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]
        );

        return redirect()->route('settings.index', ['tab' => 'kelola-akun'])
            ->with('success', "Akun {$user->name} berhasil diperbarui.");
    }

    public function destroy(User $user): RedirectResponse
    {
        $currentOwnerId = (int) (auth('owner')->id() ?? auth()->id());

        if ((int) $user->id === $currentOwnerId) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        if ($user->role === 'Owner' && User::where('role', 'Owner')->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu akun Owner aktif.');
        }

        $userId = $user->id;
        $userName = $user->name;
        $userRole = $user->role;
        $user->delete();

        $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';

        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $actorName,
            category: 'crud_pengguna',
            action: 'delete',
            title: 'Pengguna Dihapus',
            message: "{$actorName} menghapus akun {$userRole}: {$userName}.",
            targetRole: 'Owner',
            referenceType: 'user',
            referenceId: $userId,
            metadata: [
                'user_name' => $userName,
                'role' => $userRole,
            ]
        );

        return redirect()->route('settings.index', ['tab' => 'kelola-akun'])
            ->with('success', "Akun {$userName} berhasil dihapus.");
    }
}
