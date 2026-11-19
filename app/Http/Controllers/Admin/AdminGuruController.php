<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminGuruController extends Controller
{
    public function index()
    {
        $gurus = User::guru()->orderBy('name')->get();

        return view('admin.guru.index', compact('gurus'));
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'guru',
            'status' => 'aktif',
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.guru.index')->with('success', 'Akun guru berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $this->pastikanGuru($user);

        return view('admin.guru.edit', ['user' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $this->pastikanGuru($user);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->status = $validated['status'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.guru.index')->with('success', 'Akun guru berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->pastikanGuru($user);

        $user->delete();

        return redirect()->route('admin.guru.index')->with('success', 'Akun guru berhasil dihapus.');
    }

    // Pengaman: halaman ini hanya boleh mengelola akun berole guru
    private function pastikanGuru(User $user): void
    {
        if ($user->role !== 'guru') {
            abort(403, 'Akun ini bukan akun guru.');
        }
    }
}