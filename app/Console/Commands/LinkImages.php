<?php

namespace App\Console\Commands;

use App\Models\Instructor;
use App\Models\YogaClass;
use Illuminate\Console\Command;

class LinkImages extends Command
{
    protected $signature = 'zenco:images';

    protected $description = 'Attach generated images from public/images to demo classes and instructors';

    private const INSTRUCTORS = [
        'Anna Lind' => 'instructor-anna',
        'Mikhail Orav' => 'instructor-mikhail',
        'Liis Tamm' => 'instructor-liis',
        'Kaarel Mets' => 'instructor-kaarel',
    ];

    private const CLASSES = [
        'Hommikune hatha' => 'class-1',
        'Vinyasa voog' => 'class-2',
        'Yin ja taastumine' => 'class-3',
        'Ashtanga alused' => 'class-2',
        'Power jooga' => 'class-2',
        'Õhtune rahu' => 'class-3',
    ];

    public function handle(): int
    {
        $updated = 0;

        foreach (self::INSTRUCTORS as $name => $file) {
            if ($path = $this->find($file)) {
                $updated += Instructor::where('name', $name)
                    ->where(fn ($q) => $q->whereNull('photo')->orWhere('photo', 'like', 'images/%'))
                    ->update(['photo' => $path]);
            } else {
                $this->warn("Missing image: {$file}");
            }
        }

        foreach (self::CLASSES as $title => $file) {
            if ($path = $this->find($file)) {
                $updated += YogaClass::where('title', $title)
                    ->where(fn ($q) => $q->whereNull('image')->orWhere('image', 'like', 'images/%'))
                    ->update(['image' => $path]);
            } else {
                $this->warn("Missing image: {$file}");
            }
        }

        $this->info("Updated records: {$updated}");

        return self::SUCCESS;
    }

    // самая крупная версия до 960 px; загруженные админом фото не трогаем
    private function find(string $name): ?string
    {
        $widths = collect(glob(public_path("images/{$name}-*.webp")) ?: [])
            ->map(fn ($file) => (int) preg_replace('/^.*-(\d+)\.webp$/', '$1', basename($file)))
            ->filter()
            ->sort()
            ->values();

        if ($widths->isEmpty()) {
            return null;
        }

        // самая крупная версия до 960 px, иначе самая маленькая из имеющихся
        $width = $widths->filter(fn ($w) => $w <= 960)->last() ?? $widths->first();

        return "images/{$name}-{$width}.webp";
    }
}
