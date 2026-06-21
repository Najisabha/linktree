<?php

namespace App\Http\Requests;

use App\Support\LinkIcons;
use App\Support\PageFonts;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        $page = $this->route('page');

        return $page && $this->user()?->can('update', $page);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url', 'max:2048'],
            'icon_preset' => ['nullable', Rule::in(LinkIcons::keys())],
            'icon_or_image' => ['nullable', 'image', 'max:1024'],
            'customize_appearance' => ['sometimes', 'boolean'],
            'button_color' => ['nullable', 'required_if:customize_appearance,1', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_color' => ['nullable', 'required_if:customize_appearance,1', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_style' => ['nullable', 'string', Rule::in(PageFonts::keys())],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
