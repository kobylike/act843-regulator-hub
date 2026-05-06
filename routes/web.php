<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\RegulatorDashboard;
use App\Livewire\Users\ManageCompanies;
use Illuminate\Support\Facades\Route;



Route::get('/login', Login::class)->name('login');
Route::get('/register', Register::class)->name('register');

Route::middleware(['auth'])->group(function () {
    Route::get('/regulator/dashboard', RegulatorDashboard::class)->name('regulator.dashboard');
    Route::get('/regulator/companies', ManageCompanies::class)->name('regulator.companies');
});
