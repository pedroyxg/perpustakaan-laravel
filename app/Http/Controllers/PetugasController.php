<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Pengelolaan akun petugas (khusus admin). */
class PetugasController extends Controller
{
    public function index()
    {
        $petugas = User::where('role', User::ROLE_PETUGAS)->orderBy('name')->paginate(10);

        return view('petugas.index', compact('petugas'));
    }

    public function create()
    {
        return view('petugas.form', ['petugas' => new User()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create($data + ['role' => User::ROLE_PETUGAS]);

        return redirect()->route('petugas.index')->with('success', 'Petugas berhasil ditambahkan.');
    }

    public function edit(User $petugas)
    {
        abort_unless($petugas->role === User::ROLE_PETUGAS, 404);

        return view('petugas.form', compact('petugas'));
    }

    public function update(Request $request, User $petugas): RedirectResponse
    {
        abort_unless($petugas->role === User::ROLE_PETUGAS, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($petugas->id)],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $petugas->update($data);

        return redirect()->route('petugas.index')->with('success', 'Data petugas berhasil diperbarui.');
    }

    public function destroy(User $petugas): RedirectResponse
    {
        abort_unless($petugas->role === User::ROLE_PETUGAS, 404);

        $petugas->delete();

        return redirect()->route('petugas.index')->with('success', 'Petugas berhasil dihapus.');
    }
}
