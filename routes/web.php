<?php

use App\Models\Learning;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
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

Auth::routes();
//Language Translation
Route::get('index/{locale}', [App\Http\Controllers\HomeController::class, 'lang']);

Route::get('/', function () {
    return view('job-landing');
})->name('job-landing');


//Update User Details
Route::post('/update-profile/{id}', [App\Http\Controllers\HomeController::class, 'updateProfile'])->name('updateProfile');
Route::post('/update-password/{id}', [App\Http\Controllers\HomeController::class, 'updatePassword'])->name('updatePassword');

Route::middleware('auth')->group(function () {

    Route::group(['middleware' => ['auth']], function () {
        Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/learning-user', [App\Http\Controllers\DashboardController::class, 'showLearningMaterials'])
            ->name('learning.user');
        Route::get('/learning-user/{id}', [App\Http\Controllers\DashboardController::class, 'showLearningDetail'])->name('learning.detail');
        Route::get('/leaderboard', [App\Http\Controllers\DashboardController::class, 'showLeaderboard'])->name('leaderboard');
    });

    Route::group(['middleware' => ['auth', 'role:user']], function () {
        Route::get('/challenges-user', [App\Http\Controllers\UserChallengeController::class, 'index'])->name('userChallenges.index');
        Route::post('/challenges/submit', [App\Http\Controllers\UserChallengeController::class, 'submitFlag'])->name('challenges.submit');
    });
    
    
    // route for announcement role:admin
    Route::group(['middleware' => ['auth', 'role:admin']], function () {
        Route::get('/announcements', [App\Http\Controllers\AnnouncementController::class, 'index'])->name('announcements.index');
        Route::get('/announcements/create', [App\Http\Controllers\AnnouncementController::class, 'create'])->name('announcements.create');
        Route::post('/announcements', [App\Http\Controllers\AnnouncementController::class, 'store'])->name('announcements.store');
        Route::get('/announcements/{id}', [App\Http\Controllers\AnnouncementController::class, 'show'])->name('announcements.show');
        Route::get('/announcements/{id}/edit', [App\Http\Controllers\AnnouncementController::class, 'edit'])->name('announcements.edit');
        Route::put('/announcements/{id}', [App\Http\Controllers\AnnouncementController::class, 'update'])->name('announcements.update');
        Route::delete('/announcements/{id}', [App\Http\Controllers\AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    });

    // route for categories role:admin
    Route::group(['middleware' => ['auth', 'role:admin']], function () {
        Route::get('/categories', [App\Http\Controllers\CategoriesController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [App\Http\Controllers\CategoriesController::class, 'create'])->name('categories.create');
        Route::post('/categories', [App\Http\Controllers\CategoriesController::class, 'store'])->name('categories.store');
        Route::get('/categories/{id}', [App\Http\Controllers\CategoriesController::class, 'show'])->name('categories.show');
        Route::get('/categories/{id}/edit', [App\Http\Controllers\CategoriesController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{id}', [App\Http\Controllers\CategoriesController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{id}', [App\Http\Controllers\CategoriesController::class, 'destroy'])->name('categories.destroy');
    });

    // route for competitions role:admin
    Route::group(['middleware' => ['auth', 'role:admin']], function () {
        Route::get('/competitions', [App\Http\Controllers\CompetitionController::class, 'index'])->name('competitions.index');
        Route::get('/competitions/create', [App\Http\Controllers\CompetitionController::class, 'create'])->name('competitions.create');
        Route::post('/competitions', [App\Http\Controllers\CompetitionController::class, 'store'])->name('competitions.store');
        Route::get('/competitions/{id}', [App\Http\Controllers\CompetitionController::class, 'show'])->name('competitions.show');
        Route::get('/competitions/{id}/edit', [App\Http\Controllers\CompetitionController::class, 'edit'])->name('competitions.edit');
        Route::put('/competitions/{id}', [App\Http\Controllers\CompetitionController::class, 'update'])->name('competitions.update');
        Route::delete('/competitions/{id}', [App\Http\Controllers\CompetitionController::class, 'destroy'])->name('competitions.destroy');
    });

    // route for submissions role:admin 
    Route::group(['middleware' => ['auth', 'role:admin']], function () {
        Route::get('/submissions', [App\Http\Controllers\SubmissionController::class, 'index'])->name('submissions.index');
        Route::get('/submissions/{id}', [App\Http\Controllers\SubmissionController::class, 'show'])->name('submissions.show');
        Route::delete('/submissions/{id}', [App\Http\Controllers\SubmissionController::class, 'destroy'])->name('submissions.destroy');
    });

    // route for users role:admin
    Route::resource('users', App\Http\Controllers\UserController::class)
        ->middleware(['auth', 'role:admin']);

    Route::resource('challenges', App\Http\Controllers\ChallengesController::class)
        ->middleware(['auth', 'role:admin']);

    Route::resource('admin', App\Http\Controllers\AdminController::class)
        ->middleware(['auth', 'role:admin']);

    Route::resource('user_stats', App\Http\Controllers\UserStatsController::class)
        ->middleware(['auth', 'role:admin']);
    
    // learning
    Route::resource('learning', App\Http\Controllers\LearningController::class)
        ->middleware(['auth', 'role:admin']);
    
    


        Route::middleware(['auth', 'role:user'])->group(function () {
            Route::get('/profile/edit', [App\Http\Controllers\UserChallengeController::class, 'editProfile'])
                ->name('profile.edit');
        
            Route::put('/profile/update', [App\Http\Controllers\UserChallengeController::class, 'updateProfile'])
                ->name('profile.update');
        
            // Route::get('/dashboard-user', [App\Http\Controllers\UserChallengeController::class, 'dashboard'])
            //     ->name('dashboard.user');
        
            Route::get('/challenges/download/{file}', [App\Http\Controllers\UserChallengeController::class, 'download'])
                ->name('challenges.download');
        });
        

        Route::prefix('competition-user')->middleware(['auth', 'role:user'])->group(function () {
            Route::get('/list-competition', [App\Http\Controllers\CompetitionUserController::class, 'index'])->name('competition-user.index');
            Route::get('/competition/{id}/{question?}', [App\Http\Controllers\CompetitionUserController::class, 'detail'])->name('competition-user.detail');
            Route::post('/submit-answer', [App\Http\Controllers\CompetitionUserController::class, 'submitAnswer'])->name('competition-user.submit-answer');
        });

        Route::middleware(['auth', 'role:admin'])->group(function () {
            // Index - Menampilkan daftar submission
            Route::get('competition-submissions', [\App\Http\Controllers\CompetitionSubmissionController::class, 'index'])
                ->name('competition-submissions.index');
            
            // Show - Menampilkan detail submission
            Route::get('competition-submissions/{user_id}/{competition_id}', [\App\Http\Controllers\CompetitionSubmissionController::class, 'show'])
                ->name('competition-submissions.show');
            
            // Destroy - Menghapus submission
            Route::delete('competition-submissions/{id}', [\App\Http\Controllers\CompetitionSubmissionController::class, 'destroy'])
            ->name('competition-submissions.destroy');
        });
        
                

});

Route::get('{any}', [App\Http\Controllers\HomeController::class, 'index'])->name('index');