<?php

namespace App\Http\Requests;

use App\Support\ReservedSlugs;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePageRequest extends StorePageRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('page')) ?? false;
    }

    public function rules(): array
    {
        $page = $this->route('page');

        return array_merge($this->sharedRules(), [
            'slug' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::notIn(ReservedSlugs::all()),
                Rule::unique('pages', 'slug')->ignore($page?->id),
            ],
        ]);
    }
}
