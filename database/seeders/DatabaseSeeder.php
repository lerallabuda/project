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
            ['Anna Lind', 'Sertifitseeritud juhendaja 10-aastase kogemusega. Armastab pehmeid ja meditatiivseid praktikaid.', 'Hatha'],
            ['Mikhail Orav', 'Endine sportlane. Juhib dünaamilisi vooge, mille keskmes on hingamine.', 'Vinyasa'],
            ['Liis Tamm', 'Sügava lõdvestuse ja taastumise spetsialist.', 'Yin'],
            ['Kaarel Mets', 'Praktiseerib ashtangat ja õpetab algajatele ohutut tehnikat.', 'Ashtanga'],
        ])->map(fn($i) => Instructor::create([
                'name' => $i[0],
                'bio' => $i[1],
                'specialization' => $i[2],
            ]));

        $classes = [
            ['Hommikune hatha', 'Keha pehme äratamine: põhiasanad ja hingamine.', 'beginner', 60, 15, 0],
            ['Vinyasa voog', 'Sujuv asanate jada hingamise rütmis.', 'intermediate', 75, 20, 1],
            ['Yin ja taastumine', 'Pikad asanahoiud sügavaks lõdvestumiseks.', 'beginner', 90, 18, 2],
            ['Ashtanga alused', 'Klassikaline seeria jõu ja vastupidavuse soovijale.', 'advanced', 90, 25, 3],
            ['Power jooga', 'Intensiivne praktika jõu ja painduvuse arendamiseks.', 'advanced', 60, 22, 1],
            ['Õhtune rahu', 'Õhtune praktika pinge maandamiseks pärast tööpäeva.', 'beginner', 45, 12, 2],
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