<?php

namespace Tests\Unit;

use App\Support\PageCover;
use PHPUnit\Framework\TestCase;

class PageCoverTest extends TestCase
{
    public function test_it_builds_and_parses_gradient(): void
    {
        $gradient = PageCover::buildGradient('to-br', '#111111', '#222222');

        $this->assertSame('linear-gradient(to bottom right, #111111 0%, #222222 100%)', $gradient);

        $parsed = PageCover::parseGradient($gradient);

        $this->assertSame('to-br', $parsed['direction']);
        $this->assertSame('#111111', $parsed['color1']);
        $this->assertSame('#222222', $parsed['color2']);
    }
}
