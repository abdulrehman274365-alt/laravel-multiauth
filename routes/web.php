<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\WorkspaceController;
use App\Http\Controllers\BoardAreaController;
use App\Http\Controllers\TicketsController;
use App\Http\Controllers\SprintController;
use App\Http\Controllers\ProjectController;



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



Route::get('/', function () {
    return view('welcome');
})->name('index');


Route::controller(SubscriptionController::class)->group(function () {
    Route::get('/plans', 'index')->name('plans.index');
});

Route::middleware(['auth'])->group(function () {

    Route::controller(SubscriptionController::class)->group(function () {
        Route::post('/purchase-plans', 'purchasePlan')->name('purchase.plan');
    });

    Route::middleware(['PurchasePlan'])->group(function () {

        Route::controller(UserController::class)->group(function () {
            Route::match(['get', 'post'], '/lock', 'LockScreen')->name('user.lock');
            Route::post('/un-lock', 'unLockScreen')->name('user.unlock');
        });

        Route::middleware(['isLocked'])->group(function () {

            Route::controller(WorkspaceController::class)->group(function () {
                Route::get('/workspaces', 'index')->name('workspaces.index');
                Route::get('/get-workspace', 'getWorkspace')->name('get.workspaces');
                Route::post('/workspaces-selected', 'workspaceSelected')->name('workspaces.selected');
                Route::post('/create-workspace', 'createWorkspace')->name('workspace.create');
            });

            Route::middleware(['isWorkspace'])->group(function () {

                Route::post('/update-workspace', [WorkspaceController::class, 'updateWorkspace'])->name('workspace.update');
                Route::get('/workspace-profile', [WorkspaceController::class, 'profile'])->name('workspace.profile');

                Route::controller(UserController::class)->group(function () {
                    Route::get('/dashboard', 'index')->name('dashboard');
                    Route::post('/dashboard/todos', 'storeTodo')->name('dashboard.todos.store');
                    Route::post('/dashboard/todos/{id}/toggle', 'toggleTodo')->name('dashboard.todos.toggle');
                    Route::delete('/dashboard/todos/{id}', 'destroyTodo')->name('dashboard.todos.destroy');
                    Route::post('/dashboard/notes', 'storeNote')->name('dashboard.notes.store');
                    Route::delete('/dashboard/notes/{id}', 'destroyNote')->name('dashboard.notes.destroy');
                    Route::get('/get-latest-logs', 'getLatestLogs')->name('get.latest.logs');
                    Route::get('/profile', 'profileView')->name('user.profile');
                    Route::get('/plan', 'planView')->name('user.plan');
                    Route::get('/settings', 'settingsView')->name('user.settings');
                    Route::post('/user-update-profile', 'userUpdateProfile')->name('user.update.profile');
                    Route::post('/user-change-password', 'userChangePassword')->name('user.change.password');
                    Route::post('/user-setup-pin', 'userSetupPin')->name('user.setup.pin');
                    Route::get('/recent-activity', 'userActivityLogs')->name('user.recent.activity');
                    Route::post('/workspace-invites/{invite}/accept', 'acceptWorkspaceInvite')->name('workspace.invites.accept');
                    Route::post('/workspace-invites/{invite}/ignore', 'ignoreWorkspaceInvite')->name('workspace.invites.ignore');
                    Route::post('/upload-profile-image', 'uploadProfileImage')->name('upload.profile.image');
                    Route::post('/default-profile-image', 'defaultProfileImage')->name('default.profile.image');
                    Route::post('/upload-bg-image', 'uploadBgImage')->name('upload.bg.image');
                    Route::post('/default-bg-image', 'defaultBgImage')->name('default.bg.image');
                    Route::post('/bg-color', 'updateBgColor')->name('user.bg.color');
                    Route::get('/user-night-mode-setting', 'userNightModeSetting')->name('user.night.mode.setting');
                    Route::get('/user-left-side-bar-setting', 'userLeftSideBarSetting')->name('user.left.side.bar.setting');
                });

                Route::middleware(['isAllowedFor:owner,hr'])->group(function () {
                    Route::post('/dashboard/announcements', [UserController::class, 'storeAnnouncement'])->name('dashboard.announcements.store');
                    Route::delete('/dashboard/announcements/{id}', [UserController::class, 'destroyAnnouncement'])->name('dashboard.announcements.destroy');
                    Route::post('/settings/workspace-users', [UserController::class, 'storeWorkspaceUser'])->name('workspace.users.store');
                    Route::post('/settings/workspace-users/create', [UserController::class, 'createWorkspaceEmployee'])->name('workspace.users.create');
                    Route::post('/settings/workspace-users/password', [UserController::class, 'resetWorkspaceUserPassword'])->name('workspace.users.password');
                    Route::post('/settings/workspace-users/invite/cancel', [UserController::class, 'cancelWorkspaceInvite'])->name('workspace.invites.cancel');
                    Route::match(['get', 'post'], '/settings/users', [UserController::class, 'workspaceUserSettingView'])
                        ->name('user.workspace.settings');
                });

                Route::middleware(['isAllowedFor:owner,accountant'])->group(function () {
                    Route::controller(UserController::class)->group(function () {
                        Route::match(['get', 'post'], '/settings/users', [UserController::class, 'workspaceUserSettingView'])
                            ->name('user.workspace.settings');
                    });
                    Route::prefix('items')
                        ->controller(ItemController::class)
                        ->group(function () {
                            Route::get('/', 'index')->name('items.index');
                            Route::get('/all', 'allItems')->name('items.all');
                            Route::get('/categories/all', 'allCategories')->name('items.categories.all');
                            Route::get('/categories/create', 'createCategory')->name('items.categories.create');
                            Route::post('/categories', 'storeCategory')->name('items.categories.store');
                            Route::get('/categories/{id}', 'showCategory')->name('items.categories.show');
                            Route::get('/categories/{id}/edit', 'editCategory')->name('items.categories.edit');
                            Route::post('/categories/{id}', 'updateCategory')->name('items.categories.update');
                            Route::delete('/categories/{id}', 'destroyCategory')->name('items.categories.delete');
                            Route::get('/vendors', 'allVendors')->name('items.vendors');
                            Route::post('/vendors', 'storeVendor')->name('items.vendors.store');
                            Route::post('/vendors/{id}', 'updateVendor')->name('items.vendors.update');
                            Route::delete('/vendors/{id}', 'destroyVendor')->name('items.vendors.delete');
                            Route::get('/create', 'create')->name('items.create');
                            Route::post('/store', 'store')->name('items.store');
                            Route::get('/{id}/edit', 'edit')->name('items.edit');
                            Route::post('/{id}', 'update')->name('items.update');
                            Route::delete('/{id}', 'destroy')->name('items.delete');
                            Route::get('/{id}', 'show')->name('items.show');
                        });
                    Route::prefix('orders')
                        ->controller(OrderController::class)
                        ->group(function () {
                            Route::get('/', 'index')->name('orders.index');
                            Route::get('/create', 'create')->name('orders.create');
                            Route::get('/buyers', 'buyers')->name('orders.buyers');
                            Route::post('/buyers', 'storeBuyer')->name('orders.buyers.store');
                            Route::post('/buyers/{id}/status', 'toggleBuyer')->name('orders.buyers.status');
                            Route::post('/buyers/{id}', 'updateBuyer')->name('orders.buyers.update');
                            Route::post('/', 'store')->name('orders.store');
                            Route::get('/{id}/receipt', 'receipt')->name('orders.receipt');
                            Route::get('/{id}', 'show')->name('orders.show');
                        });
                    Route::prefix('workspace-board')
                        ->controller(BoardAreaController::class)
                        ->group(function () {

                            Route::get('/', 'menu')->name('board.menu');
                            Route::get('/boards', 'index')->name('board.index');
                            Route::get('/create', 'create')->name('board.create');
                            Route::post('/store', 'store')->name('board.store');
                            Route::post('/reorder', 'reorder')->name('board.reorder');
                            Route::post('/update/{id}', 'update')->name('board.update');
                            Route::delete('/delete/{id}', 'destroy')->name('board.delete');
                        });
                    Route::prefix('workspace-board/tickets')
                        ->controller(TicketsController::class)
                        ->group(function () {

                            Route::get('/', 'index')->name('tickets.index');
                            Route::post('/store', 'store')->name('tickets.store');
                            Route::post('/update/{id}', 'update')->name('tickets.update');
                            Route::post('/reorder', 'reorder')->name('tickets.reorder');
                            Route::post('/add-to-sprint', 'addToCurrentSprint')->name('tickets.add.sprint');
                            Route::post('/updated-status', 'updateStatus')->name('tickets.udpate.status');
                            Route::delete('/delete/{id}', 'destroy')->name('tickets.delete');
                            Route::get('/attachments/{id}/download', 'downloadAttachment')->name('tickets.attachments.download');
                        });

                    Route::prefix('workspace-board/sprint')
                        ->controller(SprintController::class)
                        ->group(function () {

                            Route::get('/', 'index')->name('sprint.index');
                            Route::get('/create', 'create')->name('sprint.create');
                            Route::post('/store', 'store')->name('sprint.store');
                            Route::post('/start/{id}', 'start')->name('sprint.start');
                            Route::get('/view/{id}', 'view')->name('sprint.view');
                            Route::post('/remove-ticket', 'removeTicket')->name('sprint.remove.ticket');
                        });
                });

                Route::middleware(['isAllowedFor:owner'])
                    ->prefix('projects')
                    ->controller(ProjectController::class)
                    ->group(function () {
                        Route::get('/', 'index')->name('projects.index');
                        Route::get('/create', 'create')->name('projects.create');
                        Route::post('/store', 'store')->name('projects.store');
                        Route::get('/view/{id}', 'show')->name('projects.show');
                        Route::post('/view/{id}/labels/{label}/visibility', 'updateLabelVisibility')->name('projects.labels.visibility');
                        Route::get('/edit/{id}', 'edit')->name('projects.edit');
                        Route::post('/update/{id}', 'update')->name('projects.update');
                        Route::delete('/delete/{id}', 'destroy')->name('projects.delete');
                    });
            });
        });
    });
});




require __DIR__ . '/auth.php';



Route::middleware(['auth:admin'])->group(function () {
    Route::controller(AdminController::class)->group(function () {
        Route::get('/admin/dashboard', 'dashboardView')->name('admin.dashboard');
    });
});



require __DIR__ . '/adminauth.php';
