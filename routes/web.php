<?php

use App\Actions\LoadBlogPosts;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::view('/about', 'about')->name('about');
Route::view('/coaching', 'coaching')->name('coaching');
Route::view('/newsletter', 'newsletter')->name('newsletter');

Route::prefix('blog')->name('blog.')->group(function (): void {
    $posts = app(LoadBlogPosts::class)->handle(resource_path('blog'));

    Route::view('/', 'blog.index', ['posts' => $posts])->name('index');

    foreach ($posts as $post) {
        Route::view($post->slug, 'blog.show', ['post' => $post])->name('posts.'.$post->slug);
    }
});

Route::view('/og-image', 'og-image')
    ->name('og-image')
    ->defaults('static_export', false);

Route::prefix('amazon-a-plus')->name('amazon-a-plus.')->group(function () {
    Route::view('/module-1', 'amazon-a-plus.module-1')
        ->name('module-1')
        ->defaults('static_export', false);

    Route::view('/module-2', 'amazon-a-plus.module-2')
        ->name('module-2')
        ->defaults('static_export', false);

    Route::view('/module-3', 'amazon-a-plus.module-3')
        ->name('module-3')
        ->defaults('static_export', false);

    Route::view('/module-4', 'amazon-a-plus.module-4')
        ->name('module-4')
        ->defaults('static_export', false);
});
