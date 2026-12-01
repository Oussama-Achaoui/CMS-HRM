<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class WorkspaceSetupController extends Controller
{
    public function show()
    {
        abort_unless($this->canSetUp(), 404);

        return response()->view('auth.setup')->header('Cache-Control', 'private, no-store')->header('Referrer-Policy', 'no-referrer');
    }

    public function store(Request $request)
    {
        abort_unless($this->canSetUp(), 404);
        $data = $request->validate([
            'token' => ['required', 'string', 'max:128'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(12)],
        ]);
        abort_unless(hash_equals(config('workspace.setup_token'), $data['token']), 403);

        Cache::lock('workspace-setup', 10)->block(5, function () use ($data) {
            DB::transaction(function () use ($data) {
                abort_unless($this->canSetUp(), 404);
                $role = Role::firstOrCreate(['name' => 'administrator']);
                User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make($data['password']),
                    'role_id' => $role->id,
                ]);
            });
        });

        return redirect()->route('login')->with('status', 'Votre compte administrateur est prêt.');
    }

    private function canSetUp(): bool
    {
        return is_string(config('workspace.setup_token'))
            && strlen(config('workspace.setup_token')) >= 24
            && !User::whereHas('role', fn ($query) => $query->where('name', 'administrator'))->exists();
    }
}
