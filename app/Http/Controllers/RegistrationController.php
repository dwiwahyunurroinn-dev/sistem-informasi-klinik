<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';

        $doctorId = $request->query('doctor_id');
        $doctorId = is_string($doctorId)
            && ctype_digit($doctorId)
            && (int) $doctorId > 0
                ? (int) $doctorId
                : null;

        $status = $request->query('status');
        $status = is_string($status)
            && array_key_exists($status, Registration::STATUSES)
                ? $status
                : null;

        $date = $request->query('date');

        if (
            !is_string($date)
            || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)
            || !checkdate(
                (int) substr($date, 5, 2),
                (int) substr($date, 8, 2),
                (int) substr($date, 0, 4)
            )
        ) {
            $date = null;
        }

        $direction = $request->query('direction') === 'asc'
            ? 'asc'
            : 'desc';

        $registrations = Registration::query()
            ->with(['patient', 'doctor', 'queue'])
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('patient', function ($patientQuery) use ($search) {
                    $patientQuery->where('name', 'like', "%{$search}%");
                });
            })
            ->when($doctorId !== null, function ($query) use ($doctorId) {
                $query->where('doctor_id', $doctorId);
            })
            ->when($status !== null, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($date !== null, function ($query) use ($date) {
                $query->whereDate('registration_date', $date);
            })
            ->orderBy('registration_date', $direction)
            ->orderBy('id', $direction)
            ->paginate(10)
            ->withQueryString();

        $doctors = Doctor::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        $statuses = Registration::STATUSES;

        $isFiltered = $search !== ''
            || $doctorId !== null
            || $status !== null
            || $date !== null;

        return view('pendaftaran.index', compact(
            'registrations',
            'doctors',
            'statuses',
            'search',
            'doctorId',
            'status',
            'date',
            'direction',
            'isFiltered'
        ));
    }

    public function create()
    {
        return view('pendaftaran.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        DB::transaction(function () use ($validated) {
            $doctor = Doctor::whereKey($validated['doctor_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!$doctor->is_active) {
                throw ValidationException::withMessages([
                    'doctor_id' => 'Dokter sudah tidak aktif dan tidak dapat dipilih.',
                ]);
            }

            $registration = Registration::create([
                'patient_id' => $validated['patient_id'],
                'doctor_id' => $validated['doctor_id'],
                'registration_date' => $validated['registration_date'],
                'complaint' => $validated['complaint'] ?? null,
                'status' => 'waiting',
            ]);

            Queue::create([
                'registration_id' => $registration->id,
                'queue_number' => $this->nextQueueNumber(),
                'status' => 'waiting',
            ]);
        });

        return redirect()
            ->route('pendaftaran.index')
            ->with('success', 'Pendaftaran berhasil dibuat dan nomor antrean berhasil diterbitkan.');
    }

    public function start(Registration $pendaftaran)
    {
        DB::transaction(function () use ($pendaftaran) {
            $registration = Registration::whereKey($pendaftaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($registration->status !== 'waiting') {
                throw ValidationException::withMessages([
                    'status' => 'Pemeriksaan hanya dapat dimulai dari status Menunggu.',
                ]);
            }

            $queue = Queue::where('registration_id', $registration->id)
                ->lockForUpdate()
                ->first();

            // Data pendaftaran lama mungkin belum memiliki antrean.
            if (!$queue) {
                $queue = Queue::create([
                    'registration_id' => $registration->id,
                    'queue_number' => $this->nextQueueNumber(),
                    'status' => 'waiting',
                ]);
            }

            $registration->update(['status' => 'in_progress']);
            $queue->update(['status' => 'in_progress']);
        });

        return redirect()
            ->route('pendaftaran.index')
            ->with('success', 'Pemeriksaan pasien berhasil dimulai.');
    }

    public function complete(Registration $pendaftaran)
    {
        DB::transaction(function () use ($pendaftaran) {
            $registration = Registration::whereKey($pendaftaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($registration->status !== 'in_progress') {
                throw ValidationException::withMessages([
                    'status' => 'Pemeriksaan hanya dapat diselesaikan jika sedang berlangsung.',
                ]);
            }

            $queue = Queue::where('registration_id', $registration->id)
                ->lockForUpdate()
                ->first();

            if (!$queue) {
                $queue = Queue::create([
                    'registration_id' => $registration->id,
                    'queue_number' => $this->nextQueueNumber(),
                    'status' => 'in_progress',
                ]);
            }

            $registration->update(['status' => 'completed']);
            $queue->update(['status' => 'completed']);
        });

        return redirect()
            ->route('pendaftaran.index')
            ->with('success', 'Pemeriksaan pasien berhasil diselesaikan.');
    }

    public function edit(Registration $pendaftaran)
    {
        if (in_array($pendaftaran->status, ['completed', 'done', 'cancelled'], true)) {
            return redirect()
                ->route('pendaftaran.index')
                ->withErrors(['status' => 'Pendaftaran yang sudah selesai atau dibatalkan tidak dapat diedit.']);
        }

        return view('pendaftaran.edit', $this->formData($pendaftaran));
    }

    public function update(Request $request, Registration $pendaftaran)
    {
        if (in_array($pendaftaran->status, ['completed', 'done', 'cancelled'], true)) {
            return redirect()
                ->route('pendaftaran.index')
                ->withErrors(['status' => 'Pendaftaran yang sudah selesai atau dibatalkan tidak dapat diedit.']);
        }

        $validated = $request->validate($this->rules($pendaftaran));

        DB::transaction(function () use ($validated, $pendaftaran) {
            $registration = Registration::whereKey($pendaftaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($registration->status, ['completed', 'done', 'cancelled'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Pendaftaran ini sudah tidak dapat diedit.',
                ]);
            }

            $doctor = Doctor::whereKey($validated['doctor_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!$doctor->is_active && (int) $doctor->id !== (int) $registration->doctor_id) {
                throw ValidationException::withMessages([
                    'doctor_id' => 'Dokter tidak aktif tidak dapat dipilih.',
                ]);
            }

            $registration->update([
                'patient_id' => $validated['patient_id'],
                'doctor_id' => $validated['doctor_id'],
                'registration_date' => $validated['registration_date'],
                'complaint' => $validated['complaint'] ?? null,
            ]);
        });

        return redirect()
            ->route('pendaftaran.index')
            ->with('success', 'Data pendaftaran berhasil diperbarui.');
    }

    public function destroy(Registration $pendaftaran)
    {
        $pendaftaran->delete();

        return redirect()
            ->route('pendaftaran.index')
            ->with('success', 'Data pendaftaran berhasil dihapus.');
    }

    private function nextQueueNumber(): int
    {
        return ((int) Queue::whereDate('created_at', today())
            ->max('queue_number')) + 1;
    }

    private function rules(?Registration $pendaftaran = null): array
    {
        return [
            'patient_id' => [
                'required',
                'integer',
                Rule::exists('patients', 'id'),
            ],
            'doctor_id' => [
                'required',
                'integer',
                Rule::exists('doctors', 'id')->where(
                    function ($query) use ($pendaftaran) {
                        $query->where(function ($query) use ($pendaftaran) {
                            $query->where('is_active', true);

                            if ($pendaftaran !== null) {
                                $query->orWhere('id', $pendaftaran->doctor_id);
                            }
                        });
                    }
                ),
            ],
            'registration_date' => 'required|date',
            'complaint' => 'nullable|string|max:255',
        ];
    }

    private function formData(?Registration $pendaftaran = null): array
    {
        $patients = Patient::orderBy('name')
            ->get(['id', 'name', 'medical_record_number']);

        $doctors = Doctor::where(function ($query) use ($pendaftaran) {
            $query->where('is_active', true);

            if ($pendaftaran !== null) {
                $query->orWhere('id', $pendaftaran->doctor_id);
            }
        })
            ->orderBy('name')
            ->get(['id', 'name', 'specialization']);

        $statuses = Registration::STATUSES;
        $defaultDate = now('Asia/Jakarta')->toDateString();

        return compact(
            'pendaftaran',
            'patients',
            'doctors',
            'statuses',
            'defaultDate'
        );
    }
}
