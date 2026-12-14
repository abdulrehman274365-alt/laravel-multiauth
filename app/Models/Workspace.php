<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workspace extends Model
{
    use HasFactory;
    protected $fillable = [
        "name",
        "icon",
        "user_id",
        "email",
        "website",
        "phone",
        "country",
        "city",
        "address",
        "style",
    ];

    protected $casts = [
        'style' => 'array',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'users_roles')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function invites()
    {
        return $this->hasMany(WorkspaceInvite::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

}
