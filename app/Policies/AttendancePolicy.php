<?php
namespace App\Policies;
use App\Models\User;
use App\Models\Attendance;


class AttendancePolicy
{
    public function viewAny(User $user): bool { return true; }
    public function create(User $user): bool  { return $user->isAdmin() || $user->isTeacher(); }
    public function update(User $user): bool  { return $user->isAdmin() || $user->isTeacher(); }
    public function delete(User $user): bool  { return $user->isAdmin(); }
}