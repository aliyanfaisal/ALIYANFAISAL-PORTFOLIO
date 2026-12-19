<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpenSourcePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_crewmind_is_listed_and_has_its_own_page(): void
    {
        $this->get('/')->assertOk()->assertSee('Open Source I Build')->assertSee('Crewmind');
        $this->get('/open-source')->assertOk()->assertSee(route('open-source.show', 'crewmind'), false);
        $this->get('/open-source/crewmind')
            ->assertOk()
            ->assertSee('https://github.com/aliyanfaisal/crewmind', false)
            ->assertSee('Not available yet.');
        $this->get('/open-source/nope')->assertNotFound();

        $this->assertStringContainsString(route('open-source.show', 'crewmind'), $this->get('/sitemap.xml')->getContent());
    }
}
