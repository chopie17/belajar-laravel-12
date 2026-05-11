<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Laporan;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Laporan::all();

        return response()->json([
            'status' => 'success',
            'message' => 'Laporan berhasil diambil',
            'data' => $data,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'pekerjaan' => 'required|string',
            'foto_laporan' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = null;
        if($request->hasFile('foto_laporan')) {
            $path = $request->file('foto_laporan')->store('laporan', 'public');
        }

        $laporan = Laporan::create([
            'nama' => $validated['nama'],
            'alamat' => $validated['alamat'],
            'pekerjaan' => $validated['pekerjaan'],
            'foto_laporan_path' => $path,
        ]);

       return response()->json([
        'status' => 'success',
        'message' => 'berhasil menambah data',
        'data' => $laporan,
       ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $laporan  = Laporan::findorFail($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Detail laporan berhasil diambil',
            'data' => $laporan,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
       $laporan = Laporan::findorfail($id);

        $request->validate([
        'nama' => 'nullable|string',
        'alamat' => 'nullable|string',
        'pekerjaan' => 'nullable|string',
        'foto_laporan' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
       ]);

        if($request->has('nama')) $laporan->nama = $request->nama;
        if($request->has('alamat')) $laporan->alamat = $request->alamat;
        if($request->has('pekerjaan')) $laporan->pekerjaan = $request->pekerjaan;

        if($request->hasFile('foto_laporan')) {
            if($laporan->foto_laporan_path && Storage::disk('public')->exists($laporan->foto_laporan_path)) {
                Storage::disk('public')->delete($laporan->foto_laporan_path);
            }

            $path = $request->file('foto_laporan')->store('laporan', 'public');
            $laporan->foto_laporan_path = $path;
        }

        $laporan->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Laporan berhasil diupdate',
            'data' => $laporan,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $laporan = Laporan::findorfail($id);

        $laporan->delete();

        return response()->json([
            'message' => 'Laporan berhasil dihapus',
        ], 200);
    }
}
