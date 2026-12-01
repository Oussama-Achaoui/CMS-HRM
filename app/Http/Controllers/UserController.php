<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public const ROLES = ['administrator' => 'Administrateur', 'author' => 'Éditeur', 'employee' => 'Employé'];

    public function index()
    {
        return view('accounts.index', ['users' => User::with('role', 'employee')->orderBy('name')->paginate(15)]);
    }

    public function create()
    {
        return $this->form(new User);
    }

    public function edit(User $user)
    {
        return $this->form($user);
    }

    public function store(Request $request)
    {
        return $this->save($request, new User);
    }

    public function update(Request $request, User $user)
    {
        return $this->save($request, $user);
    }

    public function destroy(Request $request, User $user)
    {
        abort_if($request->user()->is($user), 409);
        if ($user->pages()->exists() || $user->projects()->exists()) {
            return back()->withErrors(['user' => 'Transférez d’abord les pages et projets associés à ce compte.']);
        }
        $user->delete();

        return redirect()->route('users.index')->with('success', 'Le compte a été supprimé.');
    }

    private function form(User $user)
    {
        return view('accounts.form', [
            'account' => $user->load('role', 'employee'),
            'employees' => Employee::where(fn ($query) => $query->whereNull('user_id')->orWhere('user_id', $user->id))
                ->orderBy('last_name')->get(),
        ]);
    }

    private function save(Request $request, User $user)
    {
        $email = Rule::unique('users', 'email');
        if ($user->exists) {
            $email->ignore($user->id);
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180', $email],
            'role' => ['required', Rule::in(array_keys(self::ROLES))],
            'employee_id' => ['nullable', 'required_if:role,employee', 'exists:employees,id'],
            'password' => [$user->exists ? 'nullable' : 'required', 'confirmed', Password::min(12)],
        ]);
        abort_if($request->user()->is($user) && $data['role'] !== 'administrator', 409);

        DB::transaction(function () use ($data, $user) {
            $employee = null;
            if ($data['role'] === 'employee') {
                $employee = Employee::lockForUpdate()->findOrFail($data['employee_id']);
                if ($employee->user_id && (int) $employee->user_id !== $user->id) {
                    throw ValidationException::withMessages(['employee_id' => 'Cette fiche est déjà liée à un compte.']);
                }
            }
            $role = Role::firstOrCreate(['name' => $data['role']]);
            $user->fill(['name' => $data['name'], 'email' => $data['email'], 'role_id' => $role->id]);
            if (!empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }
            $user->save();

            $unlinked = Employee::where('user_id', $user->id);
            if ($employee) {
                $unlinked->whereKeyNot($employee->id);
            }
            $unlinked->update(['user_id' => null]);
            if ($employee) {
                $employee->update(['user_id' => $user->id]);
            }
        });

        return redirect()->route('users.index')->with('success', 'Le compte a été enregistré.');
    }
}
