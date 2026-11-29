<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $anggota = Anggota::with('user')
            ->when($request->q, function ($query, $q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama', 'like', "%{$q}%")
                        ->orWhere('nomor_anggota', 'like', "%{$q}%")
                        ->orWhere('telepon', 'like', "%{$q}%");
                });
            })
            ->orderBy('nama')->paginate(10)->withQueryString();

        return view('anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('anggota.form', [
            'anggota' => new Anggota(['status' => 'aktif', 'tgl_daftar' => today()]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['nama'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => User::ROLE_ANGGOTA,
            ]);

            Anggota::create([
                'user_id' => $user->id,
                'nomor_anggota' => Anggota::nomorBerikutnya(),
                'nama' => $data['nama'],
                'telepon' => $data['telepon'] ?? null,
                'alamat' => $data['alamat'] ?? null,
                'status' => $data['status'],
                'tgl_daftar' => today(),
            ]);
        });

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(Anggota $anggota)
    {
        $anggota->load('user');

        return view('anggota.form', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($anggota->user_id)],
            'password' => ['nullable', 'string', 'min:8'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        DB::transaction(function () use ($data, $anggota) {
            $anggota->update([
                'nama' => $data['nama'],
                'telepon' => $data['telepon'] ?? null,
                'alamat' => $data['alamat'] ?? null,
                'status' => $data['status'],
            ]);

            if ($anggota->user) {
                $akun = ['name' => $data['nama'], 'email' => $data['email']];
                if (! empty($data['password'])) {
                    $akun['password'] = $data['password'];
                }
                $anggota->user->update($akun);
            }
        });

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota): RedirectResponse
    {
        if ($anggota->peminjamans()->exists()) {
            return back()->with('error', 'Anggota tidak dapat dihapus karena memiliki riwayat peminjaman. Ubah status menjadi nonaktif.');
        }

        DB::transaction(function () use ($anggota) {
            $user = $anggota->user;
            $anggota->delete();
            $user?->delete();
        });

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil dihapus.');
    }
}
