<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipeKamar extends Model
{
    protected $table = 'tipe_kamar';
    protected $primaryKey = 'id_tipe_kamar';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false; // ✅ FIX: tabel tidak punya kolom created_at / updated_at
    
    // ⚠️ PENTING: Pastikan TIDAK ada 'icon' di sini!
    protected $fillable = [
        'nama_tipe_kamar',
        'harga',
        'deskripsi',
        'foto',
        'fasilitas_tipe',
        'stok'
    ];
    
    // Relasi ke Kamar
    public function kamars()
    {
        return $this->hasMany(Kamar::class, 'id_tipe_kamar', 'id_tipe_kamar');
    }
}