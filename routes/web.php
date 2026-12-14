<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\InformationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SchoolController;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\School;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;

Route::get('/test-email', function () {

    Mail::raw('Ini email test dari Smart Integrated Library System', function ($message) {
        $message->to('dafiqmahfuz6@gmail.com')
                ->subject('SMTP Laravel Berhasil');
    });

    return 'Email berhasil dikirim';
});

Route::get('/test-auto-cancel', function () {

    Artisan::call('library:auto-cancel');

    return nl2br(Artisan::output());

});


Route::get('/test-late', function(){

    Artisan::call('library:late-reminder');

    return nl2br(Artisan::output());

});

Route::get('/test-reminder', function () {

    Artisan::call('library:due-reminder');

    return 'Reminder Sent';

});
/*
|--------------------------------------------------------------------------
| Public Route
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $school = School::first();
    return view('welcome', compact('school'));
});


Route::get('/storage/{path}', function ($path) {
    // Mencari file asli di dalam folder rahasia storage
    $filePath = storage_path('app/public/' . $path);

    // Jika file tidak ditemukan, langsung return error 404
    if (!File::exists($filePath)) {
        abort(404);
    }

    // Ambil isi file dan tipe gambarnya (png, jpg, dll)
    $file = File::get($filePath);
    $type = File::mimeType($filePath);

    // Kirim file ke browser seolah-olah diakses langsung
    $response = Response::make($file, 200);
    $response->header("Content-Type", $type);

    return $response;
})->where('path', '.*');

Route::get('/paksa-clear-cache', function() {
    // 1. Bersihkan cache aplikasi bawaan Laravel secara native
    $files = [
        base_path('bootstrap/cache/config.php'),
        base_path('bootstrap/cache/routes-v7.php'),
        base_path('bootstrap/cache/services.php'),
        base_path('bootstrap/cache/packages.php')
    ];
    
    foreach ($files as $file) {
        if (file_exists($file)) {
            @unlink($file);
        }
    }

    // 2. Bersihkan cache internal OPcache (Fitur caching PHP di server hosting)
    if (function_exists('opcache_reset')) {
        opcache_reset();
    }

    return "Seluruh cache file dan OPcache server berhasil dibersihkan! Silakan cek Dashboard.";
});


/*
|--------------------------------------------------------------------------
| Localization Route
|--------------------------------------------------------------------------
*/

