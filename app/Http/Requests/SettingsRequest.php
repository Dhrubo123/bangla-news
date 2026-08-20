<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingsRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->hasRole('Super Admin'); }
    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:120'], 'contact_email' => ['nullable', 'email', 'max:255'], 'contact_phone' => ['nullable', 'string', 'max:80'], 'contact_address' => ['nullable', 'string', 'max:500'],
            'facebook_url' => ['nullable', 'url', 'max:255'], 'twitter_url' => ['nullable', 'url', 'max:255'], 'youtube_url' => ['nullable', 'url', 'max:255'], 'instagram_url' => ['nullable', 'url', 'max:255'],
            'default_seo_title' => ['nullable', 'string', 'max:255'], 'default_seo_description' => ['nullable', 'string', 'max:500'], 'footer_text' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'], 'favicon' => ['nullable', 'image', 'mimes:ico,png,svg,webp', 'max:1024'], 'default_placeholder_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ];
    }
}
