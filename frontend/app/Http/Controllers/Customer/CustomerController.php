<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;

class CustomerController extends Controller
{
    public function home($qr_code)
    {
        $table = DiningTable::where('qr_code', $qr_code)
            ->first();

        if (!$table) {
            return response()->view('customer.invalid-qr', ['qrCode' => $qr_code], 404);
        }

        return view('customer.home', compact('table'));
    }
}
