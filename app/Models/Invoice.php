<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'customer_id',
        'invoice_number',
        'invoice_date',
        'due_date',
        'amount', // ✅ Added this line to fix the NOT NULL constraint error
    ];

    // Invoice belongs to a customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Invoice has many items
    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
