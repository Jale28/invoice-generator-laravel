<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id',
        'description',
        'quantity',
        'unit_price',
    ];

    // Each invoice item belongs to one invoice
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
