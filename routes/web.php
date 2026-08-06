<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});*/


  route::get('/',[WelcomeController::class,'index'])->name('welcome');


Route::middleware(['auth','verified'])->group(function(){
    route::get('/posts/create',[PostController::class,'create'])->name('posts.create');
    route::post('/posts',[PostController::class,'store'])->name('posts.store');
    route::get('/posts/{post}/edit',[PostController::class,'edit'])->name('posts.edit');
    route::put('/posts/create',[PostController::class,'update'])->name('posts.update');
    route::delete('/posts/{post}',[PostController::class,'destroy'])->name('posts.destroy');
    route::post('/posts/{post}/like',[PostController::class,'like'])->name('posts.like');
});

route::get('/posts/{post}',[PostController::class,'show'])->name('posts.show');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard', [
        'usersPosts'=> Auth::user()->posts()->with('author')->lastest()->get()
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
