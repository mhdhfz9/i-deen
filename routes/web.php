<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventSetupController;
use App\Http\Controllers\JudgeSelectionController;
use App\Http\Controllers\MarkingCriterionController;
use App\Http\Controllers\PemarkahanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RumusanMarkahController;
use App\Http\Controllers\SenaraiAcaraController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return redirect()->route('events.index');
});

Route::middleware(['auth'])->group(function () {
    Route::view('/akaun/menunggu-sahkan', 'approval.pending')->name('approval.pending');
});

Route::middleware(['auth', 'admin'])->prefix('pentadbir')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/pengguna/{user}/sunting', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::patch('/pengguna/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::patch('/pengguna/{user}/peranan', [AdminUserController::class, 'updateRole'])->name('users.role');
    Route::post('/pengguna/{user}/sahkan', [AdminUserController::class, 'approve'])->name('users.approve');
    Route::delete('/pengguna/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});

Route::middleware(['auth', 'prevent.back.history'])->group(function () {
    Route::get('/events', [EventController::class, 'index'])->name('events.index');

    Route::middleware('admin')->group(function () {
        Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
        Route::post('/events', [EventController::class, 'store'])->name('events.store');
        Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');

        Route::get('/events/{event}/tetapan-pemarkahan', [EventSetupController::class, 'hub'])->name('events.setup.hub');
        Route::get('/events/{event}/tetapan-pemarkahan/{judge_slot}/{kategori}', [EventSetupController::class, 'show'])->name('events.setup.show');
        Route::post('/events/{event}/tetapan-pemarkahan/{judge_slot}/{kategori}', [EventSetupController::class, 'store'])->name('events.setup.store');

        Route::get('/events/{event}/peserta/{kategori}', [EventSetupController::class, 'showParticipants'])->name('events.peserta.show');
        Route::post('/events/{event}/peserta/{kategori}', [EventSetupController::class, 'storeParticipants'])->name('events.peserta.store');
    });

    Route::get('/events/{event}/pilih-juri', [JudgeSelectionController::class, 'show'])->name('judge.select.show');
    Route::post('/events/{event}/pilih-juri', [JudgeSelectionController::class, 'store'])->name('judge.select.store');
    Route::get('/events/{event}/pilih-juri/presence', [JudgeSelectionController::class, 'presence'])->name('judge.select.presence');
    Route::post('/events/{event}/pilih-juri/presence', [JudgeSelectionController::class, 'heartbeat'])->name('judge.select.heartbeat');

    Route::get('/events/{event}/rumusan-markah', [RumusanMarkahController::class, 'show'])->name('events.rumusan.show');

    Route::get('/events/{event}/senarai-acara', [SenaraiAcaraController::class, 'show'])->name('senarai-acara');
    Route::get('/events/{event}/pemarkahan/{kategori}', [PemarkahanController::class, 'show'])->name('pemarkahan.show');
    Route::post('/events/{event}/pemarkahan/{kategori}/values', [PemarkahanController::class, 'saveCriterionValues'])->name('pemarkahan.values.save');
    Route::post('/events/{event}/pemarkahan/{kategori}/sections', [PemarkahanController::class, 'saveSectionValues'])->name('pemarkahan.sections.save');
    Route::post('/events/{event}/pemarkahan/{kategori}/criteria', [MarkingCriterionController::class, 'store'])->name('pemarkahan.criteria.store');
    Route::patch('/events/{event}/pemarkahan/{kategori}/criteria/{criterion}', [MarkingCriterionController::class, 'update'])->name('pemarkahan.criteria.update');
    Route::delete('/events/{event}/pemarkahan/{kategori}/criteria/{criterion}', [MarkingCriterionController::class, 'destroy'])->name('pemarkahan.criteria.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
