<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\Item;
use App\Models\ItemShare;

class ItemController extends Controller
{
    public function store(Request $request, $billId)
    {
        $request->validate([
            'name' => 'required',
            'amount' => 'required|numeric',
            'paid_by' => 'required',
            'shared_by' => 'required|array|min:1'
        ]);

        $item = Item::create([
            'bill_id' => $billId,
            'name' => $request->name,
            'amount' => $request->amount,
            'paid_by' => $request->paid_by
        ]);

        foreach ($request->shared_by as $friendId) {
            ItemShare::create([
                'item_id' => $item->id,
                'friend_id' => $friendId
            ]);
        }

        return redirect()->route('bills.show', $billId);
    }
}
