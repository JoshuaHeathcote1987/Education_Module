<?php

use Illuminate\Support\Facades\Route;
use Education\App\Http\Controllers\EducationController;

Route::get('/education', [EducationController::class, 'index']);