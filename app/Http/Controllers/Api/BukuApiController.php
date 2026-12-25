<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BukuApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $buku = Buku::query()
            ->join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
            ->select('buku.*', 'kategori.nama_kategori')
            ->orderBy('buku.kd_buku')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Data buku berhasil diambil.',
            'data' => $buku,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kd_buku' => ['required', 'string', 'max:10', 'unique:buku,kd_buku'],
            'judul_buku' => ['required', 'string', 'max:150'],
            'tahun_terbit' => ['required', 'digits:4', 'integer', 'min:1901', 'max:'.(date('Y') + 1)],
            'kd_kategori' => ['required', 'string', 'exists:kategori,kd_kategori'],
        ]);

        $buku = Buku::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data buku berhasil ditambahkan.',
            'data' => $buku,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $buku = Buku::query()
            ->join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
            ->select('buku.*', 'kategori.nama_kategori')
            ->where('buku.kd_buku', $id)
            ->first();

        if (! $buku) {
            return response()->json([
                'status' => false,
                'message' => 'Data buku tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $buku,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $buku = Buku::find($id);

        if (! $buku) {
            return response()->json([
                'status' => false,
                'message' => 'Data buku tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'judul_buku' => ['required', 'string', 'max:150'],
            'tahun_terbit' => ['required', 'digits:4', 'integer', 'min:1901', 'max:'.(date('Y') + 1)],
            'kd_kategori' => ['required', 'string', 'exists:kategori,kd_kategori'],
        ]);

        $buku->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data buku berhasil diperbarui.',
            'data' => $buku,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $buku = Buku::find($id);

        if (! $buku) {
            return response()->json([
                'status' => false,
                'message' => 'Data buku tidak ditemukan.',
            ], 404);
        }

        $buku->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data buku berhasil dihapus.',
        ]);
    }
}
