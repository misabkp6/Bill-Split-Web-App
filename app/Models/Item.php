<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'bill_id',
        'name',
        'amount',
        'paid_by',
    ];

    // A bill has many items
    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }

    // Who paid for this item (a friend)
    public function payer()
    {
        return $this->belongsTo(Friend::class, 'paid_by');
    }

    // List of friends who shared this item
    public function shares()
    {
        return $this->hasMany(ItemShare::class);
    }
}

