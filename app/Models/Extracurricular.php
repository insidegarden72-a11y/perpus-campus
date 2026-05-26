<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Extracurricular extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'coach',
        'schedule',
    ];

    public function students()
    {
        return $this->belongsToMany(Student::class, 'extracurricular_participants');
    }
}
