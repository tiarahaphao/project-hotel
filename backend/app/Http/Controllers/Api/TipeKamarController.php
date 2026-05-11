<?php

namespace App\Http\Controllers\API;

use App\Models\TipeKamar;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class TipeKamarController extends Controller
{
    public function index()
    {
        $tipeKamar = TipeKamar::with('kamars')->get();
        
        return response()->json([
            'success' => true,
            'message' => 'Daftar tipe kamar',
            'data'    => $tipeKamar
        ], 200);
    }

    public function store(Request $request)
    {
        // Ubah validasi - foto TIDAK WAJIB dan BISA string ATAU file
        $validator = Validator::make($request->all(), [
            'nama_tipe_kamar' => 'required|string|max:100',
            'harga'           => 'required|integer|min:0',
            'deskripsi'       => 'nullable|string',
            'foto'            => 'nullable', // ← HAPUS validasi string/file
            'fasilitas_tipe'  => 'nullable|string',
            'stok'            => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        // Handle foto: bisa file atau string
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            // Jika upload file
            $fotoPath = $request->file('foto')->store('tipe-kamar', 'public');
        } elseif ($request->filled('foto')) {
            // Jika dikirim sebagai string (URL atau path)
            $fotoPath = $request->foto;
        }

        $tipeKamar = TipeKamar::create([
            'nama_tipe_kamar' => $request->nama_tipe_kamar,
            'harga'           => $request->harga,
            'deskripsi'       => $request->deskripsi,
            'foto'            => $fotoPath,
            'fasilitas_tipe'  => $request->fasilitas_tipe,
            'stok'            => $request->stok,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tipe kamar berhasil ditambahkan',
            'data'    => $tipeKamar
        ], 201);
    }

    public function show($id)
    {
        $tipeKamar = TipeKamar::with('kamars')->find($id);
        
        if (!$tipeKamar) {
            return response()->json([
                'success' => false,
                'message' => 'Tipe kamar tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail tipe kamar',
            'data'    => $tipeKamar
        ], 200);
    }

    public function update(Request $request, $id)
    {
        try {
            $tipeKamar = TipeKamar::find($id);
            
            if (!$tipeKamar) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tipe kamar tidak ditemukan'
                ], 404);
            }

            // Ubah validasi untuk update
            $validator = Validator::make($request->all(), [
                'nama_tipe_kamar' => 'sometimes|required|string|max:100',
                'harga'           => 'sometimes|required|integer|min:0',
                'deskripsi'       => 'nullable|string',
                'foto'            => 'nullable', // ← HAPUS validasi string/file
                'fasilitas_tipe'  => 'nullable|string',
                'stok'            => 'sometimes|required|integer|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors'  => $validator->errors()
                ], 422);
            }

            $data = [];
            if ($request->has('nama_tipe_kamar')) $data['nama_tipe_kamar'] = $request->nama_tipe_kamar;
            if ($request->has('harga'))           $data['harga']           = $request->harga;
            if ($request->has('deskripsi'))       $data['deskripsi']       = $request->deskripsi;
            if ($request->has('fasilitas_tipe'))  $data['fasilitas_tipe']  = $request->fasilitas_tipe;
            if ($request->has('stok'))            $data['stok']            = $request->stok;
            
            // Handle upload foto baru
            if ($request->hasFile('foto')) {
                // Hapus foto lama jika ada
                if ($tipeKamar->foto && Storage::disk('public')->exists($tipeKamar->foto)) {
                    Storage::disk('public')->delete($tipeKamar->foto);
                }
                $data['foto'] = $request->file('foto')->store('tipe-kamar', 'public');
            } elseif ($request->filled('foto') && is_string($request->foto)) {
                // Jika dikirim sebagai string (URL) dan bukan file
                $data['foto'] = $request->foto;
            }
            
            $tipeKamar->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Tipe kamar berhasil diupdate',
                'data'    => $tipeKamar
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        $tipeKamar = TipeKamar::find($id);
        
        if (!$tipeKamar) {
            return response()->json([
                'success' => false,
                'message' => 'Tipe kamar tidak ditemukan'
            ], 404);
        }

        if ($tipeKamar->kamars()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Tipe kamar tidak dapat dihapus karena masih memiliki kamar'
            ], 400);
        }

        if ($tipeKamar->foto && Storage::disk('public')->exists($tipeKamar->foto)) {
            Storage::disk('public')->delete($tipeKamar->foto);
        }

        $tipeKamar->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tipe kamar berhasil dihapus'
        ], 200);
    }
    
    public function checkAvailability($id)
    {
        $tipeKamar = TipeKamar::find($id);
        
        if (!$tipeKamar) {
            return response()->json([
                'success' => false,
                'message' => 'Tipe kamar tidak ditemukan'
            ], 404);
        }
        
        $availableRooms = $tipeKamar->kamars()->where('status_kamar', 'tersedia')->count();
        $occupiedRooms  = $tipeKamar->kamars()->where('status_kamar', 'terisi')->count();
        
        return response()->json([
            'success' => true,
            'message' => 'Ketersediaan kamar',
            'data'    => [
                'tipe_kamar'    => $tipeKamar->nama_tipe_kamar,
                'stok_tersedia' => $tipeKamar->stok,
                'kamar_tersedia'=> $availableRooms,
                'total_terisi'  => $occupiedRooms,
            ]
        ], 200);
    }
}