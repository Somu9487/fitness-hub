<!DOCTYPE html>
<html>
<head>
    <title>Login - GymPro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #111827;
        }
        .login-card {
            width: 350px;
            border-radius: 10px;
        }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center vh-100">

<form method="POST" action="/login" class="card p-4 shadow login-card">
    @csrf

    <h4 class="mb-3 text-center">🏋️ GymPro Login</h4>

    {{-- ✅ ERROR (CORRECT WAY) --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- ✅ EMAIL --}}
    <input 
        type="email" 
        name="email" 
        class="form-control mb-2" 
        placeholder="Enter Email"
        value="{{ old('email') }}"
        required
    >

    {{-- ✅ PASSWORD --}}
    <input 
        type="password" 
        name="password" 
        class="form-control mb-3" 
        placeholder="Enter Password"
        required
    >

    {{-- ✅ BUTTON --}}
    <button class="btn btn-dark w-100">Login</button>

</form>

</body>
</html>