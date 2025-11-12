<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua tipe kamar.
     */
    public function index()
    {
        $roomTypes = RoomType::latest()->paginate(10);
        return view('admin.room-types.index', compact('roomTypes'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah tipe kamar baru.
     */
    public function create()
    {
        return view('admin.room-types.create');
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan tipe kamar baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255|unique:room_types,name',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        // Simpan data tipe kamar
        RoomType::create($request->all());

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('admin.room-types.index')->with('success', 'Tipe kamar berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit tipe kamar.
     */
    public function edit(RoomType $roomType)
    {
        // Laravel otomatis mencari RoomType berdasarkan ID dari URL
        return view('admin.room-types.edit', compact('roomType'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data tipe kamar di database.
     */
    public function update(Request $request, RoomType $roomType)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255|unique:room_types,name,' . $roomType->id,
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        // Update data tipe kamar
        $roomType->update($request->all());

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('admin.room-types.index')->with('success', 'Tipe kamar berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus tipe kamar dari database.
     */
    public function destroy(RoomType $roomType)
    {
        // Hapus data tipe kamar
        $roomType->delete();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('admin.room-types.index')->with('success', 'Tipe kamar berhasil dihapus!');
    }
}