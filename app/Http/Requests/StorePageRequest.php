<?php

namespace App\Http\Requests;

use App\Support\PageCover;
use App\Support\PageFonts;
use App\Support\ReservedSlugs;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\Page::class) ?? false;
    }

    public function rules(): array
    {
        return array_merge($this->sharedRules(), [
            'slug' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::notIn(ReservedSlugs::all()),
                Rule::unique('pages', 'slug'),
            ],
        ]);
    }

    protected function sharedRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'avatar_size' => ['nullable', 'integer', 'min:48', 'max:320'],
            'cover_type' => ['required', 'in:color,gradient,image,video'],
            'cover_color' => ['required_if:cover_type,color', 'nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'gradient_color_1' => ['required_if:cover_type,gradient', 'nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'gradient_color_2' => ['required_if:cover_type,gradient', 'nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'gradient_direction' => ['required_if:cover_type,gradient', 'nullable', Rule::in(array_keys(\App\Support\PageCover::GRADIENT_DIRECTIONS))],
            'cover_image' => ['nullable', 'image', 'max:8192'],
            'cover_video' => ['nullable', 'file', 'mimes:mp4,webm,mov,quicktime', 'max:51200'],
            'is_active' => ['sometimes', 'boolean'],
            'background_color' => ['nullable', 'string', 'max:20'],
            'button_color' => ['nullable', 'string', 'max:20'],
            'text_color' => ['nullable', 'string', 'max:20'],
            'text_size' => ['nullable', 'integer', 'min:12', 'max:32'],
            'text_bold' => ['sometimes', 'boolean'],
            'text_style' => ['nullable', 'string', Rule::in(PageFonts::keys())],
        ];
    }
}
