<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Instructor;
use App\Models\Schedule;
use App\Models\User;
use App\Models\YogaClass;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Zen',
            'email' => 'admin@zenco.test',
            'role' => 'admin',
        ]);

        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'user@zenco.test',
        ]);

        $instructors = collect([
            ['Anna Lind', 'Сертифицированный инструктор с 10-летним опытом. Любит мягкие, медитативные практики.', 'Hatha'],
            ['Mikhail Orav', 'Бывший спортсмен. Ведёт динамичные потоки с акцентом на дыхание.', 'Vinyasa'],
            ['Liis Tamm', 'Специалист по глубокому расслаблению и восстановлению.', 'Yin'],
            ['Kaarel Mets', 'Практикует Аштангу и обучает безопасной технике для новичков.', 'Ashtanga'],
        ])->map(fn ($i) => Instructor::create([
            'name' => $i[0], 'bio' => $i[1], 'specialization' => $i[2],
        ]));

        $classes = [
            ['Morning Hatha', 'Мягкое пробуждение тела: базовые асаны и дыхание.', 'beginner', 60, 15, 0],
            ['Vinyasa Flow', 'Плавная последовательность поз в ритме дыхания.', 'intermediate', 75, 20, 1],
            ['Yin & Restore', 'Долгие удержания поз для глубокого расслабления.', 'beginner', 90, 18, 2],
            ['Ashtanga Basics', 'Классическая серия для тех, кто хочет силы и выносливости.', 'advanced', 90, 25, 3],
            ['Power Yoga', 'Интенсивная практика для силы и гибкости.', 'advanced', 60, 22, 1],
            ['Evening Calm', 'Вечерняя практика для снятия напряжения после работы.', 'beginner', 45, 12, 2],
        ];

        foreach ($classes as $i => [$title, $description, $level, $duration, $price, $instructorIndex]) {
            $class = YogaClass::create([
                'instructor_id' => $instructors[$instructorIndex]->id,
                'title' => $title,
                'description' => $description,
                'level' => $level,
                'duration' => $duration,
                'price' => $price,
            ]);

            for ($d = 1; $d <= 14; $d++) {
                if (($d + $i) % 3 === 0) {
                    continue;
                }
                Schedule::create([
                    'class_id' => $class->id,
                    'starts_at' => now()->addDays($d)->setTime($d % 2 ? 8 : 18, 30),
                    'capacity' => 12,
                ]);
            }
        }

        // пример бронирования и сообщений
        Booking::create([
            'user_id' => $user->id,
            'schedule_id' => Schedule::first()->id,
            'status' => Booking::CONFIRMED,
        ]);

        ContactMessage::factory()->count(3)->create();
    }
}