<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BaseController;
use App\Http\Controllers\Admin as Admin;

/*
|--------------------------------------------------------------------------
| Redirect Root
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/admin');
});

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
*/
Route::controller(Admin\Login\LoginController::class)->group(function () {
    Route::get('/admin', 'index');
    Route::post('/login', 'login')->name('login');
});

Route::controller(Admin\Login\ForgotPasswordController::class)->group(function () {
    Route::get('/admin/forget-password', 'index');
    Route::post('/admin/forget-password/store-token', 'store_token')
        ->name('admin.forget_password.store_token');

    Route::get('/admin/reset-password/create/{token}', 'create');
    Route::post('/admin/reset-password/match-token', 'match_token')
        ->name('admin.reset_password.match_token');

    Route::get('/admin/reset-password', fn () => abort(404));
});

/*
|--------------------------------------------------------------------------
| Protected Admin Routes
|--------------------------------------------------------------------------
*/
Route::group([
    'prefix' => 'admin',
    'middleware' => ['prevent-back-history', 'is_admin']
], function () {

    /*
    |----------------------------------------------------------------------
    | Dashboard
    |----------------------------------------------------------------------
    */
    Route::get('/dashboard', [Admin\Dashboard\DashboardController::class, 'index'])
        ->name('dashboard')
        ->middleware('permission:dashboard.view');

    /*
    |----------------------------------------------------------------------
    | MASTER MODULE
    |----------------------------------------------------------------------
    */
    Route::prefix('master')->group(function () {

        // Chips
        Route::controller(Admin\Master\ChipController::class)->group(function () {
            Route::get('chip', 'index')
                ->middleware('permission:chip.view');

            Route::post('chip/store', 'store')
                ->name('chip_value.store')
                ->middleware('permission:chip.create');

            Route::get('chip/data-table', 'data_table')
                ->middleware('permission:chip.view');

            Route::get('chip/edit/{id}', 'edit')
                ->middleware('permission:chip.edit');
        });

        // Referral Bonus
        Route::controller(Admin\Master\ReferralBonusController::class)->group(function () {
            Route::get('referral-bonus', 'index')
                ->middleware('permission:referral_bonus.view');

            Route::post('referral-bonus/store', 'store')
                ->name('referral_bonus.store')
                ->middleware('permission:referral_bonus.create');
        });

        // Game Settings
        Route::controller(Admin\Master\GameSettingController::class)->group(function () {
            Route::get('game-setting', 'index')
                ->middleware('permission:game_setting.view');

            Route::post('game-setting/store', 'store')
                ->name('game_setting.store')
                ->middleware('permission:game_setting.create');
        });
    });

    /*
    |----------------------------------------------------------------------
    | SETTINGS
    |----------------------------------------------------------------------
    */
    Route::controller(Admin\Settings\GeneralSettings::class)->group(function () {
        Route::get('general-setting', 'index')
            ->middleware('permission:general_setting.view');

        Route::post('general-settings-store', 'store')
            ->name('geraral.settings.store')
            ->middleware('permission:general_setting.update');
    });

    Route::controller(Admin\Settings\VisualSettings::class)->group(function () {
        Route::get('visual-setting', 'index')
            ->middleware('permission:visual_setting.view');

        Route::post('visual-settings-store', 'store')
            ->name('visual.settings.store')
            ->middleware('permission:visual_setting.update');
    });

    /*
    |----------------------------------------------------------------------
    | ROLES & PERMISSIONS
    |----------------------------------------------------------------------
    */
    Route::controller(Admin\SystemUsers\RolesPrivilegesController::class)->group(function () {
        Route::get('roles-privileges', 'index')
            ->middleware('permission:role.view');

        Route::get('roles-privileges/add', 'create')
            ->middleware('permission:role.create');

        Route::post('roles-privileges/store', 'store')
            ->name('roles-previllages.store')
            ->middleware('permission:role.create');

        Route::get('roles-privileges/data-table', 'data_table')
            ->middleware('permission:role.view');

        Route::get('roles-privileges/edit/{id}', 'edit')
            ->middleware('permission:role.edit');

        Route::get('roles-privileges/check-role-exist', 'check_role_exist')
            ->middleware('permission:role.view');

        Route::delete('roles-privileges/delete/{id}', 'destroy')
          ->middleware('permission:role.delete');
    
    });

    /*
    |----------------------------------------------------------------------
    | SYSTEM USERS
    |----------------------------------------------------------------------
    */
    Route::controller(Admin\SystemUsers\SystemUserController::class)->group(function () {
        Route::get('system-user', 'index')
            ->middleware('permission:user.view');

        Route::get('system-user/add', 'create')
            ->middleware('permission:user.create');

        Route::post('system-user/store', 'store')
            ->name('system-user.store')
            ->middleware('permission:user.create');

        Route::get('system-user/data-table', 'data_table')
            ->middleware('permission:user.view');

        Route::get('system-user/edit/{id}', 'edit')
            ->middleware('permission:user.edit');

        Route::get('system-user/check-user-exist', 'check_user_exist')
            ->middleware('permission:user.view');
    });

    /*
    |----------------------------------------------------------------------
    | AUTH ACTIONS
    |----------------------------------------------------------------------
    */
    Route::controller(Admin\Login\LoginController::class)->group(function () {
        Route::get('change-password', 'view_change_password');
        Route::post('change-password', 'change_password')->name('change-password');
        Route::get('logout', 'logout')->name('admin.logout');
    });

    /*
    |----------------------------------------------------------------------
    | COMMON / UTILITIES
    |----------------------------------------------------------------------
    */
    Route::controller(BaseController::class)->group(function () {
        Route::post('change-status', 'status');
        Route::get('linkstorage', 'link_storage');
        Route::get('clear', 'clear');
        Route::get('/404', 'not_found');
    });
});

/*
|--------------------------------------------------------------------------
| Fallback
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    return redirect('admin/404');
});
