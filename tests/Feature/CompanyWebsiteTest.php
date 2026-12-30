<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_render_successfully(): void
    {
        $routes = [
            '/' => 'Vnexova Technologies',
            '/about' => 'Thoughtful technology',
            '/services' => 'Capabilities',
            '/ventures' => 'eline.ind',
            '/contact' => 'Direct Channels',
            '/privacy' => 'Privacy Policy',
            '/terms' => 'Terms of Use',
        ];

        foreach ($routes as $uri => $expectedText) {
            $response = $this->get($uri);

            $response->assertOk();
            $response->assertSee($expectedText, escape: false);
        }
    }

    public function test_home_page_highlights_eline_ind_and_company_assets(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('eline.ind', escape: false);
        $response->assertSee('assets/css/site.css', escape: false);
        $response->assertSee('assets/images/hero-monolith.jpg', escape: false);
        $response->assertSee('assets/images/venture-eline.jpg', escape: false);
        $response->assertSee('assets/images/studio-craft.jpg', escape: false);
        $response->assertDontSee('@vite', escape: false);
    }

    public function test_valid_contact_inquiry_is_stored_and_redirects_with_confirmation(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Rohan Sharma',
            'email' => 'ROHAN@EXAMPLE.COM',
            'organization' => 'Sharma Digital',
            'topic' => 'eline',
            'message' => 'We would like to learn more about partnerships around eline.ind.',
            'source_page' => 'contact',
            'website' => '',
        ]);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHas('inquiry_success');

        $this->assertDatabaseHas('inquiries', [
            'name' => 'Rohan Sharma',
            'email' => 'rohan@example.com',
            'organization' => 'Sharma Digital',
            'topic' => 'eline',
            'source_page' => 'contact',
            'status' => 'new',
        ]);
    }

    public function test_home_inquiry_redirects_back_to_contact_section_anchor(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Aarti Verma',
            'email' => 'aarti@example.com',
            'topic' => 'general',
            'message' => 'Hello, I have a general inquiry about Vnexova Technologies.',
            'source_page' => 'home',
        ]);

        $response->assertRedirect(route('home').'#contact');
        $response->assertSessionHas('inquiry_success');
        $this->assertSame(1, Inquiry::count());
    }

    public function test_inquiry_validation_rejects_invalid_fields_and_honeypot(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'topic' => 'invalid-topic',
            'message' => 'short',
            'website' => 'https://spam.example.com',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'topic', 'message', 'website']);
        $this->assertSame(0, Inquiry::count());
    }
}
