<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - Laundry Kiloan</title>
  <style>
    body{font-family:Arial;margin:40px}
    .card{max-width:420px;margin:auto;padding:20px;border:1px solid #ddd;border-radius:10px}
    input,select,textarea{width:100%;padding:10px;margin:6px 0}
    button{padding:10px 14px}
    .err{color:#b00020}
    .ok{color:#0a7}
  </style>
</head>
<body>
  <div class="card">
    <h2>Login</h2>

    @if(session('error')) <div class="err">{{ session('error') }}</div> @endif
    @if(session('success')) <div class="ok">{{ session('success') }}</div> @endif

    <form method="post" action="/login">
      @csrf
      <label>Email</label>
      <input name="email" type="email" value="{{ old('email') }}" required>

      <label>Password</label>
      <input name="password" type="password" required>

      <button type="submit">Login</button>
    </form>

    <p>Belum punya akun? <a href="/register">Register</a></p>
  </div>
</body>
</html>