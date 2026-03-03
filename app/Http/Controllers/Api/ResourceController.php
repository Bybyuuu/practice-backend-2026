<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function index()
    {
        return response()->json(Resource::query()->orderByDesc('id')->get());
    }

    public function show(Resource $resource)
    {
        return response()->json($resource);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'capacity' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'attributes' => ['nullable', 'array'],
        ]);

        $data['capacity']   = $data['capacity'] ?? 1;
        $data['is_active']  = $data['is_active'] ?? true;
        $data['attributes'] = $data['attributes'] ?? [];

        $resource = Resource::create($data);

        return response()->json($resource, 201);
    }

    public function update(Request $request, Resource $resource)
    {
        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'type' => ['sometimes', 'required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'capacity' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'attributes' => ['nullable', 'array'],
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
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'capacity' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'attributes' => ['nullable', 'array'],
        ]);

        $data['capacity']   = $data['capacity'] ?? 1;
        $data['is_active']  = $data['is_active'] ?? true;
        $data['attributes'] = $data['attributes'] ?? [];

        $resource = Resource::create($data);

        return response()->json($resource, 201);
    }

    public function update(Request $request, Resource $resource)
    {
        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'type' => ['sometimes', 'required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'capacity' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'attributes' => ['nullable', 'array'],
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