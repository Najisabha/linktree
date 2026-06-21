<?php

namespace App\Models;

use App\Support\LinkIcons;
use App\Support\PageFonts;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Link extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_id',
        'title',
        'url',
        'icon_or_image',
        'button_color',
        'text_color',
        'text_style',
        'position',
        'clicks',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function analyticsEvents(): HasMany
    {
        return $this->hasMany(AnalyticsEvent::class);
    }

    public function presetIconKey(): ?string
    {
        return LinkIcons::decode($this->icon_or_image);
    }

    public function hasUploadedIcon(): bool
    {
        return $this->icon_or_image && ! LinkIcons::isPreset($this->icon_or_image);
    }

    public function resolvedButtonColor(?Theme $theme = null): string
    {
        return $this->button_color ?: ($theme?->button_color ?? '#000000');
    }

    public function resolvedTextColor(?Theme $theme = null): string
    {
        return $this->text_color ?: ($theme?->text_color ?? '#ffffff');
    }

    public function resolvedFontFamily(?Theme $theme = null): string
    {
        $key = $this->text_style ?: ($theme?->text_style ?? 'cairo');

        return PageFonts::stack($key);
    }

    protected function iconUrl(): Attribute
    {
        return Attribute::get(fn () => $this->hasUploadedIcon()
            ? asset('storage/'.$this->icon_or_image)
            : null);
    }
}
