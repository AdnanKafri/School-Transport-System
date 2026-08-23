<?php

namespace App\Services\BladeServices;

use App\Models\Bus;
use App\Models\Trip;
use App\Models\Student;
use App\Models\TripUser;
use App\Models\Transport;
use App\Models\DriverTrip;
use App\Models\StudentTrip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Services\ApiServices\FcmService;
use App\Services\ApiServices\NotificationService;

class TripService {

    protected $fcmService;

    public function __construct(FcmService $fcmService)
    {
        $this->fcmService =$fcmService;
    }

    /**
     * method to view all Trips
     * @return /view
     */
    public function get_all_Trips(){
        try {
            $user = Auth::user();

            if($user->role == 'supervisor'){
                $Trips = $user->trips()->get();
            }else{
                $Trips = Trip::all();
            }
            return $Trips;
        } catch (\Exception $e) {
            Log::error('Error fetching Trip: ' . $e->getMessage());
            throw new \Exception($e->getMessage());
        }
    }
    //========================================================================================================================
    /**
     * method to store a new Trip
     * @param   $data
     * @return /view
     */
    public function create_Trip($data)
    {
        try {
            $startTime = $data['start_date'] ?? '00:00';
            $endTime = $data['end_date'] ?? '00:00';

            // التحقق من وجود رحلة توصيل بنفس المسار والباص
            if ($data['name'] === 'delivery') {
                $existingTripByPath = Trip::where('name', 'delivery')
                                          ->where('type',  $data['type'])
                                          ->where('path_id', $data['path_id'])
                                          ->where('level',$data['level'])
                                          ->exists();
                if ($existingTripByPath) {
                    return redirect()->back()->withInput($data)->withErrors(['path_id' => 'هذا المسار مرتبط برحلة توصيل أخرى مسبقاً']);
                }

                $existingTripByBus = Trip::where('name', 'delivery')
                                         ->where('type',  $data['type'])
                                         ->where('bus_id', $data['bus_id'])
                                         ->where('level',$data['level'])
                                         ->exists();
                if ($existingTripByBus) {
                    return redirect()->back()->withInput($data)->withErrors(['bus_id' => 'هذا الباص مرتبط برحلة توصيل أخرى مسبقاً']);
                }

                $existingTrips = Trip::where('name', 'delivery')
                                     ->where('type',  $data['type'])
                                     ->where('level',$data['level'])
                                     ->pluck('id');

                // التحقق من الطالب
                $existingStudent = StudentTrip::whereIn('trip_id', $existingTrips)
                                              ->whereIn('student_id', $data['students'])
                                              ->whereNull('deleted_at')
                                              ->whereIn('status', ['attendee', 'absent', 'Transferred_from'])
                                              ->exists();
                if ($existingStudent) {
                    return redirect()->back()->withInput($data)->withErrors(['students' => 'تم إضافة طالب محدد إلى رحلة توصيل أخرى مسبقاً']);
                }

                // التحقق من المشرف
                $existingSupervisor = TripUser::whereIn('trip_id', $existingTrips)
                                              ->whereIn('user_id', $data['supervisors'])
                                              ->exists();
                if ($existingSupervisor) {
                    return redirect()->back()->withInput($data)->withErrors(['supervisors' => 'تم إضافة مشرف محدد إلى رحلة توصيل أخرى مسبقاً']);
                }

                // التحقق من السائق
                $existingDriver = DriverTrip::whereIn('trip_id', $existingTrips)
                                            ->whereIn('driver_id', $data['drivers'])
                                            ->exists();
                if ($existingDriver) {
                    return redirect()->back()->withInput($data)->withErrors(['drivers' => 'تم إضافة سائق محدد إلى رحلة توصيل أخرى مسبقاً']);
                }

                // Check for time conflicts on the same bus
                $conflictingTrip = Trip::where('bus_id', $data['bus_id'])
                                        ->where('name', 'delivery')
                                        ->where('type',  $data['type'])
                                        ->where(function ($query) use ($startTime, $endTime) {
                                            $query->whereBetween('start_date', [$startTime, $endTime])
                                                ->orWhereBetween('end_date', [$startTime, $endTime])
                                                ->orWhere(function ($q) use ($startTime, $endTime) {
                                                    $q->where('start_date', '<=', $startTime)
                                                        ->where('end_date', '>=', $endTime);
                                                });
                                        })
                                        ->exists();

                if ($conflictingTrip) {
                return redirect()->back()->withInput($data)->withErrors(['start_date' => 'يوجد تضارب في وقت الرحلة مع رحلة أخرى لنفس الباص']);
                }

            }elseif($data['name'] === 'school'){
                //جلب كل الرحل المدرسية بتاريخ اليوم
                $existingTripsToday = Trip::where('name', 'school')
                                          ->where('type',  $data['type'])
                                          ->whereDate('created_at', now()->toDateString())
                                          ->pluck('id');

                // التحقق من الطالب
                $existingStudent = StudentTrip::whereIn('trip_id', $existingTripsToday)
                                              ->where('student_id', $data['students'])
                                              ->whereNull('deleted_at')
                                              ->whereIn('status', ['attendee', 'absent', 'Transferred_from'])
                                              ->exists();
                if ($existingStudent) {
                    return redirect()->back()->withInput($data)->withErrors(['students' => 'تم إضافة طالب محدد إلى رحلة مدرسية أخرى بتاريخ اليوم']);
                }

                // التحقق من المشرف
                $existingSupervisor = TripUser::whereIn('trip_id', $existingTripsToday)
                                                    ->where('user_id', $data['supervisors'])
                                                    ->exists();
                if ($existingSupervisor) {
                    return redirect()->back()->withInput($data)->withErrors(['supervisors' => 'تم إضافة مشرف محدد إلى رحلة مدرسية أخرى بتاريخ اليوم']);
                }

                // التحقق من السائق
                $existingDriver = DriverTrip::whereIn('trip_id', $existingTripsToday)
                                            ->where('driver_id', $data['drivers'])
                                            ->exists();
                if ($existingDriver) {
                    return redirect()->back()->withInput($data)->withErrors(['drivers' => 'تم إضافة سائق محدد إلى رحلة مدرسية أخرى بتاريخ اليوم']);
                }

                 // التحقق من الباص
                $existingBus = Trip::where('name', 'school')
                                    ->where('bus_id', $data['bus_id'])
                                    ->where('type',  $data['type'])
                                    ->whereDate('created_at', now()->toDateString())
                                    ->exists();
                if ($existingBus) {
                    return redirect()->back()->withInput($data)->withErrors(['bus_id' => 'تم استخدام هذا الباص في رحلة مدرسية أخرى بتاريخ اليوم']);
                }
            }

            $bus = Bus::find($data['bus_id']);
            if (count($data['students']) > $bus->number_of_seats) {
                return redirect()->back()->withInput($data)->withErrors(['students' => 'عدد الطلاب يتجاوز عدد مقاعد الباص']);
            }


            $trip = new Trip();
            $trip->name = $data['name'];
            $trip->type = $data['type'];
            $trip->path_id = $data['path_id'];
            $trip->bus_id = $data['bus_id'];
            $trip->level = $data['level'];
            $trip->start_date = $startTime;
            $trip->end_date = $endTime;
            $trip->save();

            $trip->students()->attach($data['students']);
            $trip->users()->attach($data['supervisors']);
            $trip->drivers()->attach($data['drivers']);
            $trip->save();


            return redirect()->back()->with('success', 'تم إنشاء الرحلة بنجاح');
        } catch (\Exception $e) {
            Log::error('Error creating trip: ' . $e->getMessage());
            return redirect()->back()->withInput($data ?? [])->withErrors(['error' => 'حدث خطأ أثناء إنشاء الرحلة: ' . $e->getMessage()]);
        }
    }
    //========================================================================================================================
    /**
     * method to show Trip alraedy exist
     * @param  $Trip_id
     * @return /Illuminate\Http\JsonResponse if have an error
     */
    public function view_Trip($Trip_id) {
        try {
            $trip = Trip::findOrFail($Trip_id);
            $trip->with('students','users','drivers')->get();
            return $trip;
        }  catch (\Exception $e) {
            Log::error('Error view trip: ' . $e->getMessage());
            throw new \Exception($e->getMessage());
        }
    }
    //========================================================================================================================
    /**
     * method to update Trip alraedy exist
     * @param  $data
     * @param  $Trip_id
     * @return /view
     */
    public function update_Trip($data, $id)
    {
        try {
            // جلب الرحلة الحالية
            $trip = Trip::find($id);
            if (!$trip) {
                return redirect()->back()->withInput($data ?? [])->withErrors(['error' => 'الرحلة غير موجودة']);
            }

            $data = array_merge([
                'name' => $trip->name,
                'type' => $trip->type,
                'path_id' => $trip->path_id,
                'bus_id' => $trip->bus_id,
                'start_date' => $trip->start_date,
                'end_date' => $trip->end_date,
                'level' => $trip->level,
                'students' => $trip->currentStudents()->pluck('students.id')->all(),
                'supervisors' => $trip->users()->pluck('users.id')->all(),
                'drivers' => $trip->drivers()->pluck('drivers.id')->all(),
            ], $data);

            $startTime = $data['start_date'] ?? '00:00';
            $endTime = $data['end_date'] ?? '00:00';

            // التحقق من وجود رحلة توصيل بنفس المسار والباص
            if ($data['name'] === 'delivery') {
                $existingTripByPath = Trip::where('name', 'delivery')
                                          ->where('type',  $data['type'])
                                          ->where('path_id', $data['path_id'])
                                          ->where('level', $data['level'])
                                          ->where('id', '!=', $id)  // استبعاد الرحلة الحالية
                                          ->exists();
                if ($existingTripByPath) {
                     return redirect()->back()->withInput($data)->withErrors(['path_id' => 'هذا المسار مرتبط برحلة توصيل أخرى مسبقاً']);
                }

                $existingTripByBus = Trip::where('name', 'delivery')
                                         ->where('type',  $data['type'])
                                         ->where('bus_id', $data['bus_id'])
                                         ->where('level', $data['level'])
                                         ->where('id', '!=', $id)  // استبعاد الرحلة الحالية
                                         ->exists();
                if ($existingTripByBus) {
                    return redirect()->back()->withInput($data)->withErrors(['bus_id' => 'هذا الباص مرتبط برحلة توصيل أخرى مسبقاً']);
                }

                $existingTrips = Trip::where('name', 'delivery')
                                     ->where('type',  $data['type'])
                                     ->where('level', $data['level'])
                                     ->pluck('id');

                // التحقق من الطالب
                $existingStudent = StudentTrip::whereIn('trip_id', $existingTrips)
                                              ->whereIn('student_id', $data['students'])
                                              ->where('trip_id', '!=', $id) // استبعاد الرحلة الحالية
                                              ->whereNull('deleted_at')
                                              ->whereIn('status', ['attendee', 'absent', 'Transferred_from'])
                                              ->exists();
                if ($existingStudent) {
                    return redirect()->back()->withInput($data)->withErrors(['students' => 'تم إضافة طالب محدد إلى رحلة توصيل أخرى مسبقاً']);
                }

                // التحقق من المشرف
                $existingSupervisor = TripUser::whereIn('trip_id', $existingTrips)
                                              ->whereIn('user_id', $data['supervisors'])
                                              ->where('trip_id', '!=', $id) // استبعاد الرحلة الحالية
                                              ->exists();
                if ($existingSupervisor) {
                    return redirect()->back()->withInput($data)->withErrors(['supervisors' => 'تم إضافة مشرف محدد إلى رحلة توصيل أخرى مسبقاً']);
                }

                // التحقق من السائق
                $existingDriver = DriverTrip::whereIn('trip_id', $existingTrips)
                                            ->whereIn('driver_id', $data['drivers'])
                                            ->where('trip_id', '!=', $id) // استبعاد الرحلة الحالية
                                            ->exists();
                if ($existingDriver) {
                    return redirect()->back()->withInput($data)->withErrors(['drivers' => 'تم إضافة سائق محدد إلى رحلة توصيل أخرى مسبقاً']);
                }

                // Check for time conflicts on the same bus
                $conflictingTrip = Trip::where('bus_id', $data['bus_id'])
                                      ->where('name', 'delivery')
                                      ->where('type',  $data['type'])
                                      ->where('id', '!=', $id)  // استبعاد الرحلة الحالية
                                      ->where(function ($query) use ($startTime, $endTime) {
                                          $query->whereBetween('start_date', [$startTime, $endTime])
                                              ->orWhereBetween('end_date', [$startTime, $endTime])
                                              ->orWhere(function ($q) use ($startTime, $endTime) {
                                                  $q->where('start_date', '<=', $startTime)
                                                    ->where('end_date', '>=', $endTime);
                                              });
                                      })
                                      ->exists();

                if ($conflictingTrip) {
                     return redirect()->back()->withInput($data)->withErrors(['start_date' => 'يوجد تضارب في وقت الرحلة مع رحلة أخرى لنفس الباص']);
                }

            } elseif ($data['name'] === 'school') {
                // التحقق من الرحلات المدرسية بتاريخ اليوم
                $existingTripsToday = Trip::where('name', 'school')
                                          ->where('type',  $data['type'])
                                          ->whereDate('created_at', now()->toDateString())
                                          ->where('id', '!=', $id)  // استبعاد الرحلة الحالية
                                          ->pluck('id');
                // التحقق من الطالب
                $existingStudent = StudentTrip::whereIn('trip_id', $existingTripsToday)
                                              ->where('student_id', $data['students'])
                                              ->whereNull('deleted_at')
                                              ->whereIn('status', ['attendee', 'absent', 'Transferred_from'])
                                              ->exists();
                if ($existingStudent) {
                    return redirect()->back()->withInput($data)->withErrors(['students' => 'تم إضافة طالب محدد إلى رحلة مدرسية أخرى بتاريخ اليوم']);
                }

                // التحقق من المشرف
                $existingSupervisor = TripUser::whereIn('trip_id', $existingTripsToday)
                                              ->where('user_id', $data['supervisors'])
                                              ->exists();
                if ($existingSupervisor) {
                    return redirect()->back()->withInput($data)->withErrors(['supervisors' => 'تم إضافة مشرف محدد إلى رحلة مدرسية أخرى بتاريخ اليوم']);
                }

                // التحقق من السائق
                $existingDriver = DriverTrip::whereIn('trip_id', $existingTripsToday)
                                            ->where('driver_id', $data['drivers'])
                                            ->exists();
                if ($existingDriver) {
                    return redirect()->back()->withInput($data)->withErrors(['drivers' => 'تم إضافة سائق محدد إلى رحلة مدرسية أخرى بتاريخ اليوم']);
                }

                // التحقق من الباص
                $existingBus = Trip::where('name', 'school')
                                   ->where('bus_id', $data['bus_id'])
                                   ->where('type',  $data['type'])
                                   ->whereDate('created_at', now()->toDateString())
                                   ->where('id', '!=', $id)
                                   ->exists();
                if ($existingBus) {
                    return redirect()->back()->withInput($data)->withErrors(['bus_id' => 'تم استخدام هذا الباص في رحلة مدرسية أخرى بتاريخ اليوم']);
                }
            }

            $bus = Bus::find($data['bus_id']);
            if (count($data['students']) > $bus->number_of_seats) {
                 return redirect()->back()->withInput($data)->withErrors(['students' => 'عدد الطلاب يتجاوز عدد مقاعد الباص']);
            }

            // تحديث الرحلة
            $trip->name = $data['name'];
            $trip->type = $data['type'];
            $trip->path_id = $data['path_id'];
            $trip->bus_id = $data['bus_id'];
            $trip->level = $data['level'];
            $trip->start_date = $startTime;
            $trip->end_date = $endTime;
            $trip->save();

            // تحديث التلاميذ، المشرفين والسائقين
            // Preserve transfer and attendance history instead of hard-deleting
            // pivot rows that are no longer selected in the edit form.
            $this->syncActiveStudentAssignments($trip, $data['students'] ?? []);
            $trip->users()->sync($data['supervisors']);
            $trip->drivers()->sync($data['drivers']);

            return redirect()->back()->with('success', 'تم تعديل الرحلة بنجاح');
        } catch (\Exception $e) {
            Log::error('Error updating trip: ' . $e->getMessage());
            return redirect()->back()->withInput($data ?? [])->withErrors(['error' => 'حدث خطأ أثناء تعديل الرحلة: ' . $e->getMessage()]);
        }
    }


