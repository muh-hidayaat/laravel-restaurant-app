<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Barcode;
use App\Models\TransactionItem;

class Transaction extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function barcodes()
    {
        return $this->belongsTo(Barcode::class);
    }

    public function items()
    {
        return $this->hasMany(TransactionItem::class, 'transaction_id');
    }
}
