<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Middleware\Admin;
use Illuminate\Support\Facades\Route;

Route::get('/index', function(){
    return view('index');
});
Route::get('/second', function(){
    return view('second');
});

Route::get('/', [MainController::class, 'showIndex'])->name('home');
Route::get('/array', [MainController::class, 'showArray'])->name('array'); 

Route::get('/array/shuffle', [MainController::class, 'shuffleArray'])->name('array.shuffle');

Route::get('/array/sort', [MainController::class, 'sortArray'])->name('array.sort');

Route::get('/array/filter', [MainController::class, 'filterArray'])->name('array.filter');

//admin
Route::middleware(Admin::class)->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.index');

    Route::patch('/admin/reports/{report}/status', [AdminController::class, 'updateStatus'])
        ->name('admin.reports.status');
});
Route::middleware('auth')->group(function () {
//

Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

Route::get('/reports/create', function(){return view('report.create');
})->name('reports.create');
Route::delete('/reports/{report}',[ReportController::class,'destroy'])->name('reports.destroy');
Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
Route::get('/reports/{report}/edit', [ReportController::class, 'edit'])->name('reports.show');

Route::put('/reports/{report}', [ReportController::class, 'update'])->name('reports.update');

Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
