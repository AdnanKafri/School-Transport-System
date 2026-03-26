<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Trip;
use App\Models\User;
use App\Models\Driver;
use App\Models\Student;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $students = Student::count();
        $supervisors = User::where('role','supervisor')->count();
        $parents = User::where('role','parent')->count();
        $trips = Trip::count();
        $drivers = Driver::count();
        $buses = Bus::count();

        return view('home',compact('students','supervisors','parents','trips','drivers','buses'));
    }
}