Route::middleware('web')->get('/lang/{locale}', function ($locale) {

    abort_unless(in_array($locale, ['id', 'en']), 404);

    session()->put('locale', $locale);
    session()->save();

    return redirect()->back();

})->name('lang.switch');
/*
|--------------------------------------------------------------------------
| Dashboard Redirect (ROLE BASED)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->get('/dashboard', function () {

    if (auth()->user()->role == 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if (auth()->user()->role == 'student') {
        return redirect()->route('user.dashboard');
    }

    if (auth()->user()->role == 'lecturer') {
        return redirect()->route('user.dashboard');
    }

    if (auth()->user()->role == 'staff') {
        return redirect()->route('user.dashboard');
    }

    abort(403);

})->name('dashboard');







/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        
        Route::get('/registration-requests/{registrationRequest}', [AdminController::class, 'showRegistrationRequest'])
            ->name('users.registration.show');

        Route::post('/registration-requests/{registrationRequest}/approve', [AdminController::class, 'approve'])
            ->name('users.registration.approve');
    
        Route::post('/registration-requests/{registrationRequest}/reject', [AdminController::class, 'rejectRegistration'])
            ->name('users.registration.reject');
        
        Route::get('/dashboard', [DashboardController::class,'index'])
            ->name('dashboard');

        // Users Management
        Route::get('/users', [AdminController::class,'indexUser'])
            ->name('users.index');

        Route::get('/users/create', [AdminController::class,'createUser'])
            ->name('users.create');

        Route::post('/users/store',[AdminController::class, 'storeUser'])
            ->name('users.store');

        Route::post('/admin/users/import/process', [AdminController::class, 'importPreview'])->name('users.import.process');

        Route::get('/admin/users/import/preview', [AdminController::class, 'showPreview'])->name('users.import.preview.show');

        Route::post('/admin/users/import/confirm', [AdminController::class, 'importConfirm'])->name('users.import.confirm');

        Route::post('/admin/users/import/confirm',[AdminController::class,'importConfirm'])
        ->name('users.import.confirm');

        Route::get('/admin/users/template/{role}',[AdminController::class, 'downloadTemplate'])
        ->name('users.template');

        Route::get('/users/{user}/edit', [AdminController::class,'editUser'])
            ->name('users.edit');

        Route::put('/users/{user}', [AdminController::class,'updateUser'])
            ->name('users.update');

        Route::delete('/users/{user}', [AdminController::class,'destroyUser'])
            ->name('users.destroy');

        // Borrowings Admin View
        Route::get('/borrowings/{borrowings}', [AdminController::class,'showBorrow'])
            ->name('borrowings.show');

        // Information Admin
        Route::get('/information', [InformationController::class,'index'])
            ->name('information.index');

        Route::get('/information/create', [AdminController::class,'createInfo'])
            ->name('information.create');

        Route::get('/school', [SchoolController::class,'edit'])
            ->name('school.edit');

        Route::put('/school', [SchoolController::class,'update'])
            ->name('school.update');

        Route::delete('/admin/review/{id}', [ReviewController::class,'destroy'])
            ->name('review.delete');

});


/*
|--------------------------------------------------------------------------
| USER DASHBOARD
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class,'index'])
            ->name('dashboard');

});


/*
|--------------------------------------------------------------------------
| SHARED AUTH FEATURES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    | FAQ
    */
    Route::get('/faq', function () {
        return view('user.faq.index');
    })->name('faq');

    /*
    | Profile
    */
    Route::get('/profile', [ProfileController::class,'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class,'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class,'destroy'])->name('profile.destroy');

    /*
    | Books
    */
    Route::resource('books', BookController::class);
    Route::post('/books/{id}/review',[ReviewController::class,'store'])->name('review.store');
    Route::get('/books/{book}/reviews',[ReviewController::class,'index'])->name('review.index');

    /*
    | Borrowing System
    */
    Route::post('/borrow/{book}', [BorrowingController::class,'requestUser'])
        ->middleware(['auth'])
        ->name('request.borrow');

    Route::delete('/borrow/{borrow}/cancel', [BorrowingController::class,'cancel'])
        ->name('borrow.cancel');

    Route::get('/borrowed-books', [BorrowingController::class,'active'])
        ->name('borrowed.index');

    Route::get('/borrowed-books/history', [BorrowingController::class,'history'])
        ->name('borrowed.history');

    Route::get('/borrowed-books/{id}', [BorrowingController::class,'show'])
        ->name('borrowed.show');

    Route::post('/approve/{borrowing}', [BorrowingController::class,'approve'])
        ->name('borrowed.approve');

    Route::post('/reject/{borrowing}', [BorrowingController::class,'reject'])
        ->name('borrowed.reject');

    Route::post('/returned/{borrowing}', [BorrowingController::class,'return'])
        ->name('borrowed.returned');

    Route::post('/borrowed/{borrowing}', [BorrowingController::class,'markBorrowed'])
        ->name('borrowed.markBorrowed');


    /*
    | Information (Announcement)
    */
    Route::get('/information/create', [InformationController::class,'create'])
        ->name('information.create');

    Route::post('/information', [InformationController::class,'store'])
        ->name('information.store');

    Route::get('/information/{id}', [DashboardController::class,'showInfo'])
        ->name('information.show');

    Route::get('/information/{id}/edit', [InformationController::class,'edit'])
        ->name('information.edit');

    Route::put('/information/{id}', [InformationController::class,'update'])
        ->name('information.update');

    Route::delete('/information/{id}', [InformationController::class,'destroy'])
        ->name('information.destroy');


});

require __DIR__.'/auth.php';