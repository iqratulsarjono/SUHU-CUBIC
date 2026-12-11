<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                'unique:users,username',
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'is_admin' => ['required', 'boolean'],
        ]);

        User::create($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil dibuat.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_admin' => ['required', 'boolean'],
        ]);

        // Lindungi Admin terakhir.
        if (
            $user->is_admin &&
            (int) $validated['is_admin'] === 0 &&
            User::where('is_admin', true)->count() <= 1
        ) {
            return back()->withErrors([
                'user' => 'Admin terakhir tidak dapat diubah menjadi User.',
            ]);
        }
        // Username Super Admin tidak boleh diubah.
        if (
            $user->isSuperAdmin() &&
            $validated['username'] !== config('app.super_admin_username')
        ) {
            return back()->withErrors([
                'username' => 'Username Super Admin tidak boleh diubah.',
            ]);
        }
        // Super Admin tidak boleh diturunkan menjadi User biasa.
        if (
            $user->isSuperAdmin() &&
            (int) $validated['is_admin'] !== 1
        ) {
            return back()->withErrors([
                'user' => 'Hak akses Super Admin tidak boleh diturunkan.',
            ]);
        }
        $user->name = $validated['name'];
        $user->username = $validated['username'];
        $user->is_admin = $validated['is_admin'];

        // Password hanya diperbarui jika diisi.
        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        // Tidak boleh menghapus akun yang sedang login.
        if ($request->user()->id === $user->id) {
            return back()->withErrors([
                'user' => 'Anda tidak dapat menghapus akun sendiri.',
            ]);
        }

        // Tidak boleh menghapus Admin terakhir.
        if (
            $user->is_admin &&
            User::where('is_admin', true)->count() <= 1
        ) {
            return back()->withErrors([
                'user' => 'Admin terakhir tidak dapat dihapus.',
            ]);
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
