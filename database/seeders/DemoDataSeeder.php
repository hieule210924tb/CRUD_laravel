<?php

namespace Database\Seeders;

use App\Constants\GenderConstant;
use App\Constants\RoleConstant;
use App\Constants\StudentStatusConstant;
use App\Constants\UserStatusConstant;
use App\Models\Classroom;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $teacherRole = Role::where('code', RoleConstant::TEACHER)->firstOrFail();

        $teachers = collect();
        for ($i = 1; $i <= 5; $i++) {
            $teachers->push(User::updateOrCreate(
                ['email' => "teacher{$i}@school.test"],
                [
                    'role_id' => $teacherRole->id,
                    'name' => "Giáo viên $i",
                    'phone' => '09000000' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                    'password' => Hash::make('password'),
                    'status' => UserStatusConstant::ACTIVE,
                ],
            ));
        }

        $classrooms = collect();
        $grades = [10, 11, 12];
        foreach ($grades as $idx => $grade) {
            foreach (['A1', 'A2'] as $section) {
                $classrooms->push(Classroom::updateOrCreate(
                    ['name' => $grade . $section, 'school_year' => '2025-2026'],
                    [
                        'grade' => $grade,
                        'description' => "Lớp $grade$section năm học 2025-2026",
                    ],
                ));
            }
        }

        $classrooms->each(function (Classroom $classroom, int $idx) use ($teachers) {
            $homeroom = $teachers[$idx % $teachers->count()];
            $other = $teachers[($idx + 1) % $teachers->count()];

            $classroom->teachers()->sync([
                $homeroom->id => ['is_homeroom' => true],
                $other->id => ['is_homeroom' => false],
            ]);
        });

        $genders = GenderConstant::all();
        foreach ($classrooms as $classroom) {
            for ($i = 1; $i <= 5; $i++) {
                $code = $classroom->name . '-' . str_pad((string) $i, 3, '0', STR_PAD_LEFT);
                Student::updateOrCreate(
                    ['student_code' => $code],
                    [
                        'classroom_id' => $classroom->id,
                        'name' => 'Học sinh ' . $code,
                        'dob' => now()->subYears(15)->subDays($i * 7)->toDateString(),
                        'gender' => $genders[$i % count($genders)],
                        'parent_name' => 'Phụ huynh ' . $i,
                        'parent_phone' => '09111' . str_pad((string) $i, 5, '0', STR_PAD_LEFT),
                        'status' => $i === 1 ? StudentStatusConstant::PENDING : StudentStatusConstant::ACTIVE,
                    ],
                );
            }
        }
    }
}
