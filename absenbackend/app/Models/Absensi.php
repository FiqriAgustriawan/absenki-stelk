<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensis';
    protected $fillable = [
        'user_id', 
        'nama_guru', 
        'kelas', 
        'kode_kelas',
        'tanggal', 
        'jam_mengajar', 
        'alasan', 
        'jurusan', 
        'tingkat',
        'tingkat_romawi'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function kelasRelasi()
    {
        return $this->belongsTo(Kelas::class, 'kode_kelas', 'kode_kelas');
    }
}

