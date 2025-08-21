<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoices_name',
        'username',
        'product',
        'qty',
        'price',
        'total',
        'date',
    ];
}
