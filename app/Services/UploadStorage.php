<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class UploadStorage
{
    /**
     * Resolve the persistent upload root directory.
     * On live hosting where `base_path()` is inside a git-deployed `public_html`
     * whose parent folder is NOT a git repository, store uploads one level above
     * (`../ranveli_uploads`) so Git / Hostinger Deploy can never delete or overwrite them.
     */
    public static function rootDir(): string
    {
        $configured = env('UPLOADS_PATH');
        if (is_string($configured) && trim($configured) !== '') {
            $dir = rtrim(trim($configured), '/\\');
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            if (is_dir($dir) && is_writable($dir)) {
                return $dir;
            }
        }

        $base = base_path();
        $parent = dirname($base);
        $parentIsGitRepo = is_dir($parent . DIRECTORY_SEPARATOR . '.git');

        if (!$parentIsGitRepo && @is_dir($parent) && @is_writable($parent)) {
            $persistentDir = $parent . DIRECTORY_SEPARATOR . 'ranveli_uploads';
            if (!is_dir($persistentDir)) {
                @mkdir($persistentDir, 0755, true);
            }
            if (is_dir($persistentDir) && is_writable($persistentDir)) {
                return $persistentDir;
            }
        }

        $localDir = public_path('uploads');
        if (!is_dir($localDir)) {
            @mkdir($localDir, 0755, true);
        }
        return $localDir;
    }

    /**
     * Save an uploaded file into the persistent uploads directory and return its public `/uploads/...` URL path.
     */
    public static function saveFile(UploadedFile $file, string $folder, string $prefix): string
    {
        $cleanFolder = trim($folder, '/\\');
        $destDir = self::rootDir() . DIRECTORY_SEPARATOR . $cleanFolder;
        if (!is_dir($destDir)) {
            @mkdir($destDir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        $filename = $prefix . '_' . time() . '_' . Str::random(6) . '.' . $ext;
        $file->move($destDir, $filename);

        return '/uploads/' . str_replace('\\', '/', $cleanFolder) . '/' . $filename;
    }

    /**
     * Resolve a `/uploads/{path}` request safely against both persistent storage and legacy `public/uploads`.
     */
    public static function resolveFile(string $relativePath): ?string
    {
        $clean = ltrim(str_replace('\\', '/', $relativePath), '/');
        if ($clean === '' || str_contains($clean, '..') || str_contains($clean, "\0")) {
            return null;
        }

        $candidates = array_unique([
            self::rootDir(),
            public_path('uploads'),
        ]);

        foreach ($candidates as $root) {
            $realRoot = realpath($root);
            if ($realRoot === false) {
                continue;
            }
            $candidate = realpath($realRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean));
            if ($candidate !== false && is_file($candidate) && str_starts_with($candidate, $realRoot . DIRECTORY_SEPARATOR)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * Delete a locally stored `/uploads/...` file from both persistent and legacy directories.
     */
    public static function deleteByUrl(?string $url): void
    {
        if (!$url || !str_starts_with($url, '/uploads/')) {
            return;
        }

        $relative = substr($url, strlen('/uploads/'));
        $fullPath = self::resolveFile($relative);
        if ($fullPath && is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
