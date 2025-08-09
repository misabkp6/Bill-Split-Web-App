<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\Friend;
use App\Models\Item;
use App\Models\ItemShare;

class BillController extends Controller
{
    // Show form to create new bill
    public function create()
    {
        return view('bills.create');
    }

    // Store new bill in DB
    public function store(Request $request)
    {
        $request->validate(['name' => 'required']);
        $bill = Bill::create(['name' => $request->name]);
        return redirect()->route('bills.show', $bill->id);
    }

    // Show the bill page (add friends, items, see split)
    public function show($id)
    {
        $bill = Bill::with(['friends', 'items'])->findOrFail($id);
        return view('bills.show', compact('bill'));
    }

    public function destroy($id)
   {
    $bill = Bill::findOrFail($id);
    $bill->delete(); // Laravel will delete related friends and items due to cascade
    return redirect('/bills/create')->with('success', 'Bill cleared.');
    }

}

