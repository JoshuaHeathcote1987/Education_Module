<?php

namespace Education\App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = ['name', 'email', 'password'];

    public function classrooms()
    {
        return $this->hasMany(Classroom::class);
    }
}
