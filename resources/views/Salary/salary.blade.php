<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Add Salary</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #0c1624;
        }

        .form-container {
            background-color: #ffffff;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 420px;
        }

        .form-title {
            font-size: 1.75rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 1.5rem;
            color: #0c1624;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            padding: 0.75rem;
            border-radius: 0.5rem;
            text-align: center;
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #0c1624;
        }

        .form-input {
            width: 100%;
            padding: 0.5rem 0.75rem;
            border: 1px solid #bfa76f;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            outline: none;
        }

        .form-input:focus {
            border-color: #bfa76f;
            box-shadow: 0 0 0 2px rgba(191, 167, 111, 0.3);
        }

        .form-button {
            width: 100%;
            background-color: #bfa76f;
            color: #ffffff;
            font-weight: 600;
            padding: 0.75rem;
            border-radius: 0.5rem;
            transition: background-color 0.3s ease;
        }

        .form-button:hover {
            background-color: #a88f5c;
        }

        .salary-table {
            margin-top: 2rem;
        }

        .table-title {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            color: #0c1624;
        }

        .table {
            width: 100%;
            border-top: 1px solid #ccc;
            font-size: 0.95rem;
        }

        .table th,
        .table td {
            padding: 0.5rem 0;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen text-gray-800">
    @include('include.header')

    <div class="form-container">
        <h2 class="form-title">{{ __('messages.add_salary') }}</h2>


        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('salary.Salary') }}" method="POST">
            @csrf


            <label class="form-label">{{ __('messages.enter_salary') }}</label>

            <input type="number" name="amount" class="form-input" step="0.01" required />

            <label class="form-label">{{ __('messages.notes') }}</label>

            <textarea name="notes" class="form-input" rows="2" placeholder="Optional notes..."></textarea>

            <button type="submit" class="form-button">{{ __('messages.add_salary') }}</button>

        </form>

        <div class="salary-table">

            <h3 class="table-title">{{ __('messages.previous_salaries') }}</h3>

            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('messages.date') }}</th>
                        <th>{{ __('messages.notes') }}</th>
                        <th class="text-right">{{ __('messages.amount') }}</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach ($salaries as $salary)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($salary->date)->format('d/m/Y') }}</td>
                            <td>{{ $salary->notes ?? '-' }}</td>
                            <td class="text-right">{{ number_format($salary->amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
