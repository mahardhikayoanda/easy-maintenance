<?php

use App\Jobs\SendWA;
use App\Libraries\Wablas;
use App\Models\Area;
use App\Models\Security\MasterData\AreaLocationSecurity;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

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
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::post('upload-file', [App\Http\Controllers\Api\FileStorageController::class, 'uploadImage']);

Route::get('generate-visitor-card', [App\Http\Controllers\Web\Security\GuestBook\GuestBookController::class, 'generateVisitorCard']);

Route::get('complaint-form/{area}', [App\Http\Controllers\ComplaintPublicFormController::class, 'complaintForm']);
Route::post('complaint-form/{area}/submit', [App\Http\Controllers\ComplaintPublicFormController::class, 'submitForm'])->name('complaint-form.submit');
Route::get('get-area-location', [App\Http\Controllers\ComplaintPublicFormController::class, 'getAreaLocation'])->name('complaint-form.get-area-location');
Route::get('get-area/{area_location_uuid}', [App\Http\Controllers\ComplaintPublicFormController::class, 'getArea'])->name('complaint-form.get-area');

Route::get('cobalagi', function() {
    AreaLocationSecurity::create([
                        'security_id' => 220,
                        'area_location_id' => 1,
                    ]);
});

Route::get('test-pras-3273200905950001', function () {
    return app('GetTotalSiteImageSizeService')->execute([]);
});

