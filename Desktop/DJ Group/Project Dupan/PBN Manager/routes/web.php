<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Auth::routes();

Route::group(['middleware' => 'auth'], function() {
    Route::get('/', function() {
        return redirect('dashboard');
    });

    Route::group(['prefix' => 'dashboard', 'as' => 'dashboard.'], function() {
        Route::get('/', [App\Http\Controllers\DashboardController::class, 'index'])->name('index');
    });

    Route::group(['prefix' => 'user', 'as' => 'user.'], function() {
        Route::get('/', [App\Http\Controllers\UserController::class, 'index'])->name('index');
        Route::get('create', [App\Http\Controllers\UserController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\UserController::class, 'store'])->name('store');
        Route::get('{user}/edit', [App\Http\Controllers\UserController::class, 'edit'])->name('edit');
        Route::put('{user}', [App\Http\Controllers\UserController::class, 'update'])->name('update');
        Route::delete('{user}', [App\Http\Controllers\UserController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix' => 'website', 'as' => 'website.'], function() {
        Route::get('/', [App\Http\Controllers\WebsiteController::class, 'index'])->name('index');
        Route::get('create', [App\Http\Controllers\WebsiteController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\WebsiteController::class, 'store'])->name('store');
        Route::get('{website}/edit', [App\Http\Controllers\WebsiteController::class, 'edit'])->name('edit');
        Route::put('{website}', [App\Http\Controllers\WebsiteController::class, 'update'])->name('update');
        Route::delete('{website}', [App\Http\Controllers\WebsiteController::class, 'destroy'])->name('destroy');

        Route::post('install-plugin', [App\Http\Controllers\WebsiteController::class, 'installPlugin'])->name('install-plugin');
        Route::post('activate-plugin', [App\Http\Controllers\WebsiteController::class, 'activatePlugin'])->name('activate-plugin');
        Route::post('install-activate-plugin', [App\Http\Controllers\WebsiteController::class, 'installActivatePlugin'])->name('install-activate-plugin');
        Route::post('deactivate-plugin', [App\Http\Controllers\WebsiteController::class, 'deactivatePlugin'])->name('deactivate-plugin');
        Route::post('delete-plugin', [App\Http\Controllers\WebsiteController::class, 'deletePlugin'])->name('delete-plugin');
        Route::post('deactivate-delete-plugin', [App\Http\Controllers\WebsiteController::class, 'deactivateDeletePlugin'])->name('deactivate-delete-plugin');
        Route::post('update-all-plugin', [App\Http\Controllers\WebsiteController::class, 'updateAllPlugin'])->name('update-all-plugin');

        Route::post('install-theme', [App\Http\Controllers\WebsiteController::class, 'installTheme'])->name('install-theme');
        Route::post('activate-theme', [App\Http\Controllers\WebsiteController::class, 'activateTheme'])->name('activate-theme');
        Route::post('install-activate-theme', [App\Http\Controllers\WebsiteController::class, 'installActivateTheme'])->name('install-activate-theme');
        Route::post('delete-theme', [App\Http\Controllers\WebsiteController::class, 'deleteTheme'])->name('delete-theme');
        Route::post('update-all-theme', [App\Http\Controllers\WebsiteController::class, 'updateAllTheme'])->name('update-all-theme');

        Route::post('push-post', [App\Http\Controllers\WebsiteController::class, 'pushPost'])->name('push-post');
        Route::post('delete-post', [App\Http\Controllers\WebsiteController::class, 'deletePost'])->name('delete-post');

        Route::post('push-widget', [App\Http\Controllers\WebsiteController::class, 'pushWidget'])->name('push-widget');
        Route::post('import-widget', [App\Http\Controllers\WebsiteController::class, 'importWidget'])->name('import-widget');

        Route::group(['prefix' => '{website}/user', 'as' => 'user.'], function() {
            Route::get('/', [App\Http\Controllers\WebsiteUserController::class, 'index'])->name('index');
            Route::get('create', [App\Http\Controllers\WebsiteUserController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\WebsiteUserController::class, 'store'])->name('store');
            Route::get('{user}/edit', [App\Http\Controllers\WebsiteUserController::class, 'edit'])->name('edit');
            Route::put('{user}', [App\Http\Controllers\WebsiteUserController::class, 'update'])->name('update');
            Route::delete('{user}', [App\Http\Controllers\WebsiteUserController::class, 'destroy'])->name('destroy');
            Route::get('sync', [App\Http\Controllers\WebsiteUserController::class, 'sync'])->name('sync');
        });

        Route::group(['prefix' => '{website}/post', 'as' => 'post.'], function() {
            Route::get('/', [App\Http\Controllers\WebsitePostController::class, 'index'])->name('index');
            Route::get('create', [App\Http\Controllers\WebsitePostController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\WebsitePostController::class, 'store'])->name('store');
            Route::get('{post}/edit', [App\Http\Controllers\WebsitePostController::class, 'edit'])->name('edit');
            Route::put('{post}', [App\Http\Controllers\WebsitePostController::class, 'update'])->name('update');
            Route::delete('{post}', [App\Http\Controllers\WebsitePostController::class, 'destroy'])->name('destroy');
            Route::get('sync', [App\Http\Controllers\WebsitePostController::class, 'sync'])->name('sync');
        });

        Route::group(['prefix' => '{website}/option', 'as' => 'option.'], function() {
            Route::get('/', [App\Http\Controllers\WebsiteOptionController::class, 'index'])->name('index');
            Route::post('/', [App\Http\Controllers\WebsiteOptionController::class, 'store'])->name('store');
        });
    });

    Route::group(['prefix' => 'post', 'as' => 'post.'], function() {
        Route::get('/', [App\Http\Controllers\PostController::class, 'index'])->name('index');
        Route::get('create', [App\Http\Controllers\PostController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\PostController::class, 'store'])->name('store');
        Route::get('{post}/edit', [App\Http\Controllers\PostController::class, 'edit'])->name('edit');
        Route::put('{post}', [App\Http\Controllers\PostController::class, 'update'])->name('update');
        Route::delete('{post}', [App\Http\Controllers\PostController::class, 'destroy'])->name('destroy');
        Route::post('push', [App\Http\Controllers\PostController::class, 'push'])->name('push');

        Route::get('category', [App\Http\Controllers\PostController::class, 'category'])->name('category');
        Route::get('tag', [App\Http\Controllers\PostController::class, 'tag'])->name('tag');
    });

    Route::group(['prefix' => 'widget', 'as' => 'widget.'], function() {
        Route::get('/', [App\Http\Controllers\WidgetController::class, 'index'])->name('index');
        Route::get('create', [App\Http\Controllers\WidgetController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\WidgetController::class, 'store'])->name('store');
        Route::get('{widget}/edit', [App\Http\Controllers\WidgetController::class, 'edit'])->name('edit');
        Route::put('{widget}', [App\Http\Controllers\WidgetController::class, 'update'])->name('update');
        Route::delete('{widget}', [App\Http\Controllers\WidgetController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix' => 'plugin', 'as' => 'plugin.'], function() {
        Route::get('/', [App\Http\Controllers\PluginController::class, 'index'])->name('index');
        Route::get('create', [App\Http\Controllers\PluginController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\PluginController::class, 'store'])->name('store');
        Route::get('{plugin}/edit', [App\Http\Controllers\PluginController::class, 'edit'])->name('edit');
        Route::put('{plugin}', [App\Http\Controllers\PluginController::class, 'update'])->name('update');
        Route::delete('{plugin}', [App\Http\Controllers\PluginController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix' => 'theme', 'as' => 'theme.'], function() {
        Route::get('/', [App\Http\Controllers\ThemeController::class, 'index'])->name('index');
        Route::get('create', [App\Http\Controllers\ThemeController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\ThemeController::class, 'store'])->name('store');
        Route::get('{theme}/edit', [App\Http\Controllers\ThemeController::class, 'edit'])->name('edit');
        Route::put('{theme}', [App\Http\Controllers\ThemeController::class, 'update'])->name('update');
        Route::delete('{theme}', [App\Http\Controllers\ThemeController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix' => 'scheduler', 'as' => 'scheduler.'], function() {
        Route::get('/', [App\Http\Controllers\SchedulerController::class, 'index'])->name('index');
        Route::get('create', [App\Http\Controllers\SchedulerController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\SchedulerController::class, 'store'])->name('store');
        Route::get('{scheduler}/edit', [App\Http\Controllers\SchedulerController::class, 'edit'])->name('edit');
        Route::put('{scheduler}', [App\Http\Controllers\SchedulerController::class, 'update'])->name('update');
        Route::delete('{scheduler}', [App\Http\Controllers\SchedulerController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix' => 'wordpress-api', 'as' => 'wordpress-api.'], function() {
        Route::get('plugin', [App\Http\Controllers\WordpressApiController::class, 'plugin'])->name('plugin');
    });

    Route::group(['prefix' => 'ajax', 'as' => 'ajax.'], function() {
        Route::get('/', [App\Http\Controllers\AjaxController::class, 'post'])->name('post');
        Route::get('website', [App\Http\Controllers\AjaxController::class, 'website'])->name('website');
        Route::get('taxonomy', [App\Http\Controllers\AjaxController::class, 'taxonomy'])->name('taxonomy');
        Route::post('slug', [App\Http\Controllers\AjaxController::class, 'slug'])->name('slug');
        Route::post('wp-post', [App\Http\Controllers\AjaxController::class, 'wpPost'])->name('wp-post');
    });

    Route::group(['prefix' => 'task', 'as' => 'task.'], function() {
        Route::get('/', [App\Http\Controllers\TaskController::class, 'index'])->name('index');
        Route::get('mark-all-read', [App\Http\Controllers\TaskController::class, 'markAllRead'])->name('mark-all-read');
        Route::get('{task}', [App\Http\Controllers\TaskController::class, 'show'])->name('show');
    });

    Route::group(['prefix' => 'info-plugin', 'as' => 'info-plugin.'], function() {
        Route::get('/', [App\Http\Controllers\InfoPluginController::class, 'index'])->name('index');
        Route::post('/', [App\Http\Controllers\InfoPluginController::class, 'store'])->name('store');
    });
    Route::group(['prefix' => 'keywords', 'as' => 'keywords.'], function() {
        Route::get('/', [App\Http\Controllers\KeywordsController::class, 'index'])->name('index');
        Route::get('create', [App\Http\Controllers\KeywordsController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\KeywordsController::class, 'store'])->name('store');
        Route::get('{keyword}/edit', [App\Http\Controllers\KeywordsController::class, 'edit'])->name('edit');
        Route::put('{keyword}', [App\Http\Controllers\KeywordsController::class, 'update'])->name('update');
        Route::delete('{keyword}', [App\Http\Controllers\KeywordsController::class, 'destroy'])->name('destroy');
    });
});
