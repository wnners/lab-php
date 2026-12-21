<?php

use App\Http\Controllers\SpecialtyController;
use App\Http\Controllers\StudyGroupController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/groups');
Route::resource('groups', StudyGroupController::class)
    ->except(['show'])
    ->parameters(['groups' => 'studyGroup']);
Route::resource('specialties', SpecialtyController::class)->only(['index', 'destroy']);
