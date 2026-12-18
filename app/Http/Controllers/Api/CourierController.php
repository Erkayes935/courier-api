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
use Illuminate\Http\Response;

class CourierController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Courier::query();

        // 1. Filter Search multi-kata (?search=budi+agung -> cocok dengan "Budiono Hadi Agung")
        if ($request->filled('search')) {
            $keywords = preg_split('/\s+/', trim($request->string('search')));

            $query->where(function ($q) use ($keywords) {
                foreach ($keywords as $word) {
                    $q->where('name', 'LIKE', '%' . $word . '%');
                }
            });
        }

        // 2. Filter Level (?level=2,3)
        if ($request->filled('level')) {
            $levels = array_filter(
                explode(',', $request->string('level')),
                fn ($val) => is_numeric(trim($val))
            );

            if (!empty($levels)) {
                $query->whereIn('level', array_map('intval', $levels));
            }
        }

        // 3. Sorting: Default berdasarkan nama (ASC), override jika minta tanggal didaftarkan
        $sortBy = $request->string('sort_by', 'name')->toString();
        $sortDirection = strtolower($request->string('sort_direction', 'asc')->toString()) === 'desc'
            ? 'desc'
            : 'asc';

        if ($sortBy === 'registered_at') {
            $query->orderBy('registered_at', $sortDirection);
        } else {
            $query->orderBy('name', $sortDirection);
        }

        // 4. Pagination (default 10 per halaman, bisa diatur via ?per_page=)
        $perPage = min((int) $request->input('per_page', 10), 100);

        return CourierResource::collection(
            $query->paginate($perPage)->withQueryString()
        );
    }

    public function store(StoreCourierRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['registered_at'] = $data['registered_at'] ?? now();

        $courier = Courier::create($data);

        return (new CourierResource($courier))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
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
        ], Response::HTTP_OK);
    }
}
