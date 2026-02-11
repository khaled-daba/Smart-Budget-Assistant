@extends("layouts.login")

@section("style")
<!-- ✅ خط Cairo للوضوح بالعربي -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

<style>
  html, body {
    height: 100%;
    margin: 0;
    background: linear-gradient(135deg, #0f1a2c, #0a1524);
    font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 16px;
    overflow: hidden;
  }

  #welcome-screen {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background-color: #0c1624;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    animation: fadeOut 1s ease-in 4s forwards;
  }

  #welcome-screen img {
    max-width: 750px;
    animation: fadeIn 1.5s ease-out;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
  }

  @keyframes fadeOut {
    from { opacity: 1; visibility: visible; }
    to { opacity: 0; visibility: hidden; }
  }

  #login-form {
    opacity: 0;
    visibility: hidden;
    transition: opacity 1s ease;
  }

  #login-form.show {
    opacity: 1;
    visibility: visible;
  }

  .form-signin {
    max-width: 520px;
    padding: 3rem 2.5rem;
    margin: 0 auto;
    background-color: #ffffff;
    border-radius: 14px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
    text-align: center;
    position: absolute;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
  }

  .form-signin h1 {
    font-weight: 700;
    color: #0f1a2c;
    margin-bottom: 35px;
    font-size: 2rem;
  }

  .form-floating {
    margin-bottom: 20px;
    text-align: left;
  }

  .form-control {
    border-radius: 8px;
    border: 1px solid #bfa76f;
    font-size: 1rem;
    color: #0f1a2c;
    transition: border-color 0.3s ease;
  }

  .form-control:focus {
    border-color: #bfa76f;
    box-shadow: 0 0 0 0.2rem rgba(191, 167, 111, 0.25);
  }

  .toggle-switch {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    margin-bottom: 30px;
    gap: 12px;
    padding-left: 4px;
  }

  .toggle-switch input[type="checkbox"] {
    display: none;
  }

  .toggle-switch label {
    position: relative;
    width: 50px;
    height: 26px;
    background-color: #ccc;
    border-radius: 50px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  .toggle-switch label::after {
    content: "";
    position: absolute;
    top: 3px; left: 3px;
    width: 20px; height: 20px;
    background-color: white;
    border-radius: 50%;
    transition: transform 0.3s ease;
  }

  .toggle-switch input[type="checkbox"]:checked + label {
    background-color: #bfa76f;
  }

  .toggle-switch input[type="checkbox"]:checked + label::after {
    transform: translateX(24px);
  }

  .toggle-switch span {
    font-weight: 500;
    color: #0f1a2c;
    font-size: 0.95rem;
  }

  .btn {
    border-radius: 8px;
    font-size: 1.1rem;
    font-weight: 600;
  }

  .btn-primary {
    background-color: #bfa76f;
    border-color: #bfa76f;
    color: #ffffff;
  }

  .btn-primary:hover {
    background-color: #a88f5c;
    border-color: #a88f5c;
  }

  .btn-outline-primary {
    background-color: #ffffff;
    border-color: #bfa76f;
    color: #bfa76f;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
  }

  .btn-outline-primary:hover {
    background-color: #fdf8f0;
    color: #a88f5c;
  }

  .alert {
    margin-top: 10px;
    font-size: 0.95rem;
  }

  .text-danger {
    display: block;
    margin-top: 5px;
    font-size: 0.875rem;
  }
</style>
@endsection

@section("content")
@php
  $errors = $errors ?? new \Illuminate\Support\MessageBag;
@endphp

<!-- ✅ شاشة الترحيب -->
<div id="welcome-screen">
  <img src="{{ asset('assets/welcome_banner.png') }}" alt="Welcome Banner">
</div>

<!-- ✅ نموذج تسجيل الدخول -->
<div id="login-form">
  <main class="form-signin w-100 m-auto">
    <form method="POST" action="{{ route('login.post') }}">
      @csrf

      <h1 class="h3 mb-3 fw-normal">{{ __('messages.sign_in') }}</h1>

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="form-floating">
        <input name="email" type="email" class="form-control" id="floatingInput"
               placeholder="name@example.com" value="{{ old('email') }}" required autocomplete="email">
        <label for="floatingInput">{{ __('messages.email') }}</label>
        @if ($errors->has('email'))
          <span class="text-danger">{{ $errors->first('email') }}</span>
        @endif
      </div>

      <div class="form-floating">
        <input name="password" type="password" class="form-control" id="floatingPassword"
               placeholder="Password" required autocomplete="current-password">
        <label for="floatingPassword">{{ __('messages.password') }}</label>
        @if ($errors->has('password'))
          <span class="text-danger">{{ $errors->first('password') }}</span>
        @endif
      </div>

      <div class="toggle-switch">
        <input type="checkbox" name="remember" id="rememberToggle">
        <label for="rememberToggle"></label>
        <span>{{ __('messages.remember_me') }}</span>
      </div>

      @if (session()->has("success"))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session("success") }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <div class="d-grid gap-3">
        <button type="submit" class="btn btn-primary w-100 py-2">
          {{ __('messages.sign_in') }}
        </button>

        <a href="{{ route('register') }}" class="btn btn-outline-primary w-100 py-2">
          {{ __('messages.create_account') }}
        </a>
      </div>
    </form>
  </main>
</div>

<!-- ✅ إظهار النموذج بعد الترحيب -->
<script>
  setTimeout(() => {
    document.getElementById('login-form').classList.add('show');
  }, 2000);
</script>
@endsection
