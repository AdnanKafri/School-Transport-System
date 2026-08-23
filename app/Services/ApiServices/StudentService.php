<?php

namespace App\Services\ApiServices;

use App\Models\Trip;
use App\Models\User;
use App\Models\Student;
use App\Models\Transport;
use App\Models\StudentTrip;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Access\AuthorizationException;
use App\Http\Traits\ApiResponseTrait;

class StudentService {
    //trait customize the methods for successful , failed , authentecation responses.
    use ApiResponseTrait;
    public function all_student_trips($student_id)
    {
        try
        {
            $student = Student::findOrFail($student_id);

            if (Auth::user()->role === 'parent' && (int) $student->user_id !== (int) Auth::id()) {
                throw new AuthorizationException('لا يملك ولي الأمر صلاحية الوصول إلى هذا الطالب.');
            }

            return $student->currentTrips()
                ->orderBy('trips.start_date', 'asc')
                ->get();
        }
        catch(\Exception $e)
        {
            Log::error('Error show student information'.$e->getMessage());
            throw new \Exception($e->getMessage());
        }
    }
    //===========================================================================================================================
    public function update_student_status_transport($data)
    {
        try {

            $trip_id = $data['trip_id'];
            $station_id = $data['station_id'];
            $students = $data['students'];

            $trip = Trip::findOrFail($trip_id);
            $user = Auth::user();

            if ($user->role === 'parent') {
                $ownedStudentCount = Student::whereIn('id', $students)
                    ->where('user_id', $user->id)
                    ->count();
                if ($ownedStudentCount !== count(array_unique($students))) {
                    throw new AuthorizationException('لا يمكن تقديم طلب نقل لطالب غير مرتبط بحساب ولي الأمر.');
                }
            }

            // التحقق من حالة الرحلة للمستخدم الأب
            if ($user->role === 'parent' && $trip->status === 1) {
                throw new \Exception( 'لا يمكنك نقل الطالب إذا كانت الرحلة جارية.', 403);
            }

            // التحقق من عدد المقاعد المتاحة في الحافلة
            if ($trip->currentStudents()->count() + count($students) > $trip->bus->number_of_seats) {
                throw new \Exception( 'لا يوجد مكان فارغ ضمن هذه الرحلة', 400);
            }

            foreach ($students as $student_id) {
                $transport = new Transport();
                $transport->trip_id = $trip_id;
                $transport->student_id = $student_id;
                $transport->station_id = $station_id;
                $transport->save();
            }
            $title = "نقل الطالب";
            $message = "قدم " . $user->name . " طلب نقل جديد. ";
            (new NotificationService())->adminsNotification($message,$title);

            return true;
        } catch (\Exception $e) { Log::error($e->getMessage()); return $this->failed_Response($e->getMessage(), 404);
        } catch (\Throwable $th) { Log::error($th->getMessage()); return $this->failed_Response('Something went wrong with make transport', 400);}
    }

    //===========================================================================================================================
}
