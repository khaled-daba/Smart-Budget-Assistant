@extends('layouts.auth')

@php
    $isArabic = app()->getLocale() == 'ar';
@endphp

@section('style')
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        h2,
        h4 {
            color: #0d6efd;
            font-weight: bold;
        }

        label {
            color: #343a40;
            font-weight: 500;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #ced4da;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }

        .btn-success {
            font-weight: bold;
            border-radius: 8px;
        }

        .table th {
            background-color: #e9ecef;
            color: #0d6efd;
            font-weight: 600;
            text-align: center;
        }

        .table td {
            vertical-align: middle;
            text-align: center;
        }

        .btn-sm {
            font-size: 0.85rem;
            padding: 4px 10px;
            border-radius: 6px;
        }

        .d-flex.gap-2 {
            justify-content: center;
        }

        .ltr-text {
            direction: ltr;
            text-align: left;
        }

        .rtl-table {
            direction: rtl;
            text-align: right;
        }
    </style>
@endsection

@section('content')
    <div class="container mt-5">
        <div class="row">
            <!-- النموذج والعناوين يسار -->
            <div class="col-md-6 ltr-text">
                <h2 class="mb-4">{{ __('messages.schedule_payment') }}</h2>

                <form method="POST" action="{{ route('payments.postScheduledPayment') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="payment_date" class="form-label">{{ __('messages.payment_date') }}</label>
                        <input type="date" class="form-control" id="payment_date" name="payment_date" required>
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">{{ __('messages.amount') }}</label>
                        <input type="number" class="form-control" id="amount" name="amount" placeholder="500000"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">{{ __('messages.notes') }}</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2"
                            placeholder="{{ __('messages.note_placeholder') }}"></textarea>
                    </div>

                    <button type="submit" class="btn btn-success">{{ __('messages.submit') }}</button>
                </form>
            </div>

            <!-- الجدول يمين -->
            <div class="col-md-6 rtl-table">
                <h4 class="mb-3">{{ __('messages.scheduled_payments') }}</h4>
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('messages.actions') }}</th>
                            <th>{{ __('messages.notes') }}</th>
                            <th>{{ __('messages.amount') }}</th>
                            <th>{{ __('messages.payment_date') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($scheduledPayments as $payment)
                            <tr>
                                <td style="text-align: center;">
                                    <div class="d-flex justify-content-center" style="gap: 16px;">
                                        <a href="{{ route('payments.editScheduledPayment', $payment->id) }}"
                                            class="btn btn-sm btn-warning">
                                            {{ __('messages.edit') }}
                                        </a>
                                        <form action="{{ route('payments.deleteScheduledPayment', $payment->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                {{ __('messages.delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td>{{ $payment->notes }}</td>
                                <td>{{ number_format($payment->amount) }}</td>
                                <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">{{ __('messages.no_payments') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
