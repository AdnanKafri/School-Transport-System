<?php

namespace App\Http\Controllers\BladeController;

use App\Http\Controllers\Controller;
use App\Http\Requests\User_Rqeuests\Store_User_Request;
use App\Http\Requests\User_Rqeuests\Update_User_Request;
use App\Http\Resources\NotificationResource;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Http\Traits\UserManagementTrait;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;


class UserController extends Controller
{
    use UserManagementTrait;

    public function __construct()
    {
        $this->middleware(['role:Admin', 'permission:users|user management'])->only('index');
        $this->middleware(['role:Admin', 'permission:show user'])->only('show');
        $this->middleware(['role:Admin', 'permission:add user'])->only(['store', 'create']);
        $this->middleware(['role:Admin', 'permission:update user'])->only(['edit', 'update']);
        $this->middleware(['role:Admin', 'permission:update user'])->only('resetPassword');
        $this->middleware(['role:Admin', 'permission:destroy user'])->only('destroy');
        $this->middleware(['role:Admin', 'permission:destroy user'])->only([
            'all_trushed_user', 'restore', 'forceDelete', 'reassignStudentsAndDelete', 'deleteStudentsAndDeactivate',
        ]);
    }

//========================================================================================================================

    public function index()
    {
        try {
            $users = $this->getAllUsers();
            $guardians = User::where('role', 'parent')
                ->select(['id', 'name', 'email'])
                ->orderBy('name')
                ->get();
            $deletionReviewUser = session('deletion_review_user_id')
                ? User::with('students')->find(session('deletion_review_user_id'))
                : null;

            return view('users.view', compact('users', 'guardians', 'deletionReviewUser'));
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect()->back()->with('error', $th->getMessage());
        }
    }

//========================================================================================================================

    public function create()
    {
        try {
            $roles = $this->getRoles();
            return view('users.create', compact('roles'));
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect()->back()->with('error', $th->getMessage());
        }
    }

//========================================================================================================================

    public function store(Store_User_Request $request)
    {
        try {
            $validatedData = $request->validated();
            $this->createUser($validatedData);
            return redirect()->route('users.index')->with('success', 'User created successfully');
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect()->back()->withInput()->with('error', 'Unable to create user at this time. Please try again later.');
        }
    }

//========================================================================================================================

    public function edit(string $id)
    {
        try {
            $data = $this->getUserWithRoles($id);
            $user = $data['user'];
            $roles = $data['roles'];
            $userRole = $data['userRole'];
            return view('users.update', compact('user', 'roles', 'userRole'));
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect()->back()->with('error', 'Unable to retrieve user or roles at this time. Please try again later.');
        }
    }

//========================================================================================================================

    public function update(Update_User_Request $request, string $id)
    {
        try {
            $validatedData = $request->validated();
            $this->updateUser($validatedData, $id);

            return redirect()->route('users.index')->with('success', 'User updated successfully');
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect()->back()->withInput()->with('error', 'Unable to update user at this time. Please try again later.');
        }
    }

//========================================================================================================================

    public function destroy(string $id)
    {
        try {
            $result = $this->deleteUser($id);
            if ($result['blocked'] ?? false) {
                return redirect()->route('users.index')
                    ->with('deletion_review_user_id', $result['user_id'])
                    ->with('error', 'لا يمكن تعطيل حساب ولي الأمر قبل معالجة الطلاب المرتبطين به. اختر ولي أمر بديلاً لإعادة إسنادهم.');
            }

            return redirect()->route('users.index')->with('success', 'User deleted successfully');
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect()->back()->with('error', $th->getMessage());
        }
    }