    //========================================================================================================================
    /**
     * method to soft delete Trip alraedy exist
     * @param  $Trip_id
     * @return /view
     */
    public function delete_Trip($Trip_id)
    {
        try {
            $Trip = Trip::findOrFail($Trip_id);

            $Trip->students()->updateExistingPivot($Trip->students->pluck('id'), ['deleted_at' => now()]);
            $Trip->users()->updateExistingPivot($Trip->users->pluck('id'), ['deleted_at' => now()]);
            $Trip->drivers()->updateExistingPivot($Trip->drivers->pluck('id'), ['deleted_at' => now()]);

            $Trip->delete();
            return true;
        } catch (\Exception $e) {
            Log::error('Error Deleting trip: ' . $e->getMessage());
            throw new \Exception($e->getMessage());
        }
    }
    //========================================================================================================================
    /**
     * method to return all soft delete Trip
     * @return /view
     */
    public function all_trashed_Trip()
    {
        try {
            return Trip::onlyTrashed()->get();
        } catch (\Exception $e) {
            Log::error('Error Deleting trip: ' . $e->getMessage());
            throw new \Exception('حدث خطأ أثناء محاولة حذف الرحلة');
        }
    }
    //========================================================================================================================
    /**
     * method to restore soft delete Trip alraedy exist
     * @param   $Trip_id
     * @return /view
     */
    public function restore_Trip($Trip_id)
    {
        try {
            $Trip = Trip::onlyTrashed()->findOrFail($Trip_id);


            $Trip->restore();

            $Trip->students()->withTrashed()->updateExistingPivot($Trip->students->pluck('id'), ['deleted_at' => null]);
            $Trip->users()->withTrashed()->updateExistingPivot($Trip->users->pluck('id'), ['deleted_at' => null]);
            $Trip->drivers()->withTrashed()->updateExistingPivot($Trip->drivers->pluck('id'), ['deleted_at' => null]);


            return true;
        } catch (\Exception $e) {
            Log::error('Error Deleting trip: ' . $e->getMessage());
            throw new \Exception($e->getMessage());
        }
    }
    //========================================================================================================================
    /**
     * method to force delete on Trip that soft deleted before
     * @param   $Trip_id
     * @return /view
     */
    public function forceDelete_Trip($Trip_id)
    {
        try {
            $Trip = Trip::onlyTrashed()->findOrFail($Trip_id);

            $Trip->forceDelete();
            return true;
        } catch (\Exception $e) {
            Log::error('Error Deleting trip: ' . $e->getMessage());
            throw new \Exception('حدث خطأ أثناء محاولة حذف الرحلة');
        }
    }
    //========================================================================================================================




