
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('home', ['title' => 'Home']);
});

Route::get('/profile', function () {
    return view('profile', [
        'title' => 'Home',
        'name' => 'Hilda AS',
        'nim' => '13242520029',
        'prodi' => 'Teknologi Informasi',
        'gambar' => 'james.jpg'
    ]);
});

Route::get('/berita', [BeritaController::class, 'tampilberita']);
Route::get('/berita/{slug}', [BeritaController::class, 'tampilberitatunggal']);

Route::get('/contact', function () {
    return view('contact', ['title' => 'contact']);
});

/// retrive
Route::get('/datamahasiswa', [MahasiswaController::class, 'index'])->name('datamahasiswa');
/// create
Route::get('/tambahmahasiswa', [MahasiswaController::class, 'tambahmahasiswa']);

Route::post('/insertmahasiswa', [MahasiswaController::class, 'insertmahasiswa'])
    ->name('mahasiswa.store');
///update
Route::get('/tampildata/{id}', [MahasiswaController::class, 'getMahasiswa'])->name('tampildata');
Route::post('/editMahasiswa/{id}', [MahasiswaController::class, 'editmahasiswa'])->name('editmahasiswa');
/// delete
Route::get('/deletedata/{id}', [MahasiswaController::class, 'deletedata'])->name('deletedata');