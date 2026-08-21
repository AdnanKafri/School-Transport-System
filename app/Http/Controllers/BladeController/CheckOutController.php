<?php

namespace App\Http\Controllers\BladeController;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\BladeServices\CheckOutService;
use App\Http\Requests\Checkout_Request\Store_Checkout_Request;
use App\Http\Requests\Checkout_Request\Update_Checkout_Request;
use App\Models\Checkout;
use App\Models\Path;
use App\Models\Student;
use App\Models\Trip;

class CheckOutController extends Controller
{
    protected $checkoutservice;
    
    public function __construct(CheckOutService $checkoutservice)
    {
        $this->checkoutservice = $checkoutservice;
        $this->middleware(['permission:checkouts|checkout management'])->only('index');
        $this->middleware(['permission:show checkout'])->only('show');
        $this->middleware(['permission:show checkout'])->only('show_checkout');
        $this->middleware(['permission:add checkout'])->only(['store', 'create']);
        $this->middleware(['permission:update checkout'])->only(['edit', 'update']);
        $this->middleware(['permission:destroy checkout'])->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = [
            'date' => $request->input('date'),
            'trip_id' => $request->input('trip_id'),
            'student_id' => $request->input('student_id'),
            'status' => $request->input('status'),
            'path_id' => $request->input('path_id'),
        ];

        $checkouts = $this->checkoutservice->get_all_checkouts($filters);
        $user = auth()->user();

        $tripQuery = Trip::with('path')->orderBy('name')->orderBy('type');
        if ($user->role === 'supervisor') {
            $tripQuery->whereHas('users', fn ($users) => $users->where('users.id', $user->id));
        } elseif ($user->role === 'parent') {
            $tripQuery->whereHas('students', fn ($students) => $students->where('user_id', $user->id));
        }

        $trips = $tripQuery->get(['id', 'name', 'type', 'path_id']);
        $studentsQuery = Student::orderBy('name');
        if ($user->role === 'parent') {
            $studentsQuery->where('user_id', $user->id);
        }
        $students = $studentsQuery->get(['id', 'name']);
        $paths = Path::whereIn('id', $trips->pluck('path_id')->filter()->unique())->orderBy('name')->get(['id', 'name']);

        return view('checkout.index', compact('checkouts', 'trips', 'students', 'paths', 'filters'));
    }
//===========================================================================================================================
    public function store(Request $request)
    {
        $checkout = $this->checkoutservice->create_checkout($request->all());
        session()->flash('success', 'تمت عملية إنشاء تفقد الطالب بنجاح');
        return redirect()->back();
    }
    //===========================================================================================================================
    public function show($trip_id)
    {
        $trip = $this->checkoutservice->view_checkout($trip_id);
        return view('checkout.view',compact('trip'));
    }
    //===========================================================================================================================
    public function show_checkout($trip_id)
    {
        $checkouts = $this->checkoutservice->show_checkout($trip_id);
        return view('checkout.show',compact('checkouts'));
    }
//===========================================================================================================================
/**
* method header bus to edit page
*/
public function edit($checkout_id){
    $checkout = Checkout::findOrFail($checkout_id);
    return view('checkout.update' , compact('checkout'));
}
//===========================================================================================================================
    /**
     * Update the specified resource in storage.
     */
    public function update(Update_Checkout_Request $request, $checkout_id)
    {
        $checkout = $this->checkoutservice->update_checkout($request->validated(), $checkout_id);
        session()->flash('success', 'تمت عملية التعديل على تفقد الطالب بنجاح');
        return redirect()->route('checkout.show', $checkout_id);
    }
//===========================================================================================================================
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($checkout_id)
    {
        $checkout = $this->checkoutservice->delete_checkout($checkout_id);
        return redirect()->back();
    }
//===========================================================================================================================
}
