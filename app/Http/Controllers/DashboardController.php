<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Nampilin halaman dashboard QMS
     */
    public function qms()
    {
        return $this->renderDashboard('dashboardQMS');
    }

    public function staff()
    {
        return $this->renderDashboard('dashboardStaff');
    }

    public function manager()
    {
        return $this->renderDashboard('dashboardManager');
    }

    public function pic()
    {
        return $this->renderDashboard('dashboardPIC');
    }

    /**
     * Semua dashboard pakai data yang sama, cuma beda view.
     * Filternya ikut hak akses user (department + security level) — termasuk untuk statistik.
     */
    private function renderDashboard(string $view)
    {
        $user = Auth::user();

        $visible = Document::visibleTo($user);

        $stats = [
            'total_documents' => (clone $visible)->count(),
            'open' => (clone $visible)->where('security_level', 'Open')->count(),
            'confidential' => (clone $visible)->where('security_level', 'Confidential')->count(),
            'top_secret' => (clone $visible)->where('security_level', 'Top Secret')->count(),
        ];

        $documents = (clone $visible)
            ->with('creator', 'lastSeenBy')
            ->orderBy('created_at', 'desc')
            ->get();

        $documents->each(function (Document $document) use ($user) {
            $document->setAttribute('can_delete', $user->can('delete', $document));
            $document->setAttribute('can_open', $document->canBeOpenedBy($user));
            $document->setAttribute('requires_pin', $document->requiresPin());
        });

        return view($view, [
            'stats' => $stats,
            'departments' => Department::activeList(),
            'folders' => [],
            'documents' => $documents,
            'currentUserId' => $user->id,
            'currentUserDepartment' => $user->department,
        ]);
    }
}
