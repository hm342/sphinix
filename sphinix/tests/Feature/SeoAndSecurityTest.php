<?php

namespace Tests\Feature;

use App\Models\CaseStudy;
use App\Models\ClientLogo;
use App\Models\ContactInquiry;
use App\Models\Insight;
use App\Models\NewsletterSubscriber;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeoAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::query()->where('is_admin', true)->firstOrFail();
    }

    public function test_public_pages_render_complete_seo_tags_and_structured_data(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('<link rel="canonical" href="'.url('/').'">', false);
        $home->assertSee('<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">', false);
        $home->assertSee('<meta property="og:title" content="Sphinix Marketing', false);
        $home->assertSee('<meta property="og:description"', false);
        $home->assertSee('<meta property="og:image"', false);
        $home->assertSee('<meta name="twitter:card" content="summary_large_image">', false);
        $home->assertSee('"@type":"ProfessionalService"', false);
        $home->assertSee('"@type":"FAQPage"', false);

        $seo = $this->get('/services/seo');
        $seo->assertStatus(200);
        $seo->assertSee('<link rel="canonical" href="'.url('/services/seo').'">', false);
        $seo->assertSee('"@type":"Service"', false);

        $insight = Insight::published()->whereNull('external_url')->firstOrFail();
        $article = $this->get('/insights/'.$insight->slug);
        $article->assertStatus(200);
        $article->assertSee('<meta property="og:type" content="article">', false);
        $article->assertSee('"@type":"Article"', false);
        $article->assertSee('"@type":"BreadcrumbList"', false);

        $study = CaseStudy::published()->firstOrFail();
        $work = $this->get('/work/'.$study->slug);
        $work->assertStatus(200);
        $work->assertSee('"@type":"CreativeWork"', false);
        $work->assertSee('"@type":"BreadcrumbList"', false);

        $privacy = $this->get('/privacy-policy');
        $privacy->assertStatus(200);
        $privacy->assertSee('<link rel="canonical" href="'.url('/privacy-policy').'">', false);
        $privacy->assertSee('Our website address is: https://sphinixmarketing.com.', false);
        $privacy->assertSee('"@type":"WebPage"', false);
        $home->assertSee(route('privacy-policy'), false);
    }

    public function test_non_public_and_error_pages_emit_noindex_and_cache_control_headers(): void
    {
        $this->get('/nonexistent-seo-page')
            ->assertStatus(404)
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        $login = $this->get('/admin/login');
        $login->assertStatus(200);
        $login->assertSee('<meta name="robots" content="noindex, nofollow">', false);
        $login->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->assertStringContainsString('no-store', (string) $login->headers->get('Cache-Control'));

        $dashboard = $this->actingAs($this->admin)->get('/admin');
        $dashboard->assertStatus(200);
        $dashboard->assertSee('<meta name="robots" content="noindex, nofollow">', false);
        $dashboard->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->assertStringContainsString('no-store', (string) $dashboard->headers->get('Cache-Control'));
    }

    public function test_sitemap_xml_and_robots_txt_are_dynamic_and_accurate(): void
    {
        CaseStudy::query()->create([
            'slug' => 'draft-hidden-project',
            'name' => 'Draft Hidden Project',
            'categories' => 'iot',
            'industry' => 'Tech',
            'description' => 'Draft description.',
            'summary' => 'Draft summary.',
            'is_published' => false,
            'sort_order' => 99,
        ]);

        $publishedCaseStudy = CaseStudy::published()->firstOrFail();

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertStatus(200);
        $this->assertStringContainsString('application/xml', (string) $sitemap->headers->get('Content-Type'));
        $xmlContent = $sitemap->getContent();
        $this->assertStringContainsString('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', $xmlContent);
        $this->assertStringContainsString(url('/services/seo'), $xmlContent);
        $this->assertStringContainsString(url('/privacy-policy'), $xmlContent);
        $this->assertStringContainsString(route('work.show', $publishedCaseStudy->slug), $xmlContent);
        $this->assertStringNotContainsString('draft-hidden-project', $xmlContent);

        $robots = $this->get('/robots.txt');
        $robots->assertStatus(200);
        $robotsText = $robots->getContent();
        $this->assertStringContainsString('Disallow: /admin', $robotsText);
        $this->assertStringContainsString('Sitemap: '.url('/sitemap.xml'), $robotsText);
    }

    public function test_security_headers_and_strict_csp_are_present_without_inline_js(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Cross-Origin-Opener-Policy', 'same-origin');
        $response->assertHeader('X-Permitted-Cross-Domain-Policies', 'none');

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringContainsString("frame-ancestors 'self'", $csp);
        $this->assertStringContainsString("script-src 'self'", $csp);
        $this->assertStringNotContainsString("'unsafe-eval'", $csp);

        $adminHtml = $this->actingAs($this->admin)->get('/admin/work')->getContent();
        $this->assertStringNotContainsString('onsubmit=', $adminHtml);
        $this->assertStringNotContainsString('<script>', $adminHtml);
    }

    public function test_password_hashing_update_and_login_rate_limiting(): void
    {
        $this->assertTrue(Hash::check('Sphinix@2026', $this->admin->password));
        $this->assertNotSame('Sphinix@2026', $this->admin->password);

        // Wrong current password rejected
        $this->actingAs($this->admin)
            ->put('/admin/settings/password', [
                'current_password' => 'WrongPassword#1',
                'password' => 'NewStrong@Pass2027',
                'password_confirmation' => 'NewStrong@Pass2027',
            ])
            ->assertSessionHasErrors('current_password');

        // Weak new password rejected
        $this->actingAs($this->admin)
            ->put('/admin/settings/password', [
                'current_password' => 'Sphinix@2026',
                'password' => 'weakpass',
                'password_confirmation' => 'weakpass',
            ])
            ->assertSessionHasErrors('password');

        // Valid strong password accepted and securely hashed
        $this->actingAs($this->admin)
            ->put('/admin/settings/password', [
                'current_password' => 'Sphinix@2026',
                'password' => 'Sphinix#Strong99',
                'password_confirmation' => 'Sphinix#Strong99',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->admin->refresh();
        $this->assertTrue(Hash::check('Sphinix#Strong99', $this->admin->password));
        $this->assertFalse(Hash::check('Sphinix@2026', $this->admin->password));

        $this->actingAs($this->admin)->post('/admin/logout');

        // Brute-force lockout after 5 failed attempts
        for ($i = 0; $i < 6; $i++) {
            $attempt = $this->post('/admin/login', [
                'email' => $this->admin->email,
                'password' => 'Invalid#Guess99',
            ]);
        }

        $attempt->assertSessionHasErrors('email');
        $errors = session('errors')->get('email');
        $this->assertStringContainsString('Too many login attempts', $errors[0] ?? '');
    }

    public function test_sql_injection_wildcards_url_schemes_svg_xss_and_csv_formula_injection_are_mitigated(): void
    {
        Storage::fake('public');

        // 1. SQLi & LIKE wildcard escaping in admin search
        ContactInquiry::query()->create([
            'name' => 'Alpha Client',
            'email' => 'alpha@example.com',
            'phone' => '+91 9999999999',
            'service' => 'SEO Services',
            'status' => 'new',
        ]);

        $this->actingAs($this->admin)
            ->get("/admin/inquiries?q=' OR 1=1 --")
            ->assertStatus(200)
            ->assertDontSee('Alpha Client');

        $this->actingAs($this->admin)
            ->get('/admin/inquiries?q=%')
            ->assertStatus(200)
            ->assertDontSee('Alpha Client');

        // 2. Malicious javascript: URLs blocked on admin settings & insights
        $this->actingAs($this->admin)
            ->put('/admin/settings', [
                'years_label' => '9+',
                'clients_count_label' => '150+',
                'projects_count_label' => '700+',
                'industries_count_label' => '15+',
                'primary_email' => 'info@sphinixmarketing.com',
                'primary_phone' => '+91 7048239155',
                'studio_phone' => '+91 9081711900',
                'whatsapp_number' => '917048239155',
                'head_office_address' => 'Parimal Chowk, Bhavnagar',
                'studio_address' => 'Mokhdaji Circle, Bhavnagar',
                'studio_hours' => 'Mon - Sat · 10 AM - 7 PM',
                'agency_reel_url' => 'javascript:alert(1)',
            ])
            ->assertSessionHasErrors('agency_reel_url');

        // 3. Dangerous SVG tags and event handlers stripped on upload
        $maliciousSvg = '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"><script>alert(2)</script><foreignObject><div>xss</div></foreignObject><circle cx="10" cy="10" r="5"/><a href="javascript:alert(3)">x</a></svg>';
        $svgUpload = UploadedFile::fake()->createWithContent('bad-logo.svg', $maliciousSvg);

        $this->actingAs($this->admin)
            ->post('/admin/logos', [
                'name' => 'Safe SVG Test',
                'carousel_row' => 1,
                'sort_order' => 1,
                'is_active' => '1',
                'logo' => $svgUpload,
            ])
            ->assertRedirect('/admin/logos');

        $storedPath = ClientLogo::query()->where('name', 'Safe SVG Test')->value('logo_path');
        $savedSvg = Storage::disk('public')->get($storedPath);
        $this->assertStringNotContainsString('<script', strtolower($savedSvg));
        $this->assertStringNotContainsString('onload=', strtolower($savedSvg));
        $this->assertStringNotContainsString('<foreignobject', strtolower($savedSvg));
        $this->assertStringNotContainsString('javascript:', strtolower($savedSvg));
        $this->assertStringContainsString('<circle', $savedSvg);

        // 4. Referer XSS rejected & CSV formula injection escaped on export
        $this->withHeaders(['Referer' => 'javascript:alert(1)'])
            ->postJson('/contact', [
                'name' => 'Safe Caller',
                'email' => 'safe@example.com',
                'phone' => '+91 9876500000',
                'service' => 'SEO Services',
            ])
            ->assertStatus(200);

        $this->assertDatabaseHas('contact_inquiries', [
            'email' => 'safe@example.com',
            'source_page' => null,
        ]);

        // 5. Cached active services hydrate clean array attributes without object serialization
        Service::forgetCache();
        $firstCall = Service::cachedActive();
        $secondCall = Service::cachedActive();
        $this->assertGreaterThan(0, $firstCall->count());
        $this->assertCount($firstCall->count(), $secondCall);
        $this->assertIsArray($secondCall->first()->chips);

        NewsletterSubscriber::query()->create([
            'email' => 'csvtest@example.com',
            'status' => 'active',
            'source_page' => '=cmd|"/C calc"!A0',
            'subscribed_at' => now(),
        ]);

        $csv = $this->actingAs($this->admin)->get('/admin/subscribers/export');
        $csv->assertStatus(200);
        $content = $csv->streamedContent();
        $this->assertStringContainsString("'=cmd|", $content);
    }
}
