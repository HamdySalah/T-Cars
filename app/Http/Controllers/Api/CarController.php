<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCarRequest;
use App\Http\Resources\CarResource;
use App\Models\Car;
use App\Models\CarImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    
    // GET /api/cars?city_id=&status=&page=
    public function index(Request $request)
    {
        $validated = $request->validate([
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'status' => ['nullable', 'in:new,used'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $perPage = $validated['per_page'] ?? 15;

        $cars = Car::query()
            ->with(['user:id,name,phone', 'city:id,name', 'images:id,car_id,image_path']) // eager load
            ->filterCity($validated['city_id'] ?? null)
            ->filterStatus($validated['status'] ?? null)
            ->latest('cars.id')
            ->paginate($perPage)
            ->appends($request->query()); // keep query params in pagination links

        return CarResource::collection($cars);
    }

    // POST /api/cars
    public function store(StoreCarRequest $request)
    {
        $data = $request->validated();

        // If using auth, associate with authenticated user
        $userId = $request->user()?->id ?? $request->input('user_id');

        if (!$userId) {
            return response()->json(['message' => 'User not specified.'], 422);
        }

        DB::beginTransaction();
        try {
            $car = Car::create([
                'user_id' => $userId,
                'city_id' => $data['city_id'],
                'title' => $data['title'],
                'brand' => $data['brand'],
                'model' => $data['model'],
                'year' => $data['year'],
                'price' => $data['price'],
                'status' => $data['status'],
                'description' => $data['description'] ?? null,
            ]);

            // Store images (exactly 5)
            foreach ($data['images'] as $imageFile) {
                $path = $imageFile->store('cars/' . $car->id, 'public');
                CarImage::create([
                    'car_id' => $car->id,
                    'image_path' => $path,
                ]);
            }

            DB::commit();

            return (new CarResource(
                $car->load(['user:id,name,phone', 'city:id,name', 'images:id,car_id,image_path'])
            ))->response()->setStatusCode(201);
        } catch (\Throwable $e) {
            DB::rollBack();
            // Optional: clean up any stored files if partial success occurred
            return response()->json([
                'message' => 'Failed to create car',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}