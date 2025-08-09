<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Friend extends Model
{
    use HasFactory;

    protected $fillable = [
        'bill_id',
        'name',
    ];

    // Relationship: A friend belongs to one bill
    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }

    // Relationship: A friend can pay for many items
    public function itemsPaid()
    {
        return $this->hasMany(Item::class, 'paid_by');
    }

    // Relationship: A friend can share many items
    public function sharedItems()
    {
        return $this->belongsToMany(Item::class, 'item_shares');
    }
}
