<?php

namespace App\Http\Controllers\BladeController;

use App\Http\Controllers\Controller;
use App\Services\BladeServices\StudentService;
use App\Http\Requests\Student_Request\Store_Student_Request;
use App\Http\Requests\Student_Request\Update_Student_Request;
use App\Models\Student;
use App\Models\User;

class StudentController extends Controller
{
    protected $studentservices;
    /**
     * construct to inject Student Services 
     * @param StudentService $studentservices
     */
    public function __construct(StudentService $studentservices)
    {
        $this->studentservices = $studentservices;
        $this->middleware(['permission:students|student management'])->only('index');
        $this->middleware(['permission:show student trip'])->only('show');
        $this->middleware(['role:Admin', 'permission:add student'])->only(['store', 'create']);
        $this->middleware(['role:Admin', 'permission:update student'])->only(['edit', 'update']);
        $this->middleware(['role:Admin', 'permission:destroy student'])->only('destroy');
        $this->middleware(['role:Admin', 'permission:trashed student management'])->only('all_trashed_bus');
        $this->middleware(['role:Admin', 'permission:restore student'])->only('restore');
        $this->middleware(['role:Admin', 'permission:forceDelete student'])->only('forceDelete');
    }
    //===========================================================================================================================
    /**
     * method to view all students
     * @return /view
     * StudentResources to customize the return responses.
     */
    public function index()
    {  
        $students = $this->studentservices->get_all_Students();
        return view('students.view', compact('students'));

    }
    //===========================================================================================================================
    /**
     * method header to student create page 
     */
    public function create(){
        $users = User::where('role', '=', 'parent')
            ->select(['id', 'name', 'email'])
            ->orderBy('name')
            ->get();
        return view('students.create', compact('users'));
    }
    //===========================================================================================================================
    /**
     * method to store a new Student
     * @param   Store_Student_Request $request
     * @return /view
     */
    public function store(Store_Student_Request $request)
    {
        $student = $this->studentservices->create_Student($request->validated());
        session()->flash('success', 'تمت عملية إضافة الطالب بنجاح');
        return redirect()->route('student.index');
    }
    //===========================================================================================================================
    /**
    * method header user to edit page
    */
    public function edit($student_id){
        $student = Student::find($student_id);
        $users = User::where('role', '=', 'parent')
            ->select(['id', 'name', 'email'])
            ->orderBy('name')
            ->get();
        return view('students.update' , compact('student' , 'users'));
    }
//===========================================================================================================================
    public function show($student_id)
    {
        $student_trip = $this->studentservices->view_student($student_id);
        return view('students.show', compact('student_trip'));
    }
    //===========================================================================================================================
    /**
     * method to update student alraedy exist
     * @param  Update_Student_Request $request
     * @param  $student_id
     * @return /view
     */
    public function update(Update_Student_Request $request, $student_id)
    {
        $student = $this->studentservices->update_Student($request->validated(), $student_id);
        session()->flash('success', 'تمت عملية التعديل على الطالب بنجاح');
        return redirect()->route('student.index');
    }
    //===========================================================================================================================
    /**
     * method to soft delete student alraedy exist
     * @param  $student_id
     * @return /view
     */
    public function destroy($student_id)
    {
        try {
            $this->studentservices->delete_student($student_id);
        session()->flash('success', 'تمت عملية إضافة الطالب للأرشيف بنجاح');
        return redirect()->route('student.index');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', $th->getMessage());
        }
    }
    //========================================================================================================================
    /**
     * method to return all soft deleted students
     * @return /view
     */
    public function all_trashed_student()
    {
        $users = User::onlyTrashed();
        $students = $this->studentservices->all_trashed_student();
        return view('students.trashed', compact('students','users'));
    }
    //========================================================================================================================
    /**
     * method to restore soft deleted student alraedy exist
     * @param   $student_id
     * @return /view
     */
    public function restore($student_id)
    {
        $restore = $this->studentservices->restore_student($student_id);
        session()->flash('success', 'تمت عملية استعادة الطالب بنجاح');
        return redirect()->route('all_trashed_student');
    }
    //========================================================================================================================
    /**
     * method to force delete on student that soft deleted before
     * @param   $student_id
     * @return /view
     */
    public function forceDelete($student_id)
    {
        try {
            $this->studentservices->forceDelete_student($student_id);
        session()->flash('success', 'تمت عملية حذف الطالب بنجاح');
        return redirect()->route('all_trashed_student');
        } catch (\Throwable $th) {
            return redirect()->route('all_trashed_student')->with('error', $th->getMessage());
        }
    }
        
    //========================================================================================================================
}
