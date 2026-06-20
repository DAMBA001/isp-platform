<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\RolePermissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(Request $request, RolePermissionService $permissions): View
    {
        $permissions->ensureCanManageTeam($request->user());

        $members = User::where('account_id', $request->user()->account_id)
            ->orderByRaw("case role when 'owner' then 1 when 'admin' then 2 when 'technician' then 3 else 4 end")
            ->orderBy('name')
            ->get();

        return view('team.index', [
            'members' => $members,
            'roles' => RolePermissionService::ROLES,
            'permissions' => $permissions,
        ]);
    }

    public function store(Request $request, RolePermissionService $permissions): RedirectResponse
    {
        $actor = $request->user();
        $permissions->ensureCanManageTeam($actor);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'string', Rule::in(RolePermissionService::ROLES)],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ]);

        abort_unless($permissions->canAssignRole($actor, $validated['role']), 403);

        User::create([
            'account_id' => $actor->account_id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => $validated['password'],
            'email_verified_at' => now(),
        ]);

        return back()->with('success', 'Team member added successfully.');
    }

    public function update(Request $request, User $member, RolePermissionService $permissions): RedirectResponse
    {
        $actor = $request->user();
        $this->authorizeMember($actor, $member);

        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in(RolePermissionService::ROLES)],
        ]);

        abort_unless($permissions->canChangeTeamMember($actor, $member), 403);
        abort_unless($permissions->canAssignRole($actor, $validated['role']), 403);

        if ($member->hasRole('owner') && $validated['role'] !== 'owner') {
            abort_unless($this->ownerCount($actor) > 1, 422, 'This account must keep at least one owner.');
        }

        $member->update([
            'role' => $validated['role'],
        ]);

        return back()->with('success', 'Team member role updated successfully.');
    }

    public function destroy(Request $request, User $member, RolePermissionService $permissions): RedirectResponse
    {
        $actor = $request->user();
        $this->authorizeMember($actor, $member);

        abort_unless($permissions->canChangeTeamMember($actor, $member), 403);

        if ($member->hasRole('owner')) {
            abort_unless($this->ownerCount($actor) > 1, 422, 'This account must keep at least one owner.');
        }

        $member->delete();

        return back()->with('success', 'Team member removed successfully.');
    }

    private function authorizeMember(User $actor, User $member): void
    {
        abort_unless($member->account_id === $actor->account_id, 403);
    }

    private function ownerCount(User $actor): int
    {
        return User::where('account_id', $actor->account_id)
            ->where('role', 'owner')
            ->count();
    }
}
