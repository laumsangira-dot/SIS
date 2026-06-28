<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\User;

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

        return [
            'student' => $student,
            'results' => $assessments->map(function($a) {
                $grade = $a->grade ?? Assessment::calculateGrade($a->total_score);
                return [
                    'code' => $a->course->code ?? 'N/A',
                    'name' => $a->course->name ?? 'N/A',
                    'credits' => $a->course->credits ?? 0,
                    'ca' => $a->ca_score,
                    'exam' => $a->exam_score,
                    'total' => $a->total_score,
                    'grade' => $grade,
                    'remark' => Assessment::getClassification($grade),
                ];
            }),
            'gpa' => GradeService::calculateGPA($assessments)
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
                $grade = $a->grade ?? Assessment::calculateGrade($a->total_score);
                return [
                    'name' => $a->student->full_name ?? $a->student->name ?? 'N/A',
                    'id' => $a->student->student_id_number ?? 'N/A',
                    'ca' => $a->ca_score,
                    'exam' => $a->exam_score,
                    'total' => $a->total_score,
                    'grade' => $grade,
                    'remark' => Assessment::getClassification($grade),
                ];
            })
        ];
    }

    /**
     * Generate attendance report for a student.
     */
    public function generateAttendanceReport(User $student)
    {
        $attendances = Attendance::where('user_id', $student->id)
            ->with('course')
            ->get();

        $byCourse = $attendances->groupBy('course_id');
        $records = [];

        foreach ($byCourse as $courseId => $recordsForCourse) {
            $course = $recordsForCourse->first()->course;
            if (!$course) continue;
            
            $total = $recordsForCourse->count();
            $present = $recordsForCourse->where('status', 'present')->count();
            $absent = $recordsForCourse->where('status', 'absent')->count();
            $excused = $recordsForCourse->where('status', 'excused')->count();
            $late = $recordsForCourse->where('status', 'late')->count();

            $records[] = [
                'code' => $course->code,
                'name' => $course->name,
                'total' => $total,
                'present' => $present,
                'absent' => $absent,
                'excused' => $excused,
                'late' => $late,
                'percentage' => $total > 0 ? round((($present + $late) / $total) * 100, 1) : 100.0,
            ];
        }

        return [
            'student' => $student,
            'records' => $records,
        ];
    }

    /**
     * Generate class attendance report for a course.
     */
    public function generateClassAttendanceReport(Course $course)
    {
        $students = $course->enrolledStudents;
        $attendances = Attendance::where('course_id', $course->id)->get();

        $records = [];
        foreach ($students as $student) {
            $studentAttendances = $attendances->where('user_id', $student->id);
            $total = $studentAttendances->count();
            $present = $studentAttendances->where('status', 'present')->count();
            $absent = $studentAttendances->where('status', 'absent')->count();
            $excused = $studentAttendances->where('status', 'excused')->count();
            $late = $studentAttendances->where('status', 'late')->count();

            $records[] = [
                'id' => $student->student_id_number,
                'name' => $student->full_name,
                'total' => $total,
                'present' => $present,
                'absent' => $absent,
                'excused' => $excused,
                'late' => $late,
                'percentage' => $total > 0 ? round((($present + $late) / $total) * 100, 1) : 100.0,
            ];
        }

        return [
            'course' => $course,
            'records' => $records,
        ];
    }
}
