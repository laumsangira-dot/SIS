<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\User;

class GradeService
{
    /**
     * Calculate credit-weighted GPA from a collection of assessments.
     */
    public static function calculateGPA($assessments): float
    {
        if ($assessments->isEmpty()) {
            return 0.0;
        }

        $totalWeightedPoints = 0.0;
        $totalCredits = 0;

        foreach ($assessments as $a) {
            $grade = $a->grade ?? Assessment::calculateGrade($a->total_score);
            $points = Assessment::getGradePointsForGrade($grade);
            $credits = $a->course->credits ?? 0;

            $totalWeightedPoints += $points * $credits;
            $totalCredits += $credits;
        }

        return $totalCredits > 0 ? round($totalWeightedPoints / $totalCredits, 2) : 0.0;
    }

    /**
     * Calculate cumulative GPA for a student.
     */
    public static function getCumulativeGPA(User $student): float
    {
        $assessments = Assessment::where('user_id', $student->id)
            ->with('course')
            ->get();

        return self::calculateGPA($assessments);
    }

    /**
     * Get overall GPA classification description.
     */
    public static function getGpaClassification(float $gpa): string
    {
        if ($gpa >= 3.6) return 'Distinction';
        if ($gpa >= 3.0) return 'Credit';
        if ($gpa >= 2.0) return 'Pass';
        return 'Fail';
    }
}
