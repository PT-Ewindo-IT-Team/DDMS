<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['code', 'name', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    /**
     * Daftar department aktif buat dikirim ke view.
     * Format: [['code' => 'it', 'name' => 'IT Department'], ...]
     */
    public static function activeList(): array
    {
        return static::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['code', 'name'])
            ->toArray();
    }
}
