<?php

namespace App\Services;

use App\Models\User;

class RolePermissionService
{
    public const ROLES = ['owner', 'admin', 'technician', 'viewer'];

    public function canManageTeam(User $user): bool
    {
        return $user->hasRole(['owner', 'admin']);
    }

    public function canManageBilling(User $user): bool
    {
        return $user->hasRole('owner');
    }

    public function canManageOperationalData(User $user): bool
    {
        return $user->hasRole(['owner', 'admin']);
    }

    public function canRunOperationalActions(User $user): bool
    {
        return $user->hasRole(['owner', 'admin', 'technician']);
    }

    public function canReadOperationalData(User $user): bool
    {
        return $user->hasRole(self::ROLES);
    }

    public function canAssignRole(User $actor, string $role): bool
    {
        if (! in_array($role, self::ROLES, true)) {
            return false;
        }

        if ($role === 'owner') {
            return $actor->hasRole('owner');
        }

        return $this->canManageTeam($actor);
    }

    public function canChangeTeamMember(User $actor, User $member): bool
    {
        if (! $this->canManageTeam($actor)) {
            return false;
        }

        if ($actor->account_id !== $member->account_id) {
            return false;
        }

        if ($member->hasRole('owner')) {
            return $actor->hasRole('owner');
        }

        return true;
    }

    public function ensureCanManageTeam(User $user): void
    {
        abort_unless($this->canManageTeam($user), 403);
    }

    public function ensureCanManageBilling(User $user): void
    {
        abort_unless($this->canManageBilling($user), 403);
    }

    public function ensureCanManageOperationalData(User $user): void
    {
        abort_unless($this->canManageOperationalData($user), 403);
    }

    public function ensureCanRunOperationalActions(User $user): void
    {
        abort_unless($this->canRunOperationalActions($user), 403);
    }
}
