<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalendarController;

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

//kalo buka login dulu mas
Route::middleware('auth')->group(function () {
    Route::get('/kalender', [CalendarController::class, 'index'])->name('kalender');
    Route::post('/kalender', [CalendarController::class, 'store'])->name('kalender.simpan');
    Route::delete('/kalender/{event}', [CalendarController::class, 'destroy'])->name('kalender.hapus');
    Route::get('/minggu', [CalendarController::class, 'week'])->name('minggu');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
});