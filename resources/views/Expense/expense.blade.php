@extends('Layouts.auth')

@section('title', __('messages.add_expense'))

@section('style')
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .page-title {
            text-align: center;
            color: #0c1e3a;
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .divider {
            height: 3px;
            background-color: #f0c674;
            margin-bottom: 2rem;
            width: 100px;
            margin-left: auto;
            margin-right: auto;
            border-radius: 2px;
        }

        .main-section {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            flex-direction: row-reverse;
            /* ✅ جدول على اليمين */
        }

        .left-form {
            flex: 1 1 45%;
            order: 2;
            /* ✅ الكتابة على اليسار */
            background-color: #ffffff;
            padding: 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .right-table {
            flex: 1 1 45%;
            order: 1;
            /* ✅ الجدول على اليمين */
            background-color: #ffffff;
            padding: 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .form-label {
            font-weight: 600;
            color: #0c1e3a;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 2px solid #0c1e3a;
            border-radius: 0.4rem;
            padding: 0.5rem;
        }

        .btn-add {
            background-color: #f0c674;
            color: #1f1f1f;
            font-weight: 600;
            padding: 0.6rem 1.4rem;
            border-radius: 0.5rem;
            border: none;
            font-size: 1rem;
            margin-top: 1.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-add:hover {
            background-color: #e0b85f;
            color: #000000;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .btn-action {
            font-size: 0.85rem;
            padding: 0.3rem 0.6rem;
            border-radius: 0.3rem;
            font-weight: 600;
            margin: 0 2px;
        }

        .btn-edit {
            background-color: #ffc107;
            color: #1f1f1f;
            border: none;
        }

        .btn-edit:hover {
            background-color: #e0a800;
            color: #000000;
        }

        .btn-delete {
            background-color: #dc3545;
            color: #fff;
            border: none;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }

        .table th {
            background-color: #0c1e3a;
            color: #f0c674;
            font-weight: 600;
            text-align: center;
            padding: 0.75rem;
        }

        .table td {
            text-align: center;
            vertical-align: middle;
            padding: 0.6rem;
            font-weight: 500;
            color: #333;
        }

        .no-data {
            font-style: italic;
            color: #6c757d;
            text-align: center;
            margin-top: 1rem;
        }

        .alert-message {
            padding: 0.75rem;
            border-radius: 0.5rem;
            text-align: center;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #842029;
        }
    </style>
@endsection

@section('content')
    <div class="container py-4">
        <h2 class="page-title">{{ __('messages.add_expense') }}</h2>
        <div class="divider"></div>

        <div class="main-section">
            <!-- Table (Right) -->
            <div class="right-table">
                <h5 class="mb-3">{{ __('messages.your_expenses') }}</h5>
                @if ($expenses->count())
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('messages.date') }}</th>
                                    <th>{{ __('messages.title') }}</th>
                                    <th>{{ __('messages.notes') }}</th>
                                    <th>{{ __('messages.amount') }}</th>
                                    <th>{{ __('messages.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($expenses as $index => $expense)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ \Carbon\Carbon::parse($expense->date)->format('d/m/Y') }}</td>
                                        <td>{{ $expense->title ?? '-' }}</td>
                                        <td>{{ $expense->notes ?? '-' }}</td>
                                        <td>{{ number_format($expense->amount, 2) }}</td>
                                        <td>
                                            <a href="{{ route('expenses.edit', $expense->id) }}" class="btn-edit btn-action">
                                                {{ __('messages.edit') }}
                                            </a>
                                            <form action="{{ route('expenses.delete', $expense->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete btn-action">
                                                    {{ __('messages.delete') }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="no-data">{{ __('messages.no_expenses') }}</p>
                @endif
            </div>

            <!-- Form (Left) -->
            <div class="left-form">
                @if (session('success'))
                    <div class="alert-message alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert-message alert-error">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session()->has('balance'))
                    <div class="alert-message alert-info" style="background-color: #e9ecef; color: #0c1e3a;">
                        {{ __('messages.current_balance') }}:
                        <strong>{{ number_format(session('balance'), 2) }} SYP</strong>
                    </div>
                @endif

                <form action="{{ route('expenses.submit') }}" method="POST">
                    @csrf

                    <label for="title" class="form-label">{{ __('messages.category') }}</label>
                    <select name="title" id="title" class="form-control" required>
                        <option value="" disabled selected>{{ __('messages.choose_one') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->name }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('title')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    <label for="amount" class="form-label">{{ __('messages.amount') }}</label>
                    <input type="number" name="amount" id="amount" class="form-control" step="0.01" required>

                    <label for="notes" class="form-label">{{ __('messages.notes') }}</label>
                    <textarea name="notes" id="notes" class="form-control" rows="2"
                        placeholder="{{ __('messages.optional') }}"></textarea>

                    <button type="submit" class="btn-add">{{ __('messages.add_expense') }}</button>
                </form>
            </div>
        </div>
    </div>
@endsection
