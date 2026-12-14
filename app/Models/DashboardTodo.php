<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardTodo extends Model
{
    protected $fillable = [
        'user_id',
        'workspace_id',
        'title',
        'is_done',
    ];

    protected $casts = [
        'is_done' => 'boolean',
    ];
}
