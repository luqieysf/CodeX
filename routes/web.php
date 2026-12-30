<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DrawController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\MissionController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AccountController::class, 'login'])->name('login');
    Route::post('/login', [AccountController::class, 'authenticate'])->middleware('throttle:login');
    Route::get('/register', [AccountController::class, 'register'])->name('register');
    Route::post('/register', [AccountController::class, 'store'])->middleware('throttle:10,1');
    Route::post('/demo/{handle}', [AccountController::class, 'demo'])->name('demo');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AccountController::class, 'logout'])->name('logout');
    Route::get('/account', [AccountController::class, 'edit'])->name('account');
    Route::put('/account', [AccountController::class, 'update']);
    Route::put('/account/password', [AccountController::class, 'password'])->middleware('throttle:10,1')->name('password');

    // Finding a team
    Route::get('/join', [TeamController::class, 'join'])->name('join');
    Route::post('/teams', [TeamController::class, 'store'])->name('teams.store');
    Route::post('/join/code', [TeamController::class, 'useCode'])->middleware('throttle:invite')->name('join.code');
    Route::post('/join/{team}', [TeamController::class, 'ask'])->name('join.ask');
    Route::delete('/join', [TeamController::class, 'cancel'])->name('join.cancel');
});

// Everything below belongs to one team. See BelongsToTeam for how teams are kept apart.
Route::middleware(['auth', 'team'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/search', [HomeController::class, 'search'])->name('search');

    Route::get('/team', [TeamController::class, 'show'])->name('team');
    Route::put('/team', [TeamController::class, 'update']);
    Route::post('/team/code', [TeamController::class, 'newCode'])->name('team.code');
    Route::post('/team/requests/{joinRequest}', [TeamController::class, 'answer'])->name('team.answer');
    Route::post('/team/leader', [TeamController::class, 'handOver'])->name('team.leader');
    Route::delete('/team/members/{member}', [TeamController::class, 'remove'])->name('team.remove');
    Route::post('/team/leave', [TeamController::class, 'leave'])->name('team.leave');

    Route::get('/missions', [MissionController::class, 'index'])->name('missions');
    Route::post('/missions', [MissionController::class, 'store']);
    Route::get('/missions/{mission}', [MissionController::class, 'show'])->name('missions.show');
    Route::put('/missions/{mission}', [MissionController::class, 'update']);
    Route::patch('/missions/{mission}/status', [MissionController::class, 'move'])->name('missions.move');
    Route::delete('/missions/{mission}', [MissionController::class, 'destroy']);
    Route::post('/missions/{mission}/steps', [MissionController::class, 'addStep'])->name('steps.store');
    Route::patch('/missions/{mission}/steps/{step}', [MissionController::class, 'tick'])->name('steps.tick');
    Route::delete('/missions/{mission}/steps/{step}', [MissionController::class, 'removeStep'])->name('steps.remove');
    Route::post('/missions/{mission}/comments', [CommentController::class, 'onMission'])->name('missions.comment');

    Route::get('/ideas', [IdeaController::class, 'index'])->name('ideas');
    Route::post('/ideas', [IdeaController::class, 'store']);
    Route::put('/ideas/{idea}', [IdeaController::class, 'update'])->name('ideas.update');
    Route::delete('/ideas/{idea}', [IdeaController::class, 'destroy']);
    Route::post('/ideas/{idea}/vote', [IdeaController::class, 'vote'])->name('ideas.vote');
    Route::post('/ideas/{idea}/mission', [IdeaController::class, 'toMission'])->name('ideas.mission');
    Route::post('/rounds', [IdeaController::class, 'newRound'])->name('rounds.store');
    Route::patch('/rounds/{round}', [IdeaController::class, 'toggle'])->name('rounds.toggle');

    Route::get('/files', [FileController::class, 'index'])->name('files');
    Route::post('/files', [FileController::class, 'store'])->middleware('throttle:30,1');
    Route::get('/files/{file}', [FileController::class, 'show'])->name('files.show');
    Route::delete('/files/{file}', [FileController::class, 'destroy']);
    Route::post('/files/{file}/versions', [FileController::class, 'addVersion'])->middleware('throttle:30,1')->name('files.version');
    Route::get('/files/{file}/versions/{number}', [FileController::class, 'download'])->whereNumber('number')->name('files.download');
    Route::get('/files/{file}/versions/{number}/preview', [FileController::class, 'preview'])->whereNumber('number')->name('files.preview');
    Route::post('/files/{file}/comments', [CommentController::class, 'onFile'])->name('files.comment');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    Route::get('/games', [GameController::class, 'index'])->name('games');
    Route::get('/games/memory', [GameController::class, 'memory'])->name('games.memory');
    Route::get('/games/code', [GameController::class, 'code'])->name('games.code');
    Route::post('/games/score', [GameController::class, 'score'])->name('games.score');

    Route::post('/games/draw', [DrawController::class, 'open'])->name('draw.open');
    Route::get('/games/draw/{draw}', [DrawController::class, 'show'])->name('draw');
    Route::get('/games/draw/{draw}/state', [DrawController::class, 'state'])->name('draw.state');
    Route::post('/games/draw/{draw}/start', [DrawController::class, 'start'])->name('draw.start');
    Route::post('/games/draw/{draw}/guess', [DrawController::class, 'guess'])->name('draw.guess');
});
