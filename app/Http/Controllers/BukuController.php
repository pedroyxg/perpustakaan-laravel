<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $buku = Buku::cari($request->q)->orderBy('judul')->paginate(10)->withQueryString();

        return view('buku.index', compact('buku'));
    }

    /** Katalog read-only untuk semua pengguna yang login. */
    public function katalog(Request $request)
    {
        $buku = Buku::cari($request->q)->orderBy('judul')->paginate(12)->withQueryString();

        return view('buku.katalog', compact('buku'));
    }

    public function create()
    {
        return view('buku.form', ['buku' => new Buku(['stok' => 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Buku::create($this->validated($request));

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        return view('buku.form', compact('buku'));
    }

    public function update(Request $request, Buku $buku): RedirectResponse
    {
        $buku->update($this->validated($request, $buku));

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku): RedirectResponse
    {
        if ($buku->peminjamans()->exists()) {
            return back()->with('error', 'Buku tidak dapat dihapus karena sudah memiliki riwayat peminjaman.');
        }

        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }

    private function validated(Request $request, ?Buku $buku = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('bukus', 'kode')->ignore($buku?->id)],
            'judul' => ['required', 'string', 'max:255'],
            'pengarang' => ['required', 'string', 'max:255'],
            'penerbit' => ['nullable', 'string', 'max:255'],
            'tahun_terbit' => ['nullable', 'integer', 'between:1900,'.date('Y')],
            'kategori' => ['required', 'string', 'max:50'],
            'rak' => ['nullable', 'string', 'max:20'],
            'stok' => ['required', 'integer', 'min:0', 'max:10000'],
        ]);
    }
}
