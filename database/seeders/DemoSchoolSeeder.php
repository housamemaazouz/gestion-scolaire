<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Fee;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use App\Support\DemoData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

/**
 * ملء تجريبي كامل: مؤسسة "مؤسسة النموذج" بأربعة أقسام وأربعين تلميذا،
 * مع أسبوعين من الحضور، ونقط الدورة الأولى، وواجبات شهرين.
 */
class DemoSchoolSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(20261212);

        $admin = User::create([
            'name' => 'عبد الله الفاسي',
            'email' => 'admin@madrasa.test',
            'phone' => '0661000001',
            'role' => User::ROLE_ADMIN,
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $teachers = [];
        foreach (DemoData::TEACHER_NAMES as $index => $name) {
            $teachers[] = User::create([
                'name' => $name,
                'email' => 'teacher'.($index + 1).'@madrasa.test',
                'phone' => DemoData::phone($index + 40),
                'role' => User::ROLE_TEACHER,
                'password' => Hash::make('password'),
                'is_active' => true,
            ]);
        }

        $classesData = [
            ['name' => 'القسم أ', 'level' => 'الأولى ابتدائي', 'room' => 'قاعة 1'],
            ['name' => 'القسم ب', 'level' => 'الثانية ابتدائي', 'room' => 'قاعة 2'],
            ['name' => 'القسم أ', 'level' => 'الثالثة ابتدائي', 'room' => 'قاعة 3'],
            ['name' => 'القسم ب', 'level' => 'الرابعة ابتدائي', 'room' => 'قاعة 4'],
        ];

        $subjectsData = [
            ['name' => 'اللغة العربية', 'coefficient' => 3],
            ['name' => 'الرياضيات', 'coefficient' => 3],
            ['name' => 'اللغة الفرنسية', 'coefficient' => 2],
            ['name' => 'النشاط العلمي', 'coefficient' => 1],
            ['name' => 'التربية الإسلامية', 'coefficient' => 1],
        ];

        $classes = [];
        foreach ($classesData as $i => $data) {
            $class = SchoolClass::create([
                'name' => $data['name'],
                'level' => $data['level'],
                'room' => $data['room'],
                'capacity' => 30,
                'teacher_id' => $teachers[$i]->id,
            ]);

            foreach ($subjectsData as $subject) {
                Subject::create([
                    'class_id' => $class->id,
                    'name' => $subject['name'],
                    'coefficient' => $subject['coefficient'],
                ]);
            }

            $classes[] = $class;
        }

        // 40 تلميذا: 10 في كل قسم.
        $students = [];
        $registration = 1;
        foreach ($classes as $class) {
            for ($i = 0; $i < 10; $i++) {
                $person = DemoData::studentName($registration);
                $students[] = Student::create([
                    'registration_no' => '2026-'.str_pad((string) $registration, 3, '0', STR_PAD_LEFT),
                    'name' => $person['name'],
                    'class_id' => $class->id,
                    'gender' => $person['gender'],
                    'birth_date' => Carbon::now()->subYears(7 + ($class->id % 3))->subDays($registration * 11)->toDateString(),
                    'guardian_name' => DemoData::guardianName($registration, $person['name']),
                    'guardian_phone' => DemoData::phone($registration),
                    'guardian_relation' => $registration % 4 === 0 ? 'الأم' : 'الأب',
                    'status' => 'active',
                ]);
                $registration++;
            }
        }

        // الحضور: آخر عشرة أيام دراسية (بدون الأحد، لأن السبت يوم دراسة في المؤسسة).
        $reasonPool = ['مرض', 'موعد طبي', 'ظرف عائلي', 'تأخر النقل'];
        $days = [];
        $cursor = Carbon::today();
        while (count($days) < 10) {
            if ($cursor->dayOfWeek !== Carbon::SUNDAY) {
                $days[] = $cursor->copy();
            }
            $cursor->subDay();
        }
        $days = array_reverse($days);

        foreach ($days as $day) {
            foreach ($students as $index => $student) {
                $roll = mt_rand(1, 100);
                $troublemaker = in_array($index % 10, [2, 7], true);

                if ($roll <= ($troublemaker ? 12 : 4)) {
                    $status = Attendance::ABSENT;
                    $reason = null;
                } elseif ($roll <= ($troublemaker ? 20 : 9)) {
                    $status = Attendance::EXCUSED;
                    $reason = $reasonPool[mt_rand(0, count($reasonPool) - 1)];
                } else {
                    $status = Attendance::PRESENT;
                    $reason = null;
                }

                Attendance::create([
                    'student_id' => $student->id,
                    'class_id' => $student->class_id,
                    'date' => $day->toDateString(),
                    'status' => $status,
                    'reason' => $reason,
                    'recorded_by' => $student->schoolClass->teacher_id,
                ]);
            }
        }

        // النقط: الدورة الأولى لكل تلميذ في كل مواد قسمه.
        foreach ($classes as $class) {
            $subjects = Subject::where('class_id', $class->id)->get();
            $classStudents = Student::where('class_id', $class->id)->get();

            foreach ($classStudents as $student) {
                foreach ($subjects as $subject) {
                    if (mt_rand(1, 100) <= 3) {
                        continue; // بعض النقط غير المكتملة، كما يحدث فعليا.
                    }

                    Grade::create([
                        'student_id' => $student->id,
                        'subject_id' => $subject->id,
                        'term' => 1,
                        'mark' => mt_rand(900, 1900) / 100,
                    ]);
                }
            }
        }

        // الواجبات الشهرية: الشهر الماضي كامل، والشهر الجاري جزئي.
        $current = Carbon::now()->startOfMonth();
        $previous = $current->copy()->subMonth();
        $amount = (float) config('school.monthly_fee');

        foreach ($students as $index => $student) {
            Fee::create([
                'student_id' => $student->id,
                'month' => $previous->format('Y-m'),
                'amount' => $amount,
                'paid_at' => $index % 13 === 0 ? null : $previous->copy()->addDays(9),
                'note' => null,
            ]);

            $paid = ($index % 10) < 6;
            Fee::create([
                'student_id' => $student->id,
                'month' => $current->format('Y-m'),
                'amount' => $amount,
                'paid_at' => $paid ? $current->copy()->addDays(4) : null,
                'note' => null,
            ]);
        }
    }
}
