<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkspaceInvite extends Model
{
    use HasFactory;

    public const ROLES = [
        'owner' => 'Owner',
        'hr' => 'HR',
        'accountant' => 'Accountant',
        'inventory_manager' => 'Inventory manager',
    ];

    protected $fillable = [
        'workspace_id',
        'user_id',
        'invited_by',
        'role',
        'is_accepted',
        'responded_at',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
    ];

    public static function roleLabel(?string $role): string
    {
        return self::ROLES[$role] ?? ucfirst(str_replace('_', ' ', (string) $role));
    }

    public function isPending(): bool
    {
        return ($this->getAttributes()['is_accepted'] ?? null) === null;
    }

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function inviter()
    {
        return $this->belongsTo(User::class, 'invited_by');
    }
}
