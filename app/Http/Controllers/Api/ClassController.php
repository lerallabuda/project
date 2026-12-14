<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\YogaClassResource;
use App\Models\Booking;
use App\Models\YogaClass;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class ClassController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'level' => ['nullable', Rule::in(YogaClass::LEVELS)],
            'instructor_id' => ['nullable', 'integer'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', Rule::in(['newest', 'price_asc', 'price_desc', 'duration'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $query = YogaClass::query()->with('instructor')->filter($data);

        match ($data['sort'] ?? 'newest') {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'duration' => $query->orderBy('duration'),
            default => $query->latest('id'),
        };

        return YogaClassResource::collection(
            $query->paginate($data['per_page'] ?? 9)->withQueryString()
        );
    }

    public function show(YogaClass $yogaClass): YogaClassResource
    {
        $yogaClass->load([
            'instructor',
            'schedules' => fn ($q) => $q
                ->where('starts_at', '>', now())
                ->orderBy('starts_at')
                ->withCount(['bookings as taken_count' => fn ($b) => $b->where('status', Booking::CONFIRMED)]),
        ]);

        return new YogaClassResource($yogaClass);
    }
}
