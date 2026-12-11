<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah User</title>
    <style>
        body { font-family: Arial; background: #f3f6fb; padding: 30px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 25px; border-radius: 15px; }
        label { display: block; margin-top: 15px; }
        input, select { width: 100%; box-sizing: border-box; padding: 12px; margin-top: 7px; }
        button, a { display: inline-block; margin-top: 20px; padding: 10px 14px; border: 0; border-radius: 7px; text-decoration: none; }
        button { background: #2563eb; color: white; cursor: pointer; }
        a { background: #ddd; color: #111; }
        .error { color: red; }
    </style>
</head>
<body>
<div class="container">
    <h2>Tambah User</h2>

    <form method="POST" action="{{ route('users.store') }}">
        @csrf

        <label>Nama</label>
        <input name="name" value="{{ old('name') }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label>Username</label>
        <input name="username" value="{{ old('username') }}" required>
        @error('username') <div class="error">{{ $message }}</div> @enderror

        <label>Password</label>
        <input type="password" name="password" required autocomplete="new-password">
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation" required autocomplete="new-password">

        <label>Hak Akses</label>
        <select name="is_admin" required>
            <option value="0">User</option>
            <option value="1">Admin</option>
        </select>

        <button type="submit">Simpan User</button>
        <a href="{{ route('users.index') }}">Kembali</a>
    </form>
</div>
</body>
</html>
