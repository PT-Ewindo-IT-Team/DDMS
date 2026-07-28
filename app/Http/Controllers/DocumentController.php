<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DocumentController extends Controller
{
    public function upload(Request $request)
    {
        $user = Auth::user();

        if (! $user->hasPin()) {
            return response()->json([
                'success' => false,
                'message' => 'You have not set a PIN yet. Please set your PIN on the profile page.',
            ], 422);
        }

        if (! Hash::check((string) $request->input('pin'), $user->pin)) {
            return response()->json([
                'success' => false,
                'message' => 'Incorrect PIN.',
            ], 422);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => ['required', Rule::in([
                'Manual', 'Work Procedure', 'Work Instruction',
                'Critical Check Point', 'Visual Crimping Terminal', 'Master Form',
            ])],
            'description' => 'required|string',
            'document_type' => ['required', Rule::in(['Internal', 'External'])],
            'access_setting' => ['required', Rule::in(['Allow Download', 'View-only'])],
            'security_level' => ['required', Rule::in(['Open', 'Confidential', 'Top Secret'])],
            'department' => 'required|string|exists:departments,code',
            // max dalam KILOBYTE → 10240 KB = 10 MB
            'file' => 'required|file|mimes:pdf|extensions:pdf|max:10240',
        ], [
            'file.mimes' => 'Only PDF files are allowed.',
            'file.extensions' => 'Only PDF files are allowed.',
            'file.max' => 'File is too large. Maximum size is 10 MB.',
            'department.exists' => 'Selected department is not valid.',
        ]);

        // Cuma QMS yang boleh menaruh dokumen di department lain.
        // Role lain selalu terkunci ke department-nya sendiri, jangan percaya nilai dari form.
        $department = $user->hasRole('QMS') ? $request->department : $user->department;

        if (empty($department)) {
            return response()->json([
                'success' => false,
                'message' => 'Your account is not assigned to any department.',
            ], 422);
        }

        $authorizedUsers = $request->authorized_users
            ? json_decode($request->authorized_users, true)
            : [];

        if ($error = $this->validateAuthorizedUsers($request->security_level, $authorizedUsers)) {
            return response()->json(['success' => false, 'message' => $error], 422);
        }

        $file = $request->file('file');
        $originalFilename = $file->getClientOriginalName();
        $path = $file->store('documents', 'public');

        $docCode = $this->generateDocumentCode($request->category);

        $document = Document::create([
            'document_code' => $docCode,
            'title' => $request->title,
            'category' => $request->category,
            'manual_document_number' => $request->manual_document_number,
            'description' => $request->description,
            'date_created' => $request->date_created,
            'date_expiry' => $request->date_expiry,
            'document_type' => $request->document_type,
            'access_setting' => $request->access_setting,
            'department' => $department,
            'folder' => $request->folder,
            'security_level' => $request->security_level,
            'file_path' => $path,
            'original_filename' => $originalFilename,
            'created_by' => Auth::id() ?? 1,
            'keywords' => $request->keywords,
            'revision' => 0,
            'source_type' => 'Uploaded',
            'authorized_users' => $authorizedUsers,
        ]);

        // Pengunggah selalu creator, jadi selalu boleh buka dokumennya sendiri.
        $document->setAttribute('can_open', true);
        $document->setAttribute('requires_pin', $document->requiresPin());

        return response()->json([
            'success' => true,
            'document' => $document,
        ]);
    }

    public function storeCreated(Request $request)
    {
        $user = Auth::user();

        if (! $user->hasPin()) {
            return response()->json([
                'success' => false,
                'message' => 'You have not set a PIN yet. Please set your PIN on the profile page.',
            ], 422);
        }

        if (! Hash::check((string) $request->input('pin'), $user->pin)) {
            return response()->json([
                'success' => false,
                'message' => 'Incorrect PIN.',
            ], 422);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => ['required', Rule::in([
                'Manual', 'Work Procedure', 'Work Instruction',
                'Critical Check Point', 'Visual Crimping Terminal', 'Master Form',
            ])],
            'description' => 'required|string',
            'document_type' => ['required', Rule::in(['Internal', 'External'])],
            'access_setting' => ['required', Rule::in(['Allow Download', 'View-only'])],
            'security_level' => ['required', Rule::in(['Open', 'Confidential', 'Top Secret'])],
            'template' => 'required|string',
            'department' => 'required|string|exists:departments,code',
        ], [
            'department.exists' => 'Selected department is not valid.',
        ]);

        // Cuma QMS yang boleh menaruh dokumen di department lain.
        // Role lain selalu terkunci ke department-nya sendiri, jangan percaya nilai dari form.
        $department = $user->hasRole('QMS') ? $request->department : $user->department;

        if (empty($department)) {
            return response()->json([
                'success' => false,
                'message' => 'Your account is not assigned to any department.',
            ], 422);
        }

        $authorizedUsers = $request->authorized_users
            ? json_decode($request->authorized_users, true)
            : [];

        if ($error = $this->validateAuthorizedUsers($request->security_level, $authorizedUsers)) {
            return response()->json(['success' => false, 'message' => $error], 422);
        }

        // Bikin file bohongan buat dokumen yang di-create
        $fileName = 'created_'.Str::slug($request->title).'_'.uniqid().'.txt';
        $path = 'documents/'.$fileName;
        $fileContent = "=========================================\n";
        $fileContent .= "DOCUMENT CREATED FROM TEMPLATE\n";
        $fileContent .= "=========================================\n";
        $fileContent .= 'Template Name: '.$request->template."\n";
        $fileContent .= 'Title: '.$request->title."\n";
        $fileContent .= 'Category: '.$request->category."\n";
        $fileContent .= 'Description: '.$request->description."\n";
        $fileContent .= 'Date Created: '.($request->date_created ?: '-')."\n";
        $fileContent .= 'Security Level: '.$request->security_level."\n";
        $fileContent .= 'Created By: '.(Auth::user()->name ?? 'System')."\n";
        $fileContent .= "=========================================\n";

        Storage::disk('public')->put($path, $fileContent);
        $originalFilename = Str::slug($request->title).'.txt';

        $docCode = $this->generateDocumentCode($request->category);

        $document = Document::create([
            'document_code' => $docCode,
            'title' => $request->title,
            'category' => $request->category,
            'manual_document_number' => $request->manual_document_number,
            'description' => $request->description,
            'date_created' => $request->date_created,
            'date_expiry' => $request->date_expiry,
            'document_type' => $request->document_type,
            'access_setting' => $request->access_setting,
            'department' => $department,
            'folder' => $request->folder,
            'security_level' => $request->security_level,
            'file_path' => $path,
            'original_filename' => $originalFilename,
            'created_by' => Auth::id() ?? 1,
            'keywords' => $request->keywords,
            'revision' => 0,
            'source_type' => 'Created',
            'authorized_users' => $authorizedUsers,
        ]);

        // Pembuat selalu creator, jadi selalu boleh buka dokumennya sendiri.
        $document->setAttribute('can_open', true);
        $document->setAttribute('requires_pin', $document->requiresPin());

        return response()->json([
            'success' => true,
            'document' => $document,
        ]);
    }

    /**
     * Soft delete dokumen. File fisik BELUM dihapus di sini —
     * baru dibersihkan job purge setelah 30 hari.
     */
    public function destroy(Document $document)
    {
        $this->authorize('delete', $document);

        $document->delete();

        return response()->json([
            'success' => true,
        ]);
    }

    public function download($id)
    {
        $document = Document::findOrFail($id);

        if (! $this->canAccessFile($document, Auth::user())) {
            abort(403, 'You do not have access to this document.');
        }

        if ($document->access_setting !== 'Allow Download') {
            abort(403, 'This document is view-only.');
        }

        $path = Storage::disk('public')->path($document->file_path);

        if (! file_exists($path)) {
            abort(404, 'File not found.');
        }

        return response()->download($path, $document->original_filename);
    }

    public function viewFile($id)
    {
        $document = Document::findOrFail($id);

        if (! $this->canAccessFile($document, Auth::user())) {
            abort(403, 'You are not authorized to view this document.');
        }

        $path = Storage::disk('public')->path($document->file_path);

        if (! file_exists($path)) {
            abort(404, 'File not found.');
        }

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$document->original_filename.'"',
        ]);
    }

    /**
     * Cek apakah user boleh mengakses isi file dokumen.
     * Aturannya satu pintu di Document::canBeOpenedBy() — jangan duplikasi di sini lagi.
     */
    private function canAccessFile(Document $document, User $user): bool
    {
        return $document->canBeOpenedBy($user);
    }

    /**
     * Validasi authorized_users: dokumen rahasia harus jelas ditujukan ke
     * seseorang, dan ID yang dikirim harus benar-benar user yang ada.
     * Return pesan error kalau tidak valid, null kalau lolos.
     */
    private function validateAuthorizedUsers(string $securityLevel, array $authorizedUsers): ?string
    {
        if (in_array($securityLevel, ['Confidential', 'Top Secret'], true) && empty($authorizedUsers)) {
            return 'Confidential and Top Secret documents must have at least one authorized user.';
        }

        if (! empty($authorizedUsers)) {
            $existing = User::whereIn('id', $authorizedUsers)->count();
            if ($existing !== count($authorizedUsers)) {
                return 'One or more selected users no longer exist.';
            }
        }

        return null;
    }

    /**
     * Bikin kode unik buat dokumen. Retry kalau kebetulan tabrakan —
     * kolomnya unique, jadi tabrakan = 500 kalau tidak ditangani.
     */
    private function generateDocumentCode(string $category): string
    {
        $prefix = strtoupper(substr($category, 0, 3));
        $dateStr = date('Ymd');

        for ($i = 0; $i < 10; $i++) {
            $code = "{$prefix}-{$dateStr}-".rand(1000, 9999);
            if (! Document::withTrashed()->where('document_code', $code)->exists()) {
                return $code;
            }
        }

        // Mentok — pakai suffix unik supaya tetap jalan
        return "{$prefix}-{$dateStr}-".strtoupper(Str::random(6));
    }

    /**
     * Catat user yang buka dokumen ini.
     * Dipanggil dari JS waktu user klik detail dokumen.
     */
    public function recordView($id)
    {
        $document = Document::findOrFail($id);

        // Jangan catat kalau user-nya memang nggak boleh buka dokumen ini —
        // kolom ini dipakai sebagai bukti siapa mengakses dokumen rahasia.
        if (! $document->canBeOpenedBy(Auth::user())) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to view this document.',
            ], 403);
        }

        $document->last_seen_by = Auth::id();
        $document->last_seen_at = now();
        $document->save();

        return response()->json([
            'success' => true,
            'last_seen_by' => Auth::id(),
            'last_seen_name' => Auth::user()->name,
            'last_seen_at' => $document->last_seen_at->toISOString(),
        ]);
    }

    /**
     * Cari user berdasarkan nama/role buat form tambah user.
     */
    public function searchUsers(Request $request)
    {
        $query = strtolower($request->get('q', ''));
        $currentUserId = Auth::id();

        // whereRaw + LOWER() supaya case-insensitive di semua driver —
        // LIKE polos case-sensitive di PostgreSQL, beda dari MySQL.
        $users = User::where('id', '!=', $currentUserId)
            ->where(function ($q) use ($query) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$query}%"])
                    ->orWhereRaw('LOWER(role) LIKE ?', ["%{$query}%"]);
            })
            ->select('id', 'name', 'role')
            ->orderBy('name')
            ->limit(10)
            ->get();

        return response()->json($users);
    }

    /**
     * Konfirmasi terima dokumen (handover).
     * Simpan ID user dan set first_accessed_at kalau belum ada.
     */
    public function confirmHandover($id)
    {
        $document = Document::findOrFail($id);
        $userId = Auth::id();

        // Pastiin user ini beneran ada di list authorized
        $authorizedUsers = $document->authorized_users ?? [];
        if (! in_array($userId, $authorizedUsers)) {
            return response()->json(['success' => false, 'message' => 'Not authorized'], 403);
        }

        // Masukin ke list konfirmasi (cegah double)
        $confirmedBy = $document->handover_confirmed_by ?? [];
        if (! in_array($userId, $confirmedBy)) {
            $confirmedBy[] = $userId;
        }
        $document->handover_confirmed_by = $confirmedBy;

        // Catat waktu pertama kali dibuka
        if (! $document->first_accessed_at) {
            $document->first_accessed_at = now();
        }

        // Update last seen sekalian
        $document->last_seen_by = $userId;
        $document->last_seen_at = now();

        $document->save();

        // Load relasi biar return response-nya komplit
        $document->load('creator', 'lastSeenBy');
        // last_seen_by_name di-set eksplisit — jangan andalkan collision antara
        // kolom mentah last_seen_by dan relasi lastSeenBy yang ke-snake_case saat serialize.
        $document->setAttribute('last_seen_by_name', $document->lastSeenBy->name ?? null);

        return response()->json([
            'success' => true,
            'confirmed_at' => now()->toISOString(),
            'first_accessed_at' => $document->first_accessed_at->toISOString(),
            'document' => $document,
        ]);
    }

    /**
     * Ambil semua dokumen yang di-share ke user ini.
     */
    public function forMe()
    {
        $user = Auth::user();

        $documents = Document::with('creator', 'lastSeenBy')
            ->whereJsonContains('authorized_users', $user->id)
            ->get();

        $documents->each(function (Document $document) use ($user) {
            $canOpen = $document->canBeOpenedBy($user);
            $document->setAttribute('can_open', $canOpen);
            $document->setAttribute('requires_pin', $canOpen && $document->requiresPin());
            $document->setAttribute('last_seen_by_name', $document->lastSeenBy->name ?? null);
        });

        return response()->json($documents);
    }
}
