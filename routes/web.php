
<?php
 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\SupportController;
 
Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/productos', [ProductsController::class, 'index'])->name('productos');
Route::get('/nosotros', [AboutController::class, 'index'])->name('nosotros');
Route::get('/soporte', [SupportController::class, 'index'])->name('soporte');
Route::post('/soporte', [SupportController::class, 'store'])->name('soporte.store');
 