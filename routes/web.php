<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JournalismController; // User Journalism Controller
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\GuestController as AdminGuestController;
use App\Http\Controllers\Admin\AlbumController as AdminAlbumController;
use App\Http\Controllers\Admin\JournalismController as AdminJournalismController;
use App\Http\Controllers\Admin\AttachmentController as AdminAttachmentController;
use App\Http\Controllers\Admin\SongController as AdminSongController;
use App\Http\Controllers\Monitor\MonitorAuthController as MonitorAuthController;
use App\Http\Controllers\Monitor\MonitorGuestController as MonitorGuestController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/



Route::get('/biographical', [HomeController::class, 'biographical'])->name('biographical');
Route::get('/', [App\Http\Controllers\HomeController::class, 'main'])->name('main');

// Frontend Routes
Route::get('/main', [HomeController::class, 'index'])->name('home');
Route::get('/art-works', [HomeController::class, 'artWorks'])->name('art-works');



Route::get('/art-works/national', [HomeController::class, 'artWorksNational'])->name('art-works.national');
Route::get('/art-works/emotional', [HomeController::class, 'artWorksEmotional'])->name('art-works.emotional');
Route::get('/art-works/patriotic', [HomeController::class, 'artWorksPatriotic'])->name('art-works.patriotic');
Route::get('/art-works/heritage', [HomeController::class, 'artWorksHeritage'])->name('art-works.heritage');
Route::get('/art-works/kids', [HomeController::class, 'artWorksKids'])->name('art-works.kids');


Route::get('/album/{album}', [HomeController::class, 'album'])->name('album.show');

// Global Search Route
Route::get('/search', [HomeController::class, 'search'])->name('search');

// User Journalism Routes - Frontend (No conflicts with admin routes)
Route::get('/journalism/{type?}', [JournalismController::class, 'index'])
    ->name('journalism')
    ->where('type', 'arabic|local');

Route::get('/journalism-all', [JournalismController::class, 'all'])
    ->name('journalism.all');

Route::get('/journalism-search', [JournalismController::class, 'search'])
    ->name('journalism.search');

Route::get('/journalism-year/{year}', [JournalismController::class, 'byYear'])
    ->name('journalism.year')
    ->where('year', '[0-9]+');

Route::get('/journalism-article/{journalism}', [JournalismController::class, 'show'])
    ->name('journalism.show');

Route::get('/journalism-download/{journalism}', [JournalismController::class, 'download'])
    ->name('journalism.download');

// Legacy Journalism Routes (keeping for backward compatibility)
Route::get('/journalism-legacy', [HomeController::class, 'journalism'])->name('journalism.legacy');

// PUBLIC Attachments Routes
Route::prefix('attachments')->group(function () {
    Route::get('/', [HomeController::class, 'attachments'])->name('attachments');
    Route::get('/images', [HomeController::class, 'images'])->name('attachments.images');
    Route::get('/videos', [HomeController::class, 'videos'])->name('attachments.videos');
    Route::get('/search', [HomeController::class, 'searchAttachments'])->name('attachments.search');
    Route::get('/show/{attachment}', [HomeController::class, 'showAttachment'])->name('attachment.show');
});

// Visitors Routes
Route::get('/visitors', [HomeController::class, 'visitorsForm'])->name('visitors.form');
Route::post('/visitors', [HomeController::class, 'storeVisitor'])->name('visitors.store');

// Guest Routes (PUBLIC - only published messages)
Route::prefix('guests')->group(function () {
    Route::get('/search', [HomeController::class, 'searchGuests'])->name('guests.search');
    Route::get('/{id}', [HomeController::class, 'showGuest'])->name('guests.show');
});

