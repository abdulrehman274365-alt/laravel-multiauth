<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'workspace_id',
        'user_id',
        'name',
        'icon',
    ];

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function labels()
    {
        return $this->hasMany(ProjectLabel::class);
    }

    public function iconUrl(): ?string
    {
        return $this->icon ? asset($this->icon) : null;
    }

    public static function deleteStoredIcon(?string $path): void
    {
        $path = str_replace('\\', '/', (string) $path);
        if ($path === '' || !str_starts_with($path, 'web/uploads/project_icons/')) {
            return;
        }

        $full = public_path($path);
        if (is_file($full)) {
            unlink($full);
        }
    }

    protected static function booted()
    {
        static::deleting(function (Project $project) {
            self::deleteStoredIcon($project->icon);
            ProjectLabel::where('project_id', $project->id)->whereNotNull('parent_id')->delete();
        });
    }
}
