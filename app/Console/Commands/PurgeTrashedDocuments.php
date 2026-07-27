<?php

namespace App\Console\Commands;

use App\Models\Document;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PurgeTrashedDocuments extends Command
{
    protected $signature = 'documents:purge-trashed {--days=30}';

    protected $description = 'Hapus permanen dokumen yang sudah di-soft-delete lebih dari N hari';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $cutoff = now()->subDays($days);

        $documents = Document::onlyTrashed()
            ->where('deleted_at', '<=', $cutoff)
            ->get();

        foreach ($documents as $document) {
            if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }

            $document->forceDelete();
            $this->info("Purged: {$document->document_code}");
        }

        $this->info("Selesai. {$documents->count()} dokumen dibersihkan.");

        return self::SUCCESS;
    }
}