// Basic login route for fallback (if needed)
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest routes (login form)
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    });

    // Protected admin routes
    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/dashboard/stats', [AdminController::class, 'getDashboardStats'])->name('dashboard.stats');
        Route::get('/dashboard/unread-messages', [AdminController::class, 'getUnreadMessagesCount'])->name('dashboard.unread');
        Route::get('/', [AdminController::class, 'dashboard']);

        // IMPORTANT: Bulk actions MUST come before individual guest routes to avoid conflicts
        // Guest Management - Bulk Actions
        Route::post('guests/bulk-delete', [AdminGuestController::class, 'bulkDelete'])->name('guests.bulkDelete');
        Route::post('guests/bulk-mark-as-read', [AdminGuestController::class, 'bulkMarkAsRead'])->name('guests.bulkMarkAsRead');
        Route::post('guests/bulk-publish', [AdminGuestController::class, 'bulkPublish'])->name('guests.bulkPublish');
        Route::post('guests/bulk-unpublish', [AdminGuestController::class, 'bulkUnpublish'])->name('guests.bulkUnpublish');

        // Guest Management - Individual Actions
        Route::prefix('guests')->name('guests.')->group(function () {
            // List and show
            Route::get('/', [AdminGuestController::class, 'index'])->name('index');
            Route::get('/{guest}', [AdminGuestController::class, 'show'])->name('show');

            // Delete
            Route::delete('/{guest}', [AdminGuestController::class, 'destroy'])->name('destroy');

            // Read status management
            Route::post('/{guest}/mark-as-read', [AdminGuestController::class, 'markAsRead'])->name('markAsRead');
            Route::post('/{guest}/mark-as-unread', [AdminGuestController::class, 'markAsUnread'])->name('markAsUnread');

            // Publishing management
            Route::post('/{guest}/publish', [AdminGuestController::class, 'publish'])->name('publish');
            Route::post('/{guest}/unpublish', [AdminGuestController::class, 'unpublish'])->name('unpublish');

            // Optional: Moderation dashboard
            Route::get('/moderation/dashboard', [AdminGuestController::class, 'moderationDashboard'])->name('moderation');
        });

        // Albums Management
        Route::prefix('albums')->name('albums.')->group(function () {
            Route::get('/', [AdminAlbumController::class, 'index'])->name('index');
            Route::get('/create', [AdminAlbumController::class, 'create'])->name('create');
            Route::post('/', [AdminAlbumController::class, 'store'])->name('store');
            Route::get('/{album}', [AdminAlbumController::class, 'show'])->name('show');
            Route::get('/{album}/edit', [AdminAlbumController::class, 'edit'])->name('edit');
            Route::put('/{album}', [AdminAlbumController::class, 'update'])->name('update');
            Route::delete('/{album}', [AdminAlbumController::class, 'destroy'])->name('destroy');

            // Add these additional album routes
            Route::patch('/{album}/toggle-active', [AdminAlbumController::class, 'toggleActive'])->name('toggleActive');
            Route::patch('/{album}/toggle-featured', [AdminAlbumController::class, 'toggleFeatured'])->name('toggleFeatured');
            Route::post('/bulk-action', [AdminAlbumController::class, 'bulkAction'])->name('bulkAction');


            // Song management routes for albums
            Route::get('albums/{album}/songs', [AdminSongController::class, 'index'])->name('albums.songs.index');
            Route::get('albums/{album}/songs/create', [AdminSongController::class, 'create'])->name('albums.songs.create');
            Route::post('albums/{album}/songs', [AdminSongController::class, 'store'])->name('albums.songs.store');
            Route::get('albums/{album}/songs/{song}/edit', [AdminSongController::class, 'edit'])->name('albums.songs.edit');
            Route::put('albums/{album}/songs/{song}', [AdminSongController::class, 'update'])->name('albums.songs.update');
            Route::delete('albums/{album}/songs/{song}', [AdminSongController::class, 'destroy'])->name('albums.songs.destroy');


            // Songs within albums
            Route::prefix('{album}/songs')->name('songs.')->group(function () {
                Route::get('/', [AdminSongController::class, 'index'])->name('index');
                Route::get('/create', [AdminSongController::class, 'create'])->name('create');
                Route::post('/', [AdminSongController::class, 'store'])->name('store');
                Route::get('/{song}/edit', [AdminSongController::class, 'edit'])->name('edit');
                Route::put('/{song}', [AdminSongController::class, 'update'])->name('update');
                Route::delete('/{song}', [AdminSongController::class, 'destroy'])->name('destroy');
            });
        });

        // Admin Journalism Management
        Route::prefix('journalism-admin')->name('journalism.')->group(function () {
            Route::get('/', [AdminJournalismController::class, 'index'])->name('index');
            Route::get('/create', [AdminJournalismController::class, 'create'])->name('create');
            Route::post('/', [AdminJournalismController::class, 'store'])->name('store');
            Route::get('/{journalism}', [AdminJournalismController::class, 'show'])->name('show');
            Route::get('/{journalism}/edit', [AdminJournalismController::class, 'edit'])->name('edit');
            Route::put('/{journalism}', [AdminJournalismController::class, 'update'])->name('update');
            Route::delete('/{journalism}', [AdminJournalismController::class, 'destroy'])->name('destroy');
        });

        // ADMIN Attachments Management
        Route::prefix('admin-attachments')->name('attachments.')->group(function () {
            Route::get('/', [AdminAttachmentController::class, 'index'])->name('index');
            Route::get('/create', [AdminAttachmentController::class, 'create'])->name('create');
            Route::post('/', [AdminAttachmentController::class, 'store'])->name('store');
            Route::get('/{attachment}', [AdminAttachmentController::class, 'show'])->name('show');
            Route::get('/{attachment}/edit', [AdminAttachmentController::class, 'edit'])->name('edit');
            Route::put('/{attachment}', [AdminAttachmentController::class, 'update'])->name('update');
            Route::delete('/{attachment}', [AdminAttachmentController::class, 'destroy'])->name('destroy');
        });

        // Additional admin features
        Route::get('/backup', [AdminController::class, 'backup'])->name('backup');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    });



    // Add these to your web.php routes
    Route::get('/api/album/{album}/songs', [HomeController::class, 'getAlbumSongs'])->name('api.album.songs');
    Route::get('/api/category/{category}/songs', [HomeController::class, 'getCategorySongs'])->name('api.category.songs');
    Route::get('/api/songs/search', [HomeController::class, 'searchSongs'])->name('api.songs.search');
    Route::get('/api/songs/random', [HomeController::class, 'getRandomSongs'])->name('api.songs.random');
    Route::get('/api/song/{song}', [HomeController::class, 'getSong'])->name('api.song.show');
});


