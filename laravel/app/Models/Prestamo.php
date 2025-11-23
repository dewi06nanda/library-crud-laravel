<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    use HasFactory;
    public $timestamps = false;
    public function libro()
    {
        return $this->belongsTo('App\Models\Libro', 'idlibro');
    }  
    public function estudiante()
    {
        return $this->belongsTo('App\Models\Estudiante', 'idestudiante');
    }   
}
