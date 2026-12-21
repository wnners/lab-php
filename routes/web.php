<?php

use App\Http\Controllers\StudyGroupController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/groups');
Route::resource('groups', StudyGroupController::class)
    ->except(['show', 'destroy'])
    ->parameters(['groups' => 'studyGroup']);
