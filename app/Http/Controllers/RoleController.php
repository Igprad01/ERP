<?php

namespace App\Http\Controllers;

use App\Http\Requests\roleRequest;
use App\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('users')->orderBy('name')->get();

        return view('Pengaturan.Role.index', compact('roles'));
    }

    public function create()
    {
        return view('Pengaturan.Role.tambah');
    }

    public function store(roleRequest $request)
    {
        Role::create($request->validated());

        return redirect()->route('role')->with('success', 'Role berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $role = Role::findOrFail($id);

        return view('Pengaturan.Role.edit', compact('role'));
    }

    public function update(roleRequest $request, string $id)
    {
        $role = Role::findOrFail($id);

        $role->update($request->validated());

        return redirect()->route('role')->with('success', 'Role berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $role = Role::findOrFail($id);

        if ($role->users()->exists()) {
            return back()->with('error', 'Role masih dipakai akun lain, tidak bisa dihapus.');
        }

        $role->delete();

        return redirect()->route('role')->with('success', 'Role berhasil dihapus.');
    }
}
