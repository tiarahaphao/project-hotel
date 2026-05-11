<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    // GET /api/users - Menampilkan semua user
    public function index()
    {
        $users = User::all();
        
        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    // GET /api/user - Menampilkan user yang sedang login (berdasarkan token)
    public function show(Request $request)
    {
        $user = $request->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan atau token tidak valid'
            ], 401);
        }
        
        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    // GET /api/users/{id} - Menampilkan user by ID
    public function showById($id)
    {
        $user = User::findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    // POST /api/users - Tambah user baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_user' => 'required|string|max:255',
            'email'     => 'required|string|email|max:255|unique:user,email',
            'password'  => 'required|string|min:6',
            'role'      => 'sometimes|string|in:admin,resepsionis,tamu'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'nama_user' => $request->nama_user,
            'email'     => $request->email,
            'password'  => $request->password,
            'role'      => $request->role ?? 'tamu'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil ditambahkan',
            'data'    => [
                'id_user'   => $user->id_user,
                'nama_user' => $user->nama_user,
                'email'     => $user->email,
                'role'      => $user->role,
                'foto'      => $user->foto,
            ]
        ], 201);
    }

    // PUT /api/users/{id} - Update user (tanpa auth)
    public function update(Request $request, $id)
    {
        try {
            Log::info('User update request received', [
                'id' => $id,
                'method' => $request->method(),
                'all_data' => $request->all(),
                'has_file' => $request->hasFile('foto_file')
            ]);

            $user = User::findOrFail($id);

            $rules = [
                'nama_user'  => 'sometimes|string|max:255',
                'email'      => 'sometimes|string|email|max:255|unique:user,email,' . $id . ',id_user',
                'role'       => 'sometimes|string|in:admin,resepsionis,tamu',
                'foto'       => 'sometimes|nullable|string',
                'foto_file'  => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ];

            // Validasi password hanya jika diisi
            if ($request->has('password') && !empty($request->password)) {
                $rules['password']      = 'sometimes|string|min:6';
                $rules['password_lama'] = 'required_with:password|string';
            }

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false, 
                    'errors' => $validator->errors()
                ], 422);
            }

            // Validasi password lama jika ingin ganti password
            if ($request->filled('password')) {
                if (!$request->filled('password_lama')) {
                    return response()->json([
                        'success' => false, 
                        'message' => 'Password lama harus diisi'
                    ], 422);
                }
                if ($request->password_lama !== $user->password) {
                    return response()->json([
                        'success' => false, 
                        'message' => 'Password lama tidak cocok'
                    ], 422);
                }
            }

            // Siapkan data untuk update
            $data = [];
            if ($request->has('nama_user') && !empty($request->nama_user)) {
                $data['nama_user'] = $request->nama_user;
            }
            if ($request->has('email') && !empty($request->email)) {
                $data['email'] = $request->email;
            }
            if ($request->has('role') && !empty($request->role)) {
                $data['role'] = $request->role;
            }

            // Handle upload foto_file (multipart)
            if ($request->hasFile('foto_file') && $request->file('foto_file')->isValid()) {
                $file = $request->file('foto_file');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('users', $filename, 'public');
                
                // Hapus foto lama jika ada
                if ($user->foto && !empty($user->foto)) {
                    $oldPath = str_replace('/storage/', '', parse_url($user->foto, PHP_URL_PATH));
                    if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                        Storage::disk('public')->delete($oldPath);
                    }
                }
                
                $data['foto'] = Storage::url($path);
                Log::info('Foto uploaded', ['path' => $data['foto']]);
            } elseif ($request->has('foto') && !empty($request->foto)) {
                // URL foto string (dari upload terpisah)
                $data['foto'] = $request->foto;
            }

            // Update password jika diisi
            if ($request->filled('password')) {
                $data['password'] = $request->password;
            }

            // Lakukan update
            $user->update($data);
            
            // Refresh user data
            $user->refresh();

            Log::info('User updated successfully', ['id' => $id, 'data' => $data]);

            return response()->json([
                'success' => true,
                'message' => 'User berhasil diupdate',
                'data'    => [
                    'id_user'   => $user->id_user,
                    'nama_user' => $user->nama_user,
                    'email'     => $user->email,
                    'role'      => $user->role,
                    'foto'      => $user->foto,
                ]
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('User not found', ['id' => $id]);
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            Log::error('User update error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Gagal update: ' . $e->getMessage()
            ], 500);
        }
    }

    // DELETE /api/users/{id} - Hapus user
    public function destroy(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Hapus foto jika ada
            if ($user->foto && !empty($user->foto)) {
                $oldPath = str_replace('/storage/', '', parse_url($user->foto, PHP_URL_PATH));
                if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
            
            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'User berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal hapus user: ' . $e->getMessage()
            ], 500);
        }
    }
}