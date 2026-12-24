<?php

namespace Tests\Feature;

use Tests\TestCase;

class FaviconFallbackTest extends TestCase
{
    public function test_favicon_svg_fallback_route_serves_gavel_svg(): void
    {
        $response = $this->get('/logo/favicon/favicon.svg?v=gavel');

        $response->assertStatus(200);
        $this->assertStringContainsString('image/svg+xml', (string) $response->headers->get('Content-Type'));
        $content = file_get_contents($response->getFile()->getPathname());
        $this->assertStringContainsString('<svg', (string) $content);
    }

    public function test_favicon_fallback_route_rejects_unknown_files_and_traversal(): void
    {
        $this->get('/logo/favicon/unknown.txt')->assertStatus(404);
        $this->get('/logo/favicon/..%2F.env')->assertStatus(404);
    }
}
