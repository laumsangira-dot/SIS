<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class ReportService
{
    /**
     * Generate a transcript for a student.
     */
    public function generateTranscript(User $student)
    {
        $assessments = Assessment::where('user_id', $student->id)
            ->with('course')
            ->get();

        // Logic to format data for PDF (e.g. using DomPDF or similar)
        // For now, we'll return the structured data
        return [
            'student' => $student,
            'results' => $assessments->map(function($a) {
                return [
                    'code' => $a->course->code,
                    'name' => $a->course->name,
                    'ca' => $a->ca_score,
                    'exam' => $a->exam_score,
                    'total' => $a->total_score,
                    'grade' => $a->calculateGrade(),
                    'remark' => $a->getClassification(),
                ];
            }),
            'gpa' => $this->calculateGPA($assessments)
        ];
    }

    /**
     * Generate course results report.
     */
    public function generateCourseReport(Course $course)
    {
        $assessments = Assessment::where('course_id', $course->id)
            ->with('student')
            ->get();

        return [
            'course' => $course,
            'students' => $assessments->map(function($a) {
                return [
                    'name' => $a->student->name,
                    'id' => $a->student->student_id_number,
                    'total' => $a->total_score,
                    'grade' => $a->calculateGrade(),
                ];
            })
        ];
    }

    /**
     * Calculate GPA from assessments.
     */
    private function calculateGPA($assessments)
    {
        if ($assessments->isEmpty()) return 0.0;

        $totalPoints = 0;
        foreach ($assessments as $a) {
            $score = $a->total_score;
            if ($score >= 75) $totalPoints += 4.0;
            elseif ($score >= 65) $totalPoints += 3.0;
            elseif ($score >= 50) $totalPoints += 2.0;
            elseif ($score >= 40) $totalPoints += 1.0;
        }

        return number_format($totalPoints / $assessments->count(), 2);
    }
}
