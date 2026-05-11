<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use App\Models\TipeKamar;
use App\Models\Kamar;
use App\Models\DetailPemesanan;

class Pemesanan extends Model
{
    protected $table      = 'pemesanan';
    protected $primaryKey = 'id_pemesanan';
    public    $incrementing = true;
    protected $keyType    = 'int';
    public    $timestamps = true;

    protected $fillable = [
        'id_user',
        'nomor_pemesanan',
        'nama_pemesan',
        'email_pemesan',
        'tgl_pemesanan',
        'tgl_check_in',
        'tgl_check_out',
        'jumlah_kamar',
        'jumlah_malam',
        'total_harga',
        'status_pemesanan',
        'bukti_transfer',
        'metode_pembayaran',
        'jam_checkout_aktual',
        'jam_terlambat',
        'denda',
    ];

    protected $casts = [
        'id_pemesanan'      => 'integer',
        'id_user'           => 'integer',
        'tgl_pemesanan'     => 'datetime',
        'tgl_check_in'      => 'date',
        'tgl_check_out'     => 'date',
        'jumlah_kamar'      => 'integer',
        'jumlah_malam'      => 'integer',
        'total_harga'       => 'decimal:2',
        'created_at'        => 'datetime',
        'updated_at'        => 'datetime',
        'metode_pembayaran' => 'string',
        'jam_checkout_aktual' => 'string',
        'jam_terlambat'     => 'integer',
        'denda'             => 'decimal:2',
    ];

    // Status sesuai enum di DB: baru, Menunggu Konfirmasi, Dibayar, Dikonfirmasi, Dibatalkan, check_in, check_out
    protected $attributes = [
        'status_pemesanan' => 'baru',
        'jam_terlambat' => 0,
        'denda' => 0,
    ];

