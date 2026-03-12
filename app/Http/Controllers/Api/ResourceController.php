<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function index(Request $request)
    {
        $query = Resource::query()
            ->withAvg('reviews as average_rating', 'rating')
            ->withCount('reviews');

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', filter_var($request->input('is_active'), FILTER_VALIDATE_BOOL));
        }

        $sortBy = $request->input('sort_by', 'id');
        $sortDir = $request->input('sort_dir', 'desc');

        $allowedSorts = ['id', 'title', 'capacity', 'created_at'];
        if (!in_array($sortBy, $allowedSorts, true)) {
            $sortBy = 'id';
        }

        if (!in_array($sortDir, ['asc', 'desc'], true)) {
            $sortDir = 'desc';
        }

        $query->orderBy($sortBy, $sortDir);

        return response()->json(
            $query->paginate((int) $request->input('per_page', 10))
        );
    }

    public function show(Resource $resource)
    {
        $resource->loadAvg('reviews as average_rating', 'rating')
                 ->loadCount('reviews');

        return response()->json($resource);
    }

    public function store(Request $request)
    {
        abort_unless(in_array($request->user()->role, ['admin', 'manager'], true), 403, 'Forbidden');

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
            'attributes' => ['nullable', 'array'],
        ]);

        $data['capacity'] = $data['capacity'] ?? 1;
        $data['is_active'] = $data['is_active'] ?? true;
        $data['attributes'] = $data['attributes'] ?? [];

        $resource = Resource::create($data);

        return response()->json($resource, 201);
    }

    public function update(Request $request, Resource $resource)
    {
        abort_unless(in_array($request->user()->role, ['admin', 'manager'], true), 403, 'Forbidden');

        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'type' => ['sometimes', 'required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
            'attributes' => ['nullable', 'array'],
        ]);

        $resource->update($data);

        return response()->json($resource);
    }

    public function destroy(Request $request, Resource $resource)
    {
        abort_unless(in_array($request->user()->role, ['admin', 'manager'], true), 403, 'Forbidden');

        $resource->delete();

        return response()->json(['message' => 'Deleted']);
    }

    public function available(Request $request)
    {
        $data = $request->validate([
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'type' => ['nullable', 'string', 'max:100'],
        ]);

        $query = Resource::query()->where('is_active', true);

        if (!empty($data['type'])) {
            $query->where('type', $data['type']);
        }

        $resources = $query->get()->filter(function ($resource) use ($data) {
            $overlapCount = $resource->bookings()
                ->whereIn('status', [0, 1])
                ->where('start_at', '<', $data['end_at'])
                ->where('end_at', '>', $data['start_at'])
                ->count();

            return $overlapCount < $resource->capacity;
        })->values();

        return response()->json($resources);
    }
}