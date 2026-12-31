<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\RecipeApprovalController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\FavouriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ReviewController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public pages
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/halal-guidelines', [HomeController::class, 'guidelines'])->name('guidelines');

Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');

/*
|--------------------------------------------------------------------------
| Authentication (login, register, logout, password reset) - Laravel UI
|--------------------------------------------------------------------------
*/
Auth::routes();

// After login Laravel UI redirects to /home: send admins to the dashboard and members to the home page
Route::get('/home', function () {
    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('home');
})->middleware('auth');

/*
|--------------------------------------------------------------------------
| Logged-in members (and admins)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Recipes (CRUD)
    Route::get('/recipes/create', [RecipeController::class, 'create'])->name('recipes.create');
    Route::post('/recipes', [RecipeController::class, 'store'])->name('recipes.store');
    Route::get('/recipes/{recipe}/edit', [RecipeController::class, 'edit'])->name('recipes.edit');
    Route::put('/recipes/{recipe}', [RecipeController::class, 'update'])->name('recipes.update');
    Route::delete('/recipes/{recipe}', [RecipeController::class, 'destroy'])->name('recipes.destroy');
    Route::get('/my-recipes', [RecipeController::class, 'mine'])->name('recipes.mine');

    // Reviews
    Route::post('/recipes/{recipe}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Favourites
    Route::get('/favourites', [FavouriteController::class, 'index'])->name('favourites.index');
    Route::post('/recipes/{recipe}/favourite', [FavouriteController::class, 'toggle'])->name('favourites.toggle');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Must come AFTER /recipes/create so "create" is not treated as a recipe id
Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');

/*
|--------------------------------------------------------------------------
| Admin only
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/recipes', [RecipeApprovalController::class, 'index'])->name('recipes.index');
        Route::get('/recipes/pending', [RecipeApprovalController::class, 'pending'])->name('recipes.pending');
        Route::patch('/recipes/{recipe}/approve', [RecipeApprovalController::class, 'approve'])->name('recipes.approve');
        Route::patch('/recipes/{recipe}/reject', [RecipeApprovalController::class, 'reject'])->name('recipes.reject');

        Route::resource('categories', CategoryController::class)->except(['show', 'create']);

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
