<?php
namespace App\Http\Traits;

use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

trait UserManagementTrait
{
    public function getAllUsers()
    {
        try {
            return User::all();
        } catch (\Throwable $th) {
            Log::error($th);
            throw new \Exception('Unable to fetch users at this time. Please try again later.');
        }
    }

    public function getRoles()
    {
        try {
            return Role::pluck('name', 'name')->all();
        } catch (\Throwable $th) {
            Log::error($th);
            throw new \Exception('Unable to fetch roles at this time. Please try again later.');
        }
    }

    public function createUser(array $data)
    {
        try {
            $user = User::create($data);
            $user->assignRole($data['role']);
            $user->role = $data['role'];
            $user->save();

            return $user;
        } catch (\Throwable $th) {
            Log::error($th);
            throw new \Exception('Unable to create user at this time. Please try again later.');
        }
    }

    public function getUserWithRoles(string $id)
    {
        try {
            $user = User::findOrFail($id);
            $roles = Role::pluck('name', 'name')->all();
            $userRole = $user->roles->pluck('name', 'name')->all();

            return [
                'user' => $user,
                'roles' => $roles,
                'userRole' => $userRole
            ];
        } catch (\Throwable $th) {
            Log::error($th);
            throw new \Exception('Unable to retrieve user or roles at this time. Please try again later.');
        }
    }

    public function updateUser(array $data, string $id)
    {
      //  dd($data);
        try {
            $user = User::findOrFail($id);

            if ($user->role === 'parent'
                && isset($data['role'])
                && $data['role'] !== 'parent'
                && Student::where('user_id', $user->id)->exists()) {
                throw new \Exception('لا يمكن تغيير نوع حساب ولي الأمر قبل إعادة إسناد الطلاب المرتبطين به.');
            }
    
            if (!empty($data['password'])) {
                $data['password'] = $data['password'];
            } else {
                $data = Arr::except($data, ['password']);
            }
    
            $user->update($data);
    
            if (!empty($data['role'])) {
                $user->syncRoles($data['role']);
                $user->role = $data['role'];
                $user->save();
            }
    
            return $user;
        } catch (\Throwable $th) {
            Log::error($th);
            throw new \Exception('Unable to update user at this time. Please try again later.');
        }
    }
    

    public function deleteUser(string $id)
    {
        try {
            $user = User::findOrFail($id);
            if ($user->role === 'parent' && Student::where('user_id', $user->id)->exists()) {
                return ['blocked' => true, 'user_id' => $user->id];
            }

            DB::transaction(function () use ($user) {
                $user->delete();
            });

            return ['blocked' => false, 'user_id' => $user->id];
        } catch (\Throwable $th) {
            Log::error($th);
            throw new \Exception('Unable to delete user at this time. Please try again later.');
        }
    }

    public function reassignStudentsAndDeleteUser(string $sourceUserId, int $targetUserId, array $studentIds): void
    {
        DB::transaction(function () use ($sourceUserId, $targetUserId, $studentIds) {
            $source = User::whereKey($sourceUserId)->lockForUpdate()->firstOrFail();
            $target = User::whereKey($targetUserId)->lockForUpdate()->first();

            if ($source->role !== 'parent') {
                throw ValidationException::withMessages([
                    'guardian_id' => 'لا يمكن استخدام إعادة إسناد الطلاب إلا لحساب ولي أمر.',
                ]);
            }

            if (!$target || $target->trashed() || $target->role !== 'parent' || $target->id === $source->id) {
                throw ValidationException::withMessages([
                    'guardian_id' => 'يرجى اختيار ولي أمر نشط ومختلف عن الحساب الحالي.',
                ]);
            }

            $activeStudentIds = Student::where('user_id', $source->id)
                ->lockForUpdate()
                ->pluck('id')
                ->map(fn ($studentId) => (int) $studentId)
                ->sort()
                ->values();

            $selectedStudentIds = collect($studentIds)
                ->map(fn ($studentId) => (int) $studentId)
                ->unique()
                ->sort()
                ->values();

            if ($activeStudentIds->isEmpty()) {
                $source->delete();
                return;
            }

            if ($activeStudentIds->all() !== $selectedStudentIds->all()) {
                throw ValidationException::withMessages([
                    'student_ids' => 'يجب معالجة جميع الطلاب المرتبطين بولي الأمر قبل تعطيل الحساب.',
                ]);
            }

            Student::whereIn('id', $activeStudentIds)->update(['user_id' => $target->id]);
            $source->delete();
        });
    }

