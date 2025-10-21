<?php

use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Api\BookApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\BorrowApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public API routes
Route::get('/', [ApiController::class, 'index']);
Route::get('/stats', [ApiController::class, 'stats']);

// Books API
Route::get('/books', [BookApiController::class, 'index']);
Route::get('/books/{id}', [BookApiController::class, 'show']);
Route::get('/books/featured', [BookApiController::class, 'featured']);
Route::get('/categories', [BookApiController::class, 'categories']);

// Authentication API
Route::post('/auth/login', [AuthApiController::class, 'login']);
Route::post('/auth/register', [AuthApiController::class, 'register']);

// Reviews API (sử dụng web authentication)
Route::post('/reviews', [\App\Http\Controllers\ReviewController::class, 'createReview'])->middleware('web');
Route::get('/books/{bookId}/reviews', [\App\Http\Controllers\ReviewController::class, 'getBookReviews']);

// Favorites API (sử dụng web authentication)
Route::post('/favorites/toggle', [\App\Http\Controllers\Api\BookApiController::class, 'toggleFavorite'])->middleware('web');

// Borrow API routes (public for mobile app)
Route::prefix('borrows')->group(function () {
    Route::get('/reader', [BorrowApiController::class, 'getReaderBorrows']);
    Route::get('/{id}', [BorrowApiController::class, 'getBorrowDetail']);
    Route::post('/{id}/extend', [BorrowApiController::class, 'extendBorrow']);
    Route::post('/{id}/return', [BorrowApiController::class, 'returnBook']);
    Route::get('/reader/stats', [BorrowApiController::class, 'getReaderStats']);
});

Route::get('/books/available', [BorrowApiController::class, 'getAvailableBooks']);

// Protected API routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/user', [AuthApiController::class, 'user']);
    Route::post('/auth/logout', [AuthApiController::class, 'logout']);
    Route::get('/auth/reader-profile', [AuthApiController::class, 'readerProfile']);
    
    // Admin only borrow operations
    Route::post('/borrows', [BorrowApiController::class, 'createBorrow'])->middleware('admin');
    
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
