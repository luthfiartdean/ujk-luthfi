<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register - Laundry Kiloan</title>
  <style>
    body{font-family:Arial;margin:40px}
    .card{max-width:420px;margin:auto;padding:20px;border:1px solid #ddd;border-radius:10px}
    input{width:100%;padding:10px;margin:6px 0}
    button{padding:10px 14px}
    .err{color:#b00020}
  </style>
</head>
<body>
  <div class="card">
    <h2>Register</h2>

    @if(session('error')) <div class="err">{{ session('error') }}</div> @endif

    <form method="post" action="/register">
      @csrf
      <label>Nama</label>
      <input name="name" value="{{ old('name') }}" required>

      <label>Email</label>
      <input name="email" type="email" value="{{ old('email') }}" required>

      <label>Password</label>
      <input name="password" type="password" required>

      <button type="submit">Register</button>
    </form>

    <p>Sudah punya akun? <a href="/login">Login</a></p>
  </div>
</body>
</html>