<?php

use App\Http\Controllers\LeadController;
use App\Models\Lead;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $leadCount = Lead::count();

    return view('landing', compact('leadCount'));
})->name('landing');            // Landing marketing
Route::post('/contact', [LeadController::class, 'store'])->name('contact.store');

// Area admin (lihat leads) - butuh login Breeze
Route::middleware(['auth'])->group(function () {

    Route::get('/admin/leads', [LeadController::class, 'index'])->name('admin.leads.index');
});

require __DIR__.'/auth.php'; // routes Breeze (login/register)
