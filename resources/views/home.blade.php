@extends('layouts.app')

@section('content')
    <h1>Split Bill Between Friends</h1>

    <form method="POST" action="/expenses">
        @csrf
        <input type="text" name="name" placeholder="Friend's Name" required>
        <input type="number" name="amount" placeholder="Amount Paid" required>
        <input type="text" name="description" placeholder="Description (optional)">
        <button type="submit">Add Expense</button>
    </form>
    <form action="/clear" method="GET" onsubmit="return confirm('Are you sure you want to clear all data?');">
    <button type="submit" style="background-color: red; color: white;">Clear All Data</button>
    </form>

    <hr>

    <h2>All Expenses</h2>
    <ul>
        @foreach($expenses as $expense)
            <li>
                {{ $expense->user->name }} paid ₹{{ number_format($expense->amount, 2) }} 
                @if($expense->description)
                    for {{ $expense->description }}
                @endif
            </li>
        @endforeach
    </ul>

    @if(isset($results))
        <hr>

        <h2>Split Calculation</h2>
        <p><strong>Total Amount:</strong> ₹{{ number_format($totalAmount, 2) }}</p>
        <p><strong>Average Per Person:</strong> ₹{{ number_format($average, 2) }}</p>

        <ul>
            @foreach($results as $line)
                <li>{{ $line }}</li>
            @endforeach
        </ul>
    @endif
@endsection