Route::prefix('monitor')->name('monitor.')->group(function () {
    // Guest routes (login form)
    Route::middleware('guest:monitor')->group(function () {
        Route::get('/login', [MonitorAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [MonitorAuthController::class, 'login'])->name('login.submit');
    });

    // Protected monitor routes
    Route::middleware(['auth:monitor', 'monitor.auth'])->group(function () {
        Route::post('/logout', [MonitorAuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('/dashboard', [MonitorGuestController::class, 'statistics'])->name('dashboard');
        Route::get('/', [MonitorGuestController::class, 'statistics']);

        // IMPORTANT: Bulk actions MUST come before individual guest routes to avoid conflicts
        // Guest Management - Bulk Actions (Same as Admin)
        Route::post('/guests/bulk/delete', [MonitorGuestController::class, 'bulkDelete'])->name('guests.bulk.delete');
        Route::post('/guests/bulk/mark-as-read', [MonitorGuestController::class, 'bulkMarkAsRead'])->name('guests.bulk.mark-read');
        Route::post('/guests/bulk/publish', [MonitorGuestController::class, 'bulkPublish'])->name('guests.bulk.publish');
        Route::post('/guests/bulk/unpublish', [MonitorGuestController::class, 'bulkUnpublish'])->name('guests.bulk.unpublish');

        Route::get('/guests/export', [MonitorGuestController::class, 'export'])->name('guests.export');

        // Dashboard and moderation routes
        Route::get('/dashboard', [MonitorGuestController::class, 'statistics'])->name('dashboard');
        Route::get('/guests/moderation/dashboard', [MonitorGuestController::class, 'moderationDashboard'])->name('guests.moderation');

        // Guest Management - Individual Actions (Same as Admin)
        Route::prefix('guests')->name('guests.')->group(function () {
            // List and show
            Route::get('/', [MonitorGuestController::class, 'index'])->name('index');
            Route::get('/export', [MonitorGuestController::class, 'export'])->name('export');
            Route::get('/{guest}', [MonitorGuestController::class, 'show'])->name('show');

            // Delete (Monitor can delete)
            Route::delete('/{guest}', [MonitorGuestController::class, 'destroy'])->name('destroy');

            // Read status management (Monitor can do this)
            Route::post('/{guest}/mark-as-read', [MonitorGuestController::class, 'markAsRead'])->name('markAsRead');
            Route::post('/{guest}/mark-as-unread', [MonitorGuestController::class, 'markAsUnread'])->name('markAsUnread');

            // Publishing management (Monitor can do this)
            Route::post('/{guest}/publish', [MonitorGuestController::class, 'publish'])->name('publish');
            Route::post('/{guest}/unpublish', [MonitorGuestController::class, 'unpublish'])->name('unpublish');

            // Moderation dashboard (Monitor can access)
            Route::get('/moderation/dashboard', [MonitorGuestController::class, 'moderationDashboard'])->name('moderation');
        });
    });
});
