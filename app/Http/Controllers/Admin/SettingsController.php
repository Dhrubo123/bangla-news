<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingsRequest;
use App\Models\Setting;
use App\Support\CmsCache;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class SettingsController extends Controller
{
    public function edit()
    {
        abort_unless(auth()->user()->hasRole('Super Admin'), 403);
        return Inertia::render('Admin/Settings/Edit', ['settings' => Setting::values()]);
    }

    public function update(SettingsRequest $request)
    {
        $data = $request->validated();
        foreach (['logo', 'favicon', 'default_placeholder_image'] as $fileKey) {
            if ($request->hasFile($fileKey)) {
                $old = Setting::valueFor($fileKey);
                if ($old && str_starts_with($old, 'storage/')) Storage::disk('public')->delete(substr($old, 8));
                $data[$fileKey] = 'storage/'.$request->file($fileKey)->store('settings', 'public');
            } else unset($data[$fileKey]);
        }
        foreach ($data as $key => $value) Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        CmsCache::clear();
        return to_route('admin.settings.edit')->with('success', 'Site settings saved.');
    }
}
