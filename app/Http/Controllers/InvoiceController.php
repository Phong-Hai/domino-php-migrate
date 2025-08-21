<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function store(Request $request)
    {
        $username = $request->username;
        $cart = $request->cart;

        foreach ($cart as $item) {
            Invoice::create([
                'invoices_name' => 'INV-' . time(), // auto-generate invoice name
                'username' => $username,
                'product' => $item['product'],
                'qty' => $item['qty'],
                'price' => $item['price'],
                'total' => $item['qty'] * $item['price'],
                'date' => now()->format('Y-m-d'),
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Invoice saved']);
    }
}
