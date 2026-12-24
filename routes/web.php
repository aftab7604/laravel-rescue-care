<?php
use App\Http\Controllers\{AuthController,ClientAppController,DashboardController,ConnectorController};
use Illuminate\Support\Facades\Route;
Route::get('/',[DashboardController::class,'index'])->name('dashboard');
Route::get('/apps/{app}/report',[DashboardController::class,'report'])->whereNumber('app')->name('report');
Route::get('/apps/{app}/report/pdf',[DashboardController::class,'reportPdf'])->whereNumber('app')->name('report.pdf');
Route::post('/api/connector',[ConnectorController::class,'store']);
Route::middleware('guest')->group(function(){
 Route::get('/login',[AuthController::class,'showLogin'])->name('login');
 Route::post('/login',[AuthController::class,'login']);
 Route::get('/register',[AuthController::class,'showRegister'])->name('register');
 Route::post('/register',[AuthController::class,'register']);
});
Route::middleware('auth')->group(function(){
 Route::post('/logout',[AuthController::class,'logout'])->name('logout');
 Route::get('/apps/create',[ClientAppController::class,'create'])->name('apps.create');
 Route::post('/apps',[ClientAppController::class,'store'])->name('apps.store');
});
