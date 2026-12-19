<?php

namespace Tests\Feature;

use App\Models\Notice;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load(): void
    {
        Page::create(['slug' => 'about-us', 'menu' => 'about', 'title' => 'এক নজরে', 'body' => '<p>x</p>']);
        $notice = Notice::create(['title' => 'Test', 'notice_date' => '2026-12-17']);

        $this->get('/')->assertOk();
        $this->get('/page/about-us')->assertOk();
        $this->get('/notices')->assertOk();
        $this->get("/notices/{$notice->id}")->assertOk();
        $this->get('/gallery')->assertOk();
        $this->get('/people/teacher')->assertOk();
        $this->get('/results')->assertOk();
        $this->get('/attendance')->assertOk();
        $this->get('/students')->assertOk();
    }

    public function test_admin_requires_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');

        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user)->get('/admin')->assertOk();
        $this->actingAs($user)->get('/admin/notices/create')->assertOk();
    }
}
