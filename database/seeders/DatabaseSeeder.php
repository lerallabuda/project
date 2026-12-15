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
        // путь картинки из public/ либо null, если она ещё не сгенерирована
        $image = fn (string $path) => file_exists(public_path($path)) ? $path : null;

        // демо-пользователь только для разработки; админа создаёт команда zenco:admin
        $demoUser = null;
        if (app()->environment('local', 'testing')) {
            $demoUser = User::factory()->create([
                'name' => 'Test User',
                'email' => 'user@zenco.test',
            ]);
        }

        $instructors = collect([
            ['Anna Lind', 'Sertifitseeritud juhendaja 10-aastase kogemusega. Armastab pehmeid ja meditatiivseid praktikaid.', 'Hatha', 'instructor-anna'],
            ['Mikhail Orav', 'Endine sportlane. Juhib dünaamilisi vooge, mille keskmes on hingamine.', 'Vinyasa', 'instructor-mikhail'],
            ['Liis Tamm', 'Sügava lõdvestuse ja taastumise spetsialist.', 'Yin', 'instructor-liis'],
            ['Kaarel Mets', 'Praktiseerib ashtangat ja õpetab algajatele ohutut tehnikat.', 'Ashtanga', 'instructor-kaarel'],
        ])->map(fn ($i) => Instructor::create([
            'name' => $i[0],
            'bio' => $i[1],
            'specialization' => $i[2],
            'photo' => $image("images/{$i[3]}-480.webp"),
        ]));

        $classes = [
            ['Hommikune hatha', 'Keha pehme äratamine: põhiasanad ja hingamine.', 'beginner', 60, 15, 0, 'class-1'],
            ['Vinyasa voog', 'Sujuv asanate jada hingamise rütmis.', 'intermediate', 75, 20, 1, 'class-2'],
            ['Yin ja taastumine', 'Pikad asanahoiud sügavaks lõdvestumiseks.', 'beginner', 90, 18, 2, 'class-3'],
            ['Ashtanga alused', 'Klassikaline seeria jõu ja vastupidavuse soovijale.', 'advanced', 90, 25, 3, 'class-2'],
            ['Power jooga', 'Intensiivne praktika jõu ja painduvuse arendamiseks.', 'advanced', 60, 22, 1, 'class-2'],
            ['Õhtune rahu', 'Õhtune praktika pinge maandamiseks pärast tööpäeva.', 'beginner', 45, 12, 2, 'class-3'],
        ];

        foreach ($classes as $i => [$title, $description, $level, $duration, $price, $instructorIndex, $img]) {
            $class = YogaClass::create([
                'instructor_id' => $instructors[$instructorIndex]->id,
                'title' => $title,
                'description' => $description,
                'level' => $level,
                'duration' => $duration,
                'price' => $price,
                'image' => $image("images/{$img}-960.webp"),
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

        if ($demoUser) {
            Booking::create([
                'user_id' => $demoUser->id,
                'schedule_id' => Schedule::first()->id,
                'status' => Booking::CONFIRMED,
            ]);
        }

        if (app()->environment('local', 'testing')) {
            ContactMessage::factory()->count(3)->create();
        }
    }
}