    // ── Boot ──────────────────────────────────────────────

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($pemesanan) {
            if (empty($pemesanan->nomor_pemesanan)) {
                do {
                    $date   = Carbon::now()->format('Ymd');
                    $random = strtoupper(Str::random(6));
                    $nomor  = 'INV-' . $date . '-' . $random;
                } while (self::where('nomor_pemesanan', $nomor)->exists());
                $pemesanan->nomor_pemesanan = $nomor;
            }
            if (empty($pemesanan->tgl_pemesanan)) {
                $pemesanan->tgl_pemesanan = Carbon::now();
            }
        });

        static::saving(function ($pemesanan) {
            if ($pemesanan->tgl_check_in && $pemesanan->tgl_check_out) {
                $checkIn  = Carbon::parse($pemesanan->tgl_check_in);
                $checkOut = Carbon::parse($pemesanan->tgl_check_out);
                $pemesanan->jumlah_malam = $checkIn->diffInDays($checkOut);
            }
        });
    }

    // ── Accessors ─────────────────────────────────────────

    public function getFormattedTotalHargaAttribute()
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    public function getStatusTextAttribute()
    {
        $statuses = [
            'baru'                  => 'Baru',
            'Menunggu Konfirmasi'   => 'Menunggu Konfirmasi',
            'Dikonfirmasi'          => 'Dikonfirmasi',
            'Dibayar'               => 'Dibayar',
            'check_in'              => 'Check In',
            'check_out'             => 'Check Out',
            'dibatalkan'            => 'Dibatalkan',
        ];
        return $statuses[$this->status_pemesanan] ?? ucfirst($this->status_pemesanan);
    }

    public function getMetodePembayaranTextAttribute()
    {
        return $this->metode_pembayaran === 'tunai' ? 'Tunai' : 'Transfer Bank';
    }

    public function getDurationAttribute()
    {
        if ($this->tgl_check_in && $this->tgl_check_out) {
            return Carbon::parse($this->tgl_check_in)->diffInDays(Carbon::parse($this->tgl_check_out));
        }
        return 0;
    }

    public function getHargaPerMalamAttribute()
    {
        if ($this->jumlah_malam > 0 && $this->jumlah_kamar > 0) {
            return $this->total_harga / ($this->jumlah_malam * $this->jumlah_kamar);
        }
        return 0;
    }

    public function getSummaryAttribute()
    {
        return [
            'nomor_pemesanan'    => $this->nomor_pemesanan,
            'nama_pemesan'       => $this->nama_pemesan,
            'email_pemesan'      => $this->email_pemesan,
            'check_in'           => Carbon::parse($this->tgl_check_in)->format('d/m/Y'),
            'check_out'          => Carbon::parse($this->tgl_check_out)->format('d/m/Y'),
            'jumlah_malam'       => $this->jumlah_malam,
            'jumlah_kamar'       => $this->jumlah_kamar,
            'total_harga'        => $this->formatted_total_harga,
            'status'             => $this->status_text,
            'metode_pembayaran'  => $this->metode_pembayaran_text,
        ];
    }

    // ── Scopes ────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->whereNotIn('status_pemesanan', ['check_out', 'dibatalkan']);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status_pemesanan', $status);
    }

    public function scopeCheckInDate($query, $date)
    {
        return $query->whereDate('tgl_check_in', $date);
    }

    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('tgl_check_in', [$startDate, $endDate]);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('id_user', $userId);
    }

    public function scopeSearch($query, $keyword)
    {
        return $query->where('nomor_pemesanan', 'LIKE', "%{$keyword}%")
            ->orWhere('nama_pemesan', 'LIKE', "%{$keyword}%")
            ->orWhere('email_pemesan', 'LIKE', "%{$keyword}%");
    }

    // ── Relasi ────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function detailPemesanans()
    {
        return $this->hasMany(DetailPemesanan::class, 'id_pemesanan', 'id_pemesanan');
    }

    public function tipeKamars()
    {
        return $this->hasManyThrough(
            TipeKamar::class,
            DetailPemesanan::class,
            'id_pemesanan',
            'id_tipe_kamar',
            'id_pemesanan',
            'id_tipe_kamar'
        );
    }

    // ── Helper Methods ────────────────────────────────────

    public function isCancellable()
    {
        return in_array($this->status_pemesanan, ['baru', 'Menunggu Konfirmasi']);
    }

    public function isCheckedIn()
    {
        return $this->status_pemesanan === 'check_in';
    }

    public function isCheckedOut()
    {
        return $this->status_pemesanan === 'check_out';
    }

    public function isPaid()
    {
        return $this->status_pemesanan === 'Dibayar';
    }

    public function isConfirmed()
    {
        return $this->status_pemesanan === 'Dikonfirmasi';
    }

    public function isPending()
    {
        return $this->status_pemesanan === 'Menunggu Konfirmasi';
    }

    public function isCancelled()
    {
        return $this->status_pemesanan === 'dibatalkan';
    }

    public function isTransfer()
    {
        return $this->metode_pembayaran === 'transfer';
    }

    public function isTunai()
    {
        return $this->metode_pembayaran === 'tunai';
    }

    public function overlapsWith($checkIn, $checkOut, $tipeKamarId = null, $excludeId = null)
    {
        $query = self::whereIn('status_pemesanan', ['baru', 'Menunggu Konfirmasi', 'Dikonfirmasi', 'Dibayar', 'check_in'])
            ->where(function ($q) use ($checkIn, $checkOut) {
                $q->whereBetween('tgl_check_in', [$checkIn, $checkOut])
                  ->orWhereBetween('tgl_check_out', [$checkIn, $checkOut])
                  ->orWhere(function ($sq) use ($checkIn, $checkOut) {
                      $sq->where('tgl_check_in', '<=', $checkIn)
                         ->where('tgl_check_out', '>=', $checkOut);
                  });
            });

        if ($tipeKamarId) {
            $query->whereHas('detailPemesanans', fn($q) => $q->where('id_tipe_kamar', $tipeKamarId));
        }

        if ($excludeId) {
            $query->where('id_pemesanan', '!=', $excludeId);
        }

        return $query->exists();
    }
}