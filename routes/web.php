    <?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\GuestController;

    Route::get('/', function () {
        return view('welcome');
    });

    // Route::get('/home', [GuestController::class, 'index']);

    // ini halaman user tampilan
    Route::get('/home', [GuestController::class, 'index'])->name('home');
    Route::get('/tentang', [GuestController::class, 'tentang'])->name('tentang');
    Route::get('/pengaduan', [GuestController::class, 'pengaduan'])->name('pengaduan');
    Route::get('/kontak', [GuestController::class, 'kontak'])->name('kontak');
