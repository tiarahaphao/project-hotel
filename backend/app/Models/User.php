<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'user';           // ← Nama tabel
    protected $primaryKey = 'id_user';   // ← Primary key
    public $timestamps = false;          // ← Jika tabel tidak punya timestamps

    protected $fillable = [
        'nama_user',
        'email',
        'password',
        'role',
        'foto',
    ];

    protected $hidden = [
        'password',
    ];
}