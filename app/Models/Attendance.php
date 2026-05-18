<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['course_id', 'user_id', 'recorded_by', 'date', 'status', 'remarks'])]
class Attendance extends Model
{
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    
    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
