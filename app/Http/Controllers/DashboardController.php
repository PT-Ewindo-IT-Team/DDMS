<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Nampilin halaman dashboard QMS
     */
    public function qms()
    {
        $stats = [
            'total_documents' => \App\Models\Document::count(),
            'open' => \App\Models\Document::where('security_level', 'Open')->count(),
            'confidential' => \App\Models\Document::where('security_level', 'Confidential')->count(),
            'top_secret' => \App\Models\Document::where('security_level', 'Top Secret')->count(),
        ];

        $departments = [];
        $documents = \App\Models\Document::with('creator', 'lastSeenBy')->orderBy('created_at', 'desc')->get();
        $currentUserId = Auth::id();

        return view('dashboardQMS', compact('stats', 'departments', 'documents', 'currentUserId'));
    }

    public function staff()
    {
        $stats = [
            'total_documents' => \App\Models\Document::count(),
            'open' => \App\Models\Document::where('security_level', 'Open')->count(),
            'confidential' => \App\Models\Document::where('security_level', 'Confidential')->count(),
            'top_secret' => \App\Models\Document::where('security_level', 'Top Secret')->count(),
        ];

        $folders = [];
        $currentUserId = Auth::id();
        $documents = \App\Models\Document::where('security_level', 'Open')
            ->orWhere(function($query) use ($currentUserId) {
                $query->whereIn('security_level', ['Confidential', 'Top Secret'])
                      ->whereJsonContains('authorized_users', $currentUserId);
            })
            ->with('creator', 'lastSeenBy')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboardStaff', compact('stats', 'folders', 'documents', 'currentUserId'));
    }

    public function manager()
    {
        $stats = [
            'total_documents' => \App\Models\Document::count(),
            'open' => \App\Models\Document::where('security_level', 'Open')->count(),
            'confidential' => \App\Models\Document::where('security_level', 'Confidential')->count(),
            'top_secret' => \App\Models\Document::where('security_level', 'Top Secret')->count(),
        ];

        $folders = [];
        $currentUserId = Auth::id();
        $documents = \App\Models\Document::where('security_level', 'Open')
            ->orWhere(function($query) use ($currentUserId) {
                $query->whereIn('security_level', ['Confidential', 'Top Secret'])
                      ->whereJsonContains('authorized_users', $currentUserId);
            })
            ->with('creator', 'lastSeenBy')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboardManager', compact('stats', 'folders', 'documents', 'currentUserId'));
    }

    public function pic()
    {
        $stats = [
            'total_documents' => \App\Models\Document::count(),
            'open' => \App\Models\Document::where('security_level', 'Open')->count(),
            'confidential' => \App\Models\Document::where('security_level', 'Confidential')->count(),
            'top_secret' => \App\Models\Document::where('security_level', 'Top Secret')->count(),
        ];

        $folders = [];
        $currentUserId = Auth::id();
        $documents = \App\Models\Document::where('security_level', 'Open')
            ->orWhere(function($query) use ($currentUserId) {
                $query->whereIn('security_level', ['Confidential', 'Top Secret'])
                      ->whereJsonContains('authorized_users', $currentUserId);
            })
            ->with('creator', 'lastSeenBy')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboardPIC', compact('stats', 'folders', 'documents', 'currentUserId'));
    }
}
