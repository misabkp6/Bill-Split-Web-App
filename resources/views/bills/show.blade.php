@extends('layouts.app')

@section('title', $bill->name . ' - Manage Bill')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Bill Header -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="mb-2">
                            <i class="fas fa-receipt me-2"></i>{{ $bill->name }}
                        </h1>
                        <p class="mb-0 opacity-75">
                            <i class="fas fa-users me-1"></i>{{ $bill->friends->count() }} friends • 
                            <i class="fas fa-list-ul me-1"></i>{{ $bill->items->count() }} items
                        </p>
                    </div>
                    <form action="{{ route('bills.destroy', $bill->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this bill and all data?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-light">
                            <i class="fas fa-trash me-1"></i>Clear Bill
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Left Column: Add Friends & Items -->
    <div class="col-lg-6">
        <!-- Add Friend -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header bg-transparent border-0 p-4">
                <h5 class="card-title mb-0 text-primary">
                    <i class="fas fa-user-plus me-2"></i>Add Friend
                </h5>
            </div>
            <div class="card-body pt-0 px-4 pb-4">
                <form method="POST" action="{{ route('friends.store', $bill->id) }}" class="row g-2">
                    @csrf
                    <div class="col-8">
                        <input type="text" 
                               class="form-control" 
                               name="name" 
                               placeholder="Enter friend's name" 
                               required
                               style="border-radius: 10px;">
                    </div>
                    <div class="col-4">
                        <button class="btn btn-success w-100" style="border-radius: 10px;">
                            <i class="fas fa-plus me-1"></i>Add
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Friends List -->
        @if($bill->friends->count())
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header bg-transparent border-0 p-4">
                <h5 class="card-title mb-0 text-success">
                    <i class="fas fa-users me-2"></i>Friends ({{ $bill->friends->count() }})
                </h5>
            </div>
            <div class="card-body pt-0 px-4 pb-4">
                <div class="row g-2">
                    @foreach($bill->friends as $friend)
                        <div class="col-md-6">
                            <span class="badge bg-light text-dark p-2 w-100" style="border-radius: 10px;">
                                <i class="fas fa-user me-1"></i>{{ $friend->name }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Add Expense Item -->
        @if($bill->friends->count() > 0)
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header bg-transparent border-0 p-4">
                <h5 class="card-title mb-0 text-info">
                    <i class="fas fa-shopping-cart me-2"></i>Add Expense
                </h5>
            </div>
            <div class="card-body pt-0 px-4 pb-4">
                <form method="POST" action="{{ route('items.store', $bill->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-tag me-1"></i>Item Name
                        </label>
                        <input type="text" 
                               class="form-control" 
                               name="name" 
                               placeholder="e.g., Lunch, Hotel Room, Uber Ride" 
                               required
                               style="border-radius: 10px;">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-rupee-sign me-1"></i>Amount
                        </label>
                        <input type="number" 
                               class="form-control" 
                               name="amount" 
                               placeholder="0.00" 
                               step="0.01" 
                               required
                               style="border-radius: 10px;">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-credit-card me-1"></i>Paid By
                        </label>
                        <select class="form-select" 
                                name="paid_by" 
                                required
                                style="border-radius: 10px;">
                            <option value="">Select who paid</option>
                            @foreach($bill->friends as $friend)
                                <option value="{{ $friend->id }}">{{ $friend->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-share-alt me-1"></i>Shared By
                        </label>
                        <div class="row g-2">
                            @foreach($bill->friends as $friend)
                                <div class="col-md-6">
                                    <div class="form-check p-3 border rounded-3 hover-check">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               name="shared_by[]" 
                                               value="{{ $friend->id }}"
                                               id="friend_{{ $friend->id }}">
                                        <label class="form-check-label w-100" for="friend_{{ $friend->id }}">
                                            <i class="fas fa-user me-1"></i>{{ $friend->name }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <button class="btn btn-primary w-100" style="border-radius: 10px;">
                        <i class="fas fa-plus me-2"></i>Add Expense
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px; background: #f8f9fa;">
            <div class="card-body text-center p-5">
                <i class="fas fa-user-friends fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Add Friends First</h5>
                <p class="text-muted mb-0">You need to add friends before you can start adding expenses.</p>
            </div>
        </div>
        @endif
    </div>

    <!-- Right Column: Summary & Results -->
    <div class="col-lg-6">
        <!-- Items List -->
        @if($bill->items->count())
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header bg-transparent border-0 p-4">
                <h5 class="card-title mb-0 text-warning">
                    <i class="fas fa-list me-2"></i>Expenses ({{ $bill->items->count() }})
                </h5>
            </div>
            <div class="card-body pt-0 px-4 pb-4">
                @foreach($bill->items as $item)
                    <div class="d-flex justify-content-between align-items-center p-3 mb-2 border rounded-3">
                        <div>
                            <strong>{{ $item->name }}</strong>
                            <br>
                            <small class="text-muted">
                                Paid by {{ $bill->friends->firstWhere('id', $item->paid_by)->name ?? 'Unknown' }}
                            </small>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-primary fs-6">₹{{ number_format($item->amount, 2) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Calculation Results -->
        @php
            $payments = [];
            $shares = [];

            foreach ($bill->items as $item) {
                $payer = $item->paid_by;
                $payments[$payer] = ($payments[$payer] ?? 0) + $item->amount;

                $splitCount = $item->shares->count();
                if ($splitCount == 0) continue;
                $shareAmount = $item->amount / $splitCount;

                foreach ($item->shares as $share) {
                    $fid = $share->friend_id;
                    $shares[$fid] = ($shares[$fid] ?? 0) + $shareAmount;
                }
            }

            $balances = [];
            foreach ($bill->friends as $friend) {
                $paid = $payments[$friend->id] ?? 0;
                $owed = $shares[$friend->id] ?? 0;
                $balances[$friend->id] = round($paid - $owed, 2);
            }

            $owes = []; $gets = [];
            foreach ($balances as $id => $balance) {
                if ($balance < 0) $owes[$id] = abs($balance);
                elseif ($balance > 0) $gets[$id] = $balance;
            }

            $totalAmount = array_sum($payments);
        @endphp

        @if(count($balances) && $totalAmount > 0)
        <!-- Balance Summary -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header bg-transparent border-0 p-4">
                <h5 class="card-title mb-0 text-success">
                    <i class="fas fa-calculator me-2"></i>Balance Summary
                </h5>
                <small class="text-muted">Total: ₹{{ number_format($totalAmount, 2) }}</small>
            </div>
            <div class="card-body pt-0 px-4 pb-4">
                @foreach ($balances as $fid => $balance)
                    @php $friend = $bill->friends->firstWhere('id', $fid); @endphp
                    <div class="d-flex justify-content-between align-items-center p-3 mb-2 border rounded-3">
                        <div>
                            <strong>
                                <i class="fas fa-user me-1"></i>{{ $friend->name }}
                            </strong>
                            <br>
                            <small class="text-muted">
                                Paid ₹{{ number_format($payments[$fid] ?? 0, 2) }} • 
                                Owes ₹{{ number_format($shares[$fid] ?? 0, 2) }}
                            </small>
                        </div>
                        <div class="text-end">
                            @if ($balance > 0)
                                <span class="badge bg-success fs-6">
                                    <i class="fas fa-arrow-down me-1"></i>Gets ₹{{ number_format($balance, 2) }}
                                </span>
                            @elseif ($balance < 0)
                                <span class="badge bg-danger fs-6">
                                    <i class="fas fa-arrow-up me-1"></i>Owes ₹{{ number_format(abs($balance), 2) }}
                                </span>
                            @else
                                <span class="badge bg-secondary fs-6">
                                    <i class="fas fa-check me-1"></i>Settled
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Payment Instructions -->
        @if(count($owes) && count($gets))
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header bg-transparent border-0 p-4">
                <h5 class="card-title mb-0 text-primary">
                    <i class="fas fa-exchange-alt me-2"></i>Payment Instructions
                </h5>
                <small class="text-muted">Optimized to minimize transactions</small>
            </div>
            <div class="card-body pt-0 px-4 pb-4">
                @foreach ($owes as $oweId => $oweAmt)
                    @foreach ($gets as $getId => $getAmt)
                        @if ($oweAmt == 0)
                            @break
                        @endif
                        @php
                            $payAmt = min($oweAmt, $getAmt);
                            $owes[$oweId] -= $payAmt;
                            $gets[$getId] -= $payAmt;
                            $oweAmt -= $payAmt;
                        @endphp
                        <div class="d-flex justify-content-between align-items-center p-3 mb-2 bg-light rounded-3">
                            <div>
                                <strong>
                                    <i class="fas fa-user me-1 text-danger"></i>
                                    {{ $bill->friends->firstWhere('id', $oweId)->name }}
                                </strong>
                                <i class="fas fa-arrow-right mx-2 text-muted"></i>
                                <strong>
                                    <i class="fas fa-user me-1 text-success"></i>
                                    {{ $bill->friends->firstWhere('id', $getId)->name }}
                                </strong>
                            </div>
                            <div>
                                <span class="badge bg-primary fs-6">₹{{ number_format($payAmt, 2) }}</span>
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
        @endif
        @elseif($bill->items->count() > 0 && $bill->friends->count() > 0)
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px; background: #f8f9fa;">
            <div class="card-body text-center p-5">
                <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                <h5 class="text-muted">No Shared Items</h5>
                <p class="text-muted mb-0">Add some expenses and specify who should share them to see the split calculation.</p>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
.hover-check {
    transition: all 0.2s ease;
    cursor: pointer;
}

.hover-check:hover {
    background-color: #f8f9fa;
    border-color: #667eea !important;
}

.form-check-input:checked + .form-check-label {
    color: #667eea;
    font-weight: 600;
}

.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-1px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
}

.form-control:focus, .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

@media (max-width: 768px) {
    .col-lg-6 {
        margin-bottom: 1rem;
    }
}
</style>
@endsection
