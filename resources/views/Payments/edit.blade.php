@extends('layouts.auth')

@section('content')
    <div class="container mt-5">
        <h2>{{ __('messages.edit_payment') }}</h2>


        <form method="POST" action="{{ route('payments.updateScheduledPayment', $payment->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="payment_date" class="form-label">{{ __('messages.payment_date') }}</label>
                <input type="date" class="form-control" id="payment_date" name="payment_date"
                    value="{{ $payment->payment_date }}" required>
            </div>

            <div class="mb-3">
                <label for="amount" class="form-label">{{ __('messages.amount') }}</label>
                <input type="number" class="form-control" id="amount" name="amount" value="{{ $payment->amount }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="notes" class="form-label">{{ __('messages.notes') }}</label>
                <textarea class="form-control" id="notes" name="notes" rows="2">{{ $payment->notes }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">{{ __('messages.update') }}</button>
        </form>
    </div>
@endsection
