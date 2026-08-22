<?php

namespace App\Http\Controllers\BladeController;

use App\Http\Controllers\Controller;
use App\Services\BladeServices\CustomAttendanceService;
use Illuminate\Http\Request;

class CustomAttendanceController extends Controller
{
    public function __construct(private CustomAttendanceService $attendanceService)
    {
        $this->middleware(['permission:checkouts|checkout management']);
    }

    public function index()
    {
        return view('custom-attendance.index', $this->attendanceService->filterOptions(auth()->user()));
    }

    public function students(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'trip_id' => ['nullable', 'integer', 'exists:trips,id'],
            'bus_id' => ['nullable', 'integer', 'exists:buses,id'],
            'supervisor_id' => ['nullable', 'integer', 'exists:users,id'],
            'path_id' => ['nullable', 'integer', 'exists:paths,id'],
            'level' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'in:go,back'],
            'status' => ['nullable', 'in:0,1'],
        ]);

        return response()->json([
            'results' => $this->attendanceService->searchStudents($request->user(), $filters),
        ]);
    }

    public function history(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'from_date' => ['nullable', 'date_format:Y-m-d'],
            'to_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from_date'],
            'trip_id' => ['nullable', 'integer', 'exists:trips,id'],
            'status' => ['nullable', 'in:0,1'],
            'type' => ['nullable', 'in:go,back'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        return response()->json(
            $this->attendanceService->history($request->user(), (int) $data['student_id'], $data)
        );
    }
}
