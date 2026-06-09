<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\TaskController;  // 追記

Route::apiResource('tasks', TaskController::class);
