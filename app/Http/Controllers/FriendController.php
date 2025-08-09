<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\Friend;

class FriendController extends Controller
{
    public function store(Request $request, $billId)
    {
        $request->validate(['name' => 'required']);
        $bill = Bill::findOrFail($billId);

        Friend::create([
            'bill_id' => $bill->id,
            'name' => $request->name
        ]);

        return redirect()->route('bills.show', $bill->id);
    }
}

