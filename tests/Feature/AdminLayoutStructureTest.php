<?php

namespace Tests\Feature;

use App\Models\User;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLayoutStructureTest extends TestCase
{
    use RefreshDatabase;

    public function test_hidden_reminder_emits_no_markup_or_closing_tags(): void
    {
        $user = User::factory()->create(['is_admin' => true]);
        $this->actingAs($user);
        config(['services.email_verification.enabled' => true]);
        $this->assertSame('', trim(view('partials.verification-reminder')->render()));
        $user->forceFill(['email_verified_at' => null])->save();
        config(['services.email_verification.enabled' => false]);
        $this->assertSame('', trim(view('partials.verification-reminder')->render()));
    }

    public function test_admin_pages_keep_content_inside_main_with_or_without_reminder(): void
    {
        $user = User::factory()->create(['is_admin' => true]);
        config(['services.email_verification.enabled' => true]);
        $this->actingAs($user);
        foreach ([true, false] as $verified) {
            $user->forceFill(['email_verified_at' => $verified ? now() : null,
                'verification_due_at' => $verified ? null : now()->addMonthNoOverflow()])->save();
            foreach (['/admin','/admin/users','/admin/links','/admin/analytics','/admin/growth','/admin/alerts','/admin/ads','/admin/offers','/admin/unsafe-urls','/admin/users/create'] as $path) {
                $response = $this->get($path)->assertOk();
                $html = $response->getContent();
                $this->assertStringNotContainsString('@endif', $html, $path);
                $this->assertStringNotContainsString('@if(', $html, $path);
                $previous = libxml_use_internal_errors(true);
                $document = new DOMDocument();
                $document->loadHTML($html);
                libxml_clear_errors();
                libxml_use_internal_errors($previous);
                $xpath = new DOMXPath($document);
                $this->assertSame(1, $xpath->query('//div[contains(concat(" ",normalize-space(@class)," ")," app-body ")]/main[@id="main-content"]')->length, $path);
                $this->assertSame($verified ? 0 : 1, $xpath->query('//main[@id="main-content"]//aside[@aria-label="Email verification reminder"]')->length, $path);
                $this->assertSame(0, $xpath->query('//body/*[self::table or self::section or self::main]')->length, $path);
                if ($path === '/admin') {
                    $this->assertSame(1, $xpath->query('//main[@id="main-content"]//div[contains(concat(" ",normalize-space(@class)," ")," stat-strip ")]')->length);
                }
            }
        }
    }
}
