<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use HasFactory, SoftDeletes;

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
        'folder', // ⚠️ tersimpan tapi TIDAK pernah ditampilkan — UI mengelompokkan pakai `category`. Jangan bangun fitur di atas kolom ini sebelum diputuskan (lihat issue #9 Bagian D).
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
        'last_seen_at' => 'datetime',
        'first_accessed_at' => 'datetime',
        'authorized_users' => 'array',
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

    /**
     * Apakah user boleh membuka ISI dokumen ini (detail, viewer, download)?
     *
     * Aturan:
     *  - Open                     : boleh, asal dokumennya visible buat dia
     *  - Confidential / Top Secret: cuma creator dan user yang ada di authorized_users.
     *                               Role QMS/Manager TIDAK dapat pengecualian otomatis —
     *                               kalau perlu akses, masukkan ke authorized_users.
     */
    public function canBeOpenedBy(User $user): bool
    {
        if ($this->security_level === 'Open') {
            return true;
        }

        if ($this->created_by === $user->id) {
            return true;
        }

        // authorized_users hasil json_decode bisa berisi string, samakan dulu ke int
        $authorized = array_map('intval', $this->authorized_users ?? []);

        return in_array((int) $user->id, $authorized, true);
    }

    /**
     * Dokumen rahasia butuh verifikasi PIN sebelum dibuka.
     */
    public function requiresPin(): bool
    {
        return in_array($this->security_level, ['Confidential', 'Top Secret'], true);
    }

    /**
     * Batasi dokumen sesuai hak akses department user.
     *
     * Aturan:
     *  - QMS & Manager  : lihat semua department
     *  - Role lain      : hanya department sendiri, ditambah dokumen miliknya
     *                     dan dokumen yang di-share ke dia
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->hasRole(['QMS', 'Manager'])) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($user) {
            if (! empty($user->department)) {
                $q->where('department', $user->department);
            }

            $q->orWhere('created_by', $user->id);
            $q->orWhereJsonContains('authorized_users', $user->id);
        });
    }
}
