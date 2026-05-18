<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'code', 'description'])]
class Department extends Model
{
    public function programs()
    {
        return $this->hasMany(Program::class);
    }
    
    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
