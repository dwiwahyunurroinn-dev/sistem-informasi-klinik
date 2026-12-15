<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $judul = 'Data Pasien';

        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';

        $gender = $request->query('gender');
        $gender = in_array($gender, ['L', 'P'], true) ? $gender : null;

        $allowedSorts = ['name', 'medical_record_number', 'created_at'];
        $sort = $request->query('sort');
        $sort = in_array($sort, $allowedSorts, true) ? $sort : 'name';

        $direction = $request->query('direction') === 'desc' ? 'desc' : 'asc';

        $patients = Patient::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('medical_record_number', 'like', "%{$search}%");
                });
            })
            ->when($gender !== null, fn ($query) => $query->where('gender', $gender))
            ->orderBy($sort, $direction)
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $isFiltered = $search !== '' || $gender !== null;

        return view('pasien.index', compact(
            'judul', 'patients', 'search', 'gender',
            'sort', 'direction', 'isFiltered'
        ));
    }

    public function create()
    {
        return view('pasien.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'medical_record_number' => [
                'required', 'string', 'max:255',
                Rule::unique('patients', 'medical_record_number'),
            ],
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'birth_date' => 'required|date|before_or_equal:today',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('patients', 'public');
        }

        try {
            $validated['photo'] = $photoPath;
            Patient::create($validated);
        } catch (\Throwable $exception) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function show(Patient $pasien)
    {
        return 'Menampilkan pasien dengan ID: ' . $pasien->id;
    }

    public function edit(Patient $pasien)
    {
        return view('pasien.edit', compact('pasien'));
    }

    public function update(Request $request, Patient $pasien)
    {
        $validated = $request->validate([
            'medical_record_number' => [
                'required', 'string', 'max:255',
                Rule::unique('patients', 'medical_record_number')->ignore($pasien->id),
            ],
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'birth_date' => 'required|date|before_or_equal:today',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $oldPhoto = $pasien->photo;
        $newPhoto = null;

        if ($request->hasFile('photo')) {
            $newPhoto = $request->file('photo')->store('patients', 'public');
            $validated['photo'] = $newPhoto;
        } else {
            unset($validated['photo']);
        }

        try {
            $pasien->update($validated);
        } catch (\Throwable $exception) {
            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }

            throw $exception;
        }

        if ($newPhoto && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Patient $pasien)
    {
        if ($pasien->registrations()->exists()) {
            return redirect()
                ->route('pasien.index')
                ->with('error', 'Pasien tidak dapat dihapus karena memiliki data pendaftaran.');
        }

        $photo = $pasien->photo;

        try {
            $pasien->delete();
        } catch (QueryException $exception) {
            if ((string) $exception->getCode() !== '23000') {
                throw $exception;
            }

            return redirect()
                ->route('pasien.index')
                ->with('error', 'Pasien tidak dapat dihapus karena masih digunakan oleh data lain.');
        }

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }
}
