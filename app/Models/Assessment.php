<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['course_id', 'user_id', 'recorded_by', 'type', 'ca_score', 'exam_score', 'grade', 'remarks', 'academic_year', 'semester'])]
class Assessment extends Model
{
    public static function calculateGrade($totalScore): string
    {
        if ($totalScore >= 75) return 'A';
        if ($totalScore >= 65) return 'B';
        if ($totalScore >= 50) return 'C';
        if ($totalScore >= 40) return 'D';
        return 'F';
    }

    public static function getGradePointsForGrade($grade): float
    {
        return match ($grade) {
            'A' => 4.0,
            'B' => 3.0,
            'C' => 2.0,
            'D' => 1.0,
            default => 0.0,
        };
    }

    public function getGradePoints(): float
    {
        $grade = $this->grade ?? self::calculateGrade($this->total_score);
        return self::getGradePointsForGrade($grade);
    }

    public static function getClassification($grade): string
    {
        return match ($grade) {
            'A' => 'Distinction',
            'B' => 'Credit',
            'C' => 'Pass',
            'D' => 'Marginal Pass',
            'F' => 'Fail',
            default => 'Unknown',
        };
    }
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
