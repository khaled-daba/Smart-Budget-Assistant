@extends('layouts.auth')

@section('content')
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
            justify-content: space-between;
        }

        .left-form,
        .right-table {
            flex: 1 1 45%;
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
            padding: 0.5rem 1.2rem;
            border-radius: 0.4rem;
            border: none;
            transition: background-color 0.3s ease;
            margin-top: 1rem;
        }

        .btn-add:hover {
            background-color: #e0b85f;
            color: #000000;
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

        .btn-delete {
            background-color: #dc3545;
            color: #fff;
            font-weight: 600;
            border: none;
            padding: 0.3rem 0.8rem;
            border-radius: 0.3rem;
            transition: background-color 0.3s ease;
        }

        .btn-delete:hover {
            background-color: #c82333;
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
    <div class="container py-4">
        <!-- عنوان الصفحة -->
        <h2 class="page-title">{{ __('messages.add_category') }}</h2>
        <div class="divider"></div>

        <!-- تقسيم الصفحة -->
        <div class="main-section">
            <!-- القسم اليسار: النموذج -->
            <div class="left-form">
                <!-- ✅ عرض الرسائل -->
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

                <form action="{{ route('categories.categorypost') }}" method="POST">
                    @csrf
                    <label for="name" class="form-label">{{ __('messages.category_name') }}</label>
                    <input type="text" name="name" id="name" class="form-control"
                        placeholder="{{ __('messages.category_placeholder') }}" required>
                    <button type="submit" class="btn btn-add">{{ __('messages.add') }}</button>
                </form>
            </div>

            <!-- القسم اليمين: الجدول -->
            <div class="right-table">
                <h5 class="mb-3">{{ __('messages.your_categories') }}</h5>
                @if ($categories->count())
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('messages.category_name') }}</th>
                                    <th>{{ __('messages.action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $index => $category)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $category->name }}</td>
                                        <td>
                                            <form action="{{ route('categories.DeleteCategory', $category->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-delete">{{ __('messages.delete') }}</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="no-data">{{ __('messages.no_categories') }}</p>
                @endif
            </div>
        </div>
    </div>
@endsection
