<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLinkRequest;
use App\Http\Requests\UpdateLinkRequest;
use App\Models\Link;
use App\Models\Page;
use App\Support\LinkIcons;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LinkController extends Controller
{
    public function store(StoreLinkRequest $request, Page $page): RedirectResponse
    {
        $user = $request->user();

        if ($page->links()->count() >= $user->maxLinks()) {
            return back()->withErrors([
                'title' => __('You have reached the maximum number of links for your plan (:max).', ['max' => $user->maxLinks()]),
            ]);
        }

        $position = ($page->links()->max('position') ?? -1) + 1;

        $data = [
            'title' => $request->input('title'),
            'url' => $request->input('url'),
            'position' => $position,
            'is_active' => $request->boolean('is_active', true),
            'icon_or_image' => $this->resolveIconValue($request),
            ...$this->extractLinkStyleData($request),
        ];

        $page->links()->create($data);

        return back()->with('status', __('Link added successfully.'));
    }

    public function update(UpdateLinkRequest $request, Page $page, Link $link): RedirectResponse
    {
        abort_unless($link->page_id === $page->id, 404);

        $iconValue = $this->resolveIconValue($request, $link);

        if ($iconValue !== $link->icon_or_image) {
            $this->deleteUploadedIcon($link);
        }

        $link->update([
            'title' => $request->input('title'),
            'url' => $request->input('url'),
            'is_active' => $request->boolean('is_active', true),
            'icon_or_image' => $iconValue,
            ...$this->extractLinkStyleData($request),
        ]);

        return back()->with('status', __('Link updated successfully.'));
    }

    public function destroy(Page $page, Link $link): RedirectResponse
    {
        $this->authorize('delete', $link);
        abort_unless($link->page_id === $page->id, 404);

        $this->deleteUploadedIcon($link);

        $link->delete();

        return back()->with('status', __('Link deleted successfully.'));
    }

    public function reorder(Request $request, Page $page): RedirectResponse
    {
        $this->authorize('update', $page);

        $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'exists:links,id'],
        ]);

        foreach ($request->input('order') as $position => $linkId) {
            $page->links()->where('id', $linkId)->update(['position' => $position]);
        }

        return back()->with('status', __('Links reordered successfully.'));
    }

    protected function resolveIconValue(StoreLinkRequest|UpdateLinkRequest $request, ?Link $link = null): ?string
    {
        if ($request->hasFile('icon_or_image')) {
            return $request->file('icon_or_image')->store('link-icons', 'public');
        }

        if ($request->filled('icon_preset')) {
            return LinkIcons::encode($request->input('icon_preset'));
        }

        if ($request->has('icon_preset')) {
            return null;
        }

        return $link?->icon_or_image;
    }

    protected function deleteUploadedIcon(Link $link): void
    {
        if ($link->hasUploadedIcon()) {
            Storage::disk('public')->delete($link->icon_or_image);
        }
    }

    /**
     * @return array{button_color: ?string, text_color: ?string, text_style: ?string}
     */
    protected function extractLinkStyleData(StoreLinkRequest|UpdateLinkRequest $request): array
    {
        if (! $request->boolean('customize_appearance')) {
            return [
                'button_color' => null,
                'text_color' => null,
                'text_style' => null,
            ];
        }

        return [
            'button_color' => $request->input('button_color'),
            'text_color' => $request->input('text_color'),
            'text_style' => $request->input('text_style') ?: null,
        ];
    }
}
