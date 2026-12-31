<?php

namespace Tests\Feature;

use App\Models\GreetingCard;
use App\Models\GreetingCardReply;
use App\Models\SecurityAlert;
use App\Models\User;
use App\Services\GreetingCards;
use App\Support\VoiceNote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class GreetingCardTest extends TestCase
{
    use RefreshDatabase;

    /** @var list<string> */
    private array $files = [];

    protected function tearDown(): void
    {
        if ($this->app) {
            GreetingCard::withTrashed()->get()->each(fn ($card) => array_push($this->files, ...array_filter([$card->photo_path, $card->voice_path])));
            File::delete(array_map(fn ($file) => GreetingCards::path($file), $this->files));
        }
        parent::tearDown();
    }

    private function words(array $changes = []): array
    {
        return $changes + ['to_name' => 'Priya', 'from_name' => 'Rahul', 'headline' => 'Happy New Year', 'message' => 'A very private wish.',
            'occasion' => 'new-year', 'scene' => 'midnight', 'music' => 'auld', 'lettering' => 'hand'];
    }

    private function card(array $changes = []): GreetingCard
    {
        return GreetingCard::create($this->words($changes) + ['slug' => \Illuminate\Support\Str::random(10)]);
    }

    private function voice(float $seconds, int $rate = VoiceNote::RATE): UploadedFile
    {
        $sound = str_repeat(pack('v', 900), (int) ($seconds * $rate));

        return UploadedFile::fake()->createWithContent('voice.wav', 'RIFF' . pack('V', 36 + strlen($sound)) . 'WAVEfmt ' . pack('VvvVVvv', 16, 1, 1, $rate, $rate * 2, 2, 16) . 'data' . pack('V', strlen($sound)) . $sound . 'HIDDEN-TRAILER');
    }

    public function test_a_visitor_can_make_and_share_a_card_without_an_account(): void
    {
        $this->get('/cards')->assertOk()->assertSee('Write their name in fireworks')->assertSee('Create a free account');
        $response = $this->postJson('/cards', $this->words())->assertOk()->assertJsonPath('to', 'Priya');
        $card = GreetingCard::sole();
        $this->assertNull($card->user_id);
        $this->assertTrue($card->expires_at->between(now()->addDays(59), now()->addDays(61)));
        $this->assertSame(route('cards.share', $card->slug), $response->json('redirect'));
        $this->get($response->json('redirect'))->assertOk()->assertSee('Send on WhatsApp')->assertSee('This card stays up until');

        $this->flushSession();
        $this->get('/cards/' . $card->slug)->assertOk()->assertSee('A very private wish.')->assertSee('Send Rahul a reaction')->assertSee('noindex', false)
            ->assertSee(route('cards.cover', $card->slug), false);
        foreach (['share', 'edit'] as $page) {
            $this->get("/cards/{$card->slug}/$page")->assertNotFound();
        }
        $this->putJson("/cards/{$card->slug}", $this->words())->assertNotFound();
        $this->delete("/cards/{$card->slug}")->assertNotFound();
        $this->postJson("/cards/{$card->slug}/copy", ['to_name' => 'Someone'])->assertNotFound();
    }

    public function test_words_are_encrypted_at_rest_and_escaped_on_the_page(): void
    {
        $this->postJson('/cards', $this->words(['message' => 'Hi </script><script>alert(1)</script> & <b>you</b>', 'to_name' => '<img src=x>']))->assertOk();
        $card = GreetingCard::sole();
        $row = (array) DB::table('greeting_cards')->first();
        foreach (['to_name', 'from_name', 'headline', 'message'] as $column) {
            $this->assertStringNotContainsString($card->$column, $row[$column]);
        }
        $this->get('/cards/' . $card->slug)->assertOk()->assertDontSee('<script>alert(1)', false)->assertDontSee('<img src=x>', false);
        $this->get("/cards/{$card->slug}/share")->assertOk()->assertDontSee('<script>alert(1)', false)->assertDontSee('<img src=x>', false);
    }

    public function test_cards_cannot_carry_links_or_unknown_choices(): void
    {
        foreach (['Claim at https://evil.example', 'Go to www.evil.example', 'evil.com/prize now'] as $message) {
            $this->postJson('/cards', $this->words(['message' => $message]))->assertUnprocessable()->assertJsonValidationErrors('message');
        }
        $this->postJson('/cards', $this->words(['to_name' => 'evil.com']))->assertJsonValidationErrors('to_name');
        $this->postJson('/cards', $this->words(['scene' => '../../etc', 'music' => 'x', 'to_name' => '', 'message' => str_repeat('a', 601)]))
            ->assertJsonValidationErrors(['scene', 'music', 'to_name', 'message']);
        $this->postJson('/cards', $this->words(['message' => 'See you at 7.30 tonight. Love you...always']))->assertOk();
        $this->assertSame(1, GreetingCard::count());
    }

    public function test_a_sealed_card_gives_nothing_away_until_its_moment(): void
    {
        $owner = User::factory()->create(['email_verified_at' => now()]);
        $this->actingAs($owner)->post('/cards', $this->words(['opens_at' => now()->addHours(3)->toIso8601String(), 'photo' => UploadedFile::fake()->image('us.jpg', 300, 300), 'headline' => 'Secret headline']), ['Accept' => 'application/json'])->assertOk();
        $card = GreetingCard::sole();
        $this->get("/cards/{$card->slug}/photo")->assertOk();

        auth()->logout();
        $this->flushSession();
        $this->get('/cards/' . $card->slug)->assertOk()->assertSee('Rahul sealed this until')->assertDontSee('A very private wish.')->assertDontSee('Secret headline')->assertDontSee('/photo');
        $this->get("/cards/{$card->slug}/photo")->assertNotFound();
        $this->postJson("/cards/{$card->slug}/opened")->assertNotFound();
        $this->postJson("/cards/{$card->slug}/reply", ['reaction' => 'love'])->assertNotFound();

        $this->travel(3)->hours();
        $this->travel(1)->minutes();
        $this->get('/cards/' . $card->slug)->assertOk()->assertSee('A very private wish.');
        $this->get("/cards/{$card->slug}/photo")->assertOk();
    }

    public function test_opens_and_replies_reach_the_sender_but_the_sender_is_not_counted(): void
    {
        $this->postJson('/cards', $this->words())->assertOk();
        $card = GreetingCard::sole();
        $this->postJson("/cards/{$card->slug}/opened")->assertNoContent();
        $this->postJson("/cards/{$card->slug}/reply", ['reaction' => 'love'])->assertNoContent();
        $this->assertSame([0, 0], [$card->fresh()->opens, GreetingCardReply::count()]);

        $this->flushSession();
        $reader = User::factory()->create();
        $this->actingAs($reader);
        $this->postJson("/cards/{$card->slug}/opened")->assertNoContent();
        $this->postJson("/cards/{$card->slug}/opened")->assertNoContent();
        $this->postJson("/cards/{$card->slug}/reply", ['reaction' => 'love'])->assertNoContent();
        $this->postJson("/cards/{$card->slug}/reply", ['reaction' => 'tears', 'note' => 'Miss you'])->assertNoContent();
        $this->postJson("/cards/{$card->slug}/reply", ['reaction' => 'rage'])->assertUnprocessable();
        $this->postJson("/cards/{$card->slug}/reply", ['reaction' => 'joy', 'note' => 'https://evil.example'])->assertUnprocessable();
        $this->assertSame(1, $card->fresh()->opens);
        $this->assertSame(['tears', 'Miss you'], [GreetingCardReply::sole()->reaction, GreetingCardReply::sole()->note]);
        $this->assertStringNotContainsString('Miss you', (string) DB::table('greeting_card_replies')->value('note'));
    }

    public function test_photos_and_voice_need_a_verified_account_and_are_cleaned(): void
    {
        $this->post('/cards', $this->words(['photo' => UploadedFile::fake()->image('us.jpg')]), ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonValidationErrors('photo');
        $this->assertSame(0, GreetingCard::count());

        $this->actingAs(User::factory()->create(['email_verified_at' => now()]));
        $picture = UploadedFile::fake()->image('us.jpg', 1600, 900);
        file_put_contents($picture->getRealPath(), 'GPS-SECRET', FILE_APPEND);
        $this->post('/cards', $this->words(['photo' => $picture, 'voice' => $this->voice(2)]), ['Accept' => 'application/json'])->assertOk();
        $card = GreetingCard::sole();
        $this->assertNull($card->expires_at);
        $this->assertSame(2, $card->voice_seconds);
        $this->assertStringNotContainsString('GPS-SECRET', file_get_contents(GreetingCards::path($card->photo_path)));
        $this->assertStringNotContainsString('HIDDEN-TRAILER', file_get_contents(GreetingCards::path($card->voice_path)));
        $this->assertSame(1200, getimagesize(GreetingCards::path($card->photo_path))[0]);
        $this->get("/cards/{$card->slug}/voice")->assertOk()->assertHeader('Content-Type', 'audio/wav');

        foreach ([$this->voice(.2), $this->voice(2, 44100), UploadedFile::fake()->createWithContent('voice.wav', '<?php echo 1;')] as $bad) {
            $this->post('/cards', $this->words(['voice' => $bad]), ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonValidationErrors('voice');
        }
    }

    public function test_a_copy_is_independent_and_shared_files_survive_a_change(): void
    {
        $this->actingAs(User::factory()->create(['email_verified_at' => now()]));
        $this->post('/cards', $this->words(['photo' => UploadedFile::fake()->image('us.jpg', 200, 200)]), ['Accept' => 'application/json'])->assertOk();
        $first = GreetingCard::sole();
        $first->forceFill(['opens' => 5, 'first_opened_at' => now()])->save();
        $this->postJson("/cards/{$first->slug}/copy", ['to_name' => 'Maa'])->assertOk()->assertJsonPath('to', 'Maa');
        $copy = GreetingCard::latest('id')->first();
        $this->assertNotSame($first->slug, $copy->slug);
        $this->assertSame([0, 'Maa', 'A very private wish.'], [(int) $copy->opens, $copy->to_name, $copy->message]);
        $path = $first->photo_path;
        $this->files[] = $path;
        $this->putJson("/cards/{$first->slug}", $this->words(['message' => 'New words', 'remove_photo' => '1']))->assertOk();
        $this->assertNull($first->fresh()->photo_path);
        $this->assertSame('New words', $first->fresh()->message);
        $this->get("/cards/{$copy->slug}/photo")->assertOk();
        $this->putJson("/cards/{$copy->slug}", $this->words(['remove_photo' => '1']))->assertOk();
        $this->assertFileDoesNotExist(GreetingCards::path($path));
    }

    public function test_cards_made_before_signing_in_join_the_account(): void
    {
        $this->postJson('/cards', $this->words())->assertOk();
        $user = User::factory()->create(['email_verified_at' => now()]);
        $this->post('/login', ['email' => $user->email, 'password' => 'password']);
        $this->assertAuthenticatedAs($user);
        $card = GreetingCard::sole();
        $this->assertSame([$user->id, null], [(int) $card->user_id, $card->expires_at]);
        $this->get('/cards')->assertOk()->assertSee('Cards you made');
        $this->delete('/cards/' . $card->slug)->assertRedirect('/cards');
        $this->assertSoftDeleted($card);
        $this->get('/cards/' . $card->slug)->assertNotFound()->assertSee('no longer here');
    }

    public function test_there_is_a_daily_limit_for_visitors(): void
    {
        config(['cards.guest_per_day' => 2]);
        $this->withCredentials()->withCookie(config('session.cookie'), str_repeat('a', 40)); // One visitor for every request.
        $this->postJson('/cards', $this->words())->assertOk();
        $slug = GreetingCard::sole()->slug;
        $this->postJson("/cards/$slug/copy", ['to_name' => 'Two'])->assertOk();
        $this->postJson('/cards', $this->words())->assertUnprocessable()->assertJsonValidationErrors('limit');
        $this->assertSame(2, GreetingCard::count());

        $this->withCookie(config('session.cookie'), str_repeat('b', 40)); // Someone else on the same network.
        config(['cards.address_per_day' => 3]);
        $this->postJson('/cards', $this->words())->assertOk();
        $this->postJson('/cards', $this->words())->assertUnprocessable()->assertJsonValidationErrors('limit');
    }

    public function test_expired_blocked_and_suspended_cards_do_not_open(): void
    {
        $owner = User::factory()->create();
        $cards = [$this->card(['expires_at' => now()->subMinute()]), $blocked = $this->card(), $this->card(['user_id' => $owner->id])];
        $blocked->forceFill(['blocked_at' => now()])->save();
        $this->get('/cards/' . $cards[2]->slug)->assertOk();
        $owner->forceFill(['is_banned' => true])->save();
        foreach ($cards as $card) {
            $this->get('/cards/' . $card->slug)->assertNotFound();
            $this->get("/cards/{$card->slug}/cover.jpg")->assertNotFound();
        }
    }

    public function test_reports_alert_staff_who_can_block_the_card(): void
    {
        $card = $this->card();
        $this->postJson("/cards/{$card->slug}/report", ['reason' => 'scam', 'details' => 'Asked for an OTP'])->assertNoContent();
        $this->postJson("/cards/{$card->slug}/report", ['reason' => 'scam'])->assertNoContent();
        $this->assertSame(1, $card->reports()->count());
        $this->assertSame(1, SecurityAlert::where('type', 'card_report')->count());

        $this->actingAs(User::factory()->create(['email_verified_at' => now()]))->get('/admin/cards')->assertRedirect();
        $admin = User::factory()->create(['email_verified_at' => now()]);
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin)->get('/admin/cards?status=reported')->assertOk()->assertSee($card->slug)->assertSee('Asked for an OTP');
        $this->post("/admin/cards/{$card->id}/block")->assertRedirect();
        $this->get('/cards/' . $card->slug)->assertNotFound();
        $this->post("/admin/cards/{$card->id}/block");
        $this->get('/cards/' . $card->slug)->assertOk();
    }

    public function test_covers_and_every_choice_have_their_files(): void
    {
        foreach (array_keys(config('cards.scenes')) as $scene) {
            foreach (['Priya', 'माँ', str_repeat('Long ', 7)] as $name) {
                $response = $this->get('/cards/' . $this->card(['scene' => $scene, 'to_name' => $name])->slug . '/cover.jpg')->assertOk()->assertHeader('Content-Type', 'image/jpeg');
                $this->assertSame([1200, 630], array_slice(getimagesizefromstring($response->getContent()), 0, 2));
                $this->assertLessThan(300 * 1024, strlen($response->getContent()));
            }
            $this->assertFileExists(public_path("images/cards/$scene-tall.jpg"));
        }
        foreach (array_diff(array_keys(config('cards.music')), ['none']) as $song) {
            $this->assertFileExists(public_path("audio/cards/$song.mp3"));
        }
        foreach (['social', 'home', 'home-tall', 'story-1', 'story-2', 'story-3', 'story-4'] as $picture) {
            $this->assertFileExists(public_path("images/cards/$picture.jpg"));
        }
    }

    public function test_only_the_studio_may_use_the_microphone(): void
    {
        $card = $this->card();
        $this->assertStringContainsString('microphone=(self)', $this->get('/cards')->headers->get('Permissions-Policy'));
        foreach (['/', '/cards/' . $card->slug] as $page) {
            $this->assertStringContainsString('microphone=()', $this->get($page)->headers->get('Permissions-Policy'));
        }
    }

    public function test_the_section_is_promoted_and_its_address_is_reserved(): void
    {
        $this->get('/')->assertOk()->assertSee('card that says their name')->assertSee(route('cards.index'));
        $this->get('/sitemap.xml')->assertOk()->assertSee(route('cards.index'));
        $this->assertSame('2027', GreetingCards::newYear(\Illuminate\Support\Carbon::parse('2026-12-31')));
        $this->assertSame('2027', GreetingCards::newYear(\Illuminate\Support\Carbon::parse('2027-01-02')));
    }

    public function test_a_guest_keeps_their_card_after_the_session_ends(): void
    {
        $cookie = $this->postJson('/cards', $this->words())->assertOk()->getCookie('my_cards');
        $card = GreetingCard::sole();
        $this->assertTrue($cookie->getExpiresTime() > now()->addDays(170)->timestamp);
        $this->flushSession();
        $this->get("/cards/{$card->slug}/share")->assertNotFound();
        $this->withCookie('my_cards', $cookie->getValue())->get("/cards/{$card->slug}/share")->assertOk();
        $this->flushSession();
        $this->withUnencryptedCookie('my_cards', json_encode([$card->id]))->get("/cards/{$card->slug}/share")->assertNotFound();
    }

    public function test_the_sender_sees_new_answers_live_and_in_the_menu(): void
    {
        $this->postJson('/cards', $this->words())->assertOk();
        $card = GreetingCard::sole();
        $this->getJson("/cards/{$card->slug}/activity")->assertOk()->assertJson(['fresh' => 0, 'opens' => 0]);
        GreetingCardReply::create(['greeting_card_id' => $card->id, 'visitor' => str_repeat('a', 64), 'reaction' => 'laugh', 'note' => 'Hahaha <b>']);
        $this->get('/pricing')->assertSee('new on your cards');
        $this->get('/cards')->assertSee('1 new');
        $answer = $this->getJson("/cards/{$card->slug}/activity")->assertOk()->assertJsonPath('fresh', 1);
        $this->assertStringContainsString('Hahaha &lt;b&gt;', $answer->json('html'));
        $this->getJson("/cards/{$card->slug}/activity")->assertJsonPath('fresh', 0);
        $this->get('/pricing')->assertDontSee('new on your cards');
        $this->flushSession();
        $this->getJson("/cards/{$card->slug}/activity")->assertNotFound();
        $this->postJson("/cards/{$card->slug}/alerts", ['email' => 'someone@example.com'])->assertNotFound();
    }

    public function test_senders_are_emailed_when_someone_answers(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $this->postJson('/cards', $this->words())->assertOk();
        $card = GreetingCard::sole();
        $this->postJson("/cards/{$card->slug}/alerts", ['email' => 'not an address'])->assertUnprocessable();
        $this->postJson("/cards/{$card->slug}/alerts", ['email' => 'sender@example.com'])->assertOk()->assertJson(['email' => 'sender@example.com']);
        $this->assertStringNotContainsString('sender@example.com', (string) DB::table('greeting_cards')->value('alert_email'));
        $this->get('/cards/' . $card->slug)->assertDontSee('sender@example.com');

        $this->flushSession();
        $this->withCredentials()->withCookie(config('session.cookie'), str_repeat('v', 40)); // The same reader each time.
        $this->postJson("/cards/{$card->slug}/reply", ['reaction' => 'love'])->assertNoContent();
        $this->postJson("/cards/{$card->slug}/reply", ['reaction' => 'laugh'])->assertNoContent();
        $this->postJson("/cards/{$card->slug}/reply", ['reaction' => 'laugh', 'note' => 'Secret words'])->assertNoContent();
        $this->postJson("/cards/{$card->slug}/reply", ['reaction' => 'party'])->assertNoContent();
        $this->assertSame('Secret words', GreetingCardReply::sole()->note);
        // One for the reaction and one for the words. Changing the reaction sends nothing.
        \Illuminate\Support\Facades\Mail::assertSentCount(2);
        $mail = \Illuminate\Support\Facades\Mail::sent(\App\Mail\CardReplyEmail::class)->last();
        $this->assertTrue($mail->hasTo('sender@example.com'));
        $html = $mail->render();
        $this->assertStringNotContainsString('Secret words', $html);
        $this->assertStringContainsString('wrote you a few words', $html);

        preg_match('~href="[^"]*?(/cards/\w+/answers\?signature=\w+)"~', $html, $link);
        $this->get($link[1])->assertOk()->assertSee('Secret words')->assertDontSee('Edit');
        $this->get("/cards/{$card->slug}/answers")->assertForbidden();
        $stop = \Illuminate\Support\Facades\URL::signedRoute('cards.quiet', $card->slug, null, false);
        $this->post("/cards/{$card->slug}/quiet")->assertForbidden();
        $this->post($stop)->assertRedirect();
        $this->assertNull(\App\Services\CardAlerts::address($card->fresh()));
    }

    public function test_members_get_the_words_by_email_unless_they_are_watching(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $user = User::factory()->create(['email_verified_at' => now()]);
        $card = $this->card();
        $card->forceFill(['user_id' => $user->id])->save();
        $this->postJson("/cards/{$card->slug}/reply", ['reaction' => 'love', 'note' => 'From the heart'])->assertNoContent();
        $mail = \Illuminate\Support\Facades\Mail::sent(\App\Mail\CardReplyEmail::class)->sole();
        $this->assertTrue($mail->hasTo($user->email));
        $this->assertStringContainsString('From the heart', $mail->render());

        \Illuminate\Support\Facades\Cache::put(\App\Services\CardAlerts::watching($card), true, 40);
        $this->flushSession();
        $this->postJson("/cards/{$card->slug}/reply", ['reaction' => 'party'])->assertNoContent();
        \Illuminate\Support\Facades\Mail::assertSentCount(1);
    }

    public function test_opening_and_answering_never_asks_for_an_account(): void
    {
        config(['account_security.enforce_verified' => true]);
        foreach (array_keys(config('cards.scenes')) as $i => $scene) {
            $card = $this->card(['scene' => $scene, 'colour' => array_keys(config('cards.colours'))[$i % 7]]);
            $page = $this->get('/cards/' . $card->slug)->assertOk()->assertSee('A very private wish.')->assertDontSee('Create a free account')->assertDontSee(route('register'), false)->assertDontSee(route('login'), false);
            $this->assertStringContainsString('--paper-c:' . $card->look()['paper'], $page->getContent());
            $this->postJson("/cards/{$card->slug}/opened")->assertNoContent();
            $this->postJson("/cards/{$card->slug}/reply", ['reaction' => 'love', 'note' => 'Thank you'])->assertNoContent();
            if ($i === 0) {
                $this->postJson("/cards/{$card->slug}/report", ['reason' => 'other'])->assertNoContent();
            }
            $this->get("/cards/{$card->slug}/cover.jpg")->assertOk();
            $this->assertFileExists(public_path("images/cards/$scene-tall.jpg"));
        }
        $this->assertGuest();
    }

    public function test_chosen_colours_are_kept_and_checked(): void
    {
        $this->postJson('/cards', $this->words(['colour' => 'neon']))->assertUnprocessable();
        $this->postJson('/cards', $this->words(['colour' => 'emerald', 'scene' => 'sunrise']))->assertOk();
        $look = GreetingCard::sole()->look();
        $this->assertSame(config('cards.colours.emerald.paper'), $look['paper']);
        $this->assertSame(config('cards.colours.emerald.day'), $look['name']);
        $this->assertSame(config('cards.scenes.sunrise.look'), GreetingCards::look('sunrise'));
    }
}
