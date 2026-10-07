<?php

namespace App\Console\Commands;

use App\Models\MediaTrash;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class PurgeExpiredMediaTrash extends Command
{
    protected $signature = 'media-trash:purge';
    protected $description = 'Permanently delete media that has been in the trash for 30 days';

    public function handle(): int
    {
        $count = 0;
        $failed = 0;
        MediaTrash::query()->where('expires_at', '<=', now())->eachById(function (MediaTrash $media) use (&$count, &$failed) {
            DB::transaction(function () use ($media, &$count, &$failed) {
                $media = MediaTrash::query()->whereKey($media->id)->where('expires_at', '<=', now())->lockForUpdate()->first();
                if (! $media) return;
                $disk = Storage::disk('local');
                if ($disk->exists($media->trash_path) && ! $disk->delete($media->trash_path)) {
                    $failed++;
                    return;
                }
                $media->delete();
                $count++;
            });
        });
        $this->info("Permanently deleted {$count} expired media item(s).");
        if ($failed) $this->error("{$failed} item(s) retained for retry.");
        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
