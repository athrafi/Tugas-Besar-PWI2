<?php

namespace App\Http\Controllers; // Eh salah namespace, yang bener bawah ini:
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    // --- BARIS SAKTI ANTIPROTEKSI ---
    // Ini artinya: Semua kolom boleh diisi manual, kecuali ID.
    protected $guarded = ['id']; 

    // Relasi ke Audio
    public function audios()
    {
        return $this->hasMany(Audio::class);
    }

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}