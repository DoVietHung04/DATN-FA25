<?php

use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicBookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReaderController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AdvancedReportController;
use App\Http\Controllers\AdvancedSearchController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/purchasable-books', [App\Http\Controllers\PurchasableBookController::class, 'index'])->name('purchasable-books.index');
Route::get('/purchasable-books/{id}', [App\Http\Controllers\PurchasableBookController::class, 'show'])->name('purchasable-books.show');
Route::get('/books', [PublicBookController::class, 'index'])->name('books.public');
Route::get('/books/{id}', [PublicBookController::class, 'show'])->name('books.show');
Route::post('/borrow-book', [HomeController::class, 'borrowBook'])->name('borrow.book')->middleware('auth');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

// Authentication Routes
Route::middleware('guest')->group(function () {
  Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
  Route::post('/login', [AuthController::class, 'login']);
  Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
  Route::post('/register', [AuthController::class, 'register']);
  Route::get('/register-reader', [App\Http\Controllers\ReaderRegistrationController::class, 'showRegistrationForm'])->name('register.reader.form');
  Route::post('/register-reader', [App\Http\Controllers\ReaderRegistrationController::class, 'register'])->name('register.reader');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
  Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
  Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

  // Resource routes
  Route::resource('categories', CategoryController::class)->middleware('permission:view-categories');
  Route::get('categories/{id}', [CategoryController::class, 'show'])->name('categories.show')->middleware('permission:view-categories');
  Route::get('categories-export', [CategoryController::class, 'export'])->name('categories.export')->middleware('permission:view-categories');
  Route::get('categories-print', [CategoryController::class, 'print'])->name('categories.print')->middleware('permission:view-categories');
  Route::get('categories-statistics', [CategoryController::class, 'statistics'])->name('categories.statistics')->middleware('permission:view-categories');
  Route::post('categories-bulk-action', [CategoryController::class, 'bulkAction'])->name('categories.bulk-action')->middleware('permission:edit-categories');
  Route::post('categories/{id}/move-books', [CategoryController::class, 'moveBooks'])->name('categories.move-books')->middleware('permission:edit-categories');
  Route::resource('authors', App\Http\Controllers\Admin\AuthorController::class)->middleware('permission:view-readers');
  Route::resource('books', BookController::class)->middleware('permission:view-books');
  Route::resource('purchasable-books', App\Http\Controllers\Admin\PurchasableBookController::class)->middleware('permission:view-books');
  Route::get('books-unified', [App\Http\Controllers\Admin\UnifiedBookController::class, 'index'])->name('books.unified')->middleware('permission:view-books');
  Route::resource('readers', ReaderController::class)->middleware('permission:view-readers');
  Route::get('readers/{id}/renew-card', [ReaderController::class, 'renewCard'])->name('readers.renew-card')->middleware('permission:edit-readers');
  Route::post('readers/{id}/suspend', [ReaderController::class, 'suspend'])->name('readers.suspend')->middleware('permission:edit-readers');
  Route::post('readers/{id}/activate', [ReaderController::class, 'activate'])->name('readers.activate')->middleware('permission:edit-readers');
  Route::get('readers-export', [ReaderController::class, 'export'])->name('readers.export')->middleware('permission:view-readers');
  Route::get('readers-print', [ReaderController::class, 'print'])->name('readers.print')->middleware('permission:view-readers');
  Route::get('readers-statistics', [ReaderController::class, 'statistics'])->name('readers.statistics')->middleware('permission:view-readers');
  Route::post('readers-bulk-action', [ReaderController::class, 'bulkAction'])->name('readers.bulk-action')->middleware('permission:edit-readers');
  Route::resource('borrows', BorrowController::class)->middleware('permission:view-borrows');
  Route::post('borrows/{id}/return', [BorrowController::class, 'return'])->name('borrows.return')->middleware('permission:return-books');
  Route::post('borrows/{id}/extend', [BorrowController::class, 'extend'])->name('borrows.extend')->middleware('permission:edit-borrows');
  Route::get('borrows-dashboard', [App\Http\Controllers\BorrowDashboardController::class, 'index'])->name('borrows.dashboard')->middleware('permission:view-borrows');
  Route::get('borrows-dashboard/export', [App\Http\Controllers\BorrowDashboardController::class, 'export'])->name('borrows.dashboard.export')->middleware('permission:view-reports');

  // Reports routes
  Route::get('reports', [ReportController::class, 'index'])->name('reports.index')->middleware('permission:view-reports');
  Route::get('reports/borrows', [ReportController::class, 'borrowsReport'])->name('reports.borrows')->middleware('permission:view-reports');
  Route::get('reports/readers', [ReportController::class, 'readersReport'])->name('reports.readers')->middleware('permission:view-reports');
  Route::get('reports/books', [ReportController::class, 'booksReport'])->name('reports.books')->middleware('permission:view-reports');

  // Reviews routes
  Route::resource('reviews', ReviewController::class)->middleware('permission:view-reviews');
  Route::post('comments', [CommentController::class, 'store'])->name('comments.store')->middleware('permission:create-reviews');
  Route::put('comments/{id}', [CommentController::class, 'update'])->name('comments.update')->middleware('permission:edit-reviews');
  Route::delete('comments/{id}', [CommentController::class, 'destroy'])->name('comments.destroy')->middleware('permission:delete-reviews');
  Route::post('comments/{id}/like', [CommentController::class, 'like'])->name('comments.like')->middleware('permission:view-reviews');
  Route::post('comments/{id}/approve', [CommentController::class, 'approve'])->name('comments.approve')->middleware('permission:approve-reviews');
  Route::post('comments/{id}/reject', [CommentController::class, 'reject'])->name('comments.reject')->middleware('permission:approve-reviews');

  // Fines routes
  Route::resource('fines', FineController::class)->middleware('permission:view-fines');
  Route::post('fines/{id}/mark-paid', [FineController::class, 'markAsPaid'])->name('fines.mark-paid')->middleware('permission:edit-fines');
  Route::post('fines/{id}/waive', [FineController::class, 'waive'])->name('fines.waive')->middleware('permission:waive-fines');
  Route::post('fines/create-late-returns', [FineController::class, 'createLateReturnFines'])->name('fines.create-late-returns')->middleware('permission:create-fines');
  Route::get('fines-report', [FineController::class, 'report'])->name('fines.report')->middleware('permission:view-reports');

  // Reservations routes
  Route::resource('reservations', ReservationController::class)->middleware('permission:view-reservations');
  Route::post('reservations/{id}/confirm', [ReservationController::class, 'confirm'])->name('reservations.confirm')->middleware('permission:confirm-reservations');
  Route::post('reservations/{id}/mark-ready', [ReservationController::class, 'markReady'])->name('reservations.mark-ready')->middleware('permission:confirm-reservations');
  Route::post('reservations/{id}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel')->middleware('permission:edit-reservations');

  // Advanced Reports routes
  Route::get('advanced-reports', [AdvancedReportController::class, 'index'])->name('advanced-reports.index')->middleware('permission:view-reports');
  Route::get('advanced-reports/create', [AdvancedReportController::class, 'create'])->name('advanced-reports.create')->middleware('permission:view-reports');
  Route::post('advanced-reports', [AdvancedReportController::class, 'store'])->name('advanced-reports.store')->middleware('permission:view-reports');
  Route::get('advanced-reports/{id}', [AdvancedReportController::class, 'show'])->name('advanced-reports.show')->middleware('permission:view-reports');
  Route::get('advanced-reports/{id}/generate', [AdvancedReportController::class, 'generate'])->name('advanced-reports.generate')->middleware('permission:view-reports');
  Route::delete('advanced-reports/{id}', [AdvancedReportController::class, 'destroy'])->name('advanced-reports.destroy')->middleware('permission:view-reports');

  // Advanced Search routes
  Route::get('advanced-search', [AdvancedSearchController::class, 'index'])->name('advanced-search.index')->middleware('permission:view-books');
  Route::get('search/books', [AdvancedSearchController::class, 'searchBooks'])->name('search.books')->middleware('permission:view-books');
  Route::get('search/readers', [AdvancedSearchController::class, 'searchReaders'])->name('search.readers')->middleware('permission:view-readers');
  Route::get('search/borrows', [AdvancedSearchController::class, 'searchBorrows'])->name('search.borrows')->middleware('permission:view-borrows');
  Route::get('search/global', [AdvancedSearchController::class, 'globalSearch'])->name('search.global')->middleware('permission:view-books');
  Route::get('search/suggestions', [AdvancedSearchController::class, 'getSuggestions'])->name('search.suggestions')->middleware('permission:view-books');

  // Autocomplete routes for borrow form
  Route::get('autocomplete/readers', [AdvancedSearchController::class, 'autocompleteReaders'])->name('autocomplete.readers')->middleware('permission:view-readers');
  Route::get('autocomplete/books', [AdvancedSearchController::class, 'autocompleteBooks'])->name('autocomplete.books')->middleware('permission:view-books');

  // Notification routes
  Route::get('notifications', [App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index')->middleware('permission:view-borrows');
  Route::post('notifications/send-reminders', [App\Http\Controllers\Admin\NotificationController::class, 'sendReminders'])->name('notifications.send-reminders')->middleware('permission:edit-borrows');
  Route::post('notifications/send-custom', [App\Http\Controllers\Admin\NotificationController::class, 'sendCustomReminder'])->name('notifications.send-custom')->middleware('permission:edit-borrows');

  // Inventory routes
  Route::resource('inventory', InventoryController::class)->middleware('permission:view-books');
  Route::post('inventory/{id}/transfer', [InventoryController::class, 'transfer'])->name('inventory.transfer')->middleware('permission:edit-books');
  Route::post('inventory/{id}/repair', [InventoryController::class, 'repair'])->name('inventory.repair')->middleware('permission:edit-books');
  Route::get('inventory-transactions', [InventoryController::class, 'transactions'])->name('inventory.transactions')->middleware('permission:view-books');
  Route::get('inventory-dashboard', [InventoryController::class, 'dashboard'])->name('inventory.dashboard')->middleware('permission:view-books');
  Route::post('inventory/scan-barcode', [InventoryController::class, 'scanBarcode'])->name('inventory.scan-barcode')->middleware('permission:view-books');
});

// Staff Routes
Route::prefix('staff')->name('staff.')->middleware(['auth', 'staff'])->group(function () {
  Route::get('/', [App\Http\Controllers\StaffDashboardController::class, 'index'])->name('dashboard');
  Route::get('/dashboard', [App\Http\Controllers\StaffDashboardController::class, 'index'])->name('dashboard.index');

  // Staff có thể quản lý sách, độc giả, mượn trả nhưng không thể xóa
  Route::resource('books', App\Http\Controllers\StaffBookController::class)->except(['destroy'])->middleware('permission:view-books');
  Route::resource('categories', CategoryController::class)->except(['destroy'])->middleware('permission:view-categories');
  Route::resource('readers', ReaderController::class)->except(['destroy'])->middleware('permission:view-readers');
  Route::get('readers/{id}/renew-card', [ReaderController::class, 'renewCard'])->name('readers.renew-card')->middleware('permission:edit-readers');
  Route::post('readers/{id}/suspend', [ReaderController::class, 'suspend'])->name('readers.suspend')->middleware('permission:edit-readers');
  Route::post('readers/{id}/activate', [ReaderController::class, 'activate'])->name('readers.activate')->middleware('permission:edit-readers');
  Route::get('readers-export', [ReaderController::class, 'export'])->name('readers.export')->middleware('permission:view-readers');
  Route::get('readers-print', [ReaderController::class, 'print'])->name('readers.print')->middleware('permission:view-readers');
  Route::get('readers-statistics', [ReaderController::class, 'statistics'])->name('readers.statistics')->middleware('permission:view-readers');
  Route::resource('borrows', BorrowController::class)->except(['destroy'])->middleware('permission:view-borrows');
  Route::post('borrows/{id}/return', [BorrowController::class, 'return'])->name('borrows.return')->middleware('permission:return-books');
  Route::post('borrows/{id}/extend', [BorrowController::class, 'extend'])->name('borrows.extend')->middleware('permission:edit-borrows');

  // Staff có thể xử lý đặt chỗ và phê duyệt đánh giá
  Route::resource('reservations', ReservationController::class)->except(['destroy'])->middleware('permission:view-reservations');
  Route::post('reservations/{id}/confirm', [ReservationController::class, 'confirm'])->name('reservations.confirm')->middleware('permission:confirm-reservations');
  Route::post('reservations/{id}/mark-ready', [ReservationController::class, 'markReady'])->name('reservations.mark-ready')->middleware('permission:confirm-reservations');

  Route::resource('reviews', ReviewController::class)->middleware('permission:view-reviews');
  Route::post('comments/{id}/approve', [CommentController::class, 'approve'])->name('comments.approve')->middleware('permission:approve-reviews');
  Route::post('comments/{id}/reject', [CommentController::class, 'reject'])->name('comments.reject')->middleware('permission:approve-reviews');

  // Staff có thể quản lý phạt nhưng không thể miễn phạt
  Route::resource('fines', FineController::class)->except(['destroy'])->middleware('permission:view-fines');
  Route::post('fines/{id}/mark-paid', [FineController::class, 'markAsPaid'])->name('fines.mark-paid')->middleware('permission:edit-fines');

  // Staff có thể xem báo cáo nhưng không thể xuất
  Route::get('reports', [ReportController::class, 'index'])->name('reports.index')->middleware('permission:view-reports');
  Route::get('reports/borrows', [ReportController::class, 'borrowsReport'])->name('reports.borrows')->middleware('permission:view-reports');
  Route::get('reports/readers', [ReportController::class, 'readersReport'])->name('reports.readers')->middleware('permission:view-reports');
  Route::get('reports/books', [ReportController::class, 'booksReport'])->name('reports.books')->middleware('permission:view-reports');

  // Staff có thể gửi thông báo
  Route::get('notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index')->middleware('permission:view-borrows');
  Route::post('notifications/send-reminders', [App\Http\Controllers\NotificationController::class, 'sendReminders'])->name('notifications.send-reminders')->middleware('permission:edit-borrows');
  Route::post('notifications/send-custom', [App\Http\Controllers\NotificationController::class, 'sendCustomReminder'])->name('notifications.send-custom')->middleware('permission:edit-borrows');


});
Route::middleware(['auth'])->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
  

    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('staffs', StaffController::class);
     Route::get('/staff/profile', [StaffController::class, 'profile'])->name('staff.profile');
      Route::get('/staff/index', [StaffController::class, 'index'])->name('staff.index');
      Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');
});
// Test route for file upload
Route::post('/test-upload', [BookController::class, 'testUpload']);
