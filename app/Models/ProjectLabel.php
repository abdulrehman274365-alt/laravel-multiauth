<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectLabel extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'parent_id',
        'label',
        'data',
        'visibility',
        'sort_order',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function parent()
    {
        return $this->belongsTo(ProjectLabel::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ProjectLabel::class, 'parent_id');
    }

    public function isParent(): bool
    {
        return $this->parent_id === null;
    }

    public function isPublic(): bool
    {
        return $this->visibility === 'public';
    }

    public static function sanitize(?string $html): string
    {
        $html = (string) $html;
        $html = preg_replace('#<(script|style|iframe|object|embed|link|meta)\b[^>]*>.*?</\1>#is', '', $html) ?? '';
        $html = strip_tags($html, '<p><br><strong><b><em><i><u><s><strike><ol><ul><li><a><h1><h2><h3><blockquote><pre><code><span><sub><sup>');
        $html = preg_replace('/\s+on\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? '';
        $html = preg_replace_callback('/\shref\s*=\s*([\'"])(.*?)\1/i', function ($matches) {
            $url = trim($matches[2]);
            $safe = $url === ''
                || str_starts_with($url, '#')
                || str_starts_with($url, '/')
                || preg_match('#^(https?:|mailto:)#i', $url);

            return $safe ? $matches[0] : ' href="#"';
        }, $html) ?? '';

        return trim($html);
    }

    public static function plainText(?string $html): string
    {
        $text = str_ireplace(['<br>', '<br/>', '<br />', '&nbsp;'], ' ', (string) $html);
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/u', ' ', $text) ?? '';

        return trim($text);
    }
}
