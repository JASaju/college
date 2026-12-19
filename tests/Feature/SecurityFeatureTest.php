<?php

namespace Tests\Feature;

use App\Ai\AiConfig;
use App\Http\Middleware\SecurityHeaders;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class SecurityFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_have_security_headers_and_a_nonce_policy(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), geolocation=(), microphone=(), payment=(), usb=()');

        $policy = $response->headers->get('Content-Security-Policy');
        $this->assertIsString($policy);
        $this->assertStringContainsString("object-src 'none'", $policy);
        $this->assertMatchesRegularExpression("/script-src[^;]*'nonce-[A-Za-z0-9+\\/=]+'/", $policy);
        $this->assertStringContainsString('rel="canonical"', $response->getContent());
    }

    public function test_robots_and_sitemap_are_generated_from_public_routes(): void
    {
        Page::create(['slug' => 'about', 'menu' => 'about', 'title' => 'About', 'is_published' => true]);
        Page::create(['slug' => 'draft', 'menu' => 'about', 'title' => 'Draft', 'is_published' => false]);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin/', false)
            ->assertSee('Sitemap: '.rtrim(config('app.url'), '/').'/sitemap.xml', false);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('/page/about', false)
            ->assertDontSee('/page/draft', false);
    }

    public function test_saved_page_html_is_sanitized_again_before_rendering(): void
    {
        $page = Page::create([
            'slug' => 'unsafe-import',
            'menu' => 'about',
            'title' => 'Imported page',
            'body' => '<p onclick="alert(1)">Safe text</p><script>alert(2)</script><a href="javascript:alert(3)">link</a>',
        ]);

        $this->get(route('pages.show', $page))
            ->assertOk()
            ->assertSee('Safe text')
            ->assertDontSee('alert(2)', false)
            ->assertDontSee('onclick', false)
            ->assertDontSee('javascript:', false);
    }

    public function test_public_ai_features_stay_disabled_without_provider_credentials(): void
    {
        config([
            'college.ai.enabled' => true,
            'college.ai.provider' => 'gemini',
            'ai.providers.gemini.key' => null,
        ]);

        $this->assertFalse(AiConfig::enabled());
        $this->get('/')->assertDontSee('id="cw-btn"', false);
    }

    public function test_https_redirect_and_hsts_are_explicitly_configurable(): void
    {
        config(['security.force_https' => true]);
        $this->get('/')->assertStatus(308)->assertRedirect('https://localhost');

        config(['security.force_https' => false, 'security.hsts_enabled' => true]);
        $response = (new SecurityHeaders)->handle(
            Request::create('https://localhost/'),
            fn () => response('ok'),
        );

        $this->assertSame('max-age=31536000', $response->headers->get('Strict-Transport-Security'));
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', ['email' => 'nobody@example.test', 'password' => 'incorrect'])
                ->assertRedirect();
        }

        $this->post('/login', ['email' => 'nobody@example.test', 'password' => 'incorrect'])
            ->assertTooManyRequests();
    }

    public function test_seeding_does_not_create_a_known_default_administrator(): void
    {
        $this->artisan('db:seed')->assertSuccessful();

        $this->assertDatabaseCount('users', 0);
    }
}
