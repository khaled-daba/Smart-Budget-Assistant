<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Smart Budget Assistant</title>

    <!-- ✅ Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
    <style>
        body {
            padding-top: 80px;
            background-color: #f8f9fa;
        }

        .navbar {
            background-color: #0c1e3a !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.25rem;
            color: #f0c674 !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand img {
            height: 32px;
        }

        .language-switcher {
            border: 2px solid #0c1e3a;
            border-radius: 0.4rem;
            padding: 0.3rem 0.6rem;
            font-weight: 600;
            background-color: #f0c674;
            color: #1f1f1f;
        }

        .navbar-nav .nav-link {
            color: #ffffff !important;
            font-weight: 500;
            transition: color 0.3s ease;
            padding-top: 6px;
        }

        .navbar-nav .nav-link:hover {
            color: #f0c674 !important;
        }

        .btn-salary {
            background-color: #f0c674;
            color: #1f1f1f;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 0.4rem;
            text-decoration: none;
            transition: background-color 0.3s ease;
            margin-top: 6px;
            display: inline-block;
            min-width: 160px;
            text-align: center;
            white-space: nowrap;
            font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .btn-salary:hover {
            background-color: #e0b85f;
            color: #000000;
        }

        .language-form {
            margin: 0 1rem;
        }

        .dropdown-menu {
            background-color: #ffffff;
            border-radius: 0.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 0.5rem;
            min-width: 220px;
        }

        .dropdown-menu .dropdown-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            font-weight: 500;
            color: #0c1e3a;
            transition: background-color 0.2s ease;
        }

        .dropdown-menu .dropdown-item:hover {
            background-color: #f0c674;
            color: #1f1f1f;
        }

        @media (max-width: 768px) {
            .navbar-container {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

    <header>
        <nav class="navbar navbar-expand-md navbar-dark fixed-top">
            <div class="container-fluid px-4">

                <!-- ✅ اللوجو -->
                <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                    <img src="{{ asset('assets/welcome_banner.png') }}" alt="Logo" style="height:32px;">
                    <span>{{ __('messages.Smart_Budget_Assistant') }}</span>
                </a>

                <!-- ✅ زر collapse للموبايل -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse"
                    aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- ✅ زر اللغة -->
                <form action="{{ route('language.switch') }}" method="POST" class="d-flex align-items-center ms-3">
                    @csrf
                    <select name="locale" onchange="this.form.submit()"
                        class="form-select form-select-sm language-switcher">
                        <option value="ar" {{ app()->getLocale() == 'ar' ? 'selected' : '' }}>العربية</option>
                        <option value="en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>English</option>
                    </select>
                </form>

                <!-- ✅ القائمة الجانبية -->
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <ul
                        class="navbar-nav {{ app()->getLocale() == 'ar' ? 'me-auto' : 'ms-auto' }} mb-2 mb-md-0 align-items-center">
                        @auth
                            <li class="nav-item mx-2">
                                <a href="{{ route('expenses.submit') }}"
                                    class="btn-salary">{{ __('messages.add_expense') }}</a>
                            </li>
                            <li class="nav-item mx-2">
                                <a href="{{ route('salary.Salarypost') }}"
                                    class="btn-salary">{{ __('messages.add_salary') }}</a>
                            </li>
                            <li class="nav-item mx-2">
                                <a href="{{ route('categories.categorypost') }}"
                                    class="btn-salary">{{ __('messages.add_category') }}</a>
                            </li>
                        @endauth

                        @guest
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">{{ __('messages.sign_in') }}</a>
                            </li>
                        @endguest

                        <!-- ✅ زر القائمة المنسدلة (dropdown) -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="menuDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                ☰
                            </a>
                            <ul class="dropdown-menu {{ app()->getLocale() == 'ar' ? 'dropdown-menu-start' : 'dropdown-menu-end' }}"
                                aria-labelledby="menuDropdown">
                                <li>
                                    <a class="dropdown-item" href="{{ route('payments.viewScheduledPayments') }}">
                                        <i class="bi bi-calendar-check"></i> {{ __('messages.Payment_scheduling') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('reports.show') }}">
                                        <i class="bi bi-file-earmark-text"></i> {{ __('messages.Request_a_report') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('savings.showSavings') }}">
                                        <i class="bi bi-wallet2"></i> {{ __('messages.Saving') }}
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right"></i> {{ __('messages.logout') }}
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- ✅ فورم تسجيل الخروج -->
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </header>
    <!-- ✅ Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
