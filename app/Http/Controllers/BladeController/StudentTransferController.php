<?php

namespace App\Http\Controllers\BladeController;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Services\BladeServices\TripService;

class StudentTransferController extends Controller
{
    public function __construct(protected TripService $tripService)
    {
        $this->middleware(['role:Admin', 'permission:update student status transport']);
    }

    public function index()
    {
        $trips = Trip::with(['path', 'bus', 'users', 'drivers'])
            ->where('status', 0)
            ->orderBy('type')
            ->orderBy('start_date')
            ->get();

        return view('student-transfers.index', [
            'trips' => $trips,
            'buses' => $trips->pluck('bus')->filter()->unique('id')->sortBy('name')->values(),
            'paths' => $trips->pluck('path')->filter()->unique('id')->sortBy('name')->values(),
            'supervisors' => $trips->pluck('users')->flatten()->unique('id')->sortBy('name')->values(),
            'drivers' => $trips->pluck('drivers')->flatten()->unique('id')->sortBy('name')->values(),
            'levels' => $trips->pluck('level')->filter()->unique()->sort()->values(),
            'times' => $trips->map(fn ($trip) => $trip->start_date . '|' . $trip->end_date)->unique()->sort()->values(),
        ]);
    }

    /**
     * Search students together with one valid current trip assignment.
     */
    public function students(Request $request)
    {
        $filters = $this->validatedFilters($request);

        $assignments = DB::table('student_trip')
            ->join('students', 'students.id', '=', 'student_trip.student_id')
            ->join('trips', 'trips.id', '=', 'student_trip.trip_id')
            ->leftJoin('paths', 'paths.id', '=', 'trips.path_id')
            ->leftJoin('buses', 'buses.id', '=', 'trips.bus_id')
            ->whereNull('student_trip.deleted_at')
            ->whereNull('students.deleted_at')
            ->whereNull('trips.deleted_at')
            ->where('trips.status', 0)
            ->whereIn('student_trip.status', $this->activeAssignmentStatuses())
            ->when($filters['q'], function ($query, $search) {
                $query->where('students.name', 'like', '%' . $search . '%');
            })
            ->when($filters['trip_id'], fn ($query, $tripId) => $query->where('trips.id', $tripId))
            ->when($filters['bus_id'], fn ($query, $busId) => $query->where('trips.bus_id', $busId))
            ->when($filters['path_id'], fn ($query, $pathId) => $query->where('trips.path_id', $pathId))
            ->when($filters['level'], fn ($query, $level) => $query->where('trips.level', $level))
            ->when($filters['supervisor_id'], function ($query, $supervisorId) {
                $query->whereExists(function ($subquery) use ($supervisorId) {
                    $subquery->selectRaw('1')
                        ->from('trip_user')
                        ->whereColumn('trip_user.trip_id', 'trips.id')
                        ->where('trip_user.user_id', $supervisorId)
                        ->whereNull('trip_user.deleted_at');
                });
            })
            ->orderBy('students.name')
            ->limit(30)
            ->select([
                'student_trip.student_id',
                'student_trip.trip_id',
                'student_trip.status as assignment_status',
                'students.name as student_name',
                'trips.name as trip_name',
                'trips.type',
                'trips.start_date',
                'trips.end_date',
                'paths.name as path_name',
                'buses.name as bus_name',
            ])
            ->get();

        $tripDetails = Trip::with(['path', 'bus', 'users', 'drivers'])
            ->whereIn('id', $assignments->pluck('trip_id')->unique())
            ->get()
            ->keyBy('id');

        return response()->json([
            'results' => $assignments
                ->map(fn ($assignment) => $this->studentResult($assignment, $tripDetails->get($assignment->trip_id)))
                ->filter()
                ->values(),
        ]);
    }

