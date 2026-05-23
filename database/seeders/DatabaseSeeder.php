<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Department;
use App\Models\Program;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use \Illuminate\Database\Console\Seeds\WithoutModelEvents;

    public function run(): void
    {
        // ── 1. Roles ─────────────────────────────────────────────────────────
        $adminRole    = Role::create(['name' => 'Admin']);
        $lecturerRole = Role::create(['name' => 'Lecturer']);
        $studentRole  = Role::create(['name' => 'Student']);

        // ── 2. Departments & Programs ─────────────────────────────────────────
        $departmentsData = [
            ['name' => 'Information and Communication Technology', 'code' => 'ICT',  'programs' => ['BSc Computer Science', 'BSc Information Technology', 'Diploma in ICT']],
            ['name' => 'Mechanical Engineering',                   'code' => 'ME',   'programs' => ['BEng Mechanical Engineering', 'Diploma in Mechanical Engineering']],
            ['name' => 'Civil Engineering',                        'code' => 'CE',   'programs' => ['BEng Civil Engineering', 'Diploma in Civil Engineering']],
            ['name' => 'Electrical Engineering',                   'code' => 'EE',   'programs' => ['BEng Electrical Engineering', 'Diploma in Electrical Engineering']],
            ['name' => 'Business Administration',                  'code' => 'BA',   'programs' => ['BBA Business Administration', 'Diploma in Business Management']],
            ['name' => 'Architecture',                             'code' => 'ARCH', 'programs' => ['BArch Architecture', 'Diploma in Architectural Technology']],
            ['name' => 'Science and Laboratory Technology',        'code' => 'SLT',  'programs' => ['BSc Applied Sciences', 'Diploma in Laboratory Technology']],
            ['name' => 'Automotive Engineering',                   'code' => 'AUTO', 'programs' => ['BEng Automotive Engineering', 'Diploma in Automotive Technology']],
        ];

        $departments = [];
        $programs    = [];

        foreach ($departmentsData as $deptData) {
            $dept = Department::create(['name' => $deptData['name'], 'code' => $deptData['code']]);
            $departments[] = $dept;
            foreach ($deptData['programs'] as $idx => $progName) {
                $prefix = str_contains($progName, 'Diploma') ? 'DIP' : 'BSC';
                $prog = Program::create([
                    'name'          => $progName,
                    'code'          => $prefix . $deptData['code'] . ($idx + 1),
                    'department_id' => $dept->id,
                ]);
                $programs[$dept->id][] = $prog;
            }
        }

        // ── 3. Admin ──────────────────────────────────────────────────────────
        User::create([
            'name'       => 'System Admin',
            'email'      => 'admin@atc.edu',
            'password'   => Hash::make('password'),
            'role_id'    => $adminRole->id,
            'first_name' => 'System',
            'last_name'  => 'Admin',
        ]);

        // ── 4. Lecturers (12) ─────────────────────────────────────────────────
        $lecturerNames = [
            ['first' => 'James',    'last' => 'Kariuki'],
            ['first' => 'Grace',    'last' => 'Mwangi'],
            ['first' => 'Peter',    'last' => 'Ochieng'],
            ['first' => 'Amina',    'last' => 'Hassan'],
            ['first' => 'David',    'last' => 'Njoroge'],
            ['first' => 'Fatuma',   'last' => 'Ali'],
            ['first' => 'Robert',   'last' => 'Waweru'],
            ['first' => 'Miriam',   'last' => 'Akinyi'],
            ['first' => 'Charles',  'last' => 'Otieno'],
            ['first' => 'Josephine','last' => 'Muthoni'],
            ['first' => 'Samuel',   'last' => 'Kimani'],
            ['first' => 'Agnes',    'last' => 'Chebet'],
        ];

        $lecturers = [];
        foreach ($lecturerNames as $i => $l) {
            $dept = $departments[$i % count($departments)];
            $lecturers[] = User::create([
                'name'            => $l['first'] . ' ' . $l['last'],
                'email'           => strtolower($l['first'] . '.' . $l['last']) . '@atc.edu',
                'password'        => Hash::make('password'),
                'role_id'         => $lecturerRole->id,
                'department_id'   => $dept->id,
                'first_name'      => $l['first'],
                'last_name'       => $l['last'],
                'staff_id_number' => 'STF' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
            ]);
        }

        // Also expose a known lecturer login
        $lecturers[0]->email = 'lecturer@atc.edu';
        $lecturers[0]->save();

        // ── 5. Courses (32 across all departments) ────────────────────────────
        $coursesData = [
            // ICT
            ['name' => 'Introduction to Programming',       'code' => 'ICT101', 'credits' => 3, 'dept' => 'ICT',  'sem' => 1, 'year' => 1],
            ['name' => 'Database Systems',                  'code' => 'ICT201', 'credits' => 3, 'dept' => 'ICT',  'sem' => 2, 'year' => 1],
            ['name' => 'Web Development',                   'code' => 'ICT301', 'credits' => 3, 'dept' => 'ICT',  'sem' => 1, 'year' => 2],
            ['name' => 'Software Engineering',              'code' => 'ICT401', 'credits' => 4, 'dept' => 'ICT',  'sem' => 2, 'year' => 2],
            // ME
            ['name' => 'Engineering Mechanics',             'code' => 'ME101',  'credits' => 3, 'dept' => 'ME',   'sem' => 1, 'year' => 1],
            ['name' => 'Thermodynamics',                    'code' => 'ME201',  'credits' => 3, 'dept' => 'ME',   'sem' => 2, 'year' => 1],
            ['name' => 'Machine Design',                    'code' => 'ME301',  'credits' => 4, 'dept' => 'ME',   'sem' => 1, 'year' => 2],
            ['name' => 'Manufacturing Processes',           'code' => 'ME401',  'credits' => 3, 'dept' => 'ME',   'sem' => 2, 'year' => 2],
            // CE
            ['name' => 'Engineering Drawing',               'code' => 'CE101',  'credits' => 3, 'dept' => 'CE',   'sem' => 1, 'year' => 1],
            ['name' => 'Structural Analysis',               'code' => 'CE201',  'credits' => 4, 'dept' => 'CE',   'sem' => 2, 'year' => 1],
            ['name' => 'Construction Technology',           'code' => 'CE301',  'credits' => 3, 'dept' => 'CE',   'sem' => 1, 'year' => 2],
            ['name' => 'Geotechnical Engineering',          'code' => 'CE401',  'credits' => 3, 'dept' => 'CE',   'sem' => 2, 'year' => 2],
            // EE
            ['name' => 'Circuit Theory',                    'code' => 'EE101',  'credits' => 3, 'dept' => 'EE',   'sem' => 1, 'year' => 1],
            ['name' => 'Electronics',                       'code' => 'EE201',  'credits' => 3, 'dept' => 'EE',   'sem' => 2, 'year' => 1],
            ['name' => 'Power Systems',                     'code' => 'EE301',  'credits' => 4, 'dept' => 'EE',   'sem' => 1, 'year' => 2],
            ['name' => 'Control Systems',                   'code' => 'EE401',  'credits' => 3, 'dept' => 'EE',   'sem' => 2, 'year' => 2],
            // BA
            ['name' => 'Principles of Management',          'code' => 'BA101',  'credits' => 3, 'dept' => 'BA',   'sem' => 1, 'year' => 1],
            ['name' => 'Financial Accounting',              'code' => 'BA201',  'credits' => 3, 'dept' => 'BA',   'sem' => 2, 'year' => 1],
            ['name' => 'Marketing Management',              'code' => 'BA301',  'credits' => 3, 'dept' => 'BA',   'sem' => 1, 'year' => 2],
            ['name' => 'Business Law',                      'code' => 'BA401',  'credits' => 3, 'dept' => 'BA',   'sem' => 2, 'year' => 2],
            // ARCH
            ['name' => 'Architectural Design I',            'code' => 'ARCH101','credits' => 4, 'dept' => 'ARCH', 'sem' => 1, 'year' => 1],
            ['name' => 'Building Materials',                'code' => 'ARCH201','credits' => 3, 'dept' => 'ARCH', 'sem' => 2, 'year' => 1],
            ['name' => 'Urban Planning',                    'code' => 'ARCH301','credits' => 3, 'dept' => 'ARCH', 'sem' => 1, 'year' => 2],
            ['name' => 'Sustainable Design',                'code' => 'ARCH401','credits' => 3, 'dept' => 'ARCH', 'sem' => 2, 'year' => 2],
            // SLT
            ['name' => 'General Chemistry',                 'code' => 'SLT101', 'credits' => 3, 'dept' => 'SLT',  'sem' => 1, 'year' => 1],
            ['name' => 'Microbiology',                      'code' => 'SLT201', 'credits' => 3, 'dept' => 'SLT',  'sem' => 2, 'year' => 1],
            ['name' => 'Analytical Chemistry',              'code' => 'SLT301', 'credits' => 4, 'dept' => 'SLT',  'sem' => 1, 'year' => 2],
            ['name' => 'Biochemistry',                      'code' => 'SLT401', 'credits' => 3, 'dept' => 'SLT',  'sem' => 2, 'year' => 2],
            // AUTO
            ['name' => 'Automotive Systems',                'code' => 'AUTO101','credits' => 3, 'dept' => 'AUTO', 'sem' => 1, 'year' => 1],
            ['name' => 'Engine Technology',                 'code' => 'AUTO201','credits' => 3, 'dept' => 'AUTO', 'sem' => 2, 'year' => 1],
            ['name' => 'Vehicle Diagnostics',               'code' => 'AUTO301','credits' => 3, 'dept' => 'AUTO', 'sem' => 1, 'year' => 2],
            ['name' => 'Automotive Electronics',            'code' => 'AUTO401','credits' => 3, 'dept' => 'AUTO', 'sem' => 2, 'year' => 2],
        ];

        $deptMap = [];
        foreach ($departments as $d) {
            $deptMap[$d->code] = $d;
        }

        $courses = [];
        $lecturerIdx = 0;
        foreach ($coursesData as $cd) {
            $dept = $deptMap[$cd['dept']];
            $lecturer = $lecturers[$lecturerIdx % count($lecturers)];
            $prog = $programs[$dept->id][0] ?? null;
            $course = Course::create([
                'name'          => $cd['name'],
                'code'          => $cd['code'],
                'credits'       => $cd['credits'],
                'department_id' => $dept->id,
                'program_id'    => $prog?->id,
                'lecturer_id'   => $lecturer->id,
                'semester'      => $cd['sem'],
                'year_of_study' => $cd['year'],
                'description'   => 'Core course for ' . $dept->name . ' students covering essential concepts.',
            ]);
            $courses[] = $course;
            $lecturerIdx++;
        }

        // ── 6. Students (300) ─────────────────────────────────────────────────
        $firstNames = ['Ali','Beatrice','Charles','Diana','Emmanuel','Fatuma','George','Hannah',
                       'Isaac','Joyce','Kevin','Linda','Moses','Nancy','Oliver','Patricia',
                       'Quincy','Ruth','Samuel','Tabitha','Uriel','Violet','Walter','Xena',
                       'Yusuf','Zipporah','Abdi','Brenda','Caleb','Doris','Edwin','Florence',
                       'Geoffrey','Harriet','Ivan','Janet','Kenneth','Lucy','Martin','Naomi',
                       'Omondi','Purity','Rashid','Stella','Timothy','Umulkher','Vincent','Wanjiku'];

        $lastNames  = ['Kamau','Odhiambo','Wanjiru','Mutua','Otieno','Njoroge','Kipchoge','Akinyi',
                       'Mwangi','Chebet','Kariuki','Adhiambo','Mugo','Waweru','Omondi','Kimani',
                       'Auma','Njenga','Korir','Ndung\'u','Hassan','Nyambura','Langat','Owino',
                       'Muthoni','Barasa','Rotich','Odero','Macharia','Kiptoo'];

        $academicYear = date('Y') . '/' . (date('Y') + 1);
        $allStudents  = [];

        for ($i = 1; $i <= 300; $i++) {
            $firstName  = $firstNames[array_rand($firstNames)];
            $lastName   = $lastNames[array_rand($lastNames)];
            $dept       = $departments[($i - 1) % count($departments)]; // spread evenly
            $deptProgs  = $programs[$dept->id];
            $program    = $deptProgs[array_rand($deptProgs)];
            $year       = rand(1, 3);
            $semester   = rand(1, 2);
            $emailBase  = strtolower($firstName . '.' . $lastName . $i);

            $student = User::create([
                'name'              => $firstName . ' ' . $lastName,
                'email'             => $emailBase . '@student.atc.edu',
                'password'          => Hash::make('password'),
                'role_id'           => $studentRole->id,
                'department_id'     => $dept->id,
                'program_id'        => $program->id,
                'first_name'        => $firstName,
                'last_name'         => $lastName,
                'student_id_number' => 'STD' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'admission_year'    => date('Y') - $year + 1,
                'current_year'      => $year,
                'current_semester'  => $semester,
                'status'            => 'enrolled',
            ]);

            $allStudents[] = $student;
        }

        // Expose known student login
        $allStudents[0]->email = 'student@atc.edu';
        $allStudents[0]->save();

        // ── 7. Enroll students in courses ────────────────────────────────────
        // Each student gets 3–5 courses (mix of their dept courses + cross-dept)
        $courseCount = count($courses);

        foreach ($allStudents as $student) {
            // Primary dept courses (same dept)
            $deptCourses = array_filter($courses, fn($c) => $c->department_id === $student->department_id);
            $deptCourses = array_values($deptCourses);

            // Cross-dept courses (different dept)
            $otherCourses = array_filter($courses, fn($c) => $c->department_id !== $student->department_id);
            $otherCourses = array_values($otherCourses);

            // Pick 2–3 from own dept + 1–2 cross-dept
            $numDept  = rand(2, 3);
            $numCross = rand(1, 2);

            shuffle($deptCourses);
            shuffle($otherCourses);

            $selectedCourses = array_merge(
                array_slice($deptCourses, 0, min($numDept, count($deptCourses))),
                array_slice($otherCourses, 0, min($numCross, count($otherCourses)))
            );

            foreach ($selectedCourses as $course) {
                DB::table('course_user')->insert([
                    'user_id'           => $student->id,
                    'course_id'         => $course->id,
                    'role'              => 'student',
                    'enrollment_status' => 'approved',
                    'semester'          => $course->semester,
                    'academic_year'     => $academicYear,
                    'approved_at'       => now()->subDays(rand(10, 60)),
                    'approved_by'       => 1, // admin
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);
            }
        }

        // ── 8. Attendance records ─────────────────────────────────────────────
        // Generate unique attendance dates per enrollment (no duplicate date per student+course)
        $attendanceRows = [];
        $enrollments = DB::table('course_user')->where('role', 'student')->get();

        // Pre-build a pool of 90 past weekday dates
        $datePools = [];
        for ($d = 1; $d <= 90; $d++) {
            $date = now()->subDays($d);
            // Skip weekends
            if (in_array($date->dayOfWeek, [0, 6])) continue;
            $datePools[] = $date->format('Y-m-d');
        }

        foreach ($enrollments as $enrol) {
            $sessions = rand(10, 20);
            // Shuffle the pool and take $sessions unique dates
            $shuffled = $datePools;
            shuffle($shuffled);
            $selectedDates = array_slice($shuffled, 0, $sessions);

            foreach ($selectedDates as $date) {
                $rand   = rand(1, 100);
                $status = $rand <= 75 ? 'present' : ($rand <= 85 ? 'late' : 'absent');
                $attendanceRows[] = [
                    'user_id'    => $enrol->user_id,
                    'course_id'  => $enrol->course_id,
                    'date'       => $date,
                    'status'     => $status,
                    'remarks'    => $status === 'absent' ? 'Not present' : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // Batch insert attendance
        foreach (array_chunk($attendanceRows, 500) as $chunk) {
            DB::table('attendances')->insert($chunk);
        }

        // ── 9. Assessments (grades) ───────────────────────────────────────────
        // 70% of enrolled students have grades already entered
        $assessmentRows = [];

        foreach ($enrollments as $enrol) {
            if (rand(1, 100) > 70) continue; // 30% no grade yet

            $ca   = round(rand(15, 40) + (rand(0, 9) / 10), 1);  // 15–40
            $exam = round(rand(20, 60) + (rand(0, 9) / 10), 1);  // 20–60
            $total = $ca + $exam;
            $grade = Assessment::calculateGrade($total);

            $assessmentRows[] = [
                'user_id'       => $enrol->user_id,
                'course_id'     => $enrol->course_id,
                'recorded_by'   => 1,
                'type'          => 'Final',
                'ca_score'      => $ca,
                'exam_score'    => $exam,
                'grade'         => $grade,
                'academic_year' => $academicYear,
                'semester'      => $enrol->semester ?? 1,
                'created_at'    => now(),
                'updated_at'    => now(),
            ];
        }

        foreach (array_chunk($assessmentRows, 500) as $chunk) {
            DB::table('assessments')->insert($chunk);
        }

        $this->command->info('✅ Seeded: 8 departments, 16+ programs, 32 courses, 12 lecturers, 300 students with enrollments, attendance, and grades.');
    }
}
