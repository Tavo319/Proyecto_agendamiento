<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Consultorio extends Model
{
    use HasFactory;

    protected $fillable = ['nombre','ubicacion','capacidad','telefono','especialidad','estado'];

    public function doctores(){
        return $this->hasMany (related: Doctor::class);
    }

    public function horarios(){
        return $this->hasMany(related: Horario::class);
    }
}
