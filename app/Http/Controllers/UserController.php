<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Tampilkan form register
    public function register()
    {
        return view('register');
    }

    // Tampilkan form login
    public function login()
    {
        return view('login');
    }

    // Proses register
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('users', 'name')],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:3'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Proses login
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'name' => ['required', 'string'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            session(['role' => Auth::user()->role ?? 'user']);
            return redirect('/dashboard/rumahsakit')->with('success', 'Log In berhasil. Selamat datang.');
        }

        return back()->with('warning', 'Email atau password salah.')->withInput();
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->forget('role');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // List semua user (admin)
    public function indexAdmin()
    {
        $user_array = User::all();
        return view('admin.user.index', compact('user_array'));
    }

    // Show detail user
    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.show', compact('user'));
    }

    // Halaman edit user
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    // Update user
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('users', 'name')->ignore($id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
        ]);

        $user = User::findOrFail($id);
        $user->update($validated);

        return redirect('/dashboard/user')->with('success', 'User berhasil diubah');
    }

    // Hapus user
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect('/dashboard/user')->with('success', 'User berhasil dihapus');
    }
}
