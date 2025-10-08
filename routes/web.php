<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\BarangController;
use Illuminate\Support\Facades\Route;
use App\Http\Export\UserExport;
use Maatwebsite\Excel\Facades\Excel;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
route::get('Barangs/export', [BarangController::class, 'export'])->name('barangs.exportExcel');

route::get('/categories',[CategoryController::class,'index'])->name('categories.index');
route::get('/categories/create',[CategoryController::class, 'create'])->name('categories.create');
route::post('/categories',[CategoryController::class, 'store'])->name('categories.store');

route::get('/produk',[ProdukController::class, 'index'])->name('produk.index');
route::get('/produk/edit',[ProdukController::class, 'edit'])->name('produk.edit');
route::get('/produk/edit',[ProdukController::class, 'edit'])->name('produk.edit');
route::post('/produk',[ProdukController::class, 'store'])->name('produk.store');
route::put('/produk/update',[ProdukController::class, 'update'])->name('produk.update');

Route::get('/luas',[App\Http\Controllers\LuasController::class, 'index']);
Route::post('/luas/hitung',[App\Http\Controllers\LuasController::class, 'hitung'])->name('luas,hitung');




// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin-panel', function (){
        return view('admin.index');
    });
});   

Route::resource('barangs',BarangController::class);
require __DIR__.'/auth.php';
