<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $employee = $request->user()->employee;

        return view('staff.index', [
            'employee' => $employee,
            'leaveRequests' => $employee->leaveRequests()->latest()->paginate(10),
            'files' => $employee->files()->latest()->get(),
        ]);
    }

    public function leave(Request $request)
    {
        $request->user()->employee->leaveRequests()->create($request->validate(LeaveRequestController::rules()));

        return redirect()->route('staff.index')->with('success', 'Votre demande a été envoyée.');
    }

    public function cancelLeave(Request $request, LeaveRequest $leaveRequest)
    {
        abort_unless((int) $leaveRequest->employee_id === $request->user()->employee->id, 404);
        $changed = $leaveRequest->newQuery()->whereKey($leaveRequest->id)->where('status', 'pending')->update(['status' => 'cancelled']);
        abort_unless($changed, 409);

        return redirect()->route('staff.index')->with('success', 'Votre demande a été annulée.');
    }
}
