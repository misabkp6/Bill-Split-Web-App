@extends('layouts.app')

@section('title', 'Create New Bill')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-lg" style="border-radius: 20px; background: white;">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <div class="mb-3">
                        <i class="fas fa-receipt fa-4x text-primary"></i>
                    </div>
                    <h2 class="fw-bold text-primary mb-2">Create a New Bill</h2>
                    <p class="text-muted">Start by giving your shared expense a memorable name</p>
                </div>

                {{-- Success Message --}}
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    </div>
                @endif

                {{-- Form --}}
                <form method="POST" action="{{ route('bills.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label for="billName" class="form-label fw-semibold text-dark">
                            <i class="fas fa-tag me-2 text-primary"></i>Bill Name
                        </label>
                        <input type="text" 
                               id="billName" 
                               name="name" 
                               class="form-control form-control-lg shadow-sm" 
                               placeholder="e.g., Weekend Trip to Goa, Dinner at Italian Restaurant, Monthly Groceries" 
                               required 
                               autofocus
                               style="border-radius: 15px; border: 2px solid #e9ecef;">
                        @error('name')
                            <div class="text-danger mt-2">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg shadow-sm" style="border-radius: 15px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                            <i class="fas fa-plus-circle me-2"></i>Create Bill & Start Adding Expenses
                        </button>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg" style="border-radius: 15px;">
                            <i class="fas fa-arrow-left me-2"></i>Back to Home
                        </a>
                    </div>
                </form>

                <!-- Tips Section -->
                <div class="mt-5 p-4 rounded-3" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h6 class="fw-bold text-dark mb-3">
                        <i class="fas fa-lightbulb me-2 text-warning"></i>Tips for Better Organization
                    </h6>
                    <ul class="small text-muted mb-0">
                        <li class="mb-1">Use specific names like "Bali Trip 2024" instead of just "Trip"</li>
                        <li class="mb-1">Include the date or occasion for easy reference</li>
                        <li class="mb-1">Keep it short but descriptive</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.card {
    transition: transform 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
}
</style>
@endsection
