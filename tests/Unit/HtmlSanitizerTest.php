<?php

namespace Tests\Unit;

use App\Support\Html;
use PHPUnit\Framework\TestCase;

class HtmlSanitizerTest extends TestCase
{
    public function test_it_removes_active_content_and_unsafe_links(): void
    {
        $clean = Html::clean(
            '<p onclick="run()">Keep this</p><script>run()</script><a href="javascript:run()">link</a>',
        );

        $this->assertIsString($clean);
        $this->assertStringContainsString('Keep this', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringNotContainsString('run()', $clean);
    }

    public function test_it_keeps_only_local_image_sources(): void
    {
        $clean = Html::clean('<img src="/storage/photo.jpg" alt="Photo"><img src="https://other.example/photo.jpg">');

        $this->assertIsString($clean);
        $this->assertStringContainsString('src="/storage/photo.jpg"', $clean);
        $this->assertStringNotContainsString('other.example', $clean);
    }
}