    /**
     * Search destination trips after a student and source assignment are selected.
     */
    public function trips(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $request->validate([
            'source_trip_id' => ['nullable', 'integer', 'exists:trips,id'],
            'student_id' => ['nullable', 'integer', 'exists:students,id'],
        ]);
        $sourceTripId = $request->integer('source_trip_id');
        $studentId = $request->integer('student_id');

        $trips = Trip::with(['path', 'bus', 'users', 'drivers'])
            ->where('name', 'delivery')
            ->where('status', 0)
            ->when($sourceTripId, fn ($query, $tripId) => $query->where('id', '!=', $tripId))
            ->when($filters['q'], function ($query, $search) {
                $query->where(function ($tripQuery) use ($search) {
                    $tripQuery->where('id', 'like', '%' . $search . '%')
                        ->orWhere('type', 'like', '%' . $search . '%')
                        ->orWhereHas('path', fn ($pathQuery) => $pathQuery->where('name', 'like', '%' . $search . '%'))
                        ->orWhereHas('bus', fn ($busQuery) => $busQuery->where('name', 'like', '%' . $search . '%'));
                });
            })
            ->when($filters['bus_id'], fn ($query, $busId) => $query->where('bus_id', $busId))
            ->when($filters['path_id'], fn ($query, $pathId) => $query->where('path_id', $pathId))
            ->when($filters['level'], fn ($query, $level) => $query->where('level', $level))
            ->when($filters['type'], fn ($query, $type) => $query->where('type', $type))
            ->when($filters['time'], function ($query, $time) {
                [$start, $end] = explode('|', $time);
                $query->where('start_date', $start)->where('end_date', $end);
            })
            ->when($filters['supervisor_id'], function ($query, $supervisorId) {
                $query->whereHas('users', fn ($userQuery) => $userQuery->where('users.id', $supervisorId));
            })
            ->when($filters['driver_id'], function ($query, $driverId) {
                $query->whereHas('drivers', fn ($driverQuery) => $driverQuery->where('drivers.id', $driverId));
            })
            ->orderBy('type')
            ->orderBy('start_date')
            ->get();

        $occupancy = DB::table('student_trip')
            ->whereIn('trip_id', $trips->pluck('id'))
            ->whereNull('deleted_at')
            ->whereIn('status', $this->activeAssignmentStatuses())
            ->selectRaw('trip_id, count(*) as occupied')
            ->groupBy('trip_id')
            ->pluck('occupied', 'trip_id');

        $existingDestinationTrips = collect();
        $otherTripTimes = collect();

        if ($studentId) {
            $existingDestinationTrips = DB::table('student_trip')
                ->where('student_id', $studentId)
                ->whereNull('deleted_at')
                ->whereIn('status', $this->activeAssignmentStatuses())
                ->pluck('trip_id');

            $otherTripTimes = DB::table('student_trip')
                ->join('trips', 'trips.id', '=', 'student_trip.trip_id')
                ->where('student_trip.student_id', $studentId)
                ->whereNull('student_trip.deleted_at')
                ->whereNull('trips.deleted_at')
                ->whereIn('student_trip.status', $this->activeAssignmentStatuses())
                ->when($sourceTripId, fn ($query, $tripId) => $query->where('student_trip.trip_id', '!=', $tripId))
                ->select('trips.start_date', 'trips.end_date')
                ->get();
        }

        return response()->json([
            'results' => $trips
                ->filter(function ($trip) use ($occupancy, $existingDestinationTrips, $otherTripTimes) {
                    $capacity = (int) optional($trip->bus)->number_of_seats;
                    $occupied = (int) ($occupancy[$trip->id] ?? 0);

                    if ($capacity < 1 || $occupied >= $capacity || $existingDestinationTrips->contains($trip->id)) {
                        return false;
                    }

                    return !$otherTripTimes->contains(function ($otherTrip) use ($trip) {
                        return $otherTrip->start_date < $trip->end_date
                            && $otherTrip->end_date > $trip->start_date;
                    });
                })
                ->map(function ($trip) use ($occupancy) {
                    $occupied = (int) ($occupancy[$trip->id] ?? 0);
                    $capacity = (int) optional($trip->bus)->number_of_seats;

                    return [
                        'id' => $trip->id,
                        'text' => $this->tripLabel($trip),
                        'trip' => $this->tripSummary($trip, $occupied, $capacity),
                        'available_seats' => $capacity - $occupied,
                    ];
                })
                ->values(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'source_trip_id' => ['required', 'integer', 'exists:trips,id'],
            'target_trip_id' => ['required', 'integer', 'exists:trips,id'],
        ]);

        try {
            $result = $this->tripService->transfer_students(
                $data['source_trip_id'],
                [$data['student_id']],
                $data['target_trip_id']
            );

            return redirect()
                ->route('student-transfers.index')
                ->with('success', 'تم نقل الطالب ' . $result['students']->first()->name . ' بنجاح.');
        } catch (ValidationException $exception) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors($exception->errors());
        } catch (\Throwable $exception) {
            Log::error('Dedicated student transfer failed: ' . $exception->getMessage());

            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['transfer' => 'تعذر إتمام النقل. لم يتم تغيير أي بيانات.']);
        }
    }

    private function validatedFilters(Request $request): array
    {
        return array_merge([
            'q' => null,
            'trip_id' => null,
            'bus_id' => null,
            'path_id' => null,
            'supervisor_id' => null,
            'driver_id' => null,
            'level' => null,
            'type' => null,
            'time' => null,
        ], $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'trip_id' => ['nullable', 'integer', 'exists:trips,id'],
            'bus_id' => ['nullable', 'integer', 'exists:buses,id'],
            'path_id' => ['nullable', 'integer', 'exists:paths,id'],
            'supervisor_id' => ['nullable', 'integer', 'exists:users,id'],
            'driver_id' => ['nullable', 'integer', 'exists:drivers,id'],
            'level' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'in:go,back'],
            'time' => ['nullable', 'regex:/^\d{2}:\d{2}:\d{2}\|\d{2}:\d{2}:\d{2}$/'],
        ]));
    }

    private function activeAssignmentStatuses(): array
    {
        return ['attendee', 'absent', 'Transferred_from'];
    }

    private function studentResult(object $assignment, ?Trip $trip): ?array
    {
        if (!$trip) {
            return null;
        }

        $summary = $this->tripSummary($trip, null, null);
        $summary['assignment_status'] = $this->statusLabel($assignment->assignment_status);

        return [
            'id' => $assignment->student_id . ':' . $assignment->trip_id,
            'text' => $assignment->student_name . ' — ' . $this->tripLabel($trip),
            'student_id' => (int) $assignment->student_id,
            'source_trip_id' => (int) $assignment->trip_id,
            'student_name' => $assignment->student_name,
            'source' => $summary,
        ];
    }

    private function tripSummary(Trip $trip, ?int $occupied, ?int $capacity): array
    {
        return [
            'label' => $this->tripLabel($trip),
            'path' => optional($trip->path)->name ?: 'غير محدد',
            'bus' => optional($trip->bus)->name ?: 'غير محدد',
            'supervisors' => $trip->users->pluck('name')->filter()->values()->all(),
            'drivers' => $trip->drivers->pluck('name')->filter()->values()->all(),
            'direction' => $trip->type === 'go' ? 'ذهاب' : 'إياب',
            'time' => $trip->start_date . ' - ' . $trip->end_date,
            'occupied' => $occupied,
            'capacity' => $capacity,
            'available_seats' => is_null($occupied) || is_null($capacity) ? null : $capacity - $occupied,
            'level' => $trip->level ?: 'غير محدد',
        ];
    }

    private function tripLabel(Trip $trip): string
    {
        return 'رحلة ' . ($trip->type === 'go' ? 'ذهاب' : 'إياب')
            . ' — ' . (optional($trip->path)->name ?: 'مسار غير محدد')
            . ' — ' . (optional($trip->bus)->name ?: 'باص غير محدد');
    }

    private function statusLabel(string $status): string
    {
        return [
            'attendee' => 'موجود',
            'absent' => 'غائب',
            'Transferred_from' => 'منقول إلى هذه الرحلة',
        ][$status] ?? $status;
    }
}
