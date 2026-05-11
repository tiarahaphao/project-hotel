<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Kamar extends Model
{
    use HasFactory;
    
    protected $table = 'kamar';
    protected $primaryKey = 'id_kamar';
    
    // AKTIFKAN timestamps karena kolom created_at & updated_at sudah ada
    public $timestamps = true;
    
    protected $fillable = [
        'id_tipe_kamar', 
        'nomor_kamar', 
        'status_kamar',
        'tersedia_pada',
    ];
    
    protected $casts = [
        'tersedia_pada' => 'datetime',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
    ];
    
    // Relasi ke TipeKamar
    public function tipeKamar()
    {
        return $this->belongsTo(TipeKamar::class, 'id_tipe_kamar', 'id_tipe_kamar');
    }
    
    // Cek apakah kamar sedang dalam pembersihan
    public function isCleaning()
    {
        if ($this->status_kamar !== 'kotor') {
            return false;
        }
        
        if (!$this->tersedia_pada) {
            return false;
        }
        
        return $this->tersedia_pada->isFuture();
    }
    
    // Sisa waktu pembersihan (detik)
    public function cleaningTimeLeft()
    {
        if (!$this->isCleaning()) {
            return 0;
        }
        
        return max(0, Carbon::now()->diffInSeconds($this->tersedia_pada, false));
    }
}