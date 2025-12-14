
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login'])->name('auth.login');

Route::middleware('auth:api-user')->group(function () {
    Route::group(['prefix' => 'members', 'as' => 'members.'], function () {
        Route::get('/', [MemberController::class, 'index'])->name('index');
        Route::post('store', [MemberController::class, 'store'])->name('store');
        Route::get('{id}', [MemberController::class, 'show'])->name('show');
        Route::post('edit/{id}', [MemberController::class, 'edit'])->name('edit');
        Route::delete('{id}', [MemberController::class, 'destroy'])->name('delete');
    });

    Route::group(['prefix' => 'books', 'as' => 'books.'], function () {
        Route::get('/', [BookController::class, 'index'])->name('index');
        Route::post('store', [BookController::class, 'store'])->name('store');
        Route::get('{id}', [BookController::class, 'show'])->name('show');
        Route::post('edit/{id}', [BookController::class, 'edit'])->name('edit');
        Route::delete('{id}', [BookController::class, 'destroy'])->name('delete');
    });

    Route::group(['prefix' => 'authors', 'as' => 'authors.'], function () {
        Route::get('/', [AuthorController::class, 'index'])->name('index');
        Route::post('store', [AuthorController::class, 'store'])->name('store');
        Route::get('{id}', [AuthorController::class, 'show'])->name('show');
        Route::post('edit/{id}', [AuthorController::class, 'edit'])->name('edit');
        Route::delete('{id}', [AuthorController::class, 'destroy'])->name('delete');
    });
});
