<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'pin_password',
        'use_pin_password',
        'user_type',
        'plan_id',
        'profile_image',
        'bg_image',
        'bg_color',
        'gender',
        'status',
        'is_registered',
        'employe_number',
        'phone',
        'country',
        'city',
        'address',
        'id_card',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'pin_password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_registered' => 'boolean',
        'use_pin_password' => 'boolean',
    ];

    public function plan()
    {
        return $this->belongsTo(Plans::class, 'plan_id');
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class, 'user_id', 'id');
    }

    public function sprints()
    {
        return $this->hasMany(Sprint::class, 'user_id', 'id');
    }

    public function tickets()
    {
        return $this->hasMany(Tickets::class, 'user_id', 'id');
    }

    public function dashboardSettings()
    {
        return $this->hasOne(DashboardSetting::class, 'user_id', 'id');
    }

    public function workspaces()
    {
        return $this->belongsToMany(Workspace::class, 'users_roles')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function workspaceInvites()
    {
        return $this->hasMany(WorkspaceInvite::class);
    }

    public function worksInAnotherWorkspace(int $workspaceId): bool
    {
        return $this->workspaces->contains(function ($workspace) use ($workspaceId) {
            return (int) $workspace->id !== $workspaceId;
        });
    }

    public function role($workspaceId)
    {
        $relation = $this->workspaces()->where('workspace_id', $workspaceId)->first();
        return $relation ? $relation->pivot->role : null;
    }


}
