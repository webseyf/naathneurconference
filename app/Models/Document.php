<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'file_path',
        'file_name',
        'file_size',
        'file_mime',
        'is_public',
        'download_count',
        'published_at',
        'uploaded_by',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'file_size' => 'integer',
        'download_count' => 'integer',
        'published_at' => 'datetime',
    ];

    public const CATEGORIES = [
        'Constitutions' => 'Constitutions & Legal Charters',
        'Policies' => 'Institutional Policies & Guidelines',
        'Reports' => 'Official Assembly Reports',
        'Resolutions' => 'General Conference Resolutions',
        'Publications' => 'Publications & Research Papers',
        'Conference Materials' => 'Conference Delegate Materials',
        'Forms' => 'Official Forms & Templates',
        'General Announcements' => 'Official Notices & Communiqués',
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }
}
