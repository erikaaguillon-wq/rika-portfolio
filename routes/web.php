<?php

use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProjectController;
use App\Models\Message;
use App\Models\Project;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'projects' => Project::query()->latest()->get(),
    ]);
})->name('home');

Route::post('contact', [MessageController::class, 'store'])->name('contact.store');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('Dashboard', [
            'projectCount' => Project::query()->count(),
            'skills' => [
                'HTML',
                'CSS',
                'JavaScript',
                'PHP',
                'Database',
                'Frontend Design',
            ],
            'messagesCount' => Message::query()->count(),
            'unreadMessagesCount' => Message::query()->where('is_read', false)->count(),
        ]);
    })->name('dashboard');

    Route::get('dashboard/inbox', [MessageController::class, 'index'])->name('inbox');
    Route::patch('dashboard/inbox/{message}/read', [MessageController::class, 'markAsRead'])->name('inbox.read');
    Route::delete('dashboard/inbox/{message}', [MessageController::class, 'destroy'])->name('inbox.destroy');

    Route::get('dashboard/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::post('dashboard/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::match(['put', 'patch'], 'dashboard/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('dashboard/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
});

require __DIR__.'/settings.php';