Route::group(['middleware' => ['auth']], function () {
    Route::get('file-storage/{uuid}', [App\Http\Controllers\Api\FileStorageController::class, 'get']);
    Route::group(['prefix' => 'role'], function () {
        Route::group(['prefix' => '{uuid}/permission'], function () {
            Route::get('grid', [App\Http\Controllers\PermissionController::class, 'grid'])->name('role.permission.grid');
            Route::get('', [App\Http\Controllers\PermissionController::class, 'index'])->name('role.permission');
            Route::put('update-role', [App\Http\Controllers\PermissionController::class, 'updateRole'])->name('role.permission.grid');
        });
        Route::get('grid', [App\Http\Controllers\RoleController::class, 'grid'])->name('role.grid');
    });

    Route::group(['prefix' => 'dashboard'], function () {
        Route::get('total-aset', [App\Http\Controllers\DashboardReportController::class, 'totalAset'])->name('total-aset.grid');
        Route::get('total-merk', [App\Http\Controllers\DashboardReportController::class, 'totalMerk'])->name('total-merk.grid');
        Route::get('chart-one', [App\Http\Controllers\DashboardReportController::class, 'teknisiAktifPerMaintenanceSelesai'])->name('chart-one');
        Route::get('chart-two', [App\Http\Controllers\DashboardReportController::class, 'totalJadwalKerja'])->name('chart-two');
        Route::get('chart-three', [App\Http\Controllers\DashboardReportController::class, 'totalKomplain'])->name('chart-three');
        Route::get('total-engineering-image-size', [App\Http\Controllers\DashboardReportController::class, 'totalEngineeringImageSize'])->name('total-engineering-image-size');
        // Route::get('total-security-image-size', [App\Http\Controllers\DashboardReportController::class, 'totalSecurityImageSize'])->name('total-security-image-size');
        // Route::get('total-housekeeping-image-size', [App\Http\Controllers\DashboardReportController::class, 'totalHousekeepingImageSize'])->name('total-housekeeping-image-size');
    });

    Route::group(['prefix' => 'attendance'], function () {
        Route::get('', [App\Http\Controllers\AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('{uuid}/detail', [App\Http\Controllers\AttendanceController::class, 'detail'])->name('attendance.detail');
        Route::get('grid', [App\Http\Controllers\AttendanceController::class, 'grid'])->name('attendance.index');
        Route::get('download-report', [App\Http\Controllers\AttendanceController::class, 'downloadAttendanceReportExcel'])->name('attendance.download.attendance-report');
    });
    Route::group(['prefix' => 'user'], function () {
        Route::group(['prefix' => '{user}/technician-performance'], function () {
            Route::get('', [App\Http\Controllers\TechnicianPerformanceController::class, 'index'])->name('technician.performance');
            Route::get('download-pdf', [App\Http\Controllers\TechnicianPerformanceController::class, 'downloadPDF'])->name('technician.performance.download-pdf');
            Route::get('statistic', [App\Http\Controllers\TechnicianPerformanceController::class, 'technicianPerfomanceStatistic'])->name('technician.performance.statistic');
        });
        Route::get('get-housekeeping/{uuid?}', [App\Http\Controllers\UserController::class, 'getHousekeeping'])->name('housekeeping.get');
        Route::get('get-security/{uuid?}', [App\Http\Controllers\UserController::class, 'getSecurity'])->name('security.get');
        Route::get('get-technician/{uuid?}', [App\Http\Controllers\UserController::class, 'getTechnician'])->name('technician.get');
        Route::get('get-security-area/{uuid?}', [App\Http\Controllers\UserController::class, 'getSecurityAreasByLocation'])->name('user.get-security-area');
        Route::get('get-housekeeping-area/{uuid?}', [App\Http\Controllers\UserController::class, 'getHousekeepingAreasByLocation'])->name('user.get-housekeeping-area');
        Route::get('grid', [App\Http\Controllers\UserController::class, 'grid'])->name('user.grid');

        Route::get('get-housekeeping/{uuid?}', [App\Http\Controllers\UserController::class, 'getHousekeeping'])->name('housekeeping.get');
        Route::get('get-security/{uuid?}', [App\Http\Controllers\UserController::class, 'getSecurity'])->name('security.get');
    });

    Route::group(['prefix' => 'site-category'], function () {
        Route::get('get/{uuid?}', [App\Http\Controllers\SiteCategoryController::class, 'get'])->name('site-category.get');
        Route::get('grid', [App\Http\Controllers\SiteCategoryController::class, 'grid'])->name('site-category.grid');
    });

    Route::group(['prefix' => 'asset-category'], function () {
        Route::get('get/{uuid?}', [App\Http\Controllers\AssetCategoryController::class, 'get'])->name('asset-category.get');
        Route::get('grid', [App\Http\Controllers\AssetCategoryController::class, 'grid'])->name('asset-category.grid');
    });

    Route::group(['prefix' => 'asset-sub-category'], function () {
        Route::get('get/{uuid?}', [App\Http\Controllers\AssetSubCategoryController::class, 'get'])->name('asset-sub-category.get');
        Route::get('grid', [App\Http\Controllers\AssetSubCategoryController::class, 'grid'])->name('asset-sub-category.grid');
    });

    Route::group(['prefix' => 'area'], function () {
        Route::group(['prefix' => '{area}/site-asset'], function () {
            Route::get('grid', [App\Http\Controllers\AreaSiteAssetController::class, 'grid'])->name('area.site-asset.grid');
            Route::get('available', [App\Http\Controllers\AreaSiteAssetController::class, 'getUnsignedSiteAsset'])->name('area.site-asset.available');
        });
        Route::group(['prefix' => '{area}/security-area'], function () {
            Route::get('grid', [App\Http\Controllers\AreaSecurityAreaController::class, 'grid'])->name('area.security-area.grid');
            Route::get('available', [App\Http\Controllers\AreaSecurityAreaController::class, 'getUnsignedSecurityArea'])->name('area.security-area.available');
        });
        Route::group(['prefix' => '{area}/housekeeping-area'], function () {
            Route::get('grid', [App\Http\Controllers\AreaHousekeepingAreaController::class, 'grid'])->name('area.housekeeping-area.grid');
            Route::get('available', [App\Http\Controllers\AreaHousekeepingAreaController::class, 'getUnsignedHousekeepingArea'])->name('area.housekeeping-area.available');
        });
        Route::get('{area}/complaint-form-qr', [App\Http\Controllers\AreaController::class, 'getComplaintFormQrCode'])->name('area.download-qr');
        Route::get('get/{area?}', [App\Http\Controllers\AreaController::class, 'get'])->name('area.get');
        Route::get('grid', [App\Http\Controllers\AreaController::class, 'grid'])->name('area.grid');
    });

    Route::group(['prefix' => 'asset-brand'], function () {
        Route::get('grid', [App\Http\Controllers\AssetBrandController::class, 'grid'])->name('asset-brand.grid');
    });

    Route::group(['prefix' => 'site'], function () {
        Route::get('grid', [App\Http\Controllers\SiteController::class, 'grid'])->name('site.grid');
    });

    Route::group(['prefix' => 'site-manager'], function () {
        Route::get('list-manager', [App\Http\Controllers\SiteManagerController::class, 'getAssignedManagerBySite']);
        Route::put('{id}/toggle-notification', [App\Http\Controllers\SiteManagerController::class, 'toggleNotification']);
        Route::get('grid', [App\Http\Controllers\SiteManagerController::class, 'grid'])->name('site-manager.grid');
    });

    Route::group(['prefix' => 'site-admin'], function () {
        Route::get('grid', [App\Http\Controllers\SiteAdminController::class, 'grid'])->name('site-admin.grid');
        Route::put('{id}/toggle-notification', [App\Http\Controllers\SiteAdminController::class, 'toggleNotification']);
    });

    Route::group(['prefix' => 'site-technician'], function () {
        Route::get('grid', [App\Http\Controllers\SiteTechnicianController::class, 'grid'])->name('site-technician.grid');
        Route::put('{id}/toggle-notification', [App\Http\Controllers\SiteTechnicianController::class, 'toggleNotification']);
    });

    Route::group(['prefix' => 'site-customer-service'], function () {
        Route::put('{id}/toggle-notification', [App\Http\Controllers\SiteCustomerServiceController::class, 'toggleNotification']);
        Route::get('grid', [App\Http\Controllers\SiteCustomerServiceController::class, 'grid'])->name('site-customer-service.grid');
    });

    Route::group(['prefix' => 'asset'], function () {
        Route::group(['prefix' => '{uuid}/site-asset-handling-type'], function () {
            Route::get('grid', [App\Http\Controllers\SiteAssetHandlingTypeController::class, 'grid'])->name('site-asset-handling-type.grid');
        });
        Route::group(['prefix' => '{uuid}/site-asset-image'], function () {
            Route::get('grid', [App\Http\Controllers\SiteAssetImageController::class, 'grid'])->name('site-asset-image.grid');
        });
        Route::group(['prefix' => '{uuid}/site-asset-file'], function () {
            Route::get('grid', [App\Http\Controllers\SiteAssetFileController::class, 'grid'])->name('site-asset-file.grid');
        });
        Route::get('get/{uuid?}', [App\Http\Controllers\AssetController::class, 'get'])->name('asset.get');
        Route::get('qr-code/{uuid}', [App\Http\Controllers\AssetController::class, 'getQrCode'])->name('asset.get-qr-code');
        Route::get('grid', [App\Http\Controllers\AssetController::class, 'grid'])->name('asset.grid');
        Route::get('export', [App\Http\Controllers\AssetController::class, 'export'])->name('asset.export');
        Route::group(['prefix' => '{asset_uuid}/history'], function () {
            Route::get('', [App\Http\Controllers\AssetHistoryController::class, 'index'])->name('asset.history');
            Route::get('grid', [App\Http\Controllers\AssetHistoryController::class, 'grid'])->name('asset.history.grid');
        });
    });

    Route::group(['prefix' => 'maintenance-asset-handling-type'], function () {
        Route::get('grid', [App\Http\Controllers\MaintenanceAssetHandlingTypeController::class, 'grid'])->name('maintenance-asset-handling-type.grid');
        Route::get('get/{uuid?}', [App\Http\Controllers\MaintenanceAssetHandlingTypeController::class, 'get'])->name('maintenance-asset-handling-type.get');
    });

    Route::group(['prefix' => 'handling-type-template'], function () {
        Route::group(['prefix' => '{uuid}/item'], function () {
            Route::post('re-order', [App\Http\Controllers\HandlingTypeTemplateItemController::class, 'reOrder'])->name('handling-type-template-item.re-order');
            Route::get('grid', [App\Http\Controllers\HandlingTypeTemplateItemController::class, 'grid'])->name('handling-type-template-item.grid');
            Route::get('/get-available', [App\Http\Controllers\HandlingTypeTemplateItemController::class, 'getAvailableAssetHandlingType'])->name('handling-type-template-item.get-available');
        });
        Route::get('grid', [App\Http\Controllers\HandlingTypeTemplateController::class, 'grid'])->name('handling-type-template.grid');
    });

    Route::group(['prefix' => 'maintenance-reminder'], function () {
        Route::get('grid', [App\Http\Controllers\MaintenanceReminderController::class, 'grid'])->name('maintenance-reminder.grid');
    });

    Route::group(['prefix' => 'maintenance-schedule'], function () {
        Route::get('download-pdf', [App\Http\Controllers\MaintenanceScheduleController::class, 'downloadPDF'])->name('maintenance-schedule.download-pdf');
        Route::get('download-list-maintenance-pdf', [App\Http\Controllers\MaintenanceScheduleController::class, 'downloadListMaintenancePDF'])->name('maintenance-schedule.download-list-maintenance-pdf');
        Route::get('grid', [App\Http\Controllers\MaintenanceScheduleController::class, 'grid'])->name('maintenance-schedule.grid');
    });

    Route::group(['prefix' => 'app-config'], function () {
        Route::get('grid', [App\Http\Controllers\AppConfigurationInformationController::class, 'grid'])->name('app-configuration-information.grid');
    });

    Route::group(['prefix' => 'complaint'], function () {
        Route::get('grid', [App\Http\Controllers\ComplaintController::class, 'grid'])->name('complaint.grid');
        Route::get('proceed-to-manager/{complaint}', [App\Http\Controllers\ComplaintController::class, 'proceedToManagerForm'])->name('complaint.proceed-to-manager');
        Route::get('accept-or-reject/{complaint}', [App\Http\Controllers\ComplaintController::class, 'acceptOrRejectComplaintForm'])->name('complaint.accept-or-reject');
        Route::put('proceed-to-manager/{complaint}', [App\Http\Controllers\ComplaintController::class, 'proceedToManager'])->name('complaint.proceed-to-manager.update');
        Route::put('accept/{complaint}', [App\Http\Controllers\ComplaintController::class, 'acceptComplaint'])->name('complaint.accept-or-reject.accept');
        Route::put('reject/{complaint}', [App\Http\Controllers\ComplaintController::class, 'rejectComplaint'])->name('complaint.accept-or-reject.reject');
    });

    Route::prefix('incident-report')->group(function () {
        Route::get('grid', [App\Http\Controllers\IncidentReportController::class, 'grid']);
        Route::get('{incident_report}/download-pdf', [App\Http\Controllers\IncidentReportController::class, 'downloadPDF']);
        Route::put('{incident_report_uuid}/approve', [\App\Http\Controllers\IncidentReportController::class, 'approve'])->name('incident.approve');
    });

    Route::resource('incident-report', App\Http\Controllers\IncidentReportController::class, [
        'names' => [
            'index' => 'incident-report',
            'show' => 'incident-report.show',
            'edit' => 'incident-report.edit',
            'update' => 'incident-report.update',
            'delete' => 'incident-report.delete'
        ],
    ]);

    Route::resource('profile', App\Http\Controllers\ProfileController::class, [
        'names' => [
            'index' => 'profile',
            'update' => 'profile.update',
        ],
    ]);

    Route::resource('app-config', App\Http\Controllers\AppConfigurationInformationController::class, [
        'names' => [
            'index' => 'app-configuration-information',
            'edit' => 'app-configuration-information.edit',
            'update' => 'app-configuration-information.update',
        ],
    ]);


    Route::resource('role', App\Http\Controllers\RoleController::class, [
        'names' => [
            'index' => 'role',
            'create' => 'role.create',
            'store' => 'role.store',
            'edit' => 'role.edit',
            'update' => 'role.update',
            'delete' => 'role.delete'
        ],
    ]);

    Route::resource('user', App\Http\Controllers\UserController::class, [
        'names' => [
            'index' => 'user',
            'create' => 'user.create',
            'store' => 'user.store',
            'edit' => 'user.edit',
            'update' => 'user.update',
            'delete' => 'user.delete'
        ],
    ]);

    Route::resource('site-category', App\Http\Controllers\SiteCategoryController::class, [
        'names' => [
            'index' => 'site-category',
            'create' => 'site-category.create',
            'store' => 'site-category.store',
            'edit' => 'site-category.edit',
            'update' => 'site-category.update',
            'delete' => 'site-category.delete'
        ],
    ]);

    Route::resource('asset-category', App\Http\Controllers\AssetCategoryController::class, [
        'names' => [
            'index' => 'asset-category',
            'create' => 'asset-category.create',
            'store' => 'asset-category.store',
            'edit' => 'asset-category.edit',
            'update' => 'asset-category.update',
            'delete' => 'asset-category.delete'
        ],
    ]);

    Route::resource('area', App\Http\Controllers\AreaController::class, [
        'names' => [
            'index' => 'area',
            'create' => 'area.create',
            'store' => 'area.store',
            'edit' => 'area.edit',
            'update' => 'area.update',
            'delete' => 'area.delete'
        ],
    ]);

    Route::resource('area/{area}/site-asset', App\Http\Controllers\AreaSiteAssetController::class, [
        'names' => [
            'index' => 'area.site-asset',
            'create' => 'area.site-asset.create',
            'store' => 'area.site-asset.store',
            'edit' => 'area.site-asset.edit',
            'update' => 'area.site-asset.update',
            'delete' => 'area.site-asset.delete'
        ],
    ]);

    Route::resource('area/{area}/security-area', App\Http\Controllers\AreaSecurityAreaController::class, [
        'names' => [
            'index' => 'area.security-area',
            'create' => 'area.security-area.create',
            'store' => 'area.security-area.store',
            'edit' => 'area.security-area.edit',
            'update' => 'area.security-area.update',
            'delete' => 'area.security-area.delete'
        ],
    ]);

    Route::resource('area/{area}/housekeeping-area', App\Http\Controllers\AreaHousekeepingAreaController::class, [
        'names' => [
            'index' => 'area.housekeeping-area',
            'create' => 'area.housekeeping-area.create',
            'store' => 'area.housekeeping-area.store',
            'edit' => 'area.housekeeping-area.edit',
            'update' => 'area.housekeeping-area.update',
            'delete' => 'area.housekeeping-area.delete'
        ],
    ]);

    Route::resource('asset-sub-category', App\Http\Controllers\AssetSubCategoryController::class, [
        'names' => [
            'index' => 'asset-sub-category',
            'create' => 'asset-sub-category.create',
            'store' => 'asset-sub-category.store',
            'edit' => 'asset-sub-category.edit',
            'update' => 'asset-sub-category.update',
            'delete' => 'asset-sub-category.delete'
        ],
    ]);

    Route::resource('asset-brand', App\Http\Controllers\AssetBrandController::class, [
        'names' => [
            'index' => 'asset-brand',
            'create' => 'asset-brand.create',
            'store' => 'asset-brand.store',
            'edit' => 'asset-brand.edit',
            'update' => 'asset-brand.update',
            'delete' => 'asset-brand.delete'
        ],
    ]);


    Route::resource('maintenance-asset-handling-type', App\Http\Controllers\MaintenanceAssetHandlingTypeController::class, [
        'names' => [
            'index' => 'maintenance-asset-handling-type',
            'create' => 'maintenance-asset-handling-type.create',
            'store' => 'maintenance-asset-handling-type.store',
            'edit' => 'maintenance-asset-handling-type.edit',
            'update' => 'maintenance-asset-handling-type.update',
            'delete' => 'maintenance-asset-handling-type.delete'
        ],
    ]);

    Route::resource('handling-type-template/{uuid}/item', App\Http\Controllers\HandlingTypeTemplateItemController::class, [
        'names' => [
            'index' => 'handling-type-template-item',
            'store' => 'handling-type-template-item.store',
            'delete' => 'handling-type-template-item.delete'
        ],
    ]);

    Route::resource('handling-type-template', App\Http\Controllers\HandlingTypeTemplateController::class, [
        'names' => [
            'index' => 'handling-type-template',
            'create' => 'handling-type-template.create',
            'store' => 'handling-type-template.store',
            'edit' => 'handling-type-template.edit',
            'update' => 'handling-type-template.update',
            'delete' => 'handling-type-template.delete'
        ],
    ]);

    Route::resource('site', App\Http\Controllers\SiteController::class, [
        'names' => [
            'index' => 'site',
            'create' => 'site.create',
            'store' => 'site.store',
            'edit' => 'site.edit',
            'update' => 'site.update',
            'delete' => 'site.delete'
        ],
    ]);

    Route::resource('asset', App\Http\Controllers\AssetController::class, [
        'names' => [
            'index' => 'asset',
            'create' => 'asset.create',
            'store' => 'asset.store',
            'edit' => 'asset.edit',
            'update' => 'asset.update',
            'delete' => 'asset.delete'
        ],
    ]);

    Route::get('maintenance-schedule/get-delete-count-by-date-range', [App\Http\Controllers\MaintenanceScheduleController::class, 'getDeleteCountByDateRange'])->name('maintenance-schedule.get-delete-count-by-date-range');
    Route::delete('maintenance-schedule/delete-by-date-range', [App\Http\Controllers\MaintenanceScheduleController::class, 'deleteByDateRange'])->name('maintenance-schedule.delete-by-date-range');
    Route::resource('maintenance-schedule', App\Http\Controllers\MaintenanceScheduleController::class, [
        'names' => [
            'index' => 'maintenance-schedule',
            'create' => 'maintenance-schedule.create',
            'store' => 'maintenance-schedule.store',
            'edit' => 'maintenance-schedule.edit',
            'update' => 'maintenance-schedule.update',
            'delete' => 'maintenance-schedule.delete'
        ],
    ]);

    Route::resource('site-technician', App\Http\Controllers\SiteTechnicianController::class, [
        'names' => [
            'index' => 'site-technician',
            'store' => 'site-technician.store',
            'delete' => 'site-technician.delete'
        ],
    ]);

    Route::resource('site-manager', App\Http\Controllers\SiteManagerController::class, [
        'names' => [
            'index' => 'site-manager',
            'store' => 'site-manager.store',
            'delete' => 'site-manager.delete'
        ],
    ]);

    Route::resource('site-admin', App\Http\Controllers\SiteAdminController::class, [
        'names' => [
            'index' => 'site-admin',
            'store' => 'site-admin.store',
            'delete' => 'site-admin.delete'
        ],
    ]);

    Route::resource('site-customer-service', App\Http\Controllers\SiteCustomerServiceController::class, [
        'names' => [
            'index' => 'site-customer-service',
            'store' => 'site-customer-service.store',
            'delete' => 'site-customer-service.delete'
        ],
    ]);

    Route::resource('asset/{uuid}/site-asset-handling-type', App\Http\Controllers\SiteAssetHandlingTypeController::class, [
        'names' => [
            'index' => 'site-asset-handling-type',
            'store' => 'site-asset-handling-type.store',
            'delete' => 'site-asset-handling-type.delete'
        ],
    ]);

    Route::resource('asset/{uuid}/site-asset-image', App\Http\Controllers\SiteAssetImageController::class, [
        'names' => [
            'index' => 'site-asset-image',
            'store' => 'site-asset-image.store',
            'delete' => 'site-asset-image.delete'
        ],
    ]);

    Route::resource('asset/{uuid}/site-asset-file', App\Http\Controllers\SiteAssetFileController::class, [
        'names' => [
            'index' => 'site-asset-file',
            'store' => 'site-asset-file.store',
            'delete' => 'site-asset-file.delete'
        ],
    ]);

    Route::resource('maintenance-reminder', App\Http\Controllers\MaintenanceReminderController::class, [
        'names' => [
            'index' => 'maintenance-reminder',
            'create' => 'maintenance-reminder.create',
            'store' => 'maintenance-reminder.store',
            'edit' => 'maintenance-reminder.edit',
            'update' => 'maintenance-reminder.update',
            'delete' => 'maintenance-reminder.delete'
        ],
    ]);

    Route::resource('complaint', App\Http\Controllers\ComplaintController::class, [
        'names' => [
            'index' => 'complaint',
            'create' => 'complaint.create',
            'store' => 'complaint.store',
            'edit' => 'complaint.edit',
            'update' => 'complaint.update',
            'delete' => 'complaint.delete'
        ],
    ]);

    // new
    Route::get('maintenance-schedule/{uuid}/maintenance-asset-detail', [App\Http\Controllers\MaintenanceAssetDetailController::class, 'listMaintenanceAssetHistory'])->name('maintenance-asset-detail.list');
    Route::get('maintenance-schedule/{uuid}/maintenance-asset-detail/grid', [App\Http\Controllers\MaintenanceAssetDetailController::class, 'grid'])->name('maintenance-asset-detail.grid');

    // multiple approve and reject
    Route::get('maintenance-schedule/{maintenance_schedule_uuid}/maintenance-asset-detail/list', [App\Http\Controllers\MaintenanceAssetDetailController::class, 'list']);
    Route::put('maintenance-schedule/{maintenance_schedule_uuid}/maintenance-asset-detail/approve-multiple', [App\Http\Controllers\MaintenanceAssetDetailController::class, 'multipleApproveMaintenanceAsset'])->name('maintenance-asset-detail.approve-multiple');
    Route::put('maintenance-schedule/{maintenance_schedule_uuid}/maintenance-asset-detail/reject-multiple', [App\Http\Controllers\MaintenanceAssetDetailController::class, 'rejectMultiple'])->name('maintenance-asset-detail.reject-multiple');

    // Route::get('maintenance-schedule/{uuid}/maintenance-asset-detail/{maintenance_asset_uuid}/approve-or-reject', [App\Http\Controllers\MaintenanceAssetDetailController::class, 'approveOrRejectMaintenanceAssetForm'])->name('maintenance-schedule.approve-or-reject-form');
    Route::put('maintenance-schedule/{uuid}/maintenance-asset-detail/{maintenance_asset_uuid}/approve-or-reject', [App\Http\Controllers\MaintenanceAssetDetailController::class, 'approveOrRejectMaintenanceAsset'])->name('maintenance-schedule.approve-or-reject');
    Route::get('maintenance-schedule/{uuid}/maintenance-asset-detail/{maintenance_asset_uuid}/download-excel', [App\Http\Controllers\MaintenanceAssetDetailController::class, 'downloadExcel']);
    Route::get('maintenance-schedule/{uuid}/maintenance-asset-detail/{maintenance_asset_uuid}/download-pdf', [App\Http\Controllers\MaintenanceAssetDetailController::class, 'downloadPDF']);
    Route::get('maintenance-schedule/{uuid}/maintenance-asset-detail/{maintenance_asset_uuid?}', [App\Http\Controllers\MaintenanceAssetDetailController::class, 'index'])->name('maintenance-asset-detail');

    Route::prefix('recurring-maintenance')->group(function () {
        Route::post('', [App\Http\Controllers\RecurringMaintenanceController::class, 'createRecurringMaintenanceSchedule'])->name('recurring-maintenance.create');
        Route::get('{uuid}/schedule', [App\Http\Controllers\RecurringMaintenanceController::class, 'getSchedule'])->name('recurring-maintenance.get-schedule');
        Route::get('{uuid?}', [App\Http\Controllers\RecurringMaintenanceController::class, 'getTitle'])->name('recurring-maintenance.get-title');
        Route::get('type', [App\Http\Controllers\RecurringMaintenanceController::class, 'getType'])->name('recurring-maintenance.get-type');
        Route::get('weekly-type', [App\Http\Controllers\RecurringMaintenanceController::class, 'getWeeklyRecurrenceType'])->name('recurring-maintenance.get-weekly-recurrence-type');
        Route::get('grid', [App\Http\Controllers\RecurringMaintenanceController::class, 'grid'])->name('recurring-maintenance.grid');
    });

    require __DIR__ . '/web/security/security.php';
    require __DIR__ . '/web/housekeeping/housekeeping.php';

    Route::prefix('maintenance-complaint')->group(function () {
        Route::post('', [App\Http\Controllers\Api\MultipleAssetComplaintMaintenanceController::class, 'createComplaint']);
    });
});
