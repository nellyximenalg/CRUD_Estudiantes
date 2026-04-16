<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    protected $fillable = ['nombre'];

    public function students()
    {
        return $this->hasMany(Student::class);
    }
   public function getColorAttribute()
{
    return 'text-black';
}
}