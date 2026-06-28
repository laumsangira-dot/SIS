<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['department_id', 'program_id', 'lecturer_id', 'name', 'code', 'credits', 'description', 'semester', 'year_of_study'])]
class Course extends Model
{
    public function students()
    {
        return $this->belongsToMany(User::class)
            ->wherePivot('role', 'student')
            ->withPivot(['role', 'semester', 'academic_year', 'enrollment_status', 'notes', 'approved_at', 'approved_by'])
            ->withTimestamps();
    }

    public function enrolledStudents()
    {
        return $this->belongsToMany(User::class)
            ->wherePivot('role', 'student')
            ->wherePivot('enrollment_status', 'approved')
            ->withPivot(['role', 'semester', 'academic_year', 'enrollment_status', 'notes', 'approved_at', 'approved_by'])
            ->withTimestamps();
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
        return $this->belongsToMany(User::class)->withPivot(['role', 'semester', 'academic_year', 'enrollment_status', 'notes', 'approved_at', 'approved_by'])->withTimestamps();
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
