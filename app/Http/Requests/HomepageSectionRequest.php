<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HomepageSectionRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->hasAnyRole(['Super Admin', 'Editor']); }

    public function rules(): array
    {
        return [
            'title_bn' => ['required', 'string', 'max:120'],
            'template_key' => ['required', Rule::in(['hero_lead', 'category_feature', 'three_column', 'news_grid', 'compact_list', 'epaper', 'advertisement'])],
            'display_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'], 'heading_color' => ['nullable', 'string', 'max:30'], 'background_color' => ['nullable', 'string', 'max:30'],
            'settings' => ['nullable', 'array'], 'settings.placement' => ['nullable', 'string', 'max:60'],
            'sources' => ['required', 'array', 'min:1'],
            'sources.*.category_id' => ['nullable', 'exists:categories,id'],
            'sources.*.source_type' => ['required', Rule::in(['latest_category', 'latest_news', 'popular_news', 'manual_posts', 'epaper', 'advertisement'])],
            'sources.*.selection_mode' => ['required', Rule::in(['automatic', 'manual'])],
            'sources.*.post_limit' => ['required', 'integer', 'min:1', 'max:20'],
            'sources.*.display_order' => ['required', 'integer', 'min:1'],
            'sources.*.post_ids' => ['nullable', 'array'],
            'sources.*.post_ids.*' => ['integer', 'exists:posts,id'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $sources = $this->input('sources', []); $template = $this->input('template_key');
            if ($template === 'three_column' && count($sources) !== 3) $validator->errors()->add('sources', 'Three-column template requires exactly three sources.');
            if (in_array($template, ['category_feature', 'news_grid', 'compact_list']) && (count($sources) !== 1 || blank($sources[0]['category_id'] ?? null))) $validator->errors()->add('sources', 'This template requires one category source.');
            if ($template === 'epaper' && ($sources[0]['source_type'] ?? null) !== 'epaper') $validator->errors()->add('sources', 'E-paper template requires an e-paper source.');
            if ($template === 'advertisement' && ($sources[0]['source_type'] ?? null) !== 'advertisement') $validator->errors()->add('sources', 'Advertisement template requires an advertisement source.');
        });
    }
}
