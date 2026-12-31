<?php

namespace Tests\Feature\Admin;

use App\SiteText;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SiteTextControllerTest extends TestCase
{
    use RefreshDatabase;

    private function user(): User
    {
        return User::create([
            'name'     => 'Edith',
            'email'    => 'edith@bijedith.nl',
            'password' => 'irrelevant-for-these-tests',
        ]);
    }

    private function texts(array $changes = []): array
    {
        return array_merge(array_map(fn (array $text) => $text['default'], config('texts')), $changes);
    }

    public function testGuestCannotViewOrUpdateTexts()
    {
        $this->get('/admin/texts')->assertRedirect('/login');
        $this->put('/admin/texts', $this->texts(['home_title' => 'Gewijzigd']))->assertRedirect('/login');

        $this->assertDatabaseCount('site_texts', 0);
    }

    public function testPagesShowDefaultTextsWhenNothingIsEdited()
    {
        $this->get('/')
            ->assertSee(config('texts.home_title.default'))
            ->assertSee('Gun je voeten de zorg die ze verdienen')
            ->assertSee(config('texts.capacity_notice.default'))
            ->assertSee(config('texts.footer_description.default'));
        $this->get('/behandelingen')
            ->assertSee(config('texts.treatments_intro.default'))
            ->assertSee('<li>Knip de nagels recht af.</li>', false)
            ->assertSee('<li>Koop nieuwe schoenen bij voorkeur in de namiddag.</li>', false);
        $this->get('/spa-arrangementen')->assertSee(config('texts.spa_intro.default'));
        $this->get('/tarieven')->assertSee(config('texts.prices_intro.default'));
        $this->get('/contact')->assertSee(config('texts.contact_description.default'));
    }

    public function testPagesShowDefaultTextsWhenTheTableIsMissing()
    {
        Schema::drop('site_texts');

        $this->get('/')->assertOk()->assertSee(config('texts.home_title.default'));
    }

    public function testEditFormListsEveryText()
    {
        $response = $this->actingAs($this->user())->get('/admin/texts')->assertOk();

        foreach (config('texts') as $key => $text) {
            $response->assertSee($text['label'])->assertSee("name=\"{$key}\"", false);
        }
    }

    public function testEditedTextsAppearOnTheSite()
    {
        $this->actingAs($this->user())->put('/admin/texts', $this->texts([
            'home_title'     => 'Hallo allemaal',
            'home_intro'     => "Eerste alinea.\r\n\r\nTweede alinea.",
            'general_advice' => "Eerste advies.\r\nTweede advies.",
        ]))->assertRedirect(route('admin.texts.edit'))->assertSessionHas('success');

        $this->get('/')
            ->assertSee('Hallo allemaal')
            ->assertSee('>Eerste alinea.</p>', false)
            ->assertSee('>Tweede alinea.</p>', false)
            ->assertDontSee(config('texts.home_title.default'));
        $this->get('/behandelingen')
            ->assertSee('<li>Eerste advies.</li>', false)
            ->assertSee('<li>Tweede advies.</li>', false);
    }

    public function testEmptyCapacityNoticeIsHiddenOnEveryPage()
    {
        $this->actingAs($this->user())
            ->put('/admin/texts', $this->texts(['capacity_notice' => '']))
            ->assertSessionHasNoErrors();

        foreach (['/', '/tarieven', '/contact'] as $page) {
            $this->get($page)->assertOk()->assertDontSee('bg-amber-50 px-4 py-3 text-base leading-relaxed', false);
        }
    }

    public function testRequiredTextCannotBeEmpty()
    {
        $this->actingAs($this->user())
            ->put('/admin/texts', $this->texts(['home_title' => '']))
            ->assertSessionHasErrors(['home_title']);

        $this->assertDatabaseCount('site_texts', 0);
    }

    public function testHtmlInTextsIsEscaped()
    {
        SiteText::create(['key' => 'home_title', 'value' => '<script>alert(1)</script>']);

        $this->get('/')
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
