<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransformerController;
use Illuminate\Support\Facades\Route;
use App\Exports\TransformersExport;
use Maatwebsite\Excel\Facades\Excel;

Route::get('/', function () {
    return view('welcome');
});
// ------------------------------------------------------
Route::get('/dashboard', [DashboardController::class, 'index']);
Route::get('/transformers', [TransformerController::class, 'index']);

Route::get('/transformers/cost-chart', [TransformerController::class,
 'costChart'])->name('transformers.cost-chart');
 
Route::get('/transformers/create', [TransformerController::class, 'create']);
Route::post('/transformers', [TransformerController::class, 'store']);
// --------------- transformers/export-------------------


Route::get('/transformers/export', function () {
   return Excel::download(new TransformersExport,
    'transformers-' . now()->format('Y-m-d-H-i') . '.xlsx');
    })->name('transformers.export');    


    // ---------------- transformers/import ------------------
    Route::post('/transformers/import', [TransformerController::class, 'import'])
    ->name('transformers.import');
    
// ---------------------- edit-----------------------------
Route::get('/transformers/{id}/edit', [TransformerController::class, 'edit']);
Route::put('/transformers/{id}', [TransformerController::class, 'update']);
Route::delete('/transformers/{id}', [TransformerController::class, 'destroy'])
->name('transformers.destroy');
// -------------------------------------------------------


