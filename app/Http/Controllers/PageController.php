<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Support\Html;

class PageController extends Controller
{
    public function show(Page $page)
    {
        abort_unless($page->is_published, 404);

        return view('pages.show', [
            'page' => $page,
            'safeBody' => Html::clean($page->body),
        ]);
    }
}
