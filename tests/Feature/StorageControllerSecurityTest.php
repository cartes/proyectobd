<?php

namespace Tests\Feature;

use Tests\TestCase;

class StorageControllerSecurityTest extends TestCase
{
    public function test_logs_are_not_served_via_app_media(): void
    {
        $this->get('/app-media/logs/laravel.log')->assertNotFound();
    }

    public function test_path_traversal_is_rejected(): void
    {
        $this->get('/app-media/../.env')->assertNotFound();
        $this->get('/app-media/blog/..%2F..%2F.env')->assertNotFound();
        $this->get('/app-media/blog/../../.env.png')->assertNotFound();
    }

    public function test_non_image_extension_is_rejected(): void
    {
        $this->get('/app-media/blog/anything.php')->assertNotFound();
        $this->get('/app-media/blog/anything.svg')->assertNotFound();
    }

    public function test_security_headers_are_present(): void
    {
        $response = $this->get('/');

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }
}
