<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourierRequest;
use App\Http\Requests\UpdateCourierRequest;
use App\Http\Resources\CourierResource;
use App\Models\Courier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class CourierController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'level' => ['nullable', 'string'],
            'sort' => ['nullable', 'string', Rule::in(['name', 'registered_at'])],
            'direction' => ['nullable', 'string', Rule::in(['asc', 'desc'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = Courier::query();

        // Pencarian multi-kata pada nama kurir, misal ?search=budi+agung -> "Budiono Hadi Agung"
        if (! empty($validated['search'])) {
            $keywords = preg_split('/\s+/', trim($validated['search'])) ?: [];

            foreach ($keywords as $keyword) {
                $query->where('name', 'LIKE', '%' . $keyword . '%');
            }
        }

        // Filter level kurir
        if (! empty($validated['level'])) {
            $levels = collect(explode(',', $validated['level']))
                ->map(fn(string $val) => trim($val))
                ->filter(fn(string $val) => ctype_digit($val) && (int) $val >= 1 && (int) $val <= 5)
                ->map(fn(string $val) => (int) $val)
                ->unique()
                ->values();

            if ($levels->isNotEmpty()) {
                $query->whereIn('level', $levels->all());
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        // Sorting nama kurir
        $sortColumn = $validated['sort'] ?? 'name';
        $direction = $validated['direction'] ?? ($sortColumn === 'registered_at' ? 'desc' : 'asc');

        $query->orderBy($sortColumn, $direction)
            ->orderBy('id', 'asc');

        $perPage = $validated['per_page'] ?? 15;

        return CourierResource::collection(
            $query->paginate($perPage)->withQueryString()
        );
    }

    public function store(StoreCourierRequest $request): JsonResponse
    {
        $data = $request->validated();

        if (empty($data['registered_at'])) {
            $data['registered_at'] = now();
        }

        $courier = Courier::create($data);

        return (new CourierResource($courier))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Courier $courier): CourierResource
    {
        return new CourierResource($courier);
    }

    public function update(UpdateCourierRequest $request, Courier $courier): CourierResource
    {
        $courier->update($request->validated());

        return new CourierResource($courier->fresh());
    }

    public function destroy(Courier $courier): JsonResponse
    {
        $courier->delete();

        return response()->json([
            'message' => 'Courier deleted successfully.',
        ], 200);
    }
}
