<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['department_id', 'program_id', 'lecturer_id', 'name', 'code', 'credits', 'description', 'semester', 'year_of_study'])]
class Course extends Model
{
    public function students()
    {
        return $this->belongsToMany(User::class)->whereHas('role', function($q) {
            $q->where('name', 'Student');
        });
    }

    public function lecturer()
    {
        return $this->belongsTo(User::class, 'lecturer_id');
    }
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    
    public function users()
    {
        return $this->belongsToMany(User::class)->withPivot(['role', 'semester', 'academic_year'])->withTimestamps();
    }
    
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
    
    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }
}
