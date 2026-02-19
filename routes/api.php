<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController, StudentController, TeacherController,
    AcademicYearController, ClassroomController, SubjectController,
    ClassSubjectController, EnrollmentController, AttendanceController,
    GradeController, UserController, StatisticsController
};

// Public
Route::post('/login', [AuthController::class, 'login']);

// Protected
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    // Users & Roles (Admin only)
    Route::apiResource('users', UserController::class);
    Route::get('roles', fn() => \App\Models\Role::all());

    // Core Resources
    Route::apiResource('students',      StudentController::class);
    Route::get('students/{student}/gpa',[StudentController::class, 'gpa']);
    Route::apiResource('teachers',      TeacherController::class);
    Route::apiResource('academic-years',AcademicYearController::class);
    Route::apiResource('classrooms',    ClassroomController::class);
    Route::apiResource('subjects',      SubjectController::class);
    Route::apiResource('class-subjects',ClassSubjectController::class);
    Route::apiResource('enrollments',   EnrollmentController::class)->except(['show','update']);
    Route::apiResource('attendances',   AttendanceController::class);
    Route::apiResource('grades',        GradeController::class);

    // Statistics
    Route::prefix('statistics')->group(function () {
        Route::get('dashboard',                 [StatisticsController::class, 'dashboard']);
        Route::get('enrollment',                [StatisticsController::class, 'enrollment']);
        Route::get('gender',                    [StatisticsController::class, 'gender']);
        Route::get('student/{student}/grades',  [StatisticsController::class, 'studentGrades']);
    });
});