<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $buku = Buku::query()
            ->join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
            ->select('buku.*', 'kategori.nama_kategori')
            ->orderBy('buku.kd_buku')
            ->get();

        return view('buku.index', compact('buku'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $kategori = Kategori::query()->orderBy('kd_kategori')->get();

        return view('buku.create', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kd_buku' => ['required', 'string', 'max:10', 'unique:buku,kd_buku'],
            'judul_buku' => ['required', 'string', 'max:150'],
            'tahun_terbit' => ['required', 'digits:4', 'integer', 'min:1901', 'max:'.(date('Y') + 1)],
            'kd_kategori' => ['required', 'string', 'exists:kategori,kd_kategori'],
        ]);

        Buku::create($validated);

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): RedirectResponse
    {
        return redirect()->route('buku.edit', $id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $buku = Buku::findOrFail($id);
        $kategori = Kategori::query()->orderBy('kd_kategori')->get();

        return view('buku.edit', compact('buku', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $buku = Buku::findOrFail($id);

        $validated = $request->validate([
            'judul_buku' => ['required', 'string', 'max:150'],
            'tahun_terbit' => ['required', 'digits:4', 'integer', 'min:1901', 'max:'.(date('Y') + 1)],
            'kd_kategori' => ['required', 'string', 'exists:kategori,kd_kategori'],
        ]);

        $buku->update($validated);

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }
}
