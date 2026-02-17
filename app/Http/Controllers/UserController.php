<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Models\LogAktivitas;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
{
    // 1. Validasi yang disesuaikan
    $request->validate([
        'name'     => 'required|string|max:255',
        'username' => 'required|string|unique:users,username',
        'password' => 'required|min:3', // Sesuai contoh kamu yang pakai "123"
        'role'     => 'required|in:admin,petugas,owner',
    ]);

    // 2. Simpan Data
    User::create([
        'name'         => $request->name,
        'username'     => $request->username,
        'password'     => bcrypt($request->password), // Enkripsi password
        'role'         => $request->role,
        'status_aktif' => $request->has('status_aktif') ? $request->status_aktif : true,
    ]);

    if(Auth::check()){
    LogAktivitas::create([
        'user_id' => Auth::id(),
        'aktivitas' => 'Menambahkan user baru'
    ]);
}

    // 3. Redirect
    return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan!');
}

    public function edit(User $user)
    {
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string',
            'role'     => ['required', Rule::in(['admin', 'petugas', 'owner'])],
        ]);

        $data = [
            'name'         => $request->name,
            'username'     => $request->username,
            'role'         => $request->role,
            'status_aktif' => $request->has('status_aktif'),
        ];

        // Update password hanya jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}