@extends('Layouts.auth')

@section('title', __('messages.Saving'))

<style>
    body {
        background-color: #0c1624;
        padding-top: 80px;
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    .form-container {
        background-color: #ffffff;
        padding: 2rem;
        border-radius: 1rem;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        width: 100%;
        max-width: 700px;
        margin: 2rem auto;
        margin-top: 100px;
    }

    .form-title {
        font-size: 1.8rem;
        font-weight: bold;
        text-align: center;
        margin-bottom: 1.5rem;
        color: #0c1624;
        border-bottom: 2px solid #bfa76f;
        padding-bottom: 0.5rem;
    }

    .alert-success {
        background-color: #d1fae5;
        color: #065f46;
        padding: 0.75rem;
        border-radius: 0.5rem;
        text-align: center;
        margin-bottom: 1rem;
        font-weight: 600;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #0c1624;
    }

    .form-input {
        width: 100%;
        padding: 0.6rem 0.75rem;
        border: 1px solid #bfa76f;
        border-radius: 0.5rem;
        margin-bottom: 1rem;
        outline: none;
        transition: 0.3s;
    }

    .form-input:focus {
        border-color: #bfa76f;
        box-shadow: 0 0 0 3px rgba(191, 167, 111, 0.25);
    }

    .form-button {
        width: 100%;
        background-color: #bfa76f;
        color: #ffffff;
        font-weight: 600;
        padding: 0.75rem;
        border-radius: 0.5rem;
        transition: background-color 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .form-button:hover {
        background-color: #a88f5c;
    }

    .saving-table {
        margin-top: 2rem;
    }

    .table-title {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: #0c1624;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.95rem;
    }

    .table th,
    .table td {
        padding: 0.75rem;
        border-bottom: 1px solid #ddd;
        text-align: center;
    }

    .table th {
        background-color: #f9fafb;
        font-weight: 700;
        color: #0c1624;
    }

    .table td:nth-child(2) {
        font-weight: bold;
        color: #0c1624;
    }

    .btn-danger {
        background-color: #dc3545;
        border: none;
        padding: 0.4rem 0.7rem;
        border-radius: 0.3rem;
        color: #fff;
        font-size: 0.85rem;
        cursor: pointer;
    }

    .btn-danger:hover {
        background-color: #b02a37;
    }

    .no-data {
        text-align: center;
        font-style: italic;
        color: #555;
        margin-top: 1rem;
        background: #f1f5f9;
        padding: 1rem;
        border-radius: 6px;
        border: 1px dashed #ccc;
    }
</style>

@section('content')
    <div class="form-container">
        <h2 class="form-title">{{ __('messages.Saving') }}</h2>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('savings.addSaving') }}" method="POST">
            @csrf
            <label class="form-label">{{ __('messages.amount') }}</label>
            <input type="number" name="amount" class="form-input" step="0.01" required />

            <label class="form-label">{{ __('messages.notes') }}</label>
            <textarea name="notes" class="form-input" rows="2" placeholder="Optional notes..."></textarea>

            <button type="submit" class="form-button">{{ __('messages.add_saving') }}</button>
        </form>

        <!-- Table -->
        <div class="saving-table">
            <h3 class="table-title">{{ __('messages.previous_savings') }}</h3>

            @if ($savings->count())
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('messages.amount') }}</th>
                            <th>{{ __('messages.notes') }}</th>
                            <th>{{ __('messages.approved_date') }}</th>
                            <th>{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($savings as $index => $saving)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ number_format($saving->amount, 2) }}</td>
                                <td>{{ $saving->notes ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($saving->approved_at)->format('d/m/Y') }}</td>
                                <td>
                                    <form action="{{ route('savings.delete', $saving->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">
                                            {{ __('messages.delete') }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="no-data">{{ __('messages.no_savings') }}</p>
            @endif
        </div>
    </div>
@endsection
