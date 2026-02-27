<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kelas extends Model
{
    use HasFactory;
    protected $fillable = ['nama_kelas', 'wali_kelas'];

    public function penilaians()
{
    return $this->hasMany(Penilaian::class, 'kelas_id');
}
}