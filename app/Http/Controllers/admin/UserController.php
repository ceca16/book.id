<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $role = request('role');

        $query = User::query()
            ->orderByRaw("FIELD(role, 'admin', 'petugas', 'user')")
            ->latest();

        if (in_array($role, ['user', 'petugas'], true)) {
            $query->where('role', $role);
        } else {
            $role = 'all';
            $query->whereIn('role', ['user', 'petugas']);
        }

        $users = $query->paginate(10)->withQueryString();

        return view('admin.datauser', compact('users', 'role'));
    }

    public function destroy(User $user)
    {
        // Tidak bisa menghapus admin dan petugas
        if ($user->role === 'admin' || $user->role === 'petugas') {
            return back()->with('error', 'Tidak bisa menghapus user dengan role admin atau petugas');
        }

        $user->delete();
        return back()->with('success', 'User berhasil dihapus');
    }

    public function edit(User $user)
    {
        return view('admin.edit-user', compact('user'));
    }

    public function createPetugas()
    {
        return view('admin.create-petugas');
    }

    public function storePetugas(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'petugas',
        ]);

        return redirect()->route('admin.datauser', ['role' => 'petugas'])
            ->with('success', 'Akun petugas berhasil ditambahkan');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => 'required|in:user,petugas,admin',
        ]);

        $user->update($validated);
        return redirect()->route('admin.datauser')->with('success', 'Role user berhasil diubah');
    }
}
