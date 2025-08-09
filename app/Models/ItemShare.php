<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ItemShare extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'friend_id',
    ];

    // The item this share belongs to
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    // The friend who shared the item
    public function friend()
    {
        return $this->belongsTo(Friend::class);
    }
}

