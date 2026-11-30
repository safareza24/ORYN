<?php

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\SettingController;

Route ::get('/kalender', [CalendarController::class, 'index'])->name('kalender');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function (Request $request) {
    $data = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required', 'min:8'],
    ]);

    if (Auth::attempt($data, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->route('kalender');
    }

    return back()->withErrors([
        'email' => 'Email atau kata sandi salah.',
    ])->onlyInput('email');
})->name('login.post');

Route::get('/register', function () {
    return view('register');
})->name('register');
Route::post('/register', function (Request $request) {
    $data = $request->validate([
        'name'     => ['required', 'string', 'max:100'],
        'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    // Password otomatis di-hash Laravel
    $user = User::create($data);

    Auth::login($user);
    $request->session()->regenerate();

    return redirect()->route('kalender');
})->name('register.post');

//kalo buka login dulu mas
Route::middleware('auth')->group(function () {
    Route::get('/kalender', [CalendarController::class, 'index'])->name('kalender');
    Route::post('/kalender', [CalendarController::class, 'store'])->name('kalender.simpan');
    Route::delete('/kalender/{event}', [CalendarController::class, 'destroy'])->name('kalender.hapus');
    Route::get('/minggu', [CalendarController::class, 'week'])->name('minggu');
    Route::get('/pengaturan', [SettingController::class, 'show'])->name('pengaturan');
    Route::post('/pengaturan', [SettingController::class, 'update'])->name('pengaturan.simpan');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
});