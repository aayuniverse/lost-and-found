
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use App\Models\Laporan;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Beranda Publik
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $laporan = Laporan::with('foto')
        ->whereIn('status', ['Dipublikasikan', 'Selesai'])
        ->latest()
        ->take(4)
        ->get();

    return view('beranda', compact('laporan'));
})->name('home');

Route::get('/barang/{id}', [LaporanController::class, 'show'])
    ->whereNumber('id')
    ->name('barang.detail');


/*
|--------------------------------------------------------------------------
| Login, Register, dan Reset Password
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');

});


/*
|--------------------------------------------------------------------------
| Halaman Setelah Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Verifikasi Email Mahasiswa
    |--------------------------------------------------------------------------
    */

    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');


    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->role === 'tu') {
            return view('dashboard-admin');
        }

        if ($user->role === 'mahasiswa') {
            return view('dashboard');
        }

        abort(403, 'Akses ditolak.');

    })->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | Beranda Setelah Login
    |--------------------------------------------------------------------------
    */

    Route::get('/beranda', function () {
        return redirect()->route('dashboard');
    })->name('beranda');


    /*
    |--------------------------------------------------------------------------
    | Daftar Barang Hilang
    |--------------------------------------------------------------------------
    */

    Route::get('/barang-hilang', function () {
        $laporan = Laporan::with('foto')
            ->where('jenis_laporan', 'Hilang')
            ->whereIn('status', ['Dipublikasikan', 'Selesai'])
            ->latest()
            ->paginate(4);

        return view('barang-hilang', compact('laporan'));
    })->name('barang.hilang');


    /*
    |--------------------------------------------------------------------------
    | Daftar Barang Ditemukan
    |--------------------------------------------------------------------------
    */

    Route::get('/barang-ditemukan', function () {
        $laporan = Laporan::with('foto')
            ->where('jenis_laporan', 'Ditemukan')
            ->whereIn('status', ['Dipublikasikan', 'Selesai'])
            ->latest()
            ->paginate(4);

        return view('barang-ditemukan', compact('laporan'));
    })->name('barang.ditemukan');


    /*
    |--------------------------------------------------------------------------
    | Pilihan Jenis Laporan
    |--------------------------------------------------------------------------
    */

    Route::get('/pilih-laporan', function () {
        return view('pilih-laporan');
    })->name('laporkan.pilih');

    Route::get('/laporkan-barang', function () {
        return redirect()->route('laporkan.pilih');
    })->name('barang.laporkan');


    /*
    |--------------------------------------------------------------------------
    | Form Laporan Barang Hilang
    |--------------------------------------------------------------------------
    */

    Route::get('/laporkan-barang-hilang', function () {
        return view('laporkan-hilang');
    })->name('laporkan.hilang');

    Route::post('/laporkan-barang-hilang', [
        LaporanController::class,
        'simpanHilang',
    ])->name('laporkan.hilang.simpan');


    /*
    |--------------------------------------------------------------------------
    | Form Laporan Barang Ditemukan
    |--------------------------------------------------------------------------
    */

    Route::get('/laporkan-barang-ditemukan', function () {
        return view('laporkan-ditemukan');
    })->name('laporkan.ditemukan');

    Route::post('/laporkan-barang-ditemukan', [
        LaporanController::class,
        'simpanDitemukan',
    ])->name('laporkan.ditemukan.simpan');


    /*
    |--------------------------------------------------------------------------
    | Verifikasi Laporan oleh TU
    |--------------------------------------------------------------------------
    */

    Route::middleware('role.tu')->group(function () {

        Route::get('/tu/verifikasi', [
            LaporanController::class,
            'verifikasi',
        ])->name('tu.verifikasi');

        Route::get('/tu/verifikasi/{id}', [
            LaporanController::class,
            'detailVerifikasi',
        ])->whereNumber('id')
          ->name('tu.verifikasi.detail');

        Route::patch('/tu/laporan/{id}/setujui', [
            LaporanController::class,
            'setujui',
        ])->whereNumber('id')
          ->name('tu.laporan.setujui');

        Route::patch('/tu/laporan/{id}/tolak', [
            LaporanController::class,
            'tolak',
        ])->whereNumber('id')
          ->name('tu.laporan.tolak');

    });


    /*
    |--------------------------------------------------------------------------
    | Laporan Selesai
    |--------------------------------------------------------------------------
    */

    Route::patch('/tu/laporan/{id}/selesai', [
        LaporanController::class,
        'selesai',
    ])->whereNumber('id')
      ->name('tu.laporan.selesai');


    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [
        AuthController::class,
        'logout',
    ])->name('logout');

});


/*
|--------------------------------------------------------------------------
| Proses Verifikasi Email
|--------------------------------------------------------------------------
*/

Route::get('/email/verify/{id}/{hash}', function (Request $request, $id, $hash) {

    $user = \App\Models\User::findOrFail($id);

    // Pastikan hash email sesuai
    if (! hash_equals(
        sha1($user->getEmailForVerification()),
        (string) $hash
    )) {
        abort(403, 'Link verifikasi tidak valid.');
    }

    // Verifikasi email
    if (! $user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
    }

    // Logout agar tidak langsung masuk Dashboard
    \Illuminate\Support\Facades\Auth::guard('web')->logout();

    // Hapus sesi login sebelumnya
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Arahkan ke halaman Login
    return redirect()->route('login')
        ->with('success', 'Email berhasil diverifikasi. Silakan login menggunakan NIM dan password.');

})->middleware(['signed', 'throttle:6,1'])
  ->name('verification.verify');

/*
|--------------------------------------------------------------------------
| Kirim Ulang Email Verifikasi
|--------------------------------------------------------------------------
*/

Route::post('/email/verification-notification', function (Request $request) {

    if ($request->user()->hasVerifiedEmail()) {
        return redirect()->route('dashboard');
    }

    $request->user()->sendEmailVerificationNotification();

    return back()->with(
        'success',
        'Link verifikasi baru berhasil dikirim ke email UMRAH kamu.'
    );

})->middleware(['auth', 'throttle:6,1'])
  ->name('verification.send');
