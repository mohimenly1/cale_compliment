<?php

// routes/web.php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Http\Controllers\ComplaintController; 
use App\Http\Controllers\DashboardController; 

Route::get('/', function () {
    return Inertia::render('Welcome', [
        // يمكنك إزالة هذا السطر إذا لم تكن بحاجة للتسجيل من هذه الصفحة
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

// أضف هذا المسار الجديد
Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');


Route::get('dashboard', DashboardController::class) // <-- عدّل هذا السطر
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
require __DIR__.'/settings.php';