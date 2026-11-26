<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('do-login', [App\Http\Controllers\Api\AuthController::class, 'doLogin']);
Route::get('support', [App\Http\Controllers\Api\AppConfigurationInformationController::class, 'getSupport']);
Route::get('term-and-condition', [App\Http\Controllers\Api\AppConfigurationInformationController::class, 'getTermAndCondition']);
Route::get('privacy-policy', [App\Http\Controllers\Api\AppConfigurationInformationController::class, 'getPrivacyPolicy']);

Route::post('update-mainteance-schedule/{id}', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'updateMaintenanceStatusDev']);

Route::prefix('maintenance-schedule')->group(function () {
    Route::get('{maintenance_schedule}/maintenance-asset-detail/{maintenance_asset_uuid}/download-pdf', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'downloadPDF']);
});

Route::get('security/patrol/schedule/{uuid}/patrol-schedule-area/{patrol_schedule_area_uuid}/download-pdf', [App\Http\Controllers\Api\Security\Patrol\PatrolScheduleController::class, 'downloadPDF']);

Route::get('housekeeping/upkeep/schedule/{uuid}/upkeep-schedule-area/{upkeep_schedule_area_uuid}/download-pdf', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepScheduleController::class, 'downloadPDF']);

// for sync DB to new rule in branch v2.1.0 multiple asset (CHECK FIRST)
// Route::post('transfer-pras-3273200905950001', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'transferTechnicianWhoInChargeToTechnicianOn']);


