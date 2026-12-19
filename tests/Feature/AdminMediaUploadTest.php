<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminMediaUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_page_upload_saves_pdf_and_image_paths_and_files(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $image = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/rXcAAAAASUVORK5CYII=');

        $this->actingAs($admin)->post(route('admin.pages.store'), [
            'menu' => 'about',
            'title' => 'Admission information',
            'title_en' => 'Admission information',
            'slug' => 'admission-information',
            'is_file' => '1',
            'body' => '<p>Admission details.</p>',
            'file_path' => UploadedFile::fake()->createWithContent('admission.pdf', "%PDF-1.4\n%%EOF"),
            'image_path' => UploadedFile::fake()->createWithContent('campus.png', $image),
            'sort_order' => '0',
            'is_published' => '1',
        ])->assertRedirect(route('admin.pages.index'));

        $page = Page::query()->where('slug', 'admission-information')->firstOrFail();

        $this->assertDatabaseHas('pages', [
            'id' => $page->id,
            'file_path' => $page->file_path,
            'image_path' => $page->image_path,
        ]);
        Storage::disk('public')->assertExists($page->file_path);
        Storage::disk('public')->assertExists($page->image_path);
    }

    public function test_admin_upload_form_uses_multipart_encoding(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.pages.create'))
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('type="file"', false);
    }
}
