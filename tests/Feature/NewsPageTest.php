<?php

namespace Tests\Feature;

use Tests\TestCase;

class NewsPageTest extends TestCase
{
    public function test_news_page_is_available(): void
    {
        $this->get('/news')
            ->assertOk()
            ->assertSee('Stories of craft')
            ->assertSee('Inside the workshop')
            ->assertSee(route('contact'));
    }
}
