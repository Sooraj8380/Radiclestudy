<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\File;

trait HasPrivateStoredFile
{
    /**
     * Resolve the absolute filesystem path of an uploaded file stored in private storage
     * (with fallback to legacy public/uploads paths) while preventing directory traversal.
     */
    public function resolveStoredPath(): ?string
    {
        $relative = ltrim(str_replace('\\', '/', (string) $this->file_path), '/');
        if ($relative === '' || str_contains($relative, '..')) {
            return null;
        }

        $candidates = [
            [storage_path('app/' . $relative), storage_path('app')],
            [storage_path('app/private/' . $relative), storage_path('app/private')],
            [public_path($relative), public_path('uploads')],
        ];

        foreach ($candidates as [$candidate, $baseDir]) {
            $realBase = realpath($baseDir);
            $realFile = realpath($candidate);
            if ($realBase && $realFile && is_file($realFile) && str_starts_with($realFile, $realBase)) {
                return $realFile;
            }
        }

        return null;
    }

    /**
     * Determine whether an uploaded file exists on disk.
     */
    public function hasStoredFile(): bool
    {
        return $this->resolveStoredPath() !== null;
    }

    /**
     * Safely delete the stored file from disk if present.
     */
    public function deleteStoredFile(): void
    {
        $path = $this->resolveStoredPath();
        if ($path && File::exists($path)) {
            File::delete($path);
        }
    }
}
