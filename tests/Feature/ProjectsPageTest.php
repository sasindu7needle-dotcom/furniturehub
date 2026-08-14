<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProjectsPageTest extends TestCase
{
    public function test_projects_page_is_available(): void
    {
        $this->get('/projects')
            ->assertOk()
            ->assertSee('Spaces shaped by')
            ->assertSee('The Courtyard Retreat')
            ->assertSee(route('contact'));
    }
}
