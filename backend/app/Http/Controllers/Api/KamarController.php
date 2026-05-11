<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\TipeKamar;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class KamarController extends Controller
{
    /**
     * Public: cek ketersediaan kamar berdasarkan tipe dan tanggal
     */
    public function cekKetersediaan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_tipe_kamar' => 'required|exists:tipe_kamar,id_tipe_kamar',
            'tgl_check_in'  => 'required|date',
            'tgl_check_out' => 'required|date|after:tgl_check_in',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $available = $this->checkAvailability(
            $request->id_tipe_kamar,
            $request->tgl_check_in,
            $request->tgl_check_out
        );

        return response()->json([
            'success' => true,
            'data'    => [
                'id_tipe_kamar'  => $request->id_tipe_kamar,
                'tgl_check_in'   => $request->tgl_check_in,
                'tgl_check_out'  => $request->tgl_check_out,
                'kamar_tersedia' => $available,
            ]
        ]);
    }

    /**
     * GET /api/kamar — Ambil semua kamar beserta relasi tipe kamar
     * 🔥 AUTO REFRESH: Update kamar kotor yang sudah lewat 10 detik
     */
    public function index(Request $request)
    {
        // 🔥 TAMBAHKAN INI: Auto update kamar kotor yang sudah waktunya tersedia
        $this->autoRefreshKotor();
        
        $kamars = Kamar::with('tipeKamar')->get();

        return response()->json([
            'success' => true,
            'data'    => $kamars
        ]);
    }

    /**
     * 🔥 TAMBAHKAN METHOD INI: Auto-update kamar kotor yang sudah waktunya tersedia (10 detik)
     */
    private function autoRefreshKotor()
    {
        $sekarang = Carbon::now();
        $kolomAda = Schema::hasColumn('kamar', 'tersedia_pada');
        
        if (!$kolomAda) {
            return;
        }
        
        $updated = Kamar::where('status_kamar', 'kotor')
            ->whereNotNull('tersedia_pada')
            ->where('tersedia_pada', '<=', $sekarang)
            ->get();

        foreach ($updated as $kamar) {
            $kamar->status_kamar = 'tersedia';
            $kamar->tersedia_pada = null;
            $kamar->save();
        }
    }

    /**
     * POST /api/kamar — Tambah kamar baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_tipe_kamar' => 'required|exists:tipe_kamar,id_tipe_kamar',
            'nomor_kamar'   => 'required|integer|unique:kamar,nomor_kamar',
            'status_kamar'  => 'required|in:tersedia,terisi,kotor,perbaikan',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $kamar = Kamar::create($request->all());
        
        // Jika status kotor, set tersedia_pada +10 detik
        if ($request->status_kamar === 'kotor') {
            $kamar->tersedia_pada = Carbon::now()->addSeconds(10);
            $kamar->save();
        }

        return response()->json([
            'message' => 'Kamar berhasil ditambahkan',
            'data'    => $kamar
        ], 201);
    }

    /**
     * PUT /api/kamar/{id} — Update data kamar
     */
    public function update(Request $request, $id)
    {
        $kamar = Kamar::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'id_tipe_kamar' => 'sometimes|exists:tipe_kamar,id_tipe_kamar',
            'nomor_kamar'   => 'sometimes|integer|unique:kamar,nomor_kamar,' . $id . ',id_kamar',
            'status_kamar'  => 'sometimes|in:tersedia,terisi,kotor,perbaikan',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $kamar->update($request->all());
        
        // Jika status diubah ke kotor, set tersedia_pada +10 detik
        if ($request->has('status_kamar') && $request->status_kamar === 'kotor') {
            $kamar->tersedia_pada = Carbon::now()->addSeconds(10);
            $kamar->save();
        } elseif ($request->has('status_kamar') && $request->status_kamar !== 'kotor') {
            $kamar->tersedia_pada = null;
            $kamar->save();
        }

        return response()->json([
            'message' => 'Kamar berhasil diupdate',
            'data'    => $kamar
        ]);
    }

    /**
     * PUT /api/kamar/{id}/status — Update status kamar saja
     *
     * Jika status = 'kotor', otomatis set tersedia_pada = NOW() + 10 detik
     * Bisa diatur via parameter seconds di request body
     */
    public function updateStatus(Request $request, $id)
    {
        $kamar = Kamar::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'status_kamar' => 'required|in:tersedia,terisi,kotor,perbaikan',
            'seconds'      => 'sometimes|integer|min:1|max:3600',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $kamar->status_kamar = $request->status_kamar;

        if ($request->status_kamar === 'kotor') {
            $seconds = $request->input('seconds', 10);
            $kamar->tersedia_pada = Carbon::now()->addSeconds($seconds);
        } else {
            $kamar->tersedia_pada = null;
        }

        $kamar->save();

        return response()->json([
            'success'      => true,
            'message'      => 'Status kamar berhasil diupdate',
            'data'         => $kamar,
            'tersedia_pada' => $kamar->tersedia_pada?->toISOString(),
            'akan_kembali_dalam_detik' => ($kamar->status_kamar === 'kotor') ? ($request->seconds ?? 10) : null,
        ]);
    }

    /**
     * POST /api/kamar/refresh-clean — Manual refresh (opsional)
     */
    public function refreshCleanStatus(Request $request)
    {
        $sekarang  = Carbon::now();
        $kolomAda  = Schema::hasColumn('kamar', 'tersedia_pada');
        $seconds = $request->input('seconds', 10);

        if ($kolomAda) {
            $updated = Kamar::where('status_kamar', 'kotor')
                ->whereNotNull('tersedia_pada')
                ->where('tersedia_pada', '<=', $sekarang)
                ->get();

            foreach ($updated as $kamar) {
                $kamar->status_kamar  = 'tersedia';
                $kamar->tersedia_pada = null;
                $kamar->save();
            }

            return response()->json([
                'success'      => true,
                'diperbarui'   => $updated->count(),
                'waktu_server' => $sekarang->toISOString(),
                'metode'       => 'tersedia_pada',
                'expired_after_seconds' => $seconds,
            ]);
        }

        // Fallback jika kolom tersedia_pada belum ada
        $batasWaktu = $sekarang->copy()->subSeconds($seconds);
        $updated = Kamar::where('status_kamar', 'kotor')
            ->where('updated_at', '<=', $batasWaktu)
            ->get();

        foreach ($updated as $kamar) {
            $kamar->status_kamar = 'tersedia';
            $kamar->save();
        }

        return response()->json([
            'success'      => true,
            'diperbarui'   => $updated->count(),
            'waktu_server' => $sekarang->toISOString(),
            'metode'       => 'fallback_updated_at',
            'expired_after_seconds' => $seconds,
            'peringatan'   => 'Kolom tersedia_pada belum ada. Jalankan migration untuk hasil lebih akurat.',
        ]);
    }

    /**
     * POST /api/kamar/mark-kotor/{id} — API khusus untuk menandai kamar kotor
     */
    public function markAsDirty(Request $request, $id)
    {
        $kamar = Kamar::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'seconds' => 'sometimes|integer|min:1|max:3600',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $seconds = $request->input('seconds', 10);
        
        $kamar->status_kamar = 'kotor';
        $kamar->tersedia_pada = Carbon::now()->addSeconds($seconds);
        $kamar->save();
        
        return response()->json([
            'success' => true,
            'message' => "Kamar #{$kamar->nomor_kamar} ditandai kotor, akan tersedia kembali dalam {$seconds} detik",
            'data' => $kamar,
            'akan_tersedia_pada' => $kamar->tersedia_pada->toISOString(),
        ]);
    }

    /**
     * DELETE /api/kamar/{id} — Hapus kamar
     */
    public function destroy(Request $request, $id)
    {
        $kamar = Kamar::findOrFail($id);
        $kamar->delete();

        return response()->json([
            'message' => 'Kamar berhasil dihapus'
        ]);
    }

    /**
     * Hitung kamar tersedia berdasarkan tipe dan rentang tanggal.
     */
    private function checkAvailability($tipeKamarId, $checkIn, $checkOut)
    {
        $sekarang = Carbon::now();
        $kolomAda = Schema::hasColumn('kamar', 'tersedia_pada');

        $totalTersedia = Kamar::where('id_tipe_kamar', $tipeKamarId)
            ->where(function ($q) use ($sekarang, $kolomAda) {
                $q->where('status_kamar', 'tersedia')
                  ->orWhere(function ($q2) use ($sekarang, $kolomAda) {
                      $q2->where('status_kamar', 'kotor');
                      if ($kolomAda) {
                          $q2->where(function ($q3) use ($sekarang) {
                              $q3->whereNull('tersedia_pada')
                                 ->orWhere('tersedia_pada', '<=', $sekarang);
                          });
                      }
                  });
            })
            ->count();

        $sudahDipesan = Pemesanan::where('id_tipe_kamar', $tipeKamarId)
            ->whereNotIn('status_pemesanan', ['dibatalkan', 'check_out'])
            ->where('tgl_check_in',  '<', $checkOut)
            ->where('tgl_check_out', '>',  $checkIn)
            ->sum('jumlah_kamar');

        return max(0, $totalTersedia - (int) $sudahDipesan);
    }
}