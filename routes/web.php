<?php
use App\Http\Controllers\{DashboardController,ConnectorController};
use Illuminate\Support\Facades\Route;
Route::get('/',[DashboardController::class,'index'])->name('dashboard');
Route::get('/apps/{app}/report',[DashboardController::class,'report'])->name('report');
Route::post('/api/connector',[ConnectorController::class,'store']);
