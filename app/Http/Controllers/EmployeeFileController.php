<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class EmployeeFileController extends Controller
{
    public function index()
    {
        return view('employee-files.index', ['employeeFiles' => EmployeeFile::with('employee')->latest()->paginate(15)]);
    }

    public function create()
    {
        return $this->form(new EmployeeFile);
    }

    public function edit(EmployeeFile $employeeFile)
    {
        return $this->form($employeeFile);
    }

    public function show(EmployeeFile $employeeFile)
    {
        return view('employee-files.show', ['employeeFile' => $employeeFile->load('employee')]);
    }

    public function store(Request $request)
    {
        $data = $this->validateUpload($request, true);
        $file = $data['file'];
        unset($data['file']);
        $data['file_name'] = mb_substr($file->getClientOriginalName(), 0, 180);
        $data['file_path'] = $file->store('', 'employee-documents');

        try {
            EmployeeFile::create($data);
        } catch (Throwable $error) {
            Storage::disk('employee-documents')->delete($data['file_path']);
            throw $error;
        }

        return redirect()->route('employee-files.index')->with('success', 'Le document a été ajouté.');
    }

    public function update(Request $request, EmployeeFile $employeeFile)
    {
        $data = $this->validateUpload($request, false);
        $file = $data['file'] ?? null;
        unset($data['file']);

        if (!$file) {
            $employeeFile->update($data);

            return redirect()->route('employee-files.index')->with('success', 'Le document a été mis à jour.');
        }

        $path = $file->store('', 'employee-documents');
        try {
            $old = DB::transaction(function () use ($employeeFile, $file, $path, $data) {
                $record = EmployeeFile::lockForUpdate()->findOrFail($employeeFile->id);
                $old = $record->file_path;
                $record->update($data + ['file_path' => $path, 'file_name' => mb_substr($file->getClientOriginalName(), 0, 180)]);

                return $old;
            });
        } catch (Throwable $error) {
            Storage::disk('employee-documents')->delete($path);
            throw $error;
        }
        $this->removePrivateFile($old);

        return redirect()->route('employee-files.index')->with('success', 'Le document a été mis à jour.');
    }

    public function destroy(EmployeeFile $employeeFile)
    {
        $path = DB::transaction(function () use ($employeeFile) {
            $record = EmployeeFile::lockForUpdate()->findOrFail($employeeFile->id);
            $record->delete();

            return $record->file_path;
        });
        $this->removePrivateFile($path);

        return redirect()->route('employee-files.index')->with('success', 'Le document a été supprimé.');
    }

    public function download(Request $request, EmployeeFile $employeeFile)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || ($user->isStaff() && $user->employee->id === (int) $employeeFile->employee_id), 404);

        $legacy = str_starts_with($employeeFile->file_path, 'employee_files/');
        $disk = Storage::disk($legacy ? 'legacy-employee-documents' : 'employee-documents');
        $path = basename($employeeFile->file_path);
        abort_unless($disk->exists($path), 404);

        $name = preg_replace('/[[:cntrl:]\/\\\\]+/u', '_', $employeeFile->displayName()) ?: 'document';

        return $disk->download($path, $name, ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    private function validateUpload(Request $request, bool $required): array
    {
        return $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'file_type' => ['required', 'string', 'max:100'],
            'file' => [$required ? 'required' : 'nullable', 'file', 'mimes:pdf,docx,xlsx,jpg,jpeg,png', 'max:10240'],
        ]);
    }

    private function removePrivateFile(string $path): void
    {
        if (!str_contains($path, '/')) {
            Storage::disk('employee-documents')->delete($path);
        }
    }

    private function form(EmployeeFile $employeeFile)
    {
        $employees = Employee::orderBy('last_name')->get();

        return view('employee-files.form', compact('employeeFile', 'employees'));
    }
}
