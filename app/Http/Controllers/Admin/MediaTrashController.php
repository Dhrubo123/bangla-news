<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MediaTrash;
use App\Models\Post;
use App\Models\StoredFileUsage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class MediaTrashController extends Controller
{
    public function index()
    {
        $this->allow();

        return Inertia::render('Admin/MediaTrash/Index', [
            'media' => MediaTrash::query()->with('deletedBy:id,name')->latest('deleted_at')->paginate(18),
        ]);
    }

    public function preview(MediaTrash $mediaTrash)
    {
        $this->allow();
        abort_unless(Storage::disk('local')->exists($mediaTrash->trash_path), 404);

        return response()->file(Storage::disk('local')->path($mediaTrash->trash_path), [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function download(MediaTrash $mediaTrash)
    {
        $this->allow();
        abort_unless(Storage::disk('local')->exists($mediaTrash->trash_path), 404);

        return Storage::disk('local')->download($mediaTrash->trash_path, basename($mediaTrash->original_path));
    }

    public function restore(MediaTrash $mediaTrash)
    {
        $this->allow();
        $public = Storage::disk('public');
        $private = Storage::disk('local');
        $source = substr($mediaTrash->original_path, 8);
        $newPublicCopy = false;

        try {
            DB::transaction(function () use ($mediaTrash, $public, $private, $source, &$newPublicCopy) {
                $mediaTrash = MediaTrash::query()->lockForUpdate()->findOrFail($mediaTrash->id);
                if (! $private->exists($mediaTrash->trash_path)) {
                    throw ValidationException::withMessages(['media' => 'The saved trash file is no longer available.']);
                }
                $target = $this->restoreTarget($mediaTrash);
                if (! $target) {
                    throw ValidationException::withMessages(['media' => 'The original item is missing or already has an image. Download it instead.']);
                }

                if ($public->exists($source)) {
                    if (hash_file('sha256', $public->path($source)) !== hash_file('sha256', $private->path($mediaTrash->trash_path))) {
                        throw ValidationException::withMessages(['media' => 'A different file exists at the original location. It was not overwritten.']);
                    }
                } else {
                    $stream = $private->readStream($mediaTrash->trash_path);
                    if ($stream === false) {
                        throw ValidationException::withMessages(['media' => 'The saved image could not be read.']);
                    }
                    $newPublicCopy = true;
                    try {
                        if (! $public->put($source, $stream)) {
                            throw ValidationException::withMessages(['media' => 'Restore failed. The trash backup remains available.']);
                        }
                    } finally {
                        if (is_resource($stream)) fclose($stream);
                    }
                }

                match ($mediaTrash->owner_type) {
                    'post_featured_image' => $target->update([
                        'featured_image' => $mediaTrash->original_path,
                        'image_caption' => ((array) $mediaTrash->metadata)['image_caption'] ?? null,
                        'image_intentionally_removed' => false,
                    ]),
                    'category_fallback_image' => $target->update(['image' => $mediaTrash->original_path]),
                    'category_automatic_image' => $target->automaticImages()->firstOrCreate(['path' => $mediaTrash->original_path]),
                };
                $mediaTrash->delete();
            });
        } catch (\Throwable $exception) {
            if ($newPublicCopy && ! StoredFileUsage::isUsed($mediaTrash->original_path)) {
                $public->delete($source);
            }
            throw $exception;
        }

        $private->delete($mediaTrash->trash_path);

        return back()->with('success', 'Image restored successfully.');
    }

    public function forceDelete(MediaTrash $mediaTrash)
    {
        $this->allow();
        DB::transaction(function () use ($mediaTrash) {
            $mediaTrash = MediaTrash::query()->lockForUpdate()->findOrFail($mediaTrash->id);
            $disk = Storage::disk('local');
            if ($disk->exists($mediaTrash->trash_path) && ! $disk->delete($mediaTrash->trash_path)) {
                throw ValidationException::withMessages(['media' => 'The image could not be deleted. It remains in Trash.']);
            }
            $mediaTrash->delete();
        });

        return back()->with('success', 'Image permanently deleted.');
    }

    private function restoreTarget(MediaTrash $mediaTrash): Post|Category|null
    {
        return match ($mediaTrash->owner_type) {
            'post_featured_image' => Post::query()->whereKey($mediaTrash->owner_id)->whereNull('featured_image')->lockForUpdate()->first(),
            'category_fallback_image' => Category::query()->whereKey($mediaTrash->owner_id)->whereNull('image')->lockForUpdate()->first(),
            'category_automatic_image' => Category::query()->lockForUpdate()->find($mediaTrash->owner_id),
            default => null,
        };
    }

    private function allow(): void
    {
        abort_unless(auth()->user()->hasAnyRole(['Super Admin', 'Editor']), 403);
    }
}
