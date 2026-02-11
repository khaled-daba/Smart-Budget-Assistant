@extends("Layouts.login")

@section("style")
<style>
html, body {
    height: 100%;
    margin: 0;
    background: linear-gradient(135deg, #13263b, #1a2f48);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    position: relative;
}

.back-btn {
    position: absolute;
    top: 30px;
    left: 30px;
    z-index: 10;
    font-size: 0.95rem;
    padding: 8px 16px;
    border: 1px solid #bfa76f;
    background-color: #ffffff;
    color: #bfa76f;
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.back-btn:hover {
    background-color: #bfa76f;
    color: #ffffff;
}

.form-signin {
    max-width: 520px;
    width: 90%;
    padding: 2.5rem;
    background-color: #ffffff;
    border-radius: 14px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
    text-align: center;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

.form-signin h1 {
    font-weight: 600;
    color: #0c1624;
    margin-bottom: 30px;
}

.form-floating {
    margin-bottom: 20px;
    text-align: left;
}

.form-control {
    width: 100%;
    padding: 0.75rem 1rem;
    font-size: 1rem;
    border-radius: 8px;
    border: 1px solid #bfa76f;
    transition: border-color 0.3s ease;
}

.form-control:focus {
    border-color: #bfa76f;
    box-shadow: 0 0 0 0.2rem rgba(191, 167, 111, 0.25);
}

.btn-primary {
    background-color: #bfa76f;
    border-color: #bfa76f;
    font-size: 1rem;
    border-radius: 8px;
    color: #ffffff;
    padding: 0.75rem;
    width: 100%;
    transition: background-color 0.3s ease;
}

.btn-primary:hover {
    background-color: #a88f5c;
    border-color: #a88f5c;
}

.text-body-secondary {
    color: #6c757d;
}

.alert {
    margin-top: 15px;
}

.text-danger {
    display: block;
    margin-top: 5px;
    font-size: 0.875rem;
}

.hint {
    font-size: 0.85rem;
    color: #6c757d;
    margin-top: 4px;
    display: block;
}
</style>
@endsection

@section("content")

<a href="{{ route('login') }}" class="back-btn">
    ← Back to log in
</a>

<main class="form-signin w-100 m-auto">
    <form method="POST" action="{{ route('register.post') }}">
        @csrf

        <h1 class="h3 mb-3 fw-normal">Create Your Account</h1>

        <div class="form-floating">
            <input name="fullname" type="text" class="form-control" id="floatingFullname" placeholder="Enter name" required>
            <label for="floatingFullname">Full name</label>
            @error('fullname')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-floating">
            <input name="email" type="email" class="form-control" id="floatingEmail" placeholder="@gmail.com" required>
            <label for="floatingEmail">Email address</label>
            @error('email')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <small class="hint">يجب أن ينتهي البريد بـ @gmail.com</small>
        </div>

        <div class="form-floating">
            <input name="password" type="password" class="form-control" id="floatingPassword"
            placeholder="Password" required
            onfocus="this.placeholder=''" onblur="this.placeholder='يجب أن تكون أكثر من 6 حروف'">
            <label for="floatingPassword">Password</label>
            @error('password')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <small class="hint">يجب أن تكون كلمة السر أكثر من 6 حروف</small>
        </div>

        @if (session()->has("success"))
            <div class="alert alert-success">
                {{ session()->get("success") }}
            </div>
        @endif

        @if (session("error"))
            <div class="alert alert-danger">
                {{ session("error") }}
            </div>
        @endif

        <div class="d-grid gap-3 mt-4">
            <button type="submit" class="btn btn-primary fw-bold">
                Register
            </button>
        </div>

        <p class="mt-5 mb-3 text-body-secondary">&copy; 2025</p>
    </form>
</main>
@endsection
