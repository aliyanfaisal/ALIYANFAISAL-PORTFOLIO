<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpenSourcePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_are_listed_and_have_their_own_pages(): void
    {
        $this->get('/')->assertOk()->assertSee('Open Source I Build')->assertSee('Crewmind');
        $this->get('/open-source')->assertOk()->assertSee(route('open-source.show', 'crewmind'), false);
        $this->get('/open-source/crewmind')
            ->assertOk()
            ->assertSee('https://github.com/aliyanfaisal/crewmind', false)
            ->assertSee('Not available yet.')
            ->assertSee('images/open-source/crewmind-how-it-works.svg', false);
        $this->get('/open-source/notemind')
            ->assertOk()
            ->assertSee('claude plugin install notemind@notemind')
            ->assertSee('https://github.com/aliyanfaisal/notemind', false);
        $this->get('/open-source/nope')->assertNotFound();

        $this->assertStringContainsString(route('open-source.show', 'crewmind'), $this->get('/sitemap.xml')->getContent());
    }
}
