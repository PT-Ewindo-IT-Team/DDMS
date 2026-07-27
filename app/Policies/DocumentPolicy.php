<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    /**
     * Siapa yang boleh menghapus dokumen.
     *
     * - QMS      : boleh hapus semua (role tertinggi di sistem ini)
     * - Manager  : boleh hapus dokumen di department-nya
     * - Lainnya  : cuma dokumen buatan sendiri
     */
    public function delete(User $user, Document $document): bool
    {
        if ($user->hasRole('QMS')) {
            return true;
        }

        if ($user->hasRole('Manager')
            && ! empty($user->department)
            && $user->department === $document->department) {
            return true;
        }

        return $user->id === $document->created_by;
    }
}
