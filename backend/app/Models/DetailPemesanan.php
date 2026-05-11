<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPemesanan extends Model
{
    protected $table      = 'detail_pemesanan';
    protected $primaryKey = 'id_detail_pemesanan';
    public    $timestamps = false;

    protected $fillable = [
        'id_pemesanan',
        'id_tipe_kamar',
        'id_kamar',
        'nama_tamu_spesifik',
        'harga_kamar_instance',
    ];

    protected $casts = [
        'id_detail_pemesanan'  => 'integer',
        'id_pemesanan'         => 'integer',
        'id_tipe_kamar'        => 'integer',
        'id_kamar'             => 'integer',
        'harga_kamar_instance' => 'decimal:2',
    ];

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'id_pemesanan', 'id_pemesanan');
    }

    public function tipeKamar()
    {
        return $this->belongsTo(TipeKamar::class, 'id_tipe_kamar', 'id_tipe_kamar');
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }
}