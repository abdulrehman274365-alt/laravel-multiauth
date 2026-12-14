<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'log_title',
        'workspace_id',
        'model',
        'function',
        'user_log',
        'owner_log',
        'general_log',
        'redirect_to',
        'log_status',
        'log_icon',
        'log_style'
    ];

    protected $casts = [
        'log_style' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public static function modelFilters(): array
    {
        return [
            'User' => 'User',
            'Announcement' => 'Announcement',
            'Sprint' => 'Sprint',
            'Tickets' => 'Ticket',
            'BoardArea' => 'Board area',
            'Workspace' => 'Workspace',
            'UsersRoles' => 'Workspace user',
            'WorkspaceInvite' => 'Workspace invite',
        ];
    }

    public static function perPageOptions(): array
    {
        return [10, 25, 50, 100];
    }
}

