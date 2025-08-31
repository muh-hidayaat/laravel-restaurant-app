<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Transaction;
use App\Models\Foods;

class TransactionItems extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'food_id',
        'quantity',
        'price',
        'subtotal'
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    public function food()
    {
        return $this->belongsTo(Foods::class, 'food_id');
    }
}
