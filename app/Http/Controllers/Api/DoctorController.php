<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DoctorResource;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $poliId = $request->query('poli_id');

        $doctors = Doctor::with('poli')
            ->when(is_string($search) && trim($search) !== '', function ($query) use ($search) {
                $search = trim($search);

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('doctor_code', 'like', "%{$search}%");
                });
            })
            ->when(
                $poliId !== null && filter_var($poliId, FILTER_VALIDATE_INT) !== false,
                fn ($query) => $query->where('poli_id', (int) $poliId)
            )
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return DoctorResource::collection($doctors);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'doctor_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('doctors', 'doctor_code'),
            ],
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'required|boolean',
            'poli_id' => [
                'required',
                'integer',
                Rule::exists('polis', 'id')->where('is_active', true),
            ],
        ]);

        $doctor = Doctor::create($validated);
        $doctor->load('poli');

        return (new DoctorResource($doctor))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Doctor $doctor)
    {
        $doctor->load('poli');

        return new DoctorResource($doctor);
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'doctor_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('doctors', 'doctor_code')->ignore($doctor->id),
            ],
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'required|boolean',
            'poli_id' => [
                'required',
                'integer',
                Rule::exists('polis', 'id')->where(function ($query) use ($doctor) {
                    $query->where(function ($q) use ($doctor) {
                        $q->where('is_active', true)
                            ->orWhere('id', $doctor->poli_id);
                    });
                }),
            ],
        ]);

        $doctor->update($validated);
        $doctor->load('poli');

        return new DoctorResource($doctor);
    }

    public function destroy(Doctor $doctor)
    {
        if ($doctor->registrations()->exists()) {
            return response()->json([
                'message' => 'Dokter tidak dapat dihapus karena masih memiliki data pendaftaran.',
            ], 409);
        }

        $doctor->delete();

        return response()->noContent();
    }
}
