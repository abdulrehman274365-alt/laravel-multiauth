<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sprint extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'sprint_days',
        'start_date',
        'end_date',
        'user_id',
        'workspace_id',
        'is_started',
        'action_by',
        'status',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_started' => 'boolean',
    ];

    public static function current($workspaceId = null)
    {
        if (!$workspaceId) {
            return null;
        }

        $today = now()->toDateString();

        return static::query()
            ->where('workspace_id', $workspaceId)
            ->whereNotNull('start_date')
            ->whereNotNull('end_date')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->orderByDesc('start_date')
            ->first();
    }

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function tickets()
    {
        return $this->hasMany(Tickets::class, 'sprint_id');
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function actionUser()
    {
        return $this->belongsTo(User::class, 'action_by');
    }
}
