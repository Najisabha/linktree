<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $page->title }}</title>
    @php
        $theme = $page->theme;
        $fontStack = \App\Support\PageFonts::stack($theme?->text_style);
    @endphp
    <link href="https://fonts.bunny.net/css?family={{ \App\Support\PageFonts::bunnyFamilies() }}&display=swap" rel="stylesheet" />
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            position: relative;
            color: {{ $theme?->text_color ?? '#000000' }};
            font-family: {{ $fontStack }};
            font-size: {{ ($theme?->text_size ?? 16).'px' }};
            font-weight: {{ ($theme?->text_bold ?? false) ? '700' : '400' }};
        }
        .page-cover {
            position: fixed;
            inset: 0;
            z-index: -1;
            width: 100%;
            height: 100%;
        }
        .page-cover--color {
            background: {{ $page->cover_type === 'color' ? ($page->cover_value ?: ($theme?->background_color ?? '#ffffff')) : ($theme?->background_color ?? '#ffffff') }};
        }
        .page-cover--gradient {
            background: {{ $page->cover_value ?: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)' }};
        }
        .page-cover--image {
            background: url('{{ $page->cover_value ? asset('storage/'.$page->cover_value) : '' }}') center/cover no-repeat;
        }
        .page-cover--video {
            object-fit: cover;
        }
        .container {
            max-width: 680px;
            margin: 0 auto;
            padding: 3rem 1.5rem;
            text-align: center;
            position: relative;
        }
        .avatar {
            width: {{ $page->avatar_size ?? 96 }}px;
            height: {{ $page->avatar_size ?? 96 }}px;
            border-radius: 9999px;
            object-fit: cover;
            margin: 0 auto 1rem;
        }
        .bio {
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        .links {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .link-btn {
            display: block;
            padding: 1rem 1.25rem;
            border-radius: 9999px;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.15s ease, opacity 0.15s ease;
        }
        .link-btn:hover {
            transform: translateY(-1px);
            opacity: 0.92;
        }
        .link-btn img,
        .link-btn .link-btn-icon {
            width: 24px;
            height: 24px;
            vertical-align: middle;
            margin-inline-end: 0.5rem;
            border-radius: 4px;
            display: inline-block;
        }
    </style>
</head>
<body>
    @if ($page->cover_type === 'video' && $page->cover_value)
        <video class="page-cover page-cover--video" autoplay muted loop playsinline>
            <source src="{{ asset('storage/'.$page->cover_value) }}" type="video/mp4">
        </video>
    @elseif ($page->cover_type === 'image' && $page->cover_value)
        <div class="page-cover page-cover--image"></div>
    @elseif ($page->cover_type === 'gradient')
        <div class="page-cover page-cover--gradient"></div>
    @else
        <div class="page-cover page-cover--color"></div>
    @endif

    <div class="container">
        @if ($page->avatar)
            <img src="{{ asset('storage/'.$page->avatar) }}" alt="{{ $page->title }}" class="avatar">
        @endif

        <h1>{{ $page->title }}</h1>

        @if ($page->bio)
            <p class="bio">{{ $page->bio }}</p>
        @endif

        <div class="links">
            @forelse ($page->activeLinks as $link)
                <a href="{{ route('link.redirect', $link) }}" class="link-btn"
                   style="background-color: {{ $link->resolvedButtonColor($theme) }}; color: {{ $link->resolvedTextColor($theme) }}; font-family: {{ $link->resolvedFontFamily($theme) }};">
                    @if ($link->presetIconKey())
                        <x-link-icon :icon="$link->presetIconKey()" size="sm" class="link-btn-icon" />
                    @elseif ($link->hasUploadedIcon())
                        <img src="{{ $link->icon_url }}" alt="">
                    @endif
                    {{ $link->title }}
                </a>
            @empty
                <p>{{ __('No links available yet.') }}</p>
            @endforelse
        </div>
    </div>
</body>
</html>
