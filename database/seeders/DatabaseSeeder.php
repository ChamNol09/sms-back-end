<?php

use Illuminate\Database\Seeder;
use App\Models\{Role, User, AcademicYear, Teacher, Student, Classroom, Subject};
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        $adminRole   = Role::create(['role_name' => 'Admin',   'description' => 'Full system access']);
        $teacherRole = Role::create(['role_name' => 'Teacher', 'description' => 'Classroom management']);
        $studentRole = Role::create(['role_name' => 'Student', 'description' => 'Student access']);

        // Admin user
        User::create([
            'username'  => 'admin',
            'password'  => Hash::make('password'),
            'role_id'   => $adminRole->id,
            'is_active' => true,
        ]);

        // Academic Year
        $year = AcademicYear::create([
            'name'       => '2024-2025',
            'start_date' => '2024-09-01',
            'end_date'   => '2025-06-30',
            'is_current' => true,
        ]);

        // Subjects
        $subjects = [
            ['subject_name' => 'Mathematics',    'subject_code' => 'MATH101', 'credits' => 4],
            ['subject_name' => 'Physics',         'subject_code' => 'PHY101',  'credits' => 3],
            ['subject_name' => 'Chemistry',       'subject_code' => 'CHEM101', 'credits' => 3],
            ['subject_name' => 'English',         'subject_code' => 'ENG101',  'credits' => 3],
            ['subject_name' => 'Computer Science','subject_code' => 'CS101',   'credits' => 3],
        ];
        foreach ($subjects as $s) Subject::create($s);

        // Teachers
        $teacherUser = User::create(['username' => 'teacher1', 'password' => Hash::make('password'), 'role_id' => $teacherRole->id]);
        $teacher = Teacher::create([
            'user_id' => $teacherUser->id, 'employee_id' => 'EMP001',
            'specialization' => 'Mathematics', 'date_joined' => '2020-01-15',
            'first_name' => 'Jane', 'last_name' => 'Smith', 'gender' => 'female',
            'email' => 'jane.smith@school.edu', 'date_of_birth' => '1985-03-20',
        ]);

        // Classroom
        $classroom = Classroom::create([
            'class_name' => 'Grade 10', 'section' => 'A',
            'capacity' => 30, 'homeroom_teacher_id' => $teacher->id,
            'academic_year_id' => $year->id,
        ]);

        // Student
        $studentUser = User::create(['username' => 'student1', 'password' => Hash::make('password'), 'role_id' => $studentRole->id]);
        $student = Student::create([
            'user_id' => $studentUser->id, 'admission_number' => 'STU2024001',
            'admission_date' => '2024-09-01', 'first_name' => 'John',
            'last_name' => 'Doe', 'gender' => 'male',
            'email' => 'john.doe@student.edu', 'date_of_birth' => '2008-05-14',
        ]);

        // Enroll student
        $student->enroll($classroom);
    }
}
