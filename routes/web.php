<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\StudentStatsController;
use App\Models\Notice;
use App\Models\Page;
use Illuminate\Support\Facades\Route;

/* ------------------- Uploaded files (fallback for missing storage:link) ------------------- */
// Normally the web server serves public/storage directly. If the symlink is missing
// (Windows, fresh clone, zip upload) this route serves the file from storage/app/public.
Route::get('/storage/{path}', function (string $path) {
    abort_if(str_contains($path, '..') || ! str_starts_with($path, 'uploads/'), 404);
    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    abort_unless($disk->exists($path), 404);

    return response()->file($disk->path($path), [
        'Cache-Control' => 'public, max-age=86400',
        'X-Content-Type-Options' => 'nosniff',
    ]);
})->where('path', '.*')->name('storage.fallback');

/* ---------------------------- Public website ---------------------------- */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/page/{page}', [PageController::class, 'show'])->name('pages.show');
Route::get('/notices', [NoticeController::class, 'index'])->name('notices.index');
Route::get('/notices/{notice}', [NoticeController::class, 'show'])->name('notices.show');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/people/{category}', [MemberController::class, 'index'])->name('members');
Route::get('/results', [ResultController::class, 'index'])->name('results');
Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance');
Route::get('/students', [StudentStatsController::class, 'index'])->name('students');
Route::get('/robots.txt', function () {
    return response(
        "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /login\nDisallow: /chat\nSitemap: ".rtrim(config('app.url'), '/').'/sitemap.xml'."\n",
        headers: ['Content-Type' => 'text/plain; charset=UTF-8'],
    );
});
Route::get('/sitemap.xml', function () {
    return response()->view('seo.sitemap', [
        'pages' => Page::where('is_published', true)->orderBy('slug')->get(['slug', 'updated_at']),
        'notices' => Notice::orderByDesc('notice_date')->get(['id', 'updated_at']),
    ])->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');

// AI assistant (Laravel AI SDK) - rate limited per visitor
Route::post('/chat', [ChatController::class, 'send'])->middleware('throttle:20,1')->name('chat.send');
Route::delete('/chat', [ChatController::class, 'reset'])->middleware('throttle:20,1')->name('chat.reset');

/* ------------------------------ Authentication ------------------------------ */
Route::get('/login', [LoginController::class, 'show'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware(['guest', 'throttle:login']);
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

/* ---------------------------------- Admin ---------------------------------- */
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::post('notices/generate', [Admin\NoticeController::class, 'generate'])
        ->middleware('throttle:15,1')->name('notices.generate');

    Route::resource('pages', Admin\PageController::class)->except('show');
    Route::resource('notices', Admin\NoticeController::class)->except('show');
    Route::resource('pictures', Admin\PictureController::class)->except('show');
    Route::resource('members', Admin\MemberController::class)->except('show');
    Route::resource('years', Admin\AcademicYearController::class)->except('show');
    Route::resource('results', Admin\ResultController::class)->except('show');
    Route::resource('attendance', Admin\AttendanceController::class)->except('show');
    Route::resource('students', Admin\StudentController::class)->except('show');
});
