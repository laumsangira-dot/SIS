<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['department_id', 'name', 'code', 'duration_years'])]
class Program extends Model
{
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    
    public function students()
    {
        return $this->hasMany(User::class);
    }
}
