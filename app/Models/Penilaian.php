<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    use HasFactory;

    protected $table = 'penilaians';
    protected $fillable = ['kelas_id', 'user_id', 'rate', 'status'];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function details()
    {
        return $this->hasMany(DetailPenilaian::class, 'penilaian_id');
    }
}