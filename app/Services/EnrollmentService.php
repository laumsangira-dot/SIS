<?php

namespace App\Services;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class EnrollmentService
{
    /**
     * Check if a student is eligible to enroll in a course.
     */
    public static function isEligible(User $student, Course $course): array
    {
        // 1. Must be a student
        if (!$student->isStudent()) {
            return ['eligible' => false, 'reason' => 'Only students can enroll in courses.'];
        }

        // 2. Check if already enrolled or requested
        $existing = DB::table('course_user')
            ->where('user_id', $student->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existing) {
            if ($existing->enrollment_status === 'approved') {
                return ['eligible' => false, 'reason' => 'Already enrolled in this course.'];
            }
            if ($existing->enrollment_status === 'pending') {
                return ['eligible' => false, 'reason' => 'Enrollment request is already pending approval.'];
            }
        }

        // 3. Program match check (optional, let's make it a warning or allow all if course program is null)
        if ($course->program_id && $student->program_id !== $course->program_id) {
            return ['eligible' => false, 'reason' => 'This course is not in your academic program.'];
        }

        return ['eligible' => true, 'reason' => 'Eligible to enroll.'];
    }

    /**
     * Submit an enrollment request for a student.
     */
    public static function requestEnrollment(User $student, Course $course, string $notes = null): bool
    {
        $check = self::isEligible($student, $course);
        if (!$check['eligible']) {
            return false;
        }

        // Fallback academic year if not present
        $academicYear = $course->academic_year ?? (now()->year . '/' . (now()->year + 1));

        $student->courses()->attach($course->id, [
            'role' => 'student',
            'semester' => $course->semester,
            'academic_year' => $academicYear,
            'enrollment_status' => 'pending',
            'notes' => $notes,
        ]);

        return true;
    }

    /**
     * Approve a pending enrollment.
     */
    public static function approveEnrollment(User $student, Course $course, User $admin): bool
    {
        $updated = DB::table('course_user')
            ->where('user_id', $student->id)
            ->where('course_id', $course->id)
            ->where('enrollment_status', 'pending')
            ->update([
                'enrollment_status' => 'approved',
                'approved_at' => now(),
                'approved_by' => $admin->id,
            ]);

        return $updated > 0;
    }

    /**
     * Reject a pending enrollment.
     */
    public static function rejectEnrollment(User $student, Course $course, User $admin, string $notes = null): bool
    {
        $updated = DB::table('course_user')
            ->where('user_id', $student->id)
            ->where('course_id', $course->id)
            ->where('enrollment_status', 'pending')
            ->update([
                'enrollment_status' => 'rejected',
                'notes' => $notes,
                'approved_at' => now(),
                'approved_by' => $admin->id,
            ]);

        return $updated > 0;
    }
}
