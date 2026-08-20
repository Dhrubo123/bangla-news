<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicNewsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_news_routes_render_and_sports_content_is_available(): void
    {
        $this->get('/')->assertOk()->assertSee('sports-1');
        $this->get('/category/sports')->assertOk()->assertSee('sports-1');
        $this->get('/news/sports-1')->assertOk();
        $this->get('/latest-news')->assertOk();
        $this->get('/popular-news')->assertOk();
        $this->get('/search?q=বাংলাদেশ')->assertOk();
        $this->get('/epaper')->assertOk();
        $this->get('/about')->assertOk();
        $this->get('/contact')->assertOk();
    }
}
