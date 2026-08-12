<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CyberController;
use App\Http\Controllers\IdeaForgeController;
use App\Http\Controllers\OpsBoardController;
use App\Http\Controllers\DataVaultController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\TeamController;

/*
|--------------------------------------------------------------------------
| Public routes (no authentication required)
|--------------------------------------------------------------------------
*/
Route::get('/', [CyberController::class, 'index'])->name('home');
Route::post('/login', [CyberController::class, 'login'])->name('login');
Route::post('/register', [CyberController::class, 'register'])->name('register');
Route::get('/logout', [CyberController::class, 'logout'])->name('logout');

// Design-system component gallery (verification surface for the UI upgrade).
Route::get('/styleguide', fn () => view('styleguide'))->name('styleguide');

/*
|--------------------------------------------------------------------------
| Operative routes (require an authenticated neural imprint)
|--------------------------------------------------------------------------
*/
Route::middleware('cyber.auth')->group(function () {
    // Team / identity
    Route::get('/team-assign', [CyberController::class, 'teamAssign'])->name('team.assign');
    Route::post('/assign-role', [CyberController::class, 'assignRole'])->name('assign.role');
    Route::get('/dashboard', [CyberController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile/get', [CyberController::class, 'getProfile'])->name('profile.get');
    Route::get('/team', [TeamController::class, 'index'])->name('team.index');

    // Idea Forge
    Route::get('/idea-forge', [IdeaForgeController::class, 'index'])->name('idea-forge.index');
    Route::post('/idea-forge/submit', [IdeaForgeController::class, 'submitIdea'])->name('idea-forge.submit');
    Route::post('/idea-forge/vote/{id}', [IdeaForgeController::class, 'vote'])->name('idea-forge.vote');
    Route::get('/idea-forge/get/{id}', [IdeaForgeController::class, 'getIdea'])->name('idea-forge.get');
    Route::post('/idea-forge/edit/{id}', [IdeaForgeController::class, 'editIdea'])->name('idea-forge.edit');
    Route::delete('/idea-forge/delete/{id}', [IdeaForgeController::class, 'deleteIdea'])->name('idea-forge.delete');
    Route::post('/idea-forge/end-voting', [IdeaForgeController::class, 'endVoting'])->name('idea-forge.end-voting');
    Route::post('/idea-forge/reopen-voting', [IdeaForgeController::class, 'reopenVoting'])->name('idea-forge.reopen-voting');
    Route::post('/idea-forge/reset-voting', [IdeaForgeController::class, 'resetVoting'])->name('idea-forge.reset-voting');
    Route::post('/idea-forge/reset-confirm', [IdeaForgeController::class, 'resetConfirm'])->name('idea-forge.reset-confirm');

    // Ops Board
    Route::get('/ops-board', [OpsBoardController::class, 'index'])->name('ops-board');
    Route::post('/ops-board', [OpsBoardController::class, 'store'])->name('ops-board.store');
    Route::post('/ops-board/{id}/update-status', [OpsBoardController::class, 'updateStatus'])->name('ops-board.update-status');
    Route::get('/ops-board/stats', [OpsBoardController::class, 'getStats'])->name('ops-board.stats');
    Route::get('/ops-board/{operation}/details', [OpsBoardController::class, 'details'])->name('ops-board.details');
    Route::delete('/ops-board/{operation}', [OpsBoardController::class, 'destroy'])->name('ops-board.destroy');

    // Data Vault
    Route::prefix('datavault')->group(function () {
        Route::get('/', [DataVaultController::class, 'index'])->name('datavault.index');
        Route::get('/upload', [DataVaultController::class, 'create'])->name('datavault.create');
        Route::post('/upload', [DataVaultController::class, 'store'])->name('datavault.store');
        Route::post('/add-comment/{fileId}', [DataVaultController::class, 'addComment'])->name('datavault.addComment');
        Route::delete('/{file}', [DataVaultController::class, 'destroy'])->name('datavault.destroy');
    });

    // Game Center
    Route::get('/mini-game', [GameController::class, 'center'])->name('game.center');
    Route::get('/games/memory', [GameController::class, 'memory'])->name('games.memory');
    Route::get('/games/skribbl', [GameController::class, 'skribbl'])->name('games.skribbl');
    Route::get('/games/codenames', [GameController::class, 'codenames'])->name('games.codenames');
    Route::post('/games/score', [GameController::class, 'storeScore'])->name('games.score');
});
