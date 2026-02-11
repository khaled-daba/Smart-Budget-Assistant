@extends('layouts.auth')

@section('style')
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        h2 {
            color: #0c1e3a;
            font-weight: bold;
            border-bottom: 2px solid #bfa76f;
            padding-bottom: 0.5rem;
            margin-bottom: 2rem;
        }

        label {
            font-weight: 600;
            color: #0c1e3a;
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-select,
        .form-control {
            border-radius: 0.5rem;
            border: 1px solid #bfa76f;
            box-shadow: none;
            transition: border-color 0.3s ease;
        }

        .form-select:focus,
        .form-control:focus {
            border-color: #bfa76f;
            box-shadow: 0 0 0 2px rgba(191, 167, 111, 0.25);
        }

        .btn-primary {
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

        .btn-primary:hover {
            background-color: #e0b85f;
            color: #000000;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        table {
            border-radius: 0.5rem;
            overflow: hidden;
        }

        .table th {
            background-color: #e9ecef;
            color: #0c1e3a;
            font-weight: 600;
            text-align: center;
        }

        .table td {
            text-align: center;
            vertical-align: middle;
        }

        .text-muted {
            color: #6c757d !important;
        }
    </style>
@endsection

@section('content')
    <div class="container mt-5">
        <h2 class="mb-4">{{ __('messages.custom_report') }}</h2>

        <form method="GET" action="{{ route('reports.generate') }}">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label>{{ __('messages.report_type') }}</label>
                    <select name="type" class="form-select" id="reportType" onchange="toggleDateFields()" required>
                        <option value="daily">{{ __('messages.daily') }}</option>
                        <option value="weekly">{{ __('messages.weekly') }}</option>
                        <option value="monthly">{{ __('messages.monthly') }}</option>
                    </select>
                </div>

                <div class="col-md-4" id="dailyField">
                    <label>{{ __('messages.select_day') }}</label>
                    <input type="date" name="date" class="form-control">
                </div>

                <div class="col-md-4" id="weeklyField" style="display:none;">
                    <label>{{ __('messages.select_week_start') }}</label>
                    <input type="date" name="week_start" class="form-control">
                </div>

                <div class="col-md-4" id="monthlyField" style="display:none;">
                    <label>{{ __('messages.select_month') }}</label>
                    <select name="month" class="form-select">
                        @for ($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}">
                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class=" btn-primary w-100">{{ __('messages.generate_report') }}</button>
                </div>
            </div>
        </form>

        @isset($items)
            <table class="table table-bordered mt-4">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('messages.category') }}</th>
                        <th>{{ __('messages.price') }}</th>
                        <th>{{ __('messages.date') }}</th>
                        <th>{{ __('messages.notes') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>{{ $item->title ?? '___' }}</td>
                            <td>{{ number_format($item->amount) }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->date)->format('d/m/Y') }}</td>
                            <td>{{ $item->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">{{ __('messages.no_data') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @endisset
    </div>

    <script>
        function toggleDateFields() {
            const type = document.getElementById('reportType').value;
            document.getElementById('dailyField').style.display = (type === 'daily') ? 'block' : 'none';
            document.getElementById('weeklyField').style.display = (type === 'weekly') ? 'block' : 'none';
            document.getElementById('monthlyField').style.display = (type === 'monthly') ? 'block' : 'none';
        }

        document.addEventListener('DOMContentLoaded', toggleDateFields);
    </script>
@endsection
