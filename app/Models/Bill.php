<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    // All friends involved in this bill
    public function friends()
    {
        return $this->hasMany(Friend::class);
    }

    // All items/expenses under this bill
    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