    public function reassignStudentsAndDelete(Request $request, string $id)
    {
        $reviewData = ['deletion_review_user_id' => $id];

        try {
            $validated = $request->validate([
                'guardian_id' => [
                    'required', 'integer',
                    Rule::exists('users', 'id')->where(function ($query) {
                        $query->where('role', 'parent')->whereNull('deleted_at');
                    }),
                ],
                'student_ids' => ['required', 'array', 'min:1'],
                'student_ids.*' => [
                    'integer',
                    Rule::exists('students', 'id')->where(function ($query) {
                        $query->whereNull('deleted_at');
                    }),
                ],
            ], [
                'guardian_id.required' => 'يرجى اختيار ولي الأمر البديل.',
                'guardian_id.exists' => 'ولي الأمر البديل غير صالح أو غير نشط.',
                'student_ids.required' => 'يرجى تحديد الطلاب المرتبطين بالحساب.',
                'student_ids.*.exists' => 'أحد الطلاب المحددين غير متاح حالياً.',
            ]);

            $this->reassignStudentsAndDeleteUser(
                $id,
                (int) $validated['guardian_id'],
                $validated['student_ids']
            );

            return redirect()->route('users.index')
                ->with('success', 'تمت إعادة إسناد الطلاب وتعطيل حساب ولي الأمر بنجاح.');
        } catch (ValidationException $e) {
            return redirect()->route('users.index')
                ->withErrors($e->errors())
                ->withInput()
                ->with($reviewData);
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect()->route('users.index')
                ->with('error', $th->getMessage())
                ->with($reviewData)
                ->withInput();
        }
    }

    public function deleteStudentsAndDeactivate(Request $request, string $id)
    {
        $reviewData = ['deletion_review_user_id' => $id];

        try {
            $validated = $request->validate([
                'student_ids' => ['required', 'array', 'min:1'],
                'student_ids.*' => [
                    'integer',
                    Rule::exists('students', 'id')->where(function ($query) {
                        $query->whereNull('deleted_at');
                    }),
                ],
            ], [
                'student_ids.required' => 'يرجى تحديد جميع الطلاب المرتبطين بالحساب.',
                'student_ids.*.exists' => 'أحد الطلاب المحددين غير متاح حالياً.',
            ]);

            $this->softDeleteStudentsAndParent($id, $validated['student_ids']);

            return redirect()->route('users.index')
                ->with('success', 'تم حذف الطلاب من الاستخدام وتعطيل حساب ولي الأمر مع الحفاظ على السجلات التاريخية.');
        } catch (ValidationException $e) {
            return redirect()->route('users.index')
                ->withErrors($e->errors())
                ->withInput()
                ->with($reviewData);
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect()->route('users.index')
                ->with('error', $th->getMessage())
                ->with($reviewData)
                ->withInput();
        }
    }

    public function resetPassword(string $id)
    {
        try {
            $user = User::findOrFail($id);
            $temporaryPassword = Str::random(12);
            $user->password = $temporaryPassword;
            $user->save();

            return redirect()->route('users.index')
                ->with('success', 'A temporary password was generated. It is shown once below.')
                ->with('temporary_credentials', [
                    'email' => $user->email,
                    'password' => $temporaryPassword,
                ]);
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect()->back()->with('error', 'Unable to reset the user password at this time.');
        }
    }
//========================================================================================================================

    public function show($user_id){
        $user = $this->view_user($user_id);
        return view('users.show', compact('user'));
    }
//========================================================================================================================
    /**
     * method to return all soft deleted usesr
     * @return /view
     */
    public function all_trushed_user()
    {
        $users = User::onlyTrashed()->get();
        return view('users.trashed', compact('users'));
    }
    //========================================================================================================================
    /**
     * method to restore soft deleted users alraedy exist
     * @param   $student_id
     * @return /view
     */
    public function restore($user_id)
    {
        $restore = $this->restore_user($user_id);
        session()->flash('success', 'تمت عملية استعادة المستخدم بنجاح');
        return redirect()->route('all_trashed_user');
    }
    //========================================================================================================================
    /**
     * method to force delete on user that soft deleted before
     * @param   $student_id
     * @return /view
     */
    public function forceDelete($user_id)
    {
        try {
            $this->forceDelete_user($user_id);
        session()->flash('success', 'تمت عملية حذف المستخدم بنجاح');
        return redirect()->route('all_trashed_user');
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect()->route('all_trashed_user')->with('error', $th->getMessage());
        }
    }

    //========================================================================================================================

    public function getNotificationForUser(){
        $notifications = auth()->user()->notifications()->where('created_at', '>=', Carbon::now()->subDays(7))->latest()->get();
        return response()->json(NotificationResource::collection($notifications));
    }
}
