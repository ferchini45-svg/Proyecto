<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelicula extends Model
{
    protected $table = 'peliculas';

    protected $fillable = [
        'titulo',
        'descripcion',
        'categoria',
        'imagen',
        'youtube_url',
        'estado'
    ];

    protected $appends = ['imagen_url'];

public function getImagenUrlAttribute()
{
    return url('storage/'.$this->imagen);
}
}

