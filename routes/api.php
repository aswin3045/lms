<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiCourseController;

Route::middleware('auth:sanctum')->get('/courses', [ApiCourseController::class, 'index']);
