<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_code',
        'title',
        'category',
        'manual_document_number',
        'description',
        'date_created',
        'date_expiry',
        'document_type',
        'access_setting',
        'department',
        'folder',
        'security_level',
        'file_path',
        'original_filename',
        'created_by',
        'keywords',
        'revision',
        'source_type',
        'last_seen_by',
        'last_seen_at',
        'authorized_users',
        'handover_confirmed_by',
        'first_accessed_at',
    ];

    protected $casts = [
        'last_seen_at'          => 'datetime',
        'first_accessed_at'     => 'datetime',
        'authorized_users'      => 'array',
        'handover_confirmed_by' => 'array',
    ];

    protected $appends = ['authorized_user_objects', 'handover_confirmed_user_objects'];

    public function getAuthorizedUserObjectsAttribute()
    {
        $ids = $this->authorized_users ?? [];
        if (empty($ids)) {
            return [];
        }
        return User::whereIn('id', $ids)->select('id', 'name', 'role')->get();
    }

    public function getHandoverConfirmedUserObjectsAttribute()
    {
        $ids = $this->handover_confirmed_by ?? [];
        if (empty($ids)) {
            return [];
        }
        return User::whereIn('id', $ids)->select('id', 'name', 'role')->get();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function lastSeenBy()
    {
        return $this->belongsTo(User::class, 'last_seen_by');
    }
}
