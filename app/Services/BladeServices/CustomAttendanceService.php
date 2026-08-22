<?php

namespace App\Services\BladeServices;

use App\Models\Checkout;
use App\Models\Student;
use App\Models\Trip;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class CustomAttendanceService
{
    private const ASSIGNMENT_LABELS = [
        'attendee' => 'حاضر',
        'absent' => 'غائب',
        'Moved_to' => 'منقول إلى رحلة أخرى',
        'Transferred_from' => 'منقول إلى هذه الرحلة',
    ];

    public function filterOptions(User $user): array
    {
        $trips = $this->accessibleTripsQuery($user)
            ->with(['path', 'bus', 'users'])
            ->orderBy('name')
            ->orderBy('type')
            ->orderBy('start_date')
            ->get(['trips.id', 'trips.name', 'trips.type', 'trips.path_id', 'trips.bus_id', 'trips.level']);

        return [
            'trips' => $trips,
            'buses' => $trips->pluck('bus')->filter()->unique('id')->sortBy('name')->values(),
            'paths' => $trips->pluck('path')->filter()->unique('id')->sortBy('name')->values(),
            'supervisors' => $trips->pluck('users')->flatten()->unique('id')->sortBy('name')->values(),
            'levels' => $trips->pluck('level')->filter()->unique()->sort()->values(),
        ];
    }

    public function searchStudents(User $user, array $filters): array
    {
        $students = Student::query()
            ->with('user')
            ->whereHas('checkouts', function (Builder $checkouts) use ($user, $filters) {
                $this->applyCheckoutAccess($checkouts, $user);
                $this->applyTripFilters($checkouts, $filters);
            })
            ->when($filters['q'] ?? null, fn (Builder $query, $search) =>
                $query->where('name', 'like', '%' . $search . '%'))
            ->orderBy('name')
            ->limit(30)
            ->get(['id', 'name', 'user_id']);

        return $students->map(fn (Student $student) => [
            'id' => $student->id,
            'text' => $student->name,
            'student_name' => $student->name,
            'guardian_name' => optional($student->user)->name,
        ])->values()->all();
    }

    public function history(User $user, int $studentId, array $filters): array
    {
        $student = Student::with('user')->findOrFail($studentId);
        abort_unless($this->canViewStudent($user, $student), 403);

        $currentTripsQuery = $student->currentTrips()->with(['path', 'bus', 'users']);
        if ($user->role === 'supervisor') {
            $this->applySupervisorTripAccess($currentTripsQuery, $user);
        }

        $checkouts = $this->accessibleCheckoutsQuery($user)
            ->where('student_id', $student->id)
            ->with(['trip.path', 'trip.bus'])
            ->when($filters['from_date'] ?? null, fn (Builder $query, $date) => $query->whereDate('created_at', '>=', $date))
            ->when($filters['to_date'] ?? null, fn (Builder $query, $date) => $query->whereDate('created_at', '<=', $date))
            ->when($filters['trip_id'] ?? null, fn (Builder $query, $tripId) => $query->where('trip_id', $tripId))
            ->when(($filters['status'] ?? null) !== null && ($filters['status'] ?? '') !== '', fn (Builder $query) => $query->where('checkout', (int) $filters['status']))
            ->when($filters['type'] ?? null, fn (Builder $query, $type) =>
                $query->whereHas('trip', fn (Builder $tripQuery) => $tripQuery->where('type', $type)))
            ->latest('created_at')
            ->paginate(15);

        $pivotRows = DB::table('student_trip')
            ->where('student_id', $student->id)
            ->whereIn('trip_id', $checkouts->getCollection()->pluck('trip_id')->unique())
            ->orderByDesc('id')
            ->get()
            ->groupBy('trip_id');

        $historyRows = $checkouts->getCollection()->map(function (Checkout $checkout) use ($pivotRows) {
            $pivot = $pivotRows->get($checkout->trip_id, collect())->first();
            $trip = $checkout->trip;

            return [
                'id' => $checkout->id,
                'date' => optional($checkout->created_at)->format('Y-m-d H:i'),
                'trip' => $trip ? $this->tripName($trip) : 'رحلة غير متاحة',
                'direction' => $trip ? $this->directionName($trip->type) : 'غير محدد',
                'path' => optional(optional($trip)->path)->name ?: 'غير محدد',
                'status' => (int) $checkout->checkout === 1 ? 'حاضر' : 'غائب',
                'assignment_status' => $pivot ? (self::ASSIGNMENT_LABELS[$pivot->status] ?? $pivot->status) : 'غير محدد',
                'arrival_time' => $pivot && $pivot->time_arrive && $pivot->time_arrive !== '00:00:00'
                    ? substr($pivot->time_arrive, 0, 5)
                    : 'غير مسجل',
                'note' => $checkout->note ?: '—',
            ];
        })->values();

        $allRecords = $this->accessibleCheckoutsQuery($user)->where('student_id', $student->id);
        $lastAttendance = (clone $allRecords)->where('checkout', 1)->latest('created_at')->value('created_at');

        return [
            'student' => $this->studentSummary($student, $currentTripsQuery->get()),
            'stats' => [
                'total' => (clone $allRecords)->count(),
                'present' => (clone $allRecords)->where('checkout', 1)->count(),
                'absent' => (clone $allRecords)->where('checkout', 0)->count(),
                'last_attendance' => $lastAttendance ? Carbon::parse($lastAttendance)->format('Y-m-d H:i') : 'لا يوجد',
            ],
            'history' => $historyRows->all(),
            'pagination' => [
                'current_page' => $checkouts->currentPage(),
                'last_page' => $checkouts->lastPage(),
                'from' => $checkouts->firstItem(),
                'to' => $checkouts->lastItem(),
                'total' => $checkouts->total(),
            ],
        ];
    }

    private function studentSummary(Student $student, $currentTrips): array
    {
        return [
            'id' => $student->id,
            'name' => $student->name,
            'guardian' => optional($student->user)->name ?: 'غير محدد',
            'levels' => $currentTrips->pluck('level')->filter()->unique()->map(fn ($level) => $this->levelName($level))->values()->all(),
            'current_trips' => $currentTrips->map(function (Trip $trip) {
                return [
                    'name' => $this->tripName($trip),
                    'direction' => $this->directionName($trip->type),
                    'path' => optional($trip->path)->name ?: 'غير محدد',
                    'bus' => optional($trip->bus)->name ?: 'غير محدد',
                    'supervisors' => $trip->users->pluck('name')->values()->all(),
                ];
            })->values()->all(),
        ];
    }

    private function accessibleCheckoutsQuery(User $user): Builder
    {
        $query = Checkout::query();
        $this->applyCheckoutAccess($query, $user);

        return $query;
    }

    private function applyCheckoutAccess(Builder $query, User $user): void
    {
        if ($user->role === 'supervisor') {
            $query->whereHas('trip.users', fn (Builder $users) =>
                $users->where('users.id', $user->id)->whereNull('trip_user.deleted_at'));
        } elseif ($user->role === 'parent') {
            $query->whereHas('student', fn (Builder $student) => $student->where('user_id', $user->id));
        }
    }

    private function accessibleTripsQuery(User $user): Builder
    {
        $query = Trip::withTrashed();

        if ($user->role === 'supervisor') {
            $this->applySupervisorTripAccess($query, $user);
        } elseif ($user->role === 'parent') {
            $query->whereHas('students', fn (Builder $students) => $students->where('user_id', $user->id));
        }

        return $query;
    }

    private function applySupervisorTripAccess($query, User $user): void
    {
        $query->whereHas('users', fn (Builder $users) =>
            $users->where('users.id', $user->id)->whereNull('trip_user.deleted_at'));
    }

    private function applyTripFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['trip_id'])) {
            $query->where('trip_id', $filters['trip_id']);
        }
        if (($filters['status'] ?? null) !== null && ($filters['status'] ?? '') !== '') {
            $query->where('checkout', (int) $filters['status']);
        }
        if (!empty($filters['type'])) {
            $query->whereHas('trip', fn (Builder $trip) => $trip->where('type', $filters['type']));
        }
        if (!empty($filters['path_id'])) {
            $query->whereHas('trip', fn (Builder $trip) => $trip->where('path_id', $filters['path_id']));
        }
        if (!empty($filters['bus_id'])) {
            $query->whereHas('trip', fn (Builder $trip) => $trip->where('bus_id', $filters['bus_id']));
        }
        if (!empty($filters['level'])) {
            $query->whereHas('trip', fn (Builder $trip) => $trip->where('level', $filters['level']));
        }
        if (!empty($filters['supervisor_id'])) {
            $query->whereHas('trip.users', fn (Builder $users) =>
                $users->where('users.id', $filters['supervisor_id'])->whereNull('trip_user.deleted_at'));
        }
    }

    private function canViewStudent(User $user, Student $student): bool
    {
        if ($user->role === 'parent') {
            return (int) $student->user_id === (int) $user->id;
        }

        if ($user->role === 'supervisor') {
            return $this->accessibleCheckoutsQuery($user)
                ->where('student_id', $student->id)
                ->exists();
        }

        return true;
    }

    private function tripName(Trip $trip): string
    {
        return $trip->name === 'delivery' ? 'توصيل' : 'مدرسية';
    }

    private function directionName(?string $type): string
    {
        return $type === 'go' ? 'ذهاب' : ($type === 'back' ? 'إياب' : 'غير محدد');
    }

    private function levelName(?string $level): string
    {
        return match ($level) {
            'primary' => 'المرحلة الابتدائية',
            'secoundary' => 'المرحلة الثانوية',
            'mid' => 'المرحلة المتوسطة',
            default => $level ?: 'غير محددة',
        };
    }
}
