<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name', 'email', 'password', 'role_id', 'department_id', 'program_id',
    'first_name', 'last_name', 'middle_name', 'phone', 'dob',
    'student_id_number', 'admission_year', 'current_year', 'current_semester',
    'staff_id_number'
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class)
            ->withPivot(['role', 'semester', 'academic_year', 'enrollment_status', 'notes', 'approved_at', 'approved_by'])
            ->withTimestamps();
    }

    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class)
            ->wherePivot('role', 'student')
            ->wherePivot('enrollment_status', 'approved')
            ->withPivot(['role', 'semester', 'academic_year', 'enrollment_status', 'notes', 'approved_at', 'approved_by'])
            ->withTimestamps();
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }

    public function isAdmin(): bool
    {
        return $this->role && $this->role->name === 'Admin';
    }

    public function isLecturer(): bool
    {
        return $this->role && $this->role->name === 'Lecturer';
    }

    public function isStudent(): bool
    {
        return $this->role && $this->role->name === 'Student';
    }

    public function getFullNameAttribute(): string
    {
        $middle = $this->middle_name ? $this->middle_name . ' ' : '';
        return "{$this->first_name} {$middle}{$this->last_name}";
    }

    public function scopeStudents($query)
    {
        return $query->whereHas('role', function ($q) {
            $q->where('name', 'Student');
        });
    }

    public function scopeLecturers($query)
    {
        return $query->whereHas('role', function ($q) {
            $q->where('name', 'Lecturer');
        });
    }

    public function scopeAdmins($query)
    {
        return $query->whereHas('role', function ($q) {
            $q->where('name', 'Admin');
        });
    }
}