Route::group(['middleware' => 'auth:api'], function () {
    require __DIR__ . '/broadcast.php';

    Route::get('my-manager', [App\Http\Controllers\Api\AuthController::class, 'getMyManager']);
    Route::get('get-user-notification', [App\Http\Controllers\Api\NotificationController::class, 'getUserNotification']);
    Route::put('read-notification/{uuid}', [App\Http\Controllers\Api\NotificationController::class, 'readNotification']);

    Route::prefix('attendance')->group(function () {
        Route::post('do-absent', [App\Http\Controllers\Api\AttendanceController::class, 'doAbsent']);
        Route::get('{uuid?}', [App\Http\Controllers\Api\AttendanceController::class, 'getUserAttendance']);
    });

    Route::post('do-logout', [App\Http\Controllers\Api\AuthController::class, 'doLogout']);
    Route::get('get-user-session-information', [App\Http\Controllers\Api\AuthController::class, 'getUserSessionInformation']);
    Route::put('update-profile', [App\Http\Controllers\Api\AuthController::class, 'updateProfile']);
    Route::put('update-password', [App\Http\Controllers\Api\AuthController::class, 'updatePassword']);
    Route::post('upload-file', [App\Http\Controllers\Api\FileStorageController::class, 'uploadImage']);

    Route::get('technician-performance', [App\Http\Controllers\Api\AuthController::class, 'getTechnicianPerformance']);

    Route::prefix('site-category')->group(function () {
        Route::get('', [App\Http\Controllers\Api\SiteCategoryController::class, 'get']);
    });

    Route::prefix('asset-brand')->group(function () {
        Route::get('', [App\Http\Controllers\Api\AssetBrandController::class, 'get']);
    });

    Route::prefix('asset-category')->group(function () {
        Route::get('', [App\Http\Controllers\Api\AssetCategoryController::class, 'get']);
    });

    Route::prefix('asset-sub-category')->group(function () {
        Route::get('', [App\Http\Controllers\Api\AssetSubCategoryController::class, 'get']);
    });

    Route::prefix('site')->group(function () {
        Route::get('', [App\Http\Controllers\Api\SiteController::class, 'get']);
        Route::get('asset-category-counter', [App\Http\Controllers\Api\SiteController::class, 'getSiteAssetCategoryCounter']);
        Route::get('maintenance-status-counter', [App\Http\Controllers\Api\SiteController::class, 'getSiteMaintenanceStatusCounter']);
    });

    Route::prefix('asset')->group(function () {
        Route::get('', [App\Http\Controllers\Api\AssetController::class, 'get']);
    });

    Route::prefix('maintenance-schedule')->group(function () {
        Route::get('history', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'history']);
        Route::post('check-site-asset', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'checkIfAssetHaveScheduleTechnician']);
        Route::post('create-recurring', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'createRecurringMaintenanceSchedule']);
        Route::post('create-complaint', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'createComplaintMaintenanceSchedule']);
        Route::post('create', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'createMaintenanceSchedule']);
        Route::post('check-site-asset', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'checkIfAssetHaveScheduleTechnician']);
        Route::post('finish', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'finish']);
        Route::post('delete-by-date-range', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'deleteByDateRange']);
        Route::get('', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'get']);
        Route::post('edit', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'editMaintenanceschedule']);
        Route::get('get-technician', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'getTechnician']);
        Route::get('technician-today-attendance', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'technicianTodayAttendance']);
    });

    Route::prefix('maintenance-asset')->group(function () {
        Route::get('history', [App\Http\Controllers\Api\MaintenanceAssetController::class, 'history']);
        Route::get('{uuid?}', [App\Http\Controllers\Api\MaintenanceAssetController::class, 'get']);
        Route::post('start', [App\Http\Controllers\Api\MaintenanceAssetController::class, 'startMaintenanceAsset']);
        Route::post('pending', [App\Http\Controllers\Api\MaintenanceAssetController::class, 'pendingMaintenanceAsset']);
        Route::post('request-approval', [App\Http\Controllers\Api\MaintenanceAssetController::class, 'requestApprovalMaintenanceAsset']);
        Route::post('finish-or-reject', [App\Http\Controllers\Api\MaintenanceAssetController::class, 'approveOrRejectMaintenanceAsset']);
        Route::post('ganti-sparepart-status', [App\Http\Controllers\Api\MaintenanceAssetController::class, 'setIsGantiSparepartMaintenanceAsset']);
    });

    Route::prefix('report')->group(function () {
        Route::get('get-technician-performance', [App\Http\Controllers\Api\AuthController::class, 'getTechnicianPerformance']);
        Route::get('get-technician-active-per-maintenance-completed', [App\Http\Controllers\Api\DashboardReportController::class, 'teknisiAktifPerMaintenanceSelesai']);
        Route::get('get-security-active-per-patrol-completed', [App\Http\Controllers\Api\DashboardReportController::class, 'securityAktifPerPatrolSelesai']);
        Route::get('get-housekeeping-active-per-upkeep-completed', [App\Http\Controllers\Api\DashboardReportController::class, 'housekeepingAktifPerUpkeepSelesai']);
        Route::get('get-security-statistics', [App\Http\Controllers\Api\DashboardReportController::class, 'securityStatisticChart']);
        Route::get('get-housekeeping-statistics', [App\Http\Controllers\Api\DashboardReportController::class, 'housekeepingStatisticChart']);
    });


    Route::prefix('incident-report')->group(function () {
        Route::post('', [App\Http\Controllers\Api\IncidentReportController::class, 'store']);
        Route::put('{incident_report}/approve', [App\Http\Controllers\Api\IncidentReportController::class, 'approve']);
        Route::get('{incident_report?}', [App\Http\Controllers\Api\IncidentReportController::class, 'get']);
    });

    Route::prefix('complaint')->group(function () {
        Route::get('{complaint?}', [App\Http\Controllers\Api\ComplaintController::class, 'get']);
        Route::post('{complaint}/accept', [App\Http\Controllers\Api\ComplaintController::class, 'accept']);
        Route::post('{complaint}/reject', [App\Http\Controllers\Api\ComplaintController::class, 'reject']);
    });

    // UPDATE
    // multiple asset, multiple technician, maintenance schedule and complaint
    Route::prefix('recurring-maintenance')->group(function () {
        Route::post('', [App\Http\Controllers\Api\RecurringMaintenanceController::class, 'createRecurringMaintenanceSchedule']);
        Route::get('type', [App\Http\Controllers\Api\RecurringMaintenanceController::class, 'getType']);
        Route::get('weekly-type', [App\Http\Controllers\Api\RecurringMaintenanceController::class, 'getWeeklyRecurrenceType']);
        Route::get('{maintenance_title_uuid}/schedule/{maintenance_schedule_uuid?}', [App\Http\Controllers\Api\RecurringMaintenanceController::class, 'getSchedule']);
        Route::get('{maintenance_title_uuid?}', [App\Http\Controllers\Api\RecurringMaintenanceController::class, 'getTitle']);
        
    });

    Route::prefix('maintenance-schedule')->group(function () {
        Route::prefix('multiple-asset')->group(function () {
            Route::prefix('complaint')->group(function () {
                Route::post('edit', [App\Http\Controllers\Api\MultipleAssetComplaintMaintenanceController::class, 'editComplaint']);
                Route::post('', [App\Http\Controllers\Api\MultipleAssetComplaintMaintenanceController::class, 'createComplaint']);
            });
            
            Route::post('start', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'startSchedule']);
            Route::post('pending', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'pendingSchedule']);
            Route::post('request-approval', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'requestApprovalMultipleAssetMaintenanceSchedule']);
            Route::post('finish-or-reject', [App\Http\Controllers\Api\MaintenanceScheduleController::class, 'finishOrRejectSchedule']);
        });
        
    });
    
    Route::get('home-manager', [App\Http\Controllers\Api\Home\HomeManagerController::class, 'managerHome']);

    require __DIR__ . '/api/security/security.php';
    require __DIR__ . '/api/housekeeping/housekeeping.php';
    require __DIR__ . '/api/home/home.php';
});