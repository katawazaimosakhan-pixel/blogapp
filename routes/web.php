

<?php

use App\Http\Controllers\AssignmentController;
use Illuminate\Support\Facades\Route;

Route::get('/assignments/create', [AssignmentController::class, 'create'])->name('assignments.create');
Route::post('/assignments', [AssignmentController::class, 'store'])->name('assignments.store');
Route::get('/assignments', [AssignmentController::class, 'index'])->name('assignments.index');
Route::get('/assignments/{id}/edit', [AssignmentController::class, 'edit'])->name('assignments.edit');

Route::put('/assignments/{id}', [AssignmentController::class, 'update'])->name('assignments.update');

Route::delete('/assignments/{id}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');