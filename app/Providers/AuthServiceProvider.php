<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\{Student, Grade, Attendance};
use App\Policies\{StudentPolicy, GradePolicy, AttendancePolicy};
use App\Services\StatisticsService;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Student::class    => StudentPolicy::class,
        Grade::class      => GradePolicy::class,
        Attendance::class => AttendancePolicy::class,
    ];
        public function register(): void {
        $this->app->singleton(StatisticsService::class);
    }

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
