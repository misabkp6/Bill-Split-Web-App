<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Expense;

class ExpenseController extends Controller
{
    // Show homepage with all expenses and split calculation
    public function index()
    {
        $expenses = Expense::with('user')->get();

        // Step 1: Group amounts by user
        $userTotals = [];

        foreach ($expenses as $expense) {
            $name = $expense->user->name;
            if (!isset($userTotals[$name])) {
                $userTotals[$name] = 0;
            }
            $userTotals[$name] += $expense->amount;
        }

        // Step 2: Calculate average
        $numUsers = count($userTotals);
        $totalAmount = array_sum($userTotals);
        $average = $numUsers > 0 ? $totalAmount / $numUsers : 0;

        // Step 3: Determine who owes and who gets
        $results = [];

        foreach ($userTotals as $name => $amountPaid) {
            $diff = round($amountPaid - $average, 2); // round to 2 decimals
            if ($diff > 0) {
                $results[] = "$name will get ₹" . $diff;
            } elseif ($diff < 0) {
                $results[] = "$name owes ₹" . abs($diff);
            } else {
                $results[] = "$name is settled.";
            }
        }

        return view('home', compact('expenses', 'results', 'average', 'totalAmount'));
    }

    // Save new expense
    public function store(Request $request)
    {
        $user = User::firstOrCreate(['name' => $request->name]);

        Expense::create([
            'user_id' => $user->id,
            'amount' => $request->amount,
            'description' => $request->description
        ]);

        return redirect('/');
    }

    // Clear all data (safe version using delete instead of truncate)
    public function clear()
    {
        DB::table('splits')->delete();    // delete splits first if table exists
        DB::table('expenses')->delete();  // then expenses
        DB::table('users')->delete();     // finally users

        return redirect('/');
    }
}
