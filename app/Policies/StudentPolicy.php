<?php
namespace App\Policies;
use App\Models\User;
use App\Models\Student;

class StudentPolicy
{
    public function viewAny(User $user): bool { return true; }
    public function view(User $user, Student $student): bool
    {
        if ($user->isAdmin() || $user->isTeacher()) return true;
        return $user->student?->id === $student->id;
    }
    public function create(User $user): bool  { return $user->isAdmin(); }
    public function update(User $user): bool  { return $user->isAdmin(); }
    public function delete(User $user): bool  { return $user->isAdmin(); }
}