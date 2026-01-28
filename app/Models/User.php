<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $guard = 'admin';

    protected $fillable = [
        'code',
        'role', // legacy (optional – future me remove)
        'role_id', // NEW (enterprise)
        'is_system_user',
        'email',
        'mobile',
        'password',
        'mobile_verified_at',
        'email_verified_at',
        'last_login',
        'fcm_token',
        'otp',

        'status',
        'status_change_by',
        'status_change_by_id',
        'created_by',
        'created_by_id',
        'created_by_ip_address',
        'modified_by',
        'modified_by_id',
        'modified_by_ip_address',
    ];

    protected $hidden = [
        'password',
        'otp',
    ];

    /* =========================
        RELATIONS
    ========================== */

    public function admin()
    {
        return $this->hasOne(Admin::class);
    }

    public function roleRelation()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
    /* =========================
        PERMISSION LOGIC (CORE)
    ========================== */

   // app/Models/User.php
        public function hasPermission(string $permission): bool
        {
            if (!$this->roleRelation) {
                return false;
            }

            return $this->roleRelation
                ->permissions
                ->pluck('key_name')
                ->contains($permission);
        }





  public function hasAnyPermission(array $permissions): bool
{
    if (!$this->roleRelation) {
        return false;
    }

    return $this->roleRelation
        ->permissions
        ->pluck('key_name')
        ->intersect($permissions)
        ->isNotEmpty();
}

}
