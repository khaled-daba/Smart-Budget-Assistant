@extends('Layouts.auth')

@section('title', 'Home')

@section('style')
    <style>
        .dashboard-title {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            color: #0c1e3a;
            margin-bottom: 1rem;
            position: relative;
        }

        .summary-boxes {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .summary-box {
            flex: 1 1 30%;
            background-color: #eff0f3;
            border: 2px solid #0c1e3a;
            border-radius: 0.5rem;
            padding: 1rem;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .summary-box h4 {
            font-size: 1.2rem;
            color: #0c1e3a;
            margin-bottom: 0.5rem;
        }

        .summary-box p {
            font-size: 1.4rem;
            font-weight: 600;
            color: #1f1f1f;
        }

        .low-balance {
            background-color: #f8d7da !important;
            color: #842029 !important;
            border-color: #842029 !important;
        }

        .table-section {
            margin-bottom: 2rem;
        }

        .table-section h5 {
            color: #0c1e3a;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .table {
            background-color: #ffffff;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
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

        .d-flex.gap-2 {
            justify-content: center;
            gap: 12px;
        }

        .notification-button {
            position: absolute;
            top: 30px;
            z-index: 1050;
            background-color: #0c1e3a;
            color: #f0c674;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }

        /* لما تكون الصفحة RTL (عربي) */
        [dir="rtl"] .notification-button {
            right: 0px;
            left: auto;
        }

        /* لما تكون الصفحة LTR (إنجليزي) */
        [dir="ltr"] .notification-button {
            left: 0px;
            right: auto;
        }

        .badge {
            font-size: 0.75rem;
            padding: 0.3rem 0.6rem;
            border-radius: 50%;
            font-weight: 600;
            position: absolute;
            top: -5px;
            right: -5px;
        }

        .bg-danger {
            background-color: #dc3545;
            color: #fff;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            backdrop-filter: blur(5px);
            background-color: rgba(0, 0, 0, 0.3);
            z-index: 1040;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .overlay-content {
            background-color: #fff;
            border-radius: 0.5rem;
            padding: 1.5rem;
            max-width: 900px;
            width: 100%;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            overflow-y: auto;
            max-height: 90vh;
        }

        .overlay h5 {
            color: #0c1e3a;
            font-weight: 700;
            margin-bottom: 1rem;
            text-align: center;
        }

        .close-overlay {
            position: absolute;
            top: 25px;
            right: 30px;
            font-size: 1.8rem;
            color: #f0c674;
            cursor: pointer;
            z-index: 1051;
        }

        .alert {
            padding: .75rem 1rem;
            border-radius: .5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            text-align: center;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #842029;
        }
    </style>
@endsection

@section('content')
    <div class="container py-4 position-relative">
        <!-- زر الجرس مع Badge -->
        <button class="notification-button" onclick="toggleOverlay()">
            🔔
            @if ($upcomingCount > 0)
                <span class="badge bg-danger">{{ $upcomingCount }}</span>
            @endif
        </button>

        <!-- العنوان -->
        <div class="dashboard-title">
            {{ __('messages.welcome') }}
        </div>

        <!-- الصناديق الملخصة -->
        <div class="summary-boxes">
            <div class="summary-box">
                <h4>{{ __('messages.total_salary') }}</h4>
                <p>{{ number_format(session('totalSalary'), 2) }} SYP</p>
            </div>
            <div class="summary-box">
                <h4>{{ __('messages.total_expenses') }}</h4>
                <p>{{ number_format(session('totalExpenses'), 2) }} SYP</p>
            </div>

            @php
                $balance = session('balance');
                $balanceClass = $balance < 50000 ? 'summary-box low-balance' : 'summary-box';
            @endphp

            <div class="{{ $balanceClass }}">
                <h4>{{ __('messages.remaining_balance') }}</h4>
                <p>{{ number_format($balance, 2) }} SYP</p>
            </div>
        </div>

        <!-- جدول مصاريف اليوم -->
        <div class="table-section">
            <h5>{{ __('messages.today_expenses') }}</h5>
            @if ($todayExpenses->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('messages.date') }}</th>
                                <th>{{ __('messages.title') }}</th>
                                <th>{{ __('messages.notes') }}</th>
                                <th>{{ __('messages.amount') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($todayExpenses as $index => $expense)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ \Carbon\Carbon::parse($expense->date)->format('d/m/Y') }}</td>
                                    <td>{{ $expense->title }}</td>
                                    <td>{{ $expense->notes ?? '-' }}</td>
                                    <td>{{ number_format($expense->amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="no-data">{{ __('messages.no_expenses_today') }}</p>
            @endif
        </div>
    </div>

    <!-- Overlay للدفعات المجدولة -->
    <div id="scheduledPaymentsOverlay" class="overlay">
        <span class="close-overlay" onclick="toggleOverlay()">×</span>
        <div class="overlay-content">
            <h5>{{ __('messages.scheduled_payments') }}</h5>

            <!-- رسالة تنبيه إذا في دفعات قريبة -->
            @if ($upcomingCount > 0)
                <div class="alert alert-danger">
                    {{ __('messages.you_have_upcoming_payments', ['count' => $upcomingCount]) }}
                </div>
            @endif

            <!-- جدول الدفعات المجدولة -->
            @if ($scheduledPayments->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th>{{ __('messages.actions') }}</th>
                                <th>{{ __('messages.notes') }}</th>
                                <th>{{ __('messages.amount') }}</th>
                                <th>{{ __('messages.payment_date') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($scheduledPayments as $payment)
                                <tr>
                                    <td>
                                        <div class="d-flex gap-2 justify-content-center">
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
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="no-data">{{ __('messages.no_payments') }}</p>
            @endif
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function toggleOverlay() {
            const overlay = document.getElementById('scheduledPaymentsOverlay');
            overlay.style.display = (overlay.style.display === 'flex') ? 'none' : 'flex';
        }
    </script>
@endsection
