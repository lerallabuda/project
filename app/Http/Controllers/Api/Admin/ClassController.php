<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\YogaClassRequest;
use App\Http\Resources\YogaClassResource;
use App\Models\YogaClass;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class ClassController extends Controller
{
    public function store(YogaClassRequest $request): JsonResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('classes', 'public');
        }

        $class = YogaClass::create($data)->load('instructor');

        return (new YogaClassResource($class))->response()->setStatusCode(201);
    }

    public function update(YogaClassRequest $request, YogaClass $yogaClass): YogaClassResource
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            if ($yogaClass->image) {
                Storage::disk('public')->delete($yogaClass->image);
            }
            $data['image'] = $request->file('image')->store('classes', 'public');
        }

        $yogaClass->update($data);

        return new YogaClassResource($yogaClass->load('instructor'));
    }

    public function destroy(YogaClass $yogaClass): Response
    {
        if ($yogaClass->image) {
            Storage::disk('public')->delete($yogaClass->image);
        }

        $yogaClass->delete();

        return response()->noContent();
    }
}
