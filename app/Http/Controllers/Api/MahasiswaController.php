<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */

public function cetak()
{
    $mahasiswas = Mahasiswa::all();
    $pdf = Pdf::loadView('mahasiswa.cetak', compact('mahasiswas'));
    return $pdf->download('data-mahasiswa.pdf');
}

    public function index()
    {
        $mahasiswa = Mahasiswa::all();
        return response()->json([
            'success' => true,
            'data' => $mahasiswa
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'nim' => 'required|unique:mahasiswa,nim',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_mahasiswa' => 'required',
            'alamat' => 'required',
        ]);

        if ($request->hasFile('image')) {
            $validate['image'] = $request->file('image')->store('mahasiswa', 'public');
        }

        $mahasiswa = Mahasiswa::create($validate);

        return response()->json([
            'success' => true,
            'message' => 'Mahasiswa created',
            'data' => $mahasiswa,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $mahasiswa = Mahasiswa::find($id);
        if (!$mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'Mahasiswa not found'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => $mahasiswa
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::find($id);

        // Jika ID tidak ditemukan
        if (!$mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'Mahasiswa not found',
            ], 404);
        }

        // Validasi (Tidak wajib semua terisi)
        $validate = $request->validate([
            'nim' => 'nullable|unique:mahasiswa,nim,' . $id,
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_mahasiswa' => 'nullable',
            'alamat' => 'nullable',
        ]);

        // Jika upload gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($mahasiswa->image) {
                Storage::disk('public')->delete($mahasiswa->image);
            }
            // Upload baru
            $validate['image'] = $request->file('image')->store('mahasiswa', 'public');
        }

        // Update data
        $mahasiswa->update($validate);

        return response()->json([
            'success' => true,
            'message' => 'Mahasiswa updated',
            'data' => $mahasiswa,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'Mahasiswa not found',
            ], 404);
        }

        if ($mahasiswa->image && Storage::disk('public')->exists($mahasiswa->image)) {
            Storage::disk('public')->delete($mahasiswa->image);
        }

        $mahasiswa->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mahasiswa deleted'
        ]);
    }
}