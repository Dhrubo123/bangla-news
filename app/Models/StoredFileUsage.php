<?php

namespace App\Models;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StoredFileUsage
{
    public static function deleteIfUnused(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'storage/') || self::isUsed($path)) {
            return;
        }

        Storage::disk('public')->delete(substr($path, 8));
    }

    /** Keep a private recoverable copy; shared public files remain in use. */
    public static function trashIfUnused(?string $path, ?int $deletedBy = null, ?string $ownerType = null, ?int $ownerId = null, array $metadata = []): void
    {
        if (! $path || ! str_starts_with($path, 'storage/')) {
            return;
        }

        $source = substr($path, 8);
        $public = Storage::disk('public');
        if (! $public->exists($source)) {
            return;
        }

        $extension = pathinfo($source, PATHINFO_EXTENSION);
        $trashPath = 'media-trash/'.now()->format('Y/m').'/'.Str::uuid().($extension ? '.'.$extension : '');
        $stream = $public->readStream($source);
        if ($stream === false) {
            throw new \RuntimeException('Could not read the image for media trash.');
        }

        try {
            if (! Storage::disk('local')->put($trashPath, $stream)) {
                throw new \RuntimeException('Could not save the image in media trash.');
            }
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($trashPath);
            throw $exception;
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }

        try {
            $media = MediaTrash::create([
                'original_path' => $path,
                'trash_path' => $trashPath,
                'media_type' => 'image',
                'owner_type' => $ownerType,
                'owner_id' => $ownerId,
                'metadata' => $metadata ?: null,
                'deleted_by' => $deletedBy,
                'deleted_at' => now(),
                'expires_at' => now()->addDays(30),
            ]);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($trashPath);
            throw $exception;
        }

        $removeSource = function () use ($path, $public, $source) {
            if (! self::isUsed($path)) {
                $public->delete($source);
            }
        };

        if (DB::transactionLevel() > 0) {
            DB::afterCommit($removeSource);
        } else {
            $removeSource();
        }
    }

    public static function isUsed(string $path): bool
    {
        return Post::query()->where('featured_image', $path)->orWhere('video_file', $path)->exists()
            || Category::query()->where('image', $path)->exists()
            || CategoryAutomaticImage::query()->where('path', $path)->exists()
            || Advertisement::query()->where('image', $path)->exists()
            || EPaper::query()->where('cover_image', $path)->orWhere('pdf_file', $path)->exists()
            || Setting::query()->where('value', $path)->exists();
    }
}
