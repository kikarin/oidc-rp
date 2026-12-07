<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'pin', 'email', 'password', 'role', 'nip', 'unit', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function roleLabel(): string
    {
        return (string) config("simrs.roles.{$this->role}.label", $this->role);
    }

    public function roleColor(): string
    {
        return (string) config("simrs.roles.{$this->role}.color", '#475569');
    }

    public function canOpenMenu(string $slug): bool
    {
        $menu = config("simrs.menus.{$slug}");

        return is_array($menu) && in_array($this->role, $menu['roles'], true);
    }

    /**
     * Menu yang boleh dibuka user ini, dikelompokkan per grup.
     *
     * @return array<string, array<string, array>>
     */
    public function menusByGroup(): array
    {
        $groups = [];

        foreach (config('simrs.menus', []) as $slug => $menu) {
            if ($this->canOpenMenu($slug)) {
                $groups[$menu['group']][$slug] = $menu;
            }
        }

        return $groups;
    }
}
