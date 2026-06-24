<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\IssueTagController;
use App\Http\Controllers\IssueUserController;
use App\Http\Controllers\KomentiController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectUserController;
use App\Http\Controllers\ProjektiController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::get('regjistrohu', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('regjistrohu', [RegisterController::class, 'register'])->name('register.post');
});

Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'approved'])->group(function () {
    Route::get('dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    Route::get('profili', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profili', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('njoftimet', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('njoftimet/{njoftimi}/lexuar', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    Route::get('projektet', [ProjektiController::class, 'index'])->name('projektet.index');
    Route::get('projektet/{projekti}', [ProjektiController::class, 'show'])->name('projektet.show');

    Route::get('issues/search', [IssueController::class, 'search'])->name('issues.search');
    Route::get('issues', [IssueController::class, 'index'])->name('issues.index');
    Route::get('issues/{issue}', [IssueController::class, 'show'])->name('issues.show');
    Route::patch('issues/{issue}/statusi', [IssueController::class, 'updateStatus'])->name('issues.status.update');

    Route::get('issues/{issue}/komentet', [KomentiController::class, 'index'])->name('issues.komentet.index');
    Route::post('issues/{issue}/komentet', [KomentiController::class, 'store'])->name('issues.komentet.store');

    Route::get('tags', [TagController::class, 'index'])->name('tags.index');
});

Route::middleware(['auth', 'approved', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('perdoruesit', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('perdoruesit/{user}/mirato', [AdminUserController::class, 'approve'])->name('users.approve');
    Route::patch('perdoruesit/{user}/refuzo', [AdminUserController::class, 'reject'])->name('users.reject');
    Route::patch('perdoruesit/{user}/roli', [AdminUserController::class, 'updateRole'])->name('users.role');
    Route::delete('perdoruesit/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('projektet/krijo', [ProjektiController::class, 'create'])->name('projektet.create');
    Route::post('projektet', [ProjektiController::class, 'store'])->name('projektet.store');
    Route::get('projektet/{projekti}/edito', [ProjektiController::class, 'edit'])->name('projektet.edit');
    Route::put('projektet/{projekti}', [ProjektiController::class, 'update'])->name('projektet.update');
    Route::delete('projektet/{projekti}', [ProjektiController::class, 'destroy'])->name('projektet.destroy');

    Route::post('projektet/{projekti}/anetaret', [ProjectUserController::class, 'attach'])->name('projektet.anetaret.attach');
    Route::delete('projektet/{projekti}/anetaret/{user}', [ProjectUserController::class, 'detach'])->name('projektet.anetaret.detach');

    Route::get('issues/krijo', [IssueController::class, 'create'])->name('issues.create');
    Route::post('issues', [IssueController::class, 'store'])->name('issues.store');
    Route::get('issues/{issue}/edito', [IssueController::class, 'edit'])->name('issues.edit');
    Route::put('issues/{issue}', [IssueController::class, 'update'])->name('issues.update');
    Route::delete('issues/{issue}', [IssueController::class, 'destroy'])->name('issues.destroy');

    Route::post('issues/{issue}/tags', [IssueTagController::class, 'attach'])->name('issues.tags.attach');
    Route::delete('issues/{issue}/tags/{tag}', [IssueTagController::class, 'detach'])->name('issues.tags.detach');

    Route::post('issues/{issue}/anetaret', [IssueUserController::class, 'attach'])->name('issues.anetaret.attach');
    Route::delete('issues/{issue}/anetaret/{user}', [IssueUserController::class, 'detach'])->name('issues.anetaret.detach');

    Route::post('tags', [TagController::class, 'store'])->name('tags.store');
});