<?php

namespace App\Services;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AcademicProfileService
{
    /** @return Collection<int, User> */
    public function availableAccounts(string $relation, ?int $currentUserId): Collection
    {
        return User::query()->where(function ($query) use ($relation, $currentUserId): void {
            $query->whereDoesntHave($relation);

            if ($currentUserId !== null) {
                $query->orWhereKey($currentUserId);
            }
        })->orderBy('name')->orderBy('id')->get(['id', 'name', 'email']);
    }

    /** @param array<string, mixed> $attributes */
    public function save(Model $profile, array $attributes, string $roleName): void
    {
        DB::transaction(function () use ($profile, $attributes, $roleName): void {
            if ($profile->exists) {
                $profile = $profile->newQuery()->lockForUpdate()->findOrFail($profile->getKey());
            }

            $previousAccountId = $profile->getAttribute('user_id');
            $profile->fill($attributes)->save();

            $role = Role::where('name', $roleName)->firstOrFail();
            $account = User::findOrFail($profile->getAttribute('user_id'));
            $account->roles()->syncWithoutDetaching([$role->id]);

            if ($previousAccountId !== null && (int) $previousAccountId !== (int) $account->getKey()) {
                User::findOrFail($previousAccountId)->roles()->detach($role->id);
            }
        });
    }

    public function delete(Model $profile, string $roleName): void
    {
        DB::transaction(function () use ($profile, $roleName): void {
            $profile = $profile->newQuery()->lockForUpdate()->findOrFail($profile->getKey());
            $account = User::findOrFail($profile->getAttribute('user_id'));
            $profile->delete();

            $roleId = Role::where('name', $roleName)->value('id');

            if ($roleId !== null) {
                $account->roles()->detach($roleId);
            }
        });
    }
}
