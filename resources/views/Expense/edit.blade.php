@extends('layouts.auth')

@section('style')
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            max-width: 700px;
            margin-top: 2rem;
            background: #fff;
            padding: 2rem;
            border-radius: 0.6rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        h2 {
            text-align: center;
            color: #0c1e3a;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #0c1e3a;
            margin-bottom: 0.4rem;
        }

        .form-control,
        .form-select {
            border: 2px solid #0c1e3a;
            border-radius: 0.4rem;
            padding: 0.5rem;
            transition: all 0.2s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #f0c674;
            box-shadow: 0 0 6px rgba(240, 198, 116, 0.6);
        }

        .btn-primary {
            background-color: #f0c674;
            color: #1f1f1f;
            font-weight: 600;
            padding: 0.6rem 1.4rem;
            border-radius: 0.5rem;
            border: none;
            font-size: 1rem;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #e0b85f;
            color: #000;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .btn-secondary {
            background-color: #6c757d;
            color: #fff;
            font-weight: 600;
            padding: 0.6rem 1.4rem;
            border-radius: 0.5rem;
            border: none;
            font-size: 1rem;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .btn-group {
            display: flex;
            justify-content: center;
            gap: 1rem;
        }

        /* دعم RTL */
        [dir="rtl"] .form-label {
            text-align: right;
        }

        [dir="rtl"] .form-control,
        [dir="rtl"] .form-select {
            text-align: right;
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <h2>{{ __('messages.Edit_Expense') }}</h2>

        <form action="{{ route('expenses.update', $expense->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Category -->
            <div class="mb-3">
                <label for="category_id" class="form-label">{{ __('messages.Category') }}</label>
                <select name="category_id" id="category_id" class="form-select">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $expense->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Amount -->
            <div class="mb-3">
                <label for="amount" class="form-label">{{ __('messages.Amount') }}</label>
                <input type="number" step="0.01" name="amount" id="amount" class="form-control"
                    value="{{ old('amount', $expense->amount) }}">
            </div>

            <!-- Date -->
            <div class="mb-3">
                <label for="date" class="form-label">{{ __('messages.Date') }}</label>
                <input type="date" name="date" id="date" class="form-control"
                    value="{{ old('date', \Carbon\Carbon::parse($expense->date)->format('Y-m-d')) }}">
            </div>

            <!-- Notes -->
            <div class="mb-3">
                <label for="notes" class="form-label">{{ __('messages.Notes') }}</label>
                <textarea name="notes" id="notes" class="form-control">{{ old('notes', $expense->notes) }}</textarea>
            </div>

            <!-- Submit + Cancel -->
            <div class="btn-group">
                <button type="submit" class="btn-primary">{{ __('messages.Update') }}</button>
            </div>
        </form>
    </div>
@endsection