    //========================================================================================================================
    /**
     * Reconcile current trip membership without destroying student_trip
     * attendance or transfer history.
     */
    private function syncActiveStudentAssignments(Trip $trip, array $studentIds): void
    {
        $activeStatuses = ['attendee', 'absent', 'Transferred_from'];
        $requestedStudentIds = array_values(array_unique(array_map('intval', $studentIds)));
        $assignments = DB::table('student_trip')
            ->where('trip_id', $trip->id)
            ->get(['id', 'student_id', 'status', 'deleted_at']);

        $now = now();

        foreach ($assignments as $assignment) {
            if (is_null($assignment->deleted_at)
                && in_array($assignment->status, $activeStatuses, true)
                && !in_array((int) $assignment->student_id, $requestedStudentIds, true)) {
                DB::table('student_trip')
                    ->where('id', $assignment->id)
                    ->update([
                        'deleted_at' => $now,
                        'updated_at' => $now,
                    ]);
            }
        }

        foreach ($requestedStudentIds as $studentId) {
            $studentAssignments = $assignments->filter(
                fn ($assignment) => (int) $assignment->student_id === $studentId
            );

            // Prefer the current row. If none exists, restore the latest
            // historical/soft-deleted row instead of inserting a duplicate.
            $assignment = $studentAssignments
                ->filter(fn ($row) => is_null($row->deleted_at))
                ->sortByDesc('id')
                ->first()
                ?: $studentAssignments->sortByDesc('id')->first();

            if ($assignment) {
                if (!is_null($assignment->deleted_at) || $assignment->status === 'Moved_to') {
                    DB::table('student_trip')
                        ->where('id', $assignment->id)
                        ->update([
                            'status' => 'attendee',
                            'deleted_at' => null,
                            'updated_at' => $now,
                        ]);
                }

                continue;
            }

            DB::table('student_trip')->insert([
                'student_id' => $studentId,
                'trip_id' => $trip->id,
                'status' => 'attendee',
                'time_arrive' => '00:00:00',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function update_trip_status($trip_id)
    {
        try {
            $Trip = Trip::find($trip_id);

            $Trip->status = !$Trip->status;

            if($Trip->status == 0){
                // An absence is specific to the run that has just ended. A
                // transferred-in student becomes a normal current assignment.
                // Moved_to is deliberately excluded: it is permanent transfer
                // history for the source trip, not an attendance status.
                $Trip->students()
                     ->wherePivotNull('deleted_at')
                     ->wherePivotIn('status', ['absent', 'Transferred_from'])
                     ->each(function ($student) use ($Trip) {
                        $Trip->students()->updateExistingPivot($student->id, ['status' => 'attendee']);
                    });

                $Trip->path->stations()->update(['status' => 0]);
            }
            $Trip->save();
            (new NotificationService())->tripNotification($Trip);

            return $Trip;

        }  catch (\Exception $e) {
            Log::error('Error update status trip: ' . $e->getMessage());
            throw new \Exception($e->getMessage());
        }
    }
    //========================================================================================================================
    public function all_student_trip($trip_id)
    {
        try {
            $Trip = Trip::with('currentStudents')->find($trip_id);

            return $Trip;

        }  catch (\Exception $e) {
            Log::error('Error update status trip: ' . $e->getMessage());
            throw new \Exception($e->getMessage());
        }
    }
    //========================================================================================================================
    /**
     * Move one or more students between existing trips as an administrative
     * operation. This deliberately uses the existing pivot statuses because
     * the mobile API already depends on them.
     */
    public function transfer_students($sourceTripId, array $studentIds, $targetTripId)
    {
        $studentIds = array_values(array_unique(array_map('intval', $studentIds)));

        if (empty($studentIds)) {
            throw ValidationException::withMessages([
                'student_ids' => 'يرجى اختيار طالب واحد على الأقل للنقل.',
            ]);
        }

        $result = DB::transaction(function () use ($sourceTripId, $targetTripId, $studentIds) {
            $tripIds = [(int) $sourceTripId, (int) $targetTripId];
            sort($tripIds);

            $lockedTrips = Trip::with('bus')
                ->whereIn('id', $tripIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $sourceTrip = $lockedTrips->get((int) $sourceTripId);
            $targetTrip = $lockedTrips->get((int) $targetTripId);

            $fail = function (string $key, string $message): void {
                throw ValidationException::withMessages([$key => $message]);
            };

            if (!$sourceTrip || !$targetTrip) {
                $fail('target_trip_id', 'الرحلة الحالية أو الرحلة الجديدة غير موجودة.');
            }

            if ($sourceTrip->id === $targetTrip->id) {
                $fail('target_trip_id', 'يجب أن تختلف الرحلة الجديدة عن الرحلة الحالية.');
            }

            if ($targetTrip->name !== 'delivery') {
                $fail('target_trip_id', 'يمكن نقل الطالب إلى رحلة توصيل فقط.');
            }

            // A running trip must not be changed by this direct administrative workflow.
            if ((int) $sourceTrip->status === 1 || (int) $targetTrip->status === 1) {
                $fail('target_trip_id', 'لا يمكن النقل أثناء تشغيل الرحلة الحالية أو الرحلة الجديدة.');
            }

            $students = Student::with('user')
                ->whereIn('id', $studentIds)
                ->get()
                ->keyBy('id');

            if ($students->count() !== count($studentIds)) {
                $fail('student_ids', 'أحد الطلاب المحددين لم يعد موجوداً.');
            }

            $sourceAssignments = DB::table('student_trip')
                ->where('trip_id', $sourceTrip->id)
                ->whereIn('student_id', $studentIds)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->get()
                ->groupBy('student_id');

            if ($sourceAssignments->count() !== count($studentIds)) {
                $fail('student_ids', 'يجب أن يكون الطالب المحدد مرتبطاً بالرحلة الحالية.');
            }

            foreach ($studentIds as $studentId) {
                $assignments = $sourceAssignments->get($studentId, collect());

                if ($assignments->count() !== 1) {
                    $fail('student_ids', 'يوجد تكرار في ارتباط الطالب بالرحلة الحالية.');
                }

                if (!in_array($assignments->first()->status, ['attendee', 'absent', 'Transferred_from'], true)) {
                    $fail('student_ids', 'حالة الطالب الحالية لا تسمح بنقله من هذه الرحلة.');
                }
            }

            $targetAssignments = DB::table('student_trip')
                ->where('trip_id', $targetTrip->id)
                ->whereIn('student_id', $studentIds)
                ->lockForUpdate()
                ->get()
                ->groupBy('student_id');

            foreach ($studentIds as $studentId) {
                $existingTargetAssignments = $targetAssignments->get($studentId, collect());

                if ($existingTargetAssignments->contains(function ($assignment) {
                    return is_null($assignment->deleted_at)
                        && in_array($assignment->status, ['attendee', 'absent', 'Transferred_from'], true);
                })) {
                    $fail('student_ids', 'الطالب مرتبط مسبقاً بالرحلة الجديدة.');
                }
            }

            $busCapacity = (int) optional($targetTrip->bus)->number_of_seats;
            if ($busCapacity < 1) {
                $fail('target_trip_id', 'لا توجد سعة صالحة لباص الرحلة الجديدة.');
            }

            $occupiedSeats = DB::table('student_trip')
                ->where('trip_id', $targetTrip->id)
                ->whereNull('deleted_at')
                ->whereIn('status', ['attendee', 'absent', 'Transferred_from'])
                ->count();

            if ($occupiedSeats + count($studentIds) > $busCapacity) {
                $fail('target_trip_id', 'لا توجد مقاعد متاحة كافية في باص الرحلة الجديدة.');
            }

            // A student must not be assigned to another active trip that overlaps
            // the destination time window.
            $conflicts = DB::table('student_trip')
                ->join('trips', 'trips.id', '=', 'student_trip.trip_id')
                ->whereIn('student_trip.student_id', $studentIds)
                ->whereNotIn('student_trip.trip_id', [$sourceTrip->id, $targetTrip->id])
                ->whereNull('student_trip.deleted_at')
                ->whereNull('trips.deleted_at')
                ->whereIn('student_trip.status', ['attendee', 'absent', 'Transferred_from'])
                ->where('trips.start_date', '<', $targetTrip->end_date)
                ->where('trips.end_date', '>', $targetTrip->start_date)
                ->select('student_trip.student_id', 'student_trip.trip_id')
                ->get();

            if ($conflicts->isNotEmpty()) {
                $conflictingStudents = $conflicts
                    ->pluck('student_id')
                    ->unique()
                    ->map(function ($studentId) use ($students) {
                        return optional($students->get($studentId))->name ?: $studentId;
                    })
                    ->implode(', ');

                $fail('student_ids', 'وقت الرحلة الجديدة يتعارض مع رحلة نشطة أخرى للطالب: ' . $conflictingStudents . '.');
            }

            $now = now();

            foreach ($studentIds as $studentId) {
                $sourceAssignment = $sourceAssignments->get($studentId)->first();

                DB::table('student_trip')
                    ->where('id', $sourceAssignment->id)
                    ->update([
                        'status' => 'Moved_to',
                        'updated_at' => $now,
                    ]);

                $existingTargetAssignments = $targetAssignments->get($studentId, collect());
                $historicalTargetAssignment = $existingTargetAssignments
                    ->filter(function ($assignment) {
                        return is_null($assignment->deleted_at) && $assignment->status === 'Moved_to';
                    })
                    ->sortByDesc('id')
                    ->first();
                $deletedTargetAssignment = $existingTargetAssignments
                    ->filter(fn ($assignment) => !is_null($assignment->deleted_at))
                    ->sortByDesc('id')
                    ->first();
                $reusableTargetAssignment = $historicalTargetAssignment ?: $deletedTargetAssignment;

                if ($reusableTargetAssignment) {
                    DB::table('student_trip')
                        ->where('id', $reusableTargetAssignment->id)
                        ->update([
                            'status' => 'Transferred_from',
                            'time_arrive' => '00:00:00',
                            'deleted_at' => null,
                            'updated_at' => $now,
                        ]);
                } else {
                    DB::table('student_trip')->insert([
                        'student_id' => $studentId,
                        'trip_id' => $targetTrip->id,
                        'status' => 'Transferred_from',
                        'time_arrive' => '00:00:00',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                // A matching parent request has now been fulfilled by the direct
                // transfer. Keep the request row as an audit trail and close it.
                DB::table('transports')
                    ->where('student_id', $studentId)
                    ->where('trip_id', $targetTrip->id)
                    ->where('status', 0)
                    ->update([
                        'status' => 1,
                        'updated_at' => $now,
                    ]);
            }

            return [
                'students' => $students->values(),
                'target_trip' => $targetTrip,
            ];
        });

        // Notifications are deliberately outside the transaction. A notification
        // provider failure must not roll back a completed database transfer.
        foreach ($result['students'] as $student) {
            try {
                $message = 'تم نقل الطالب ' . $student->name . ' بنجاح.';
                $title = 'نقل الطالب';

                $guardian = $student->user;
                if ($guardian && !$guardian->trashed() && $guardian->fcm_token) {
                    $this->fcmService->sendNotification([$guardian->fcm_token], $title, $message);
                }

                (new NotificationService())->studentNotification($student, $message, $title);
            } catch (\Throwable $notificationException) {
                Log::warning('Student transfer notification failed: ' . $notificationException->getMessage());
            }
        }

        return $result;
    }
    //========================================================================================================================
    public function update_student_status($student_id,$trip_id)
    {
        try {
            $student = StudentTrip::where('student_id',$student_id)->where('trip_id',$trip_id)->first();

            $user = Auth::user();
            $trip = Trip::where('id',$student->trip_id)->first();

            if($user->role == 'parent' && $trip->status == 1 ){
                return redirect()->back()->withErrors(['error' => 'لا يمكنك تعديل حالة الطالب في حال كانت الرحلة حاليا جارية']);
            }

            $status = $student->status == 'attendee' ? 'absent' : 'attendee';
            $student->update(['status' => $status]);

            return $student;

        }  catch (\Exception $e) {
            Log::error('Error update status trip: ' . $e->getMessage());
            throw new \Exception($e->getMessage());
        }
    }
    //========================================================================================================================
    public function update_student_status_transport($transport_id)
    {
        try {
            $transport = Transport::findOrFail($transport_id);
            $student_id =  $transport->student_id;
            $trip_id = $transport->trip_id;
            $student = Student::findOrFail($student_id);
            $trip = Trip::findOrFail($trip_id);

            $user = Auth::user();

            if ($user->role === 'parent' && $trip->status === 1) {
                return redirect()->back()->withErrors(['error' => 'لا يمكنك نقل الطالب إذا كانت الرحلة جارية.']);
            }

            if ($trip->currentStudents()->count() + 1 > $trip->bus->number_of_seats) {
                return redirect()->back()->withErrors(['error' => 'لا يوجد مكان فارغ ضمن هذه الرحلة']);
            }

            $existingTrip = $student->trips()->wherePivot('status', 'attendee')->first();

            $student->trips()->updateExistingPivot(
                 $existingTrip->id,
                [
                    'status' => 'Moved_to',
                ]
            );
            $student->trips()->attach($trip->id, ['status' => 'Transferred_from']);

            $transport->update(['status' => 1]);

            $message = "تمت عملية نقل الطالب ".$student->name." بنجاح.";
            $title = "نقل الطالب";

            $guardian = $student->user;
            $to = $guardian && !$guardian->trashed() && $guardian->fcm_token
                ? [$guardian->fcm_token]
                : [];
            $body = "تمت عملية نقل الطالب ".$student->name." بنجاح.";

            if ($to) {
                $this->fcmService->sendNotification($to, $title, $body);
            }

            (new NotificationService())->studentNotification($student,$message,$title);
            return true;

        } catch (\Exception $e) {
            Log::error('Error update status trip: ' . $e->getMessage());
            return redirect()->back()->withErrors('فشلت عملية النقل: ' . $e->getMessage());
        }
    }
    //========================================================================================================================
    public function update_student_time_arrive(Request $request,$student_id,$trip_id)
    {
        try {
            $request->validate([
                'time_arrive' => 'required|date_format:H:i',
            ]);

            $student = StudentTrip::where('student_id',$student_id)->where('trip_id',$trip_id)->first();

            DB::table('student_trip')
                ->where('id', $student->id)
                ->update(['time_arrive' => $request->time_arrive]);

        }  catch (\Exception $e) {
            Log::error('Error update student time arrive: ' . $e->getMessage());
            throw new \Exception($e->getMessage());
        }
    }
    //========================================================================================================================
}
