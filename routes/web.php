<?php

use App\Http\Controllers\MessageController;
use App\Http\Controllers\PortfolioItemController;
use App\Http\Controllers\ShowcaseController;
use App\Models\Project;
use App\Models\VisitorMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [ShowcaseController::class, 'index'])->name('home');
Route::post('/contact-messages', [MessageController::class, 'store'])->name('contact.send');

Route::get('dashboard', function (Request $request) {
    $isOwner = (bool) $request->user()?->is_owner;

    return Inertia::render('Dashboard', [
        'summary' => [
            'projectCount' => Project::count(),
            'unreadMessages' => $isOwner ? VisitorMessage::where('is_read', false)->count() : 0,
            'totalMessages' => $isOwner ? VisitorMessage::count() : 0,
        ],
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'portfolio.owner'])->group(function () {
    Route::get('/admin/projects', [PortfolioItemController::class, 'index'])->name('projects.manage');
    Route::post('/admin/projects', [PortfolioItemController::class, 'store'])->name('projects.create');
    Route::put('/admin/projects/{project}', [PortfolioItemController::class, 'update'])->name('projects.edit');
    Route::delete('/admin/projects/{project}', [PortfolioItemController::class, 'destroy'])->name('projects.remove');

    Route::get('/admin/messages', [MessageController::class, 'index'])->name('inbox.list');
    Route::patch('/admin/messages/{visitorMessage}/toggle-read', [MessageController::class, 'toggleRead'])->name('inbox.toggle');
    Route::delete('/admin/messages/{visitorMessage}', [MessageController::class, 'destroy'])->name('inbox.delete');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