    /**
     * Soft-delete all active children and then deactivate their parent.
     * The whole group is rolled back when any child still has an active trip.
     */
    public function softDeleteStudentsAndParent(string $sourceUserId, array $studentIds): void
    {
        DB::transaction(function () use ($sourceUserId, $studentIds) {
            $source = User::whereKey($sourceUserId)->lockForUpdate()->firstOrFail();

            if ($source->role !== 'parent') {
                throw ValidationException::withMessages([
                    'student_ids' => 'لا يمكن حذف الطلاب بهذه الطريقة إلا من حساب ولي أمر.',
                ]);
            }

            $students = Student::where('user_id', $source->id)
                ->lockForUpdate()
                ->get();

            $activeStudentIds = $students->pluck('id')->map(fn ($studentId) => (int) $studentId)->sort()->values();
            $selectedStudentIds = collect($studentIds)
                ->map(fn ($studentId) => (int) $studentId)
                ->unique()
                ->sort()
                ->values();

            if ($activeStudentIds->isEmpty() || $activeStudentIds->all() !== $selectedStudentIds->all()) {
                throw ValidationException::withMessages([
                    'student_ids' => 'يجب تحديد جميع الطلاب المرتبطين بالحساب قبل تنفيذ العملية.',
                ]);
            }

            $blockedStudents = $students->filter(function (Student $student) {
                return $student->currentTrips()->exists();
            });

            if ($blockedStudents->isNotEmpty()) {
                $names = $blockedStudents->pluck('name')->filter()->implode('، ');
                throw ValidationException::withMessages([
                    'student_ids' => 'لا يمكن حذف الطلاب المرتبطين برحلات حالية. الطلاب الذين يمنعون العملية: ' . $names,
                ]);
            }

            foreach ($students as $student) {
                $student->delete();
            }

            $source->delete();
        });
    }

    public function view_user($user_id){
        try{
            $user = User::findOrFail($user_id);
            $user->with('students')->get();
            return $user;
        }       
        catch(\Exception $e){
            Log::error('Error view user'.$e->getMessage());
            throw new \Exception($e->getMessage());
        } 
    }


//===========================================================================================================================
    public function restore_user($user_id)
    {
        try {
            $user = User::onlyTrashed()->findOrFail($user_id);
            $user->restore();
            $students = Student::onlyTrashed()->where('user_id',$user_id)->restore();
            return $user;
        } catch (\Exception $e) {
            Log::error('Error restoring student: ' . $e->getMessage());
            throw new \Exception('حدث خطأ أثناء محاولة استعادة المستخدم');
        }
    }
//===========================================================================================================================
    public function forceDelete_user($user_id)
    {
        try {
            DB::transaction(function () use ($user_id) {
                $user = User::onlyTrashed()->lockForUpdate()->findOrFail($user_id);
                $studentIds = Student::withTrashed()->where('user_id', $user->id)->pluck('id');

                $hasStudentHistory = $studentIds->isNotEmpty() && (
                    DB::table('student_trip')->whereIn('student_id', $studentIds)->exists()
                    || DB::table('checkouts')->whereIn('student_id', $studentIds)->exists()
                    || DB::table('transports')->whereIn('student_id', $studentIds)->exists()
                );

                $hasUserDependencies = DB::table('trip_user')->where('user_id', $user->id)->exists()
                    || (Schema::hasTable('notifications') && DB::table('notifications')
                        ->where('notifiable_type', User::class)
                        ->where('notifiable_id', $user->id)
                        ->exists())
                    || (Schema::hasTable('model_has_roles') && DB::table('model_has_roles')
                        ->where('model_type', User::class)
                        ->where('model_id', $user->id)
                        ->exists())
                    || (Schema::hasTable('model_has_permissions') && DB::table('model_has_permissions')
                        ->where('model_type', User::class)
                        ->where('model_id', $user->id)
                        ->exists());

                if ($studentIds->isNotEmpty() || $hasStudentHistory || $hasUserDependencies) {
                    throw new \Exception('لا يمكن حذف الحساب نهائياً لوجود طلاب أو سجلات نقل أو صلاحيات أو إشعارات مرتبطة به. استخدم التعطيل أو عالج السجلات المرتبطة أولاً.');
                }

                $user->forceDelete();
            });

            return true;
        } catch (\Exception $e) {
            Log::error('Error force deleting student: ' . $e->getMessage());
            throw new \Exception('حدث خطأ أثناء محاولة حذف أرشيف المستخدم');
        }
    }
//===========================================================================================================================
}
