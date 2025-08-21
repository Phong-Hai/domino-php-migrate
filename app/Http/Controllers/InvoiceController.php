<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function post(Request $request)
    {
        $cart = $request->cart;
        $invoiceName = 'INV-' . time();

        foreach ($cart as $item) {
            Invoice::create([
                'invoices_name' => $invoiceName,
                'username' => 'General Customer',
                'product' => $item['name'],
                'qty' => $item['quantity'],     
                'price' => $item['price'],
                'total' => $item['quantity'] * $item['price'],
                'date' => now()->format('Y-m-d'),
            ]);
        }

        return response()->json([
        'success' => true,
        'message' => 'Invoice saved',
        'invoice_name' => $invoiceName
        ]);
    }
}
