<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeaveRequestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $query = LeaveRequest::with('employee')->latest();
        if (is_string($status) && isset(LeaveRequest::STATUSES[$status])) {
            $query->where('status', $status);
        }

        return view('leave-requests.index', ['leaveRequests' => $query->paginate(15)->withQueryString(), 'status' => $status]);
    }

    public function create()
    {
        return $this->form(new LeaveRequest);
    }

    public function edit(LeaveRequest $leaveRequest)
    {
        abort_unless($leaveRequest->status === 'pending', 409);

        return $this->form($leaveRequest);
    }

    public function store(Request $request)
    {
        LeaveRequest::create($request->validate(self::rules() + [
            'employee_id' => ['required', Rule::exists('employees', 'id')->where('status', 'active')],
        ]));

        return redirect()->route('leave-requests.index')->with('success', 'La demande a été créée.');
    }

    public function show(LeaveRequest $leaveRequest)
    {
        return view('leave-requests.show', ['leaveRequest' => $leaveRequest->load('employee', 'decidedBy')]);
    }

    public function update(Request $request, LeaveRequest $leaveRequest)
    {
        $data = $request->validate(self::rules() + [
            'employee_id' => ['required', Rule::exists('employees', 'id')],
        ]);
        abort_unless($leaveRequest->newQuery()->whereKey($leaveRequest->id)->where('status', 'pending')->update($data), 409);

        return redirect()->route('leave-requests.show', $leaveRequest)->with('success', 'La demande a été enregistrée.');
    }

    public function decide(Request $request, LeaveRequest $leaveRequest)
    {
        $decision = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
            'decision_note' => ['nullable', 'required_if:status,rejected', 'string', 'max:255'],
        ]);
        $changed = $leaveRequest->newQuery()->whereKey($leaveRequest->id)->where('status', 'pending')->update($decision + [
            'decided_by' => $request->user()->id,
            'decided_at' => now(),
        ]);
        abort_unless($changed, 409);

        return redirect()->route('leave-requests.show', $leaveRequest)->with('success', 'La décision a été enregistrée.');
    }

    public function destroy(LeaveRequest $leaveRequest)
    {
        abort_unless($leaveRequest->newQuery()->whereKey($leaveRequest->id)->where('status', 'pending')->delete(), 409);

        return redirect()->route('leave-requests.index')->with('success', 'La demande a été supprimée.');
    }

    public static function rules(): array
    {
        return [
            'type' => ['required', 'string', 'max:80'],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:255'],
        ];
    }

    private function form(LeaveRequest $leaveRequest)
    {
        $employees = Employee::orderBy('last_name')->get();

        return view('leave-requests.form', compact('leaveRequest', 'employees'));
    }
}
