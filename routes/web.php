<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SapaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
     return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama'=> 'Faaris Muhammad Syafiiq',
        'kelas'=> 'TSM-4805',
        'nim' => '707082400049',
    ]);
});

Route::get('/latihan', function () {
 $matakuliah = ['Pemrograman Web', 'Basis Data', 'UI/UX'];
 return view('pages.latihan', ['matakuliah' => $matakuliah]);
});

Route::view('/contact', 'pages.contact');

Route::get('/product', function () {
    $dataproduk = [
        ['no' => 1, 'nama' => 'Jahe', 'stok' => 3, 'harga' => 10000],
        ['no' => 2, 'nama' => 'Kunyit', 'stok' => 5, 'harga' => 20000],
        ['no' => 3, 'nama' => 'Lengkuas', 'stok' => 2, 'harga' => 30000],
    ];
    return view('pages.product', ['dataproduk' => $dataproduk]);
});
//modul 7
Route::get('/sapa', [SapaController::class, 'index']);
Route::get('/product', [ProductController::class, 'index']); // untuk menampilkan data
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);

//modul 9
//memasukan data dari form yang diisikan ke dalam database
Route::post('/product', [ProductController::class, 'store']);


Route::view('/contact', 'pages.contact');


// menampilkan detail data produk berdasarkan id tertentu
Route::get('/product/{id}', [ProductController::class, 'show']);

// menampilkan halaman form untuk merubah data
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);

// menyimpan data yang sudah dirubah pada form edit data
Route::put('/product/{id}', [ProductController::class, 'update']);

// menghapus data berdasarkan id yang kita pilih
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

// membuat routing menggunakan resource controller untuk kategori produk
Route::resource('/category', CategoryController::class);