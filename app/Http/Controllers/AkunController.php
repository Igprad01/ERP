<?php

namespace App\Http\Controllers;

use App\Http\Requests\akunRequest;
use App\Models\Role;
use App\Models\User;

class AkunController extends Controller
{
    public function index()
    {
        $users = User::with('role')->orderBy('name')->get();

        return view('Pengaturan.Akun.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();

        return view('Pengaturan.Akun.tambah', compact('roles'));
    }

    public function store(akunRequest $request)
    {
        User::create($request->validated());

        return redirect()->route('akun')->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        $roles = Role::orderBy('name')->get();

        return view('Pengaturan.Akun.edit', compact('user', 'roles'));
    }

    public function update(akunRequest $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validated();

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('akun')->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->route('akun')->with('success', 'Akun berhasil dihapus.');
    }
}
