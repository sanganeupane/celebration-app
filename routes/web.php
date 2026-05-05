<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderReuquestController;
use App\Http\Controllers\CelebrationsController;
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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [AdminController::class, 'dashboard'])->middleware('admin')->name('home');

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest routes (not logged in)
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminController::class, 'login']);
        Route::get('/register', [AdminController::class, 'showRegisterForm'])->name('register');
        Route::post('/register', [AdminController::class, 'register']);
    });

    // Authenticated admin routes
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
        
        // Profile routes
        Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
        Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');

        // Admin CRUD routes
        Route::get('/list', [AdminController::class, 'index'])->name('list');
        Route::get('/create', [AdminController::class, 'create'])->name('create');
        Route::post('/store', [AdminController::class, 'store'])->name('store');
        Route::get('/{admin}/edit', [AdminController::class, 'edit'])->name('edit');
        Route::put('/{admin}', [AdminController::class, 'update'])->name('update');
        Route::put('/{admin}/password', [AdminController::class, 'updatePassword'])->name('update.password');
        Route::delete('/{admin}', [AdminController::class, 'destroy'])->name('destroy');
        Route::patch('/{admin}/toggle-status', [AdminController::class, 'toggleStatus'])->name('toggle.status');
    });
});

// Celebration Order Routes
Route::prefix('order')->name('order.')->middleware('admin')->group(function () {
    Route::get('/', [OrderReuquestController::class, 'index'])->name('index');
    Route::get('/trashed', [OrderReuquestController::class, 'trashed'])->name('trashed');
    Route::get('/create', [OrderReuquestController::class, 'create'])->name('create');
    Route::post('/store', [OrderReuquestController::class, 'store'])->name('store');
    Route::get('/{order}', [OrderReuquestController::class, 'show'])->name('show');
    Route::get('/{order}/edit', [OrderReuquestController::class, 'edit'])->name('edit');
    Route::put('/{order}', [OrderReuquestController::class, 'update'])->name('update');
    Route::delete('/{order}', [OrderReuquestController::class, 'destroy'])->name('destroy');
    Route::patch('/{order}/status', [OrderReuquestController::class, 'updateStatus'])->name('update.status');
    Route::post('/{id}/restore', [OrderReuquestController::class, 'restore'])->name('restore');
    Route::delete('/{id}/force-delete', [OrderReuquestController::class, 'forceDelete'])->name('force-delete');
    Route::get('/export/csv', [OrderReuquestController::class, 'export'])->name('export');
});

// Celebration Management Routes
Route::prefix('celebration')->name('celebration.')->middleware('admin')->group(function () {
    Route::get('/', [CelebrationsController::class, 'index'])->name('index');
    Route::get('/create', [CelebrationsController::class, 'create'])->name('create');
    Route::post('/store', [CelebrationsController::class, 'store'])->name('store');
    Route::get('/{celebration}', [CelebrationsController::class, 'show'])->name('show');
    Route::get('/{celebration}/edit', [CelebrationsController::class, 'edit'])->name('edit');
    Route::put('/{celebration}', [CelebrationsController::class, 'update'])->name('update');
    Route::delete('/{celebration}', [CelebrationsController::class, 'destroy'])->name('destroy');
    
    // Photo management
    Route::post('/{celebration}/photo/add', [CelebrationsController::class, 'addPhoto'])->name('photo.add');
    Route::delete('/photo/{photo}', [CelebrationsController::class, 'deletePhoto'])->name('photo.delete');
    
    // Message management
    Route::post('/{celebration}/message/add', [CelebrationsController::class, 'addMessage'])->name('message.add');
    Route::delete('/message/{message}', [CelebrationsController::class, 'deleteMessage'])->name('message.delete');
    
    // Get defaults
    Route::get('/defaults/{type}', [CelebrationsController::class, 'getDefaults'])->name('defaults');
});

// Public Celebration Routes (No middleware)
Route::prefix('c')->name('public.')->group(function () {
    Route::get('/{celebration:slug}', [CelebrationsController::class, 'publicShowBySlug'])->name('show');
    Route::get('/{slug}/edit', [CelebrationsController::class, 'publicEdit'])->name('edit');
    Route::put('/{slug}', [CelebrationsController::class, 'publicUpdate'])->name('update');    Route::post('/{slug}/unlock', [CelebrationsController::class, 'unlockCelebration'])->name('unlock');    Route::delete('/{slug}', [CelebrationsController::class, 'publicDestroy'])->name('destroy');
    Route::post('/{slug}/duplicate', [CelebrationsController::class, 'publicDuplicate'])->name('duplicate');
    Route::delete('/{slug}/photo/{photo}', [CelebrationsController::class, 'publicDeletePhoto'])->name('photo.delete');
});

// Public Celebration Type Routes
Route::prefix('celebrate')->name('celebrate.')->group(function () {
    Route::get('/{type}', [CelebrationsController::class, 'publicCreate'])->name('create');
    Route::post('/{type}', [CelebrationsController::class, 'publicStore'])->name('store');
    Route::get('/{type}/display', [CelebrationsController::class, 'publicDisplay'])->name('display');
    Route::get('/{type}/thank-you/{order}', [OrderReuquestController::class, 'thankYou'])->name('thank-you');
});
