<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\DetailPemesanan;
use App\Models\TipeKamar;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PemesananController extends Controller
{
    private function resolveUser(Request $request)
    {
        $user = $request->user();
        if ($user) return $user;

        $token = $request->bearerToken();
        if (!$token) return null;

        $accessToken = \Laravel\Sanctum\PersonalAccessToken::findToken($token);
        if (!$accessToken) return null;

        return $accessToken->tokenable;
    }

    public function index(Request $request)
    {
        Log::info('=== PemesananController@index called ===');

        $user = $this->resolveUser($request);

        if (!$user) {
            Log::warning('User not authenticated');
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        Log::info('User authenticated: ' . $user->email . ' - Role: ' . $user->role);

        $query = DB::table('pemesanan')
            ->select([
                'pemesanan.id_pemesanan',
                'pemesanan.nomor_pemesanan',
                'pemesanan.nama_pemesan',
                'pemesanan.email_pemesan',
                'pemesanan.tgl_pemesanan',
                'pemesanan.tgl_check_in',
                'pemesanan.tgl_check_out',
                'pemesanan.jumlah_kamar',
                'pemesanan.jumlah_malam',
                'pemesanan.total_harga',
                'pemesanan.status_pemesanan',
                'pemesanan.id_user',
                'pemesanan.bukti_transfer',
                'pemesanan.created_at',
                'pemesanan.updated_at',
                'pemesanan.metode_pembayaran',
                'pemesanan.jam_checkout_aktual',
                'pemesanan.jam_terlambat',
                'pemesanan.denda',
            ]);

        if ($user->role === 'tamu') {
            $query->where(function($q) use ($user) {
                $q->where('pemesanan.id_user', $user->id_user)
                  ->orWhere('pemesanan.email_pemesan', $user->email);
            });
        } elseif (!in_array($user->role, ['resepsionis', 'admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses',
            ], 403);
        }

        $pemesanans = $query->orderBy('pemesanan.tgl_pemesanan', 'desc')->get();

        $tipeKamarMap = [];
        $tipeKamars = DB::table('tipe_kamar')->get();
        foreach ($tipeKamars as $tk) {
            $tipeKamarMap[$tk->id_tipe_kamar] = $tk->nama_tipe_kamar;
        }

        $kamarMap = [];
        $kamars = DB::table('kamar')->get();
        foreach ($kamars as $k) {
            $kamarMap[$k->id_kamar] = $k->nomor_kamar;
        }

        foreach ($pemesanans as $pemesanan) {
            $detail = DB::table('detail_pemesanan')
                ->where('detail_pemesanan.id_pemesanan', $pemesanan->id_pemesanan)
                ->select('id_tipe_kamar', 'id_kamar')
                ->first();

            if ($detail) {
                $pemesanan->id_tipe_kamar = $detail->id_tipe_kamar;
                $pemesanan->nama_tipe_kamar = $tipeKamarMap[$detail->id_tipe_kamar] ?? '-';
                $pemesanan->id_kamar = $detail->id_kamar;
                $pemesanan->nomor_kamar = $detail->id_kamar ? ($kamarMap[$detail->id_kamar] ?? null) : null;
            } else {
                $pemesanan->id_tipe_kamar = null;
                $pemesanan->nama_tipe_kamar = '-';
                $pemesanan->id_kamar = null;
                $pemesanan->nomor_kamar = null;
            }

            $pemesanan->status = $pemesanan->status_pemesanan;
        }

        return response()->json([
            'success' => true,
            'message' => 'Data pemesanan berhasil diambil',
            'data'    => $pemesanans,
            'total'   => count($pemesanans)
        ], 200);
    }

    public function store(Request $request)
    {
        Log::info('=== STORE PEMESANAN ===');
        Log::info('Raw request data: ', $request->all());
        Log::info('metode_pembayaran value: ' . $request->metode_pembayaran);
        
        $user = $this->resolveUser($request);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Silakan login terlebih dahulu'], 401);
        }

        if ($user->role !== 'tamu') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya tamu yang dapat melakukan pemesanan',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'id_tipe_kamar' => 'required|exists:tipe_kamar,id_tipe_kamar',
            'tgl_check_in'  => 'required|date|after_or_equal:today',
            'tgl_check_out' => 'required|date|after:tgl_check_in',
            'jumlah_kamar'  => 'required|integer|min:1',
            'nama_pemesan'  => 'required|string|max:100',
            'email_pemesan' => 'required|email|max:100',
            'metode_pembayaran' => 'required|in:transfer,tunai',
        ]);

        if ($validator->fails()) {
            Log::error('Validasi gagal: ', $validator->errors()->toArray());
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $metodePembayaran = $request->metode_pembayaran;
        Log::info('Metode pembayaran setelah validasi: ' . $metodePembayaran);

        $available = $this->checkRoomAvailability(
            $request->id_tipe_kamar,
            $request->tgl_check_in,
            $request->tgl_check_out
        );

        if ($available < $request->jumlah_kamar) {
            return response()->json([
                'success'         => false,
                'message'         => 'Kamar tidak tersedia cukup',
                'available_rooms' => $available,
                'requested_rooms' => (int) $request->jumlah_kamar
            ], 400);
        }

        $tipeKamar   = TipeKamar::find($request->id_tipe_kamar);
        $checkIn     = Carbon::parse($request->tgl_check_in);
        $checkOut    = Carbon::parse($request->tgl_check_out);
        $jumlahMalam = $checkIn->diffInDays($checkOut);
        $totalHarga  = $tipeKamar->harga * $jumlahMalam * $request->jumlah_kamar;

        DB::beginTransaction();
        try {
            $pemesanan = Pemesanan::create([
                'id_user'           => $user->id_user,
                'nomor_pemesanan'   => $this->generateNomorPemesanan(),
                'nama_pemesan'      => $request->nama_pemesan,
                'email_pemesan'     => $request->email_pemesan,
                'tgl_pemesanan'     => Carbon::now(),
                'tgl_check_in'      => $request->tgl_check_in,
                'tgl_check_out'     => $request->tgl_check_out,
                'jumlah_kamar'      => $request->jumlah_kamar,
                'jumlah_malam'      => $jumlahMalam,
                'total_harga'       => $totalHarga,
                'metode_pembayaran' => $metodePembayaran,
                'status_pemesanan'  => 'Menunggu Konfirmasi',
                'jam_checkout_aktual' => null,
                'jam_terlambat' => 0,
                'denda' => 0,
            ]);

            Log::info('Data yang disimpan ke pemesanan: ', [
                'metode_pembayaran' => $pemesanan->metode_pembayaran,
                'nomor_pemesanan' => $pemesanan->nomor_pemesanan
            ]);

            for ($i = 0; $i < (int) $request->jumlah_kamar; $i++) {
                DetailPemesanan::create([
                    'id_pemesanan'         => $pemesanan->id_pemesanan,
                    'id_tipe_kamar'        => $request->id_tipe_kamar,
                    'id_kamar'             => null,
                    'nama_tamu_spesifik'   => $request->nama_pemesan,
                    'harga_kamar_instance' => $tipeKamar->harga,
                ]);
            }

            DB::commit();

            $dataPemesanan = DB::table('pemesanan')
                ->where('id_pemesanan', $pemesanan->id_pemesanan)
                ->first();

            Log::info('Pemesanan berhasil dibuat dengan metode: ' . $dataPemesanan->metode_pembayaran);

            return response()->json([
                'success' => true,
                'message' => 'Pemesanan berhasil dibuat, menunggu konfirmasi',
                'data'    => $dataPemesanan
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal membuat pemesanan: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat pemesanan',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function show(Request $request, $id)
    {
        $user = $this->resolveUser($request);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $pemesanan = DB::table('pemesanan')
            ->where('pemesanan.id_pemesanan', $id)
            ->select(
                'pemesanan.*',
                'pemesanan.jam_checkout_aktual',
                'pemesanan.jam_terlambat',
                'pemesanan.denda'
            )
            ->first();

        if (!$pemesanan) {
            return response()->json(['success' => false, 'message' => 'Pemesanan tidak ditemukan'], 404);
        }

        if ($user->role === 'tamu' && $pemesanan->email_pemesan !== $user->email) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $detail = DB::table('detail_pemesanan')
            ->where('detail_pemesanan.id_pemesanan', $id)
            ->select('id_tipe_kamar', 'id_kamar')
            ->first();

        $result = (array) $pemesanan;

        if ($detail) {
            $result['id_tipe_kamar'] = $detail->id_tipe_kamar;
            
            $tipeKamar = DB::table('tipe_kamar')->where('id_tipe_kamar', $detail->id_tipe_kamar)->first();
            $result['nama_tipe_kamar'] = $tipeKamar->nama_tipe_kamar ?? '-';
            $result['harga_per_malam'] = $tipeKamar->harga ?? null;
            
            $result['id_kamar'] = $detail->id_kamar;
            if ($detail->id_kamar) {
                $kamar = DB::table('kamar')->where('id_kamar', $detail->id_kamar)->first();
                $result['nomor_kamar'] = $kamar->nomor_kamar ?? null;
            } else {
                $result['nomor_kamar'] = null;
            }
        } else {
            $result['id_tipe_kamar'] = null;
            $result['nama_tipe_kamar'] = '-';
            $result['harga_per_malam'] = null;
            $result['id_kamar'] = null;
            $result['nomor_kamar'] = null;
        }

        return response()->json([
            'success' => true,
            'data' => $result
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $user = $this->resolveUser($request);

        if (!$user || $user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $pemesanan = Pemesanan::find($id);
        if (!$pemesanan) {
            return response()->json(['success' => false, 'message' => 'Pemesanan tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_pemesan'     => 'sometimes|string|max:100',
            'email_pemesan'    => 'sometimes|email|max:100',
            'tgl_check_in'     => 'sometimes|date',
            'tgl_check_out'    => 'sometimes|date|after:tgl_check_in',
            'jumlah_kamar'     => 'sometimes|integer|min:1',
            'status_pemesanan' => 'sometimes|in:baru,check_in,check_out,Dibayar,Menunggu Konfirmasi,Dikonfirmasi,dibatalkan',
            'jam_checkout_aktual' => 'sometimes|nullable|date_format:H:i',
            'jam_terlambat'    => 'sometimes|integer|min:0',
            'denda'            => 'sometimes|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $updateData = $request->only([
            'nama_pemesan', 
            'email_pemesan', 
            'tgl_check_in', 
            'tgl_check_out', 
            'jumlah_kamar', 
            'status_pemesanan',
            'jam_checkout_aktual',
            'jam_terlambat',
            'denda'
        ]);
        
        if (!empty($updateData)) {
            $pemesanan->update($updateData);
        }

        return response()->json(['success' => true, 'message' => 'Data pemesanan berhasil diupdate'], 200);
    }

    public function destroy(Request $request, $id)
    {
        $user = $this->resolveUser($request);

        if (!$user || !in_array($user->role, ['admin', 'resepsionis'])) {
            return response()->json([
                'success' => false, 
                'message' => 'Unauthorized - Hanya admin dan resepsionis yang dapat menghapus'
            ], 403);
        }

        $pemesanan = Pemesanan::find($id);
        if (!$pemesanan) {
            return response()->json([
                'success' => false, 
                'message' => 'Pemesanan tidak ditemukan'
            ], 404);
        }

        DB::beginTransaction();
        try {
            DetailPemesanan::where('id_pemesanan', $id)->delete();
            $pemesanan->delete();
            DB::commit();
            
            return response()->json([
                'success' => true, 
                'message' => 'Data pemesanan berhasil dihapus'
            ], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false, 
                'message' => 'Gagal menghapus pemesanan', 
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $user = $this->resolveUser($request);

        if (!$user || !in_array($user->role, ['resepsionis', 'admin'])) {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses'], 403);
        }

        $validator = Validator::make($request->all(), [
            'status_pemesanan' => 'required|in:baru,check_in,check_out,Dibayar,Menunggu Konfirmasi,Dikonfirmasi,dibatalkan',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $pemesanan = Pemesanan::findOrFail($id);
        $oldStatus = $pemesanan->status_pemesanan;
        $newStatus = $request->status_pemesanan;
        
        $pemesanan->status_pemesanan = $newStatus;

        if ($newStatus === 'check_in') {
            $this->assignRoomNumbers($pemesanan);
        }

        if ($newStatus === 'dibatalkan') {
            $this->releaseRoomNumbers($pemesanan);
        }

        $pemesanan->save();

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diupdate',
            'data'    => [
                'id_pemesanan'    => $pemesanan->id_pemesanan,
                'nomor_pemesanan' => $pemesanan->nomor_pemesanan,
                'status_lama'     => $oldStatus,
                'status_baru'     => $pemesanan->status_pemesanan
            ]
        ], 200);
    }

    /**
     * Update data checkout (jam aktual, jam terlambat, denda)
     */
    public function updateCheckout(Request $request, $id)
    {
        $user = $this->resolveUser($request);

        if (!$user || !in_array($user->role, ['resepsionis', 'admin'])) {
            return response()->json([
                'success' => false, 
                'message' => 'Anda tidak memiliki akses'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'jam_checkout_aktual' => 'nullable|date_format:H:i',
            'jam_terlambat' => 'nullable|integer|min:0',
            'denda' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false, 
                'errors' => $validator->errors()
            ], 422);
        }

        $pemesanan = Pemesanan::find($id);
        if (!$pemesanan) {
            return response()->json([
                'success' => false, 
                'message' => 'Pemesanan tidak ditemukan'
            ], 404);
        }

        $updateData = [];
        if ($request->has('jam_checkout_aktual')) {
            $updateData['jam_checkout_aktual'] = $request->jam_checkout_aktual;
        }
        if ($request->has('jam_terlambat')) {
            $updateData['jam_terlambat'] = $request->jam_terlambat;
        }
        if ($request->has('denda')) {
            $updateData['denda'] = $request->denda;
        }

        $pemesanan->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Data checkout berhasil disimpan',
            'data' => $pemesanan
        ], 200);
    }

    public function cekPesanan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomor_pemesanan' => 'required|string',
            'email_pemesan'   => 'nullable|email',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $query = DB::table('pemesanan')
            ->where('nomor_pemesanan', $request->nomor_pemesanan);

        if ($request->filled('email_pemesan')) {
            $query->where('email_pemesan', $request->email_pemesan);
        }

        $pemesanan = $query->first();

        if (!$pemesanan) {
            return response()->json(['success' => false, 'message' => 'Pemesanan tidak ditemukan'], 404);
        }

        $detail = DB::table('detail_pemesanan')
            ->where('detail_pemesanan.id_pemesanan', $pemesanan->id_pemesanan)
            ->select('id_tipe_kamar', 'id_kamar')
            ->first();

        $result = (array) $pemesanan;
        
        if ($detail) {
            $result['id_tipe_kamar'] = $detail->id_tipe_kamar;
            
            $tipeKamar = DB::table('tipe_kamar')->where('id_tipe_kamar', $detail->id_tipe_kamar)->first();
            $result['nama_tipe_kamar'] = $tipeKamar->nama_tipe_kamar ?? '-';
            $result['harga_per_malam'] = $tipeKamar->harga ?? null;
            
            $result['id_kamar'] = $detail->id_kamar;
            if ($detail->id_kamar) {
                $kamar = DB::table('kamar')->where('id_kamar', $detail->id_kamar)->first();
                $result['nomor_kamar'] = $kamar->nomor_kamar ?? null;
            } else {
                $result['nomor_kamar'] = null;
            }
        } else {
            $result['id_tipe_kamar'] = null;
            $result['nama_tipe_kamar'] = '-';
            $result['harga_per_malam'] = null;
            $result['id_kamar'] = null;
            $result['nomor_kamar'] = null;
        }

        // Tambahkan data checkout jika ada
        $result['jam_checkout_aktual'] = $pemesanan->jam_checkout_aktual ?? null;
        $result['jam_terlambat'] = $pemesanan->jam_terlambat ?? 0;
        $result['denda'] = $pemesanan->denda ?? 0;

        return response()->json([
            'success' => true, 
            'message' => 'Pemesanan ditemukan', 
            'data' => $result
        ], 200);
    }

    public function filterByTanggal(Request $request)
    {
        $user = $this->resolveUser($request);

        if (!$user || !in_array($user->role, ['resepsionis', 'admin'])) {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses'], 403);
        }

        $validator = Validator::make($request->all(), ['tgl_check_in' => 'required|date']);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $pemesanans = DB::table('pemesanan')
            ->whereDate('tgl_check_in', $request->tgl_check_in)
            ->get();

        foreach ($pemesanans as $pemesanan) {
            $detail = DB::table('detail_pemesanan')
                ->where('detail_pemesanan.id_pemesanan', $pemesanan->id_pemesanan)
                ->first();
            
            if ($detail) {
                $tipeKamar = DB::table('tipe_kamar')->where('id_tipe_kamar', $detail->id_tipe_kamar)->first();
                $pemesanan->nama_tipe_kamar = $tipeKamar->nama_tipe_kamar ?? '-';
                
                if ($detail->id_kamar) {
                    $kamar = DB::table('kamar')->where('id_kamar', $detail->id_kamar)->first();
                    $pemesanan->nomor_kamar = $kamar->nomor_kamar ?? null;
                } else {
                    $pemesanan->nomor_kamar = null;
                }
            } else {
                $pemesanan->nama_tipe_kamar = '-';
                $pemesanan->nomor_kamar = null;
            }
        }

        return response()->json(['success' => true, 'data' => $pemesanans, 'total' => count($pemesanans)], 200);
    }

    public function filterByNamaTamu(Request $request)
    {
        $user = $this->resolveUser($request);

        if (!$user || !in_array($user->role, ['resepsionis', 'admin'])) {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses'], 403);
        }

        $validator = Validator::make($request->all(), ['nama_tamu' => 'required|string']);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $pemesanans = DB::table('pemesanan')
            ->where('nama_pemesan', 'like', '%' . $request->nama_tamu . '%')
            ->get();

        foreach ($pemesanans as $pemesanan) {
            $detail = DB::table('detail_pemesanan')
                ->where('detail_pemesanan.id_pemesanan', $pemesanan->id_pemesanan)
                ->first();
            
            if ($detail) {
                $tipeKamar = DB::table('tipe_kamar')->where('id_tipe_kamar', $detail->id_tipe_kamar)->first();
                $pemesanan->nama_tipe_kamar = $tipeKamar->nama_tipe_kamar ?? '-';
                
                if ($detail->id_kamar) {
                    $kamar = DB::table('kamar')->where('id_kamar', $detail->id_kamar)->first();
                    $pemesanan->nomor_kamar = $kamar->nomor_kamar ?? null;
                } else {
                    $pemesanan->nomor_kamar = null;
                }
            } else {
                $pemesanan->nama_tipe_kamar = '-';
                $pemesanan->nomor_kamar = null;
            }
        }

        return response()->json(['success' => true, 'data' => $pemesanans, 'total' => count($pemesanans)], 200);
    }

    public function cetakBukti(Request $request, $id)
    {
        $user = $this->resolveUser($request);

        $pemesanan = DB::table('pemesanan')->where('id_pemesanan', $id)->first();

        if (!$pemesanan) {
            return response()->json(['success' => false, 'message' => 'Pemesanan tidak ditemukan'], 404);
        }

        if ($user && $user->role === 'tamu' && $pemesanan->email_pemesan !== $user->email) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        return response()->json(['success' => true, 'message' => 'Bukti pemesanan siap dicetak', 'data' => $pemesanan], 200);
    }

    public function showWithDetail(Request $request, $id)
    {
        $user = $this->resolveUser($request);

        if (!$user || !in_array($user->role, ['resepsionis', 'admin'])) {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses'], 403);
        }

        $pemesanan = Pemesanan::with([
            'detailPemesanans' => fn($q) => $q->with(['tipeKamar', 'kamar']),
        ])->findOrFail($id);

        return response()->json(['success' => true, 'data' => $pemesanan], 200);
    }

    public function uploadBukti(Request $request, $id)
    {
        $user = $this->resolveUser($request);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $pemesanan = Pemesanan::find($id);

        if (!$pemesanan) {
            return response()->json(['success' => false, 'message' => 'Pemesanan tidak ditemukan'], 404);
        }

        if ($user->role === 'tamu' && $pemesanan->email_pemesan !== $user->email) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        if ($pemesanan->metode_pembayaran !== 'transfer') {
            return response()->json(['success' => false, 'message' => 'Upload bukti transfer hanya untuk pembayaran transfer bank'], 400);
        }

        $validator = Validator::make($request->all(), [
            'bukti_transfer' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $file = $request->file('bukti_transfer');
            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $path = $file->storeAs('bukti_transfer', $fileName, 'public');

            $pemesanan->update(['bukti_transfer' => $path]);

            return response()->json([
                'success' => true,
                'message' => 'Bukti transfer berhasil diupload. Menunggu konfirmasi resepsionis.',
                'data' => ['bukti_transfer' => $path]
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal mengupload bukti transfer: ' . $e->getMessage()], 500);
        }
    }

    public function konfirmasiPembayaran(Request $request, $id)
    {
        $user = $this->resolveUser($request);

        if (!$user || !in_array($user->role, ['resepsionis', 'admin'])) {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses'], 403);
        }

        $pemesanan = Pemesanan::find($id);

        if (!$pemesanan) {
            return response()->json(['success' => false, 'message' => 'Pemesanan tidak ditemukan'], 404);
        }

        if ($pemesanan->metode_pembayaran === 'transfer' && empty($pemesanan->bukti_transfer)) {
            return response()->json(['success' => false, 'message' => 'Tamu belum mengupload bukti transfer'], 400);
        }

        $oldStatus = $pemesanan->status_pemesanan;
        $pemesanan->status_pemesanan = 'Dibayar';
        $pemesanan->save();

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil dikonfirmasi',
            'data' => [
                'id_pemesanan' => $pemesanan->id_pemesanan, 
                'status_lama' => $oldStatus, 
                'status_baru' => $pemesanan->status_pemesanan
            ]
        ], 200);
    }

    public function confirmPesanan(Request $request, $id)
    {
        $user = $this->resolveUser($request);

        if (!$user || !in_array($user->role, ['resepsionis', 'admin'])) {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses'], 403);
        }

        $pemesanan = Pemesanan::find($id);

        if (!$pemesanan) {
            return response()->json(['success' => false, 'message' => 'Pemesanan tidak ditemukan'], 404);
        }

        if ($pemesanan->status_pemesanan !== 'Menunggu Konfirmasi') {
            return response()->json(['success' => false, 'message' => 'Pesanan hanya bisa dikonfirmasi jika statusnya Menunggu Konfirmasi'], 400);
        }

        $oldStatus = $pemesanan->status_pemesanan;
        $pemesanan->status_pemesanan = 'Dikonfirmasi';
        $pemesanan->save();

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dikonfirmasi',
            'data' => [
                'id_pemesanan' => $pemesanan->id_pemesanan, 
                'status_lama' => $oldStatus, 
                'status_baru' => $pemesanan->status_pemesanan
            ]
        ], 200);
    }

    public function confirmByTamu(Request $request, $id)
    {
        $user = $this->resolveUser($request);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $pemesanan = Pemesanan::find($id);

        if (!$pemesanan) {
            return response()->json(['success' => false, 'message' => 'Pemesanan tidak ditemukan'], 404);
        }

        if ($user->role === 'tamu' && $pemesanan->email_pemesan !== $user->email) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        if ($pemesanan->status_pemesanan !== 'Menunggu Konfirmasi') {
            return response()->json(['success' => false, 'message' => 'Pesanan hanya bisa dikonfirmasi jika statusnya Menunggu Konfirmasi'], 400);
        }

        $oldStatus = $pemesanan->status_pemesanan;
        $pemesanan->status_pemesanan = 'Dikonfirmasi';
        $pemesanan->save();

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dikonfirmasi oleh tamu',
            'data' => [
                'id_pemesanan' => $pemesanan->id_pemesanan, 
                'status_lama' => $oldStatus, 
                'status_baru' => $pemesanan->status_pemesanan
            ]
        ], 200);
    }

    public function getQrData(Request $request, $id)
    {
        $user = $this->resolveUser($request);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $pemesanan = Pemesanan::find($id);

        if (!$pemesanan) {
            return response()->json(['success' => false, 'message' => 'Pemesanan tidak ditemukan'], 404);
        }

        if ($user->role === 'tamu' && $pemesanan->email_pemesan !== $user->email) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $qrAktif = in_array($pemesanan->status_pemesanan, ['Dibayar', 'Dikonfirmasi', 'check_in', 'check_out']);

        return response()->json([
            'success' => true,
            'data' => [
                'qr_aktif' => $qrAktif,
                'nomor_pemesanan' => $pemesanan->nomor_pemesanan,
                'tgl_check_in' => $pemesanan->tgl_check_in,
                'tgl_check_out' => $pemesanan->tgl_check_out,
                'status_pemesanan' => $pemesanan->status_pemesanan,
                'jam_checkout_aktual' => $pemesanan->jam_checkout_aktual,
                'jam_terlambat' => $pemesanan->jam_terlambat,
                'denda' => $pemesanan->denda,
            ]
        ], 200);
    }

    private function generateNomorPemesanan()
    {
        $prefix = 'INV';
        $date   = Carbon::now()->format('Ymd');
        $random = strtoupper(substr(uniqid(), -6));
        $nomor  = $prefix . $date . $random;

        while (DB::table('pemesanan')->where('nomor_pemesanan', $nomor)->exists()) {
            $random = strtoupper(substr(uniqid(), -6));
            $nomor  = $prefix . $date . $random;
        }

        return $nomor;
    }

    private function checkRoomAvailability($tipeKamarId, $checkIn, $checkOut)
    {
        $totalRooms = Kamar::where('id_tipe_kamar', $tipeKamarId)
            ->where('status_kamar', 'tersedia')
            ->count();

        $bookedRooms = Pemesanan::whereHas('detailPemesanans', function ($q) use ($tipeKamarId) {
                $q->where('id_tipe_kamar', $tipeKamarId);
            })
            ->whereIn('status_pemesanan', ['Menunggu Konfirmasi', 'Dikonfirmasi', 'Dibayar'])
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->where(function ($q) use ($checkIn, $checkOut) {
                    $q->where('tgl_check_in', '<', $checkOut)
                      ->where('tgl_check_out', '>', $checkIn);
                });
            })
            ->sum('jumlah_kamar');

        return max(0, $totalRooms - (int) $bookedRooms);
    }

    private function assignRoomNumbers($pemesanan)
    {
        $details = $pemesanan->detailPemesanans;
        if ($details->isEmpty()) {
            Log::warning("Tidak ada detail pemesanan untuk ID: " . $pemesanan->id_pemesanan);
            return;
        }

        $tipeKamarId = $details->first()->id_tipe_kamar;
        if (!$tipeKamarId) {
            Log::warning("Tidak ada id_tipe_kamar untuk pemesanan ID: " . $pemesanan->id_pemesanan);
            return;
        }

        $availableRooms = Kamar::where('id_tipe_kamar', $tipeKamarId)
            ->where('status_kamar', 'tersedia')
            ->limit($pemesanan->jumlah_kamar)
            ->get();

        if ($availableRooms->count() < $pemesanan->jumlah_kamar) {
            Log::warning("Kamar tidak cukup untuk pemesanan ID: " . $pemesanan->id_pemesanan);
            return;
        }

        foreach ($details as $index => $detail) {
            if (isset($availableRooms[$index])) {
                $room = $availableRooms[$index];
                $detail->update([
                    'id_kamar' => $room->id_kamar,
                    'id_tipe_kamar' => $room->id_tipe_kamar
                ]);
                $room->update(['status_kamar' => 'terisi']);
                Log::info("Assign kamar {$room->nomor_kamar} (tipe: {$room->id_tipe_kamar}) ke pemesanan {$pemesanan->nomor_pemesanan}");
            }
        }
    }

    private function releaseRoomNumbers($pemesanan)
    {
        $details = $pemesanan->detailPemesanans;
        foreach ($details as $detail) {
            if ($detail->id_kamar) {
                Kamar::where('id_kamar', $detail->id_kamar)->update(['status_kamar' => 'tersedia']);
                Log::info("Release kamar ID: {$detail->id_kamar} dari pemesanan {$pemesanan->nomor_pemesanan}");
            }
        }
    }
}