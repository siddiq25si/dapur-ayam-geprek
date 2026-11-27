<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GaleriKatering extends Model
{
    use HasFactory;

    protected $table = 'galeri_katering';
    protected $primaryKey = 'id_galeri';

    protected $fillable = [
        'judul_foto',
        'file_foto',
    ];
}