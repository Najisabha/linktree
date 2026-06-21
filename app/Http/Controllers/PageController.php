<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Models\Page;
use App\Services\QrCodeService;
use App\Support\PageCover;
use App\Support\PageEditorConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PageController extends Controller
{
    public function create(): View|RedirectResponse
    {
        $this->authorize('create', Page::class);

        if (auth()->user()->page()) {
            return redirect()->route('dashboard.pages.edit', auth()->user()->page());
        }

        return view('dashboard.pages.create', [
            'editorConfig' => PageEditorConfig::for(),
        ]);
    }

    public function store(StorePageRequest $request, QrCodeService $qrCodeService): RedirectResponse
    {
        $this->authorize('create', Page::class);

        $data = $this->extractPageData($request);

        $page = $request->user()->pages()->create($data);

        $page->theme()->create($this->extractThemeData($request));

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $page->update(['avatar' => $path]);
        }

        $qrCodeService->generateForPage($page->fresh(['theme']));

        return redirect()
            ->route('dashboard.pages.edit', $page)
            ->with('status', __('Page created successfully.'));
    }

    public function edit(Page $page): View
    {
        $this->authorize('view', $page);

        $page->load(['links', 'theme', 'qrCode']);

        return view('dashboard.pages.edit', [
            'page' => $page,
            'editorConfig' => PageEditorConfig::for($page),
        ]);
    }

    public function update(UpdatePageRequest $request, Page $page, QrCodeService $qrCodeService): RedirectResponse
    {
        $this->authorize('update', $page);

        $oldSlug = $page->slug;
        $this->cleanupReplacedCover($request, $page);
        $data = $this->extractPageData($request, $page);

        if ($request->hasFile('avatar')) {
            if ($page->avatar) {
                Storage::disk('public')->delete($page->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $page->update($data);
        $page->theme()->updateOrCreate(
            ['page_id' => $page->id],
            $this->extractThemeData($request)
        );

        if ($oldSlug !== $page->slug) {
            $qrCodeService->generateForPage($page->fresh(['theme']));
        }

        return redirect()
            ->route('dashboard.pages.edit', $page)
            ->with('status', __('Page updated successfully.'));
    }

    public function destroy(Page $page): RedirectResponse
    {
        $this->authorize('delete', $page);

        if ($page->avatar) {
            Storage::disk('public')->delete($page->avatar);
        }

        $this->deleteCoverMedia($page);

        if ($page->qrCode) {
            Storage::disk('public')->delete($page->qrCode->image_path);
        }

        $page->delete();

        return redirect()
            ->route('dashboard')
            ->with('status', __('Page deleted successfully.'));
    }

    public function downloadQr(Page $page, QrCodeService $qrCodeService)
    {
        $this->authorize('view', $page);

        $qrCode = $page->qrCode ?? $qrCodeService->generateForPage($page);

        return Storage::disk('public')->download(
            $qrCode->image_path,
            $page->slug.'-qr.svg'
        );
    }

    protected function extractPageData(StorePageRequest|UpdatePageRequest $request, ?Page $page = null): array
    {
        return [
            'slug' => strtolower($request->input('slug')),
            'title' => $request->input('title'),
            'bio' => $request->input('bio'),
            'avatar_size' => (int) $request->input('avatar_size', 96),
            'cover_type' => $request->input('cover_type'),
            'cover_value' => $this->resolveCoverValue($request, $page),
            'is_active' => $request->boolean('is_active', true),
        ];
    }

    protected function resolveCoverValue(StorePageRequest|UpdatePageRequest $request, ?Page $page = null): ?string
    {
        return match ($request->input('cover_type')) {
            'color' => PageCover::normalizeHex($request->input('cover_color', '#6366f1')),
            'gradient' => PageCover::buildGradient(
                $request->input('gradient_direction', 'to-br'),
                $request->input('gradient_color_1', '#667eea'),
                $request->input('gradient_color_2', '#764ba2'),
            ),
            'image' => $this->storeCoverUpload($request, 'cover_image', 'covers', $page, 'image'),
            'video' => $this->storeCoverUpload($request, 'cover_video', 'cover-videos', $page, 'video'),
            default => null,
        };
    }

    protected function storeCoverUpload(
        StorePageRequest|UpdatePageRequest $request,
        string $field,
        string $directory,
        ?Page $page,
        string $coverType
    ): ?string {
        if ($request->hasFile($field)) {
            return $request->file($field)->store($directory, 'public');
        }

        if ($page && $page->cover_type === $coverType && $page->cover_value) {
            return $page->cover_value;
        }

        return null;
    }

    protected function cleanupReplacedCover(StorePageRequest|UpdatePageRequest $request, Page $page): void
    {
        $newType = $request->input('cover_type');
        $hadMedia = in_array($page->cover_type, ['image', 'video'], true);
        $hasMedia = in_array($newType, ['image', 'video'], true);
        $uploadField = $newType === 'image' ? 'cover_image' : ($newType === 'video' ? 'cover_video' : null);
        $newUpload = $uploadField && $request->hasFile($uploadField);

        if (! $page->cover_value || ! $hadMedia) {
            return;
        }

        if (! $hasMedia || $page->cover_type !== $newType || $newUpload) {
            Storage::disk('public')->delete($page->cover_value);
        }
    }

    protected function deleteCoverMedia(Page $page): void
    {
        if (in_array($page->cover_type, ['image', 'video'], true) && $page->cover_value) {
            Storage::disk('public')->delete($page->cover_value);
        }
    }

    protected function extractThemeData(StorePageRequest|UpdatePageRequest $request): array
    {
        return [
            'background_color' => $request->input('background_color', '#ffffff'),
            'button_color' => $request->input('button_color', '#000000'),
            'text_color' => $request->input('text_color', '#000000'),
            'text_size' => $request->input('text_size', 16),
            'text_bold' => $request->boolean('text_bold'),
            'text_style' => $request->input('text_style', 'cairo'),
        ];
    }
}
