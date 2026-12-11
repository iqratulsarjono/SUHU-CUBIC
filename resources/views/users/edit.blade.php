<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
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
    <h2>Edit User</h2>

    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')

        <label>Nama</label>
        <input name="name" value="{{ old('name', $user->name) }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label>Username</label>
        <input name="username" value="{{ old('username', $user->username) }}" required>
        @error('username') <div class="error">{{ $message }}</div> @enderror

        <label>Password Baru</label>
        <input type="password" name="password"
               placeholder="Kosongkan jika tidak ingin mengubah"
               autocomplete="new-password">
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <label>Konfirmasi Password Baru</label>
        <input type="password" name="password_confirmation" autocomplete="new-password">

        <label>Hak Akses</label>
        <select name="is_admin" required>
            <option value="0" {{ !$user->is_admin ? 'selected' : '' }}>User</option>
            <option value="1" {{ $user->is_admin ? 'selected' : '' }}>Admin</option>
        </select>

        <button type="submit">Update User</button>
        <a href="{{ route('users.index') }}">Kembali</a>
    </form>
</div>
</body>
</html>
