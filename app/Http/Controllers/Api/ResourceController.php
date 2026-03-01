<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function index()
    {
        return response()->json(Resource::all());
    }

    public function show(Resource $resource)
    {
        return response()->json($resource);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'duration_minutes' => ['nullable', 'integer', 'min:1'],
        ]);

        $resource = Resource::create($data);

        return response()->json($resource, 201);
    }

    public function update(Request $request, Resource $resource)
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'duration_minutes' => ['nullable', 'integer', 'min:1'],
        ]);

        $resource->update($data);

        return response()->json($resource);
    }

    public function destroy(Resource $resource)
    {
        $resource->delete();

        return response()->json(['message' => 'Deleted']);
    }
}