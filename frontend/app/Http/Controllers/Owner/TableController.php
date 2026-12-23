<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use App\Services\ActivityNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class TableController extends Controller
{
    public function index(Request $request)
    {
        $query = DiningTable::query();

        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('table_number', 'like', "%{$keyword}%")
                    ->orWhere('qr_code', 'like', "%{$keyword}%");
            });
        }

        $tables = $query->latest()->get();

        // GENERATE QR CODE UNTUK SETIAP MEJA
        foreach ($tables as $table) {
            $url = route('customer.home', [
                'qr_code' => $table->qr_code,
            ]);

            $options = new QROptions([
                'scale' => 5,
                'outputBase64' => true,
            ]);

            $table->qr_image = (new QRCode($options))->render($url);
        }

        // KARTU RINGKASAN
        $totalTables = DiningTable::count();

        $usedTables = DB::table('orders')
            ->whereIn('dining_table_id', function ($query) {
                $query->select('id')
                    ->from('dining_tables');
            })
            ->distinct()
            ->count('dining_table_id');

        $unusedTables = $totalTables - $usedTables;

        return view('owner.tables.index', compact(
            'tables',
            'totalTables',
            'usedTables',
            'unusedTables'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'table_number' => 'required|string|max:20|unique:dining_tables,table_number',
        ], [
            'table_number.required' => 'Nomor meja wajib diisi.',
            'table_number.unique' => 'Nomor meja sudah digunakan.',
            'table_number.max' => 'Nomor meja maksimal 20 karakter.',
        ]);

        $table = DiningTable::create([
            'table_number' => $request->table_number,
            'qr_code' => (string) Str::uuid(),
        ]);

        $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';
        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $actorName,
            category: 'crud_meja',
            action: 'create',
            title: 'Meja QR Baru Ditambahkan',
            message: "{$actorName} menambahkan meja \"{$table->table_number}\".",
            targetRole: 'All',
            referenceType: 'dining_table',
            referenceId: $table->id,
            metadata: ['table_number' => $table->table_number]
        );

        return redirect()->route('tables.index')
            ->with('success', 'Meja berhasil ditambahkan.');
    }

    public function update(Request $request, DiningTable $table)
    {
        $request->validate([
            'table_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('dining_tables', 'table_number')->ignore($table->id),
            ],
        ], [
            'table_number.required' => 'Nomor meja wajib diisi.',
            'table_number.unique' => 'Nomor meja sudah digunakan.',
            'table_number.max' => 'Nomor meja maksimal 20 karakter.',
        ]);

        $oldNumber = $table->table_number;
        $table->update([
            'table_number' => $request->table_number,
        ]);

        $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';
        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $actorName,
            category: 'crud_meja',
            action: 'update',
            title: 'Data Meja Diperbarui',
            message: "{$actorName} mengubah nomor meja \"{$oldNumber}\" menjadi \"{$table->table_number}\".",
            targetRole: 'All',
            referenceType: 'dining_table',
            referenceId: $table->id,
            metadata: ['old_number' => $oldNumber, 'new_number' => $table->table_number]
        );

        return redirect()->route('tables.index')
            ->with('success', 'Data meja berhasil diperbarui.');
    }

    public function regenerateQr(DiningTable $table)
    {
        $table->update([
            'qr_code' => (string) Str::uuid(),
        ]);

        $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';
        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $actorName,
            category: 'crud_meja',
            action: 'update',
            title: 'QR Code Meja Diperbarui',
            message: "{$actorName} membuat ulang QR Code untuk meja \"{$table->table_number}\".",
            targetRole: 'All',
            referenceType: 'dining_table',
            referenceId: $table->id,
            metadata: ['table_number' => $table->table_number, 'qr_code' => $table->qr_code]
        );

        return redirect()->route('tables.index')
            ->with('success', "QR Code untuk meja {$table->table_number} berhasil dibuat ulang.");
    }

    public function destroy(DiningTable $table)
    {
        $hasOrders = DB::table('orders')
            ->where('dining_table_id', $table->id)
            ->exists();

        if ($hasOrders) {
            return redirect()->route('tables.index')
                ->with('error', 'Meja tidak dapat dihapus karena sudah memiliki riwayat pesanan.');
        }

        $tableNumber = $table->table_number;
        $tableId = $table->id;
        $table->delete();

        $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';
        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $actorName,
            category: 'crud_meja',
            action: 'delete',
            title: 'Meja QR Dihapus',
            message: "{$actorName} menghapus meja \"{$tableNumber}\".",
            targetRole: 'All',
            referenceType: 'dining_table',
            referenceId: $tableId,
            metadata: ['table_number' => $tableNumber]
        );

        return redirect()->route('tables.index')
            ->with('success', 'Meja berhasil dihapus.');
    }
}
