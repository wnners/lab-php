<?php

use App\Http\Controllers\StudyGroupController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/groups');
Route::get('/groups', [StudyGroupController::class, 'index'])->name('groups.index');
