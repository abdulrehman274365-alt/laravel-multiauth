<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Tickets extends Model
{
    use HasFactory;
    protected $fillable = [
        'ticket_number',
        'title',
        'description',
        'board_area_id',
        'user_id',
        'assigned_to',
        'verified_by',
        'priority_level',
        'type',
        'ticket_order',
        'background_color',
        'rank',
        'sprint_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
  
    public function boardArea()
    {
        return $this->belongsTo(BoardArea::class, 'board_area_id');
    }

    public function scopeInWorkspace($query, $workspaceId)
    {
        return $query->where(function ($query) use ($workspaceId) {
            $query->whereHas('boardArea', function ($query) use ($workspaceId) {
                $query->where('workspace_id', $workspaceId);
            })->orWhere(function ($query) use ($workspaceId) {
                $query->whereDoesntHave('boardArea')
                    ->whereHas('sprint', function ($query) use ($workspaceId) {
                        $query->where('workspace_id', $workspaceId);
                    });
            });
        });
    }

    public function sprint()
    {
        return $this->belongsTo(Sprint::class, 'sprint_id');
    }

    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class, 'ticket_id');
    }

    protected static function booted()
    {
        static::deleting(function ($ticket) {
            $ticket->loadMissing('attachments');
            foreach ($ticket->attachments as $file) {
                Storage::disk('local')->delete($file->file_path);
            }
        });
    }
}
