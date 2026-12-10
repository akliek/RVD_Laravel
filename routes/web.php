<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SessionsController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Lab 6: the home page is a Blade view (the React/Inertia bundle is no longer built)
Route::view('/', 'welcome')->name('home');

// Lab 6: simple route used to practise the run-fail-fix testing cycle
Route::get('/ping', fn () => 'Tasks App');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';

// Exercise 1: static page using a shared layout component
Route::view('/about', 'about');

// Exercise 2: form submission with CSRF protection and session storage
Route::get('/notes', function () {
    $notes = session()->get('notes');

    return view('notes', ['notes' => $notes ?? []]);
});

Route::post('/notes', function () {
    $note = request('note');
    session()->push('notes', $note);

    return redirect('/notes');
});

// Lab 4: registration, login and logout (Fortify's own routes are disabled)
Route::get('/register', [RegisteredUserController::class, 'create'])->middleware('guest');
Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('guest');

Route::get('/login', [SessionsController::class, 'create'])->name('login')->middleware('guest');
Route::post('/login', [SessionsController::class, 'store'])->middleware('guest');

// Lab 2 + Lab 4 + Lab 5: Task resource, available only to logged-in users
Route::middleware('auth')->group(function () {
    Route::delete('/logout', [SessionsController::class, 'destroy']);

    // Lab 5: admin area protected by the view-admin gate (non-admins get 404)
    Route::view('/admin', 'admin')->can('view-admin');

    // Lab 5: authorization is done inside TaskController with Gate::authorize()
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::get('/tasks/create', [TaskController::class, 'create']);
    Route::post('/tasks', [TaskController::class, 'store']);
    Route::get('/tasks/{task}', [TaskController::class, 'show']);
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit']);
    Route::patch('/tasks/{task}', [TaskController::class, 'update']);
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);
});

// Lab 3: page with a showcase of Tailwind CSS / daisyUI components
Route::view('/ui', 'ui');
