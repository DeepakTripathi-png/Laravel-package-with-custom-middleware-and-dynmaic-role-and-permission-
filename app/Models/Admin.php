<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Admin extends Model
{
    use SoftDeletes;

    protected $guard = 'admin';

    protected $fillable = [
        'user_id',
        'role_id',
        'name',
        'address',
        'profile_image_path',
        'profile_image_name',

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

    /* =========================
        RELATIONS
    ========================== */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function roleRelation()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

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

}
