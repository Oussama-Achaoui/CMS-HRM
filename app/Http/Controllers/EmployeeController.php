<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use \PDF;
use Illuminate\Support\Facades\DB;


class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $input = $request->query('q', '');
        $search = is_string($input) ? mb_substr(trim($input), 0, 100) : '';
        $employees = Employee::query();

        foreach (preg_split('/\s+/u', $search, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $term) {
            $employees->where(function ($query) use ($term) {
                $pattern = '%' . addcslashes($term, '=%_') . '%';

                $query->whereRaw("LOWER(first_name) LIKE LOWER(?) ESCAPE '='", [$pattern])
                    ->orWhereRaw("LOWER(last_name) LIKE LOWER(?) ESCAPE '='", [$pattern])
                    ->orWhereRaw("LOWER(email) LIKE LOWER(?) ESCAPE '='", [$pattern])
                    ->orWhereRaw("LOWER(role) LIKE LOWER(?) ESCAPE '='", [$pattern]);
            });
        }

        $employees = $employees->orderBy('last_name')->orderBy('first_name')->orderBy('id')->paginate(15);

        return view('employees.index', compact('employees', 'search'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        Employee::create($request->all());

        return redirect()->route('employees.index')
            ->with('success', 'La fiche a été créée.');
    }

    public function show($id)
    {
        $employee = Employee::findOrFail($id);
        return view('employees.show', compact('employee'));
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, $id)
    {
        // Validation logic here...

        $employee = Employee::findOrFail($id);
        $employee->update($request->all());

        return redirect()->route('employees.index')
            ->with('success', 'La fiche a été mise à jour.');
    }

    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'La fiche a été supprimée.');
    }

    public function exportSinglePDF($id)
    {
        $employee = Employee::findOrFail($id);

        $pdf = PDF::loadView('employees.pdf', compact('employee'));

        return $pdf->download('business_card_' . $employee->id . '.pdf');
    }
}
