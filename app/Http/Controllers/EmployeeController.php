<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $input = $request->query('q', '');
        $search = is_string($input) ? mb_substr(trim($input), 0, 100) : '';
        $employees = Employee::query();

        foreach (preg_split('/\s+/u', $search, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $term) {
            $employees->where(function ($query) use ($term) {
                $pattern = '%'.addcslashes($term, '=%_').'%';
                $query->whereRaw("LOWER(first_name) LIKE LOWER(?) ESCAPE '='", [$pattern])
                    ->orWhereRaw("LOWER(last_name) LIKE LOWER(?) ESCAPE '='", [$pattern])
                    ->orWhereRaw("LOWER(email) LIKE LOWER(?) ESCAPE '='", [$pattern])
                    ->orWhereRaw("LOWER(role) LIKE LOWER(?) ESCAPE '='", [$pattern])
                    ->orWhereRaw("LOWER(department) LIKE LOWER(?) ESCAPE '='", [$pattern]);
            });
        }

        $employees = $employees->orderBy('last_name')->orderBy('first_name')->orderBy('id')->paginate(15);

        return view('employees.index', compact('employees', 'search'));
    }

    public function create()
    {
        return view('employees.form', ['employee' => new Employee]);
    }

    public function store(Request $request)
    {
        Employee::create($this->attributes($request, new Employee));

        return redirect()->route('employees.index')->with('success', 'La fiche a été créée.');
    }

    public function show(Employee $employee)
    {
        return view('employees.show', ['employee' => $employee->load('user')->loadCount('files', 'leaveRequests')]);
    }

    public function edit(Employee $employee)
    {
        return view('employees.form', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $employee->update($this->attributes($request, $employee));

        return redirect()->route('employees.show', $employee)->with('success', 'La fiche a été mise à jour.');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->files()->exists() || $employee->leaveRequests()->exists() || $employee->user_id) {
            return redirect()->route('employees.show', $employee)
                ->withErrors(['employee' => 'Cette fiche contient un historique ou un compte. Vous pouvez la rendre inactive.']);
        }

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'La fiche a été supprimée.');
    }

    public function exportSinglePDF(string $id)
    {
        $employee = Employee::findOrFail($id);

        return Pdf::loadView('employees.pdf', compact('employee'))->download('fiche-employe-'.$employee->id.'.pdf');
    }

    private function attributes(Request $request, Employee $employee): array
    {
        $email = Rule::unique('employees', 'email');
        if ($employee->exists) {
            $email->ignore($employee->id);
        }

        return $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:180', $email],
            'phone' => ['required', 'string', 'max:60'],
            'role' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:180'],
            'department' => ['nullable', 'string', 'max:120'],
            'hired_at' => ['nullable', 'date_format:Y-m-d'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);
    }
}
