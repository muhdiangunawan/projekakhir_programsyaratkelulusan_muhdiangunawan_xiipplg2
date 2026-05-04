<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\InstallationController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::redirect('/', '/login');

Route::get('/login', function () {
    if (session()->get('demo_authed') === true) {
        return redirect()->route('dashboard');
    }
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $username = (string) $request->input('username', '');
    $password = (string) $request->input('password', '');

    if ($username === 'dianmarhas' && $password === 'smkmarhas123') {
        $request->session()->regenerate();
        $request->session()->put('demo_authed', true);
        $request->session()->put('demo_user', $username);

        return redirect()->route('dashboard')->with('success', 'Login berhasil.');
    }

    return back()->withErrors([
        'auth' => 'Username atau password salah.',
    ])->withInput($request->only('username'));
})->name('login.submit');

Route::post('/logout', function (Request $request) {
    $request->session()->forget(['demo_authed', 'demo_user']);
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login')->with('success', 'Logout berhasil.');
})->name('logout');

Route::middleware('demo.auth')->group(function () {
    Route::get('/dashboard', [InstallationController::class, 'dashboard'])->name('dashboard');

    Route::get('/instalasi', [InstallationController::class, 'index'])->name('instalasi.index');
    Route::get('/instalasi/input', [InstallationController::class, 'create'])->name('instalasi.create');
    Route::post('/instalasi', [InstallationController::class, 'store'])->name('instalasi.store');
    Route::get('/instalasi/{installation}/edit', [InstallationController::class, 'edit'])->name('instalasi.edit');
    Route::post('/instalasi/{installation}', [InstallationController::class, 'update'])->name('instalasi.update');
    Route::post('/instalasi/{installation}/hapus', [InstallationController::class, 'destroy'])->name('instalasi.destroy');
    Route::get('/instalasi/{installation}', [InstallationController::class, 'show'])->name('instalasi.show');
    Route::get('/laporan/instalasi/{installation}', [ReportController::class, 'installation'])->name('laporan.instalasi');

    Route::get('/teknisi', [TechnicianController::class, 'index'])->name('teknisi.index');
    Route::get('/teknisi/tambah', [TechnicianController::class, 'create'])->name('teknisi.create');
    Route::post('/teknisi', [TechnicianController::class, 'store'])->name('teknisi.store');
    Route::get('/teknisi/{technician}/edit', [TechnicianController::class, 'edit'])->name('teknisi.edit');
    Route::post('/teknisi/{technician}', [TechnicianController::class, 'update'])->name('teknisi.update');
    Route::post('/teknisi/{technician}/hapus', [TechnicianController::class, 'destroy'])->name('teknisi.destroy');

    Route::get('/upload-foto', [PhotoController::class, 'index'])->name('upload');
    Route::post('/upload-foto', [PhotoController::class, 'store'])->name('upload.store');
    Route::post('/upload-foto/{photo}/hapus', [PhotoController::class, 'destroy'])->name('upload.destroy');
});
