<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Services\NotificationService\GetNotification;
use App\Services\NotificationService\ReadNotification;

use App\Services\AuthService\DoLogin;
use App\Services\AuthService\DoLogout;

use App\Services\UserService\GetUser;
use App\Services\UserService\StoreUser;
use App\Services\UserService\UpdateUser;
use App\Services\UserService\DeleteUser;
use App\Services\UserService\CheckIfUserCanReceiveNotification;

use App\Services\FileStorageService\StoreFileStorage;
use App\Services\FileStorageService\DeleteFileStorage;

use App\Services\RoleService\GetRole;
use App\Services\RoleService\StoreRole;
use App\Services\RoleService\UpdateRole;
use App\Services\RoleService\DeleteRole;

use App\Services\PermissionService\GetListPermissionModule;
use App\Services\PermissionService\UpdateRolePermission;

use App\Services\UserRoleService\AddUserRole;
use App\Services\UserRoleService\RemoveUserRole;

use App\Services\RolePermissionService\AddRolePermission;
use App\Services\RolePermissionService\RemoveRolePermission;

use App\Services\SiteCategoryService\GetSiteCategory;
use App\Services\SiteCategoryService\StoreSiteCategory;
use App\Services\SiteCategoryService\UpdateSiteCategory;
use App\Services\SiteCategoryService\DeleteSiteCategory;

use App\Services\AssetBrandService\GetAssetBrand;
use App\Services\AssetBrandService\StoreAssetBrand;
use App\Services\AssetBrandService\UpdateAssetBrand;
use App\Services\AssetBrandService\DeleteAssetBrand;

use App\Services\AssetCategoryService\GetAssetCategory;
use App\Services\AssetCategoryService\StoreAssetCategory;
use App\Services\AssetCategoryService\UpdateAssetCategory;
use App\Services\AssetCategoryService\DeleteAssetCategory;

use App\Services\AssetSubCategoryService\GetAssetSubCategory;
use App\Services\AssetSubCategoryService\StoreAssetSubCategory;
use App\Services\AssetSubCategoryService\UpdateAssetSubCategory;
use App\Services\AssetSubCategoryService\DeleteAssetSubCategory;

use App\Services\MaintenanceAssetHandlingTypeService\GetMaintenanceAssetHandlingType;
use App\Services\MaintenanceAssetHandlingTypeService\StoreMaintenanceAssetHandlingType;
use App\Services\MaintenanceAssetHandlingTypeService\UpdateMaintenanceAssetHandlingType;
use App\Services\MaintenanceAssetHandlingTypeService\DeleteMaintenanceAssetHandlingType;

use App\Services\SiteAssetFileService\GetSiteAssetFile;
use App\Services\SiteAssetFileService\StoreSiteAssetFile;
use App\Services\SiteAssetFileService\UpdateSiteAssetFile;
use App\Services\SiteAssetFileService\DeleteSiteAssetFile;

use App\Services\SiteAssetImageService\GetSiteAssetImage;
use App\Services\SiteAssetImageService\StoreSiteAssetImage;
use App\Services\SiteAssetImageService\UpdateSiteAssetImage;
use App\Services\SiteAssetImageService\DeleteSiteAssetImage;

use App\Services\SiteAssetHandlingTypeService\AddSiteAssetHandlingType;
use App\Services\SiteAssetHandlingTypeService\RemoveSiteAssetHandlingType;
use App\Services\SiteAssetHandlingTypeService\ListSiteAssetHandlingType;


use App\Services\SiteAssetService\GetSiteAsset;
use App\Services\SiteAssetService\StoreSiteAsset;
use App\Services\SiteAssetService\UpdateSiteAsset;
use App\Services\SiteAssetService\DeleteSiteAsset;
use App\Services\SiteAssetService\GenerateQrImage;

use App\Services\SiteService\GetSite;
use App\Services\SiteService\StoreSite;
use App\Services\SiteService\UpdateSite;
use App\Services\SiteService\DeleteSite;
use App\Services\SiteService\GetSiteMaintenanceStatusCounter;
use App\Services\SiteService\GetSiteAssetCategoryCounter;

use App\Services\ManagerSiteService\AddManagerToSite;
use App\Services\ManagerSiteService\ListSiteManager;
use App\Services\ManagerSiteService\RemoveManagerFromSite;
use App\Services\ManagerSiteService\ManagerSiteToggleNotification;

use App\Services\AdminSiteService\AddAdminToSite;
use App\Services\AdminSiteService\ListSiteAdmin;
use App\Services\AdminSiteService\RemoveAdminFromSite;
use App\Services\AdminSiteService\AdminSiteToggleNotification;

use App\Services\ReminderTypeService\GetReminderType;

use App\Services\MaintenanceReminderService\GetMaintenanceReminder;
use App\Services\MaintenanceReminderService\StoreMaintenanceReminder;
use App\Services\MaintenanceReminderService\UpdateMaintenanceReminder;
use App\Services\MaintenanceReminderService\DeleteMaintenanceReminder;

use App\Services\MaintenanceScheduleService\GetMaintenanceSchedule;
use App\Services\MaintenanceScheduleService\StoreMaintenanceSchedule;
use App\Services\MaintenanceScheduleService\UpdateMaintenanceSchedule;
use App\Services\MaintenanceScheduleService\DeleteMaintenanceSchedule;
use App\Services\MaintenanceScheduleService\CheckIfAssetHaveSchedule;
use App\Services\MaintenanceScheduleService\CreateComplaintMaintenanceSchedule;
use App\Services\MaintenanceScheduleService\EditComplaintMaintenanceSchedule;
use App\Services\MaintenanceScheduleService\CreateMaintenanceSchedule;
use App\Services\MaintenanceScheduleService\FinishMaintenanceSchedule;
use App\Services\MaintenanceScheduleService\GetAvailableTechnician;

use App\Services\MaintenanceTypeService\GetMaintenanceType;

use App\Services\AppConfigurationInformationService\GetAppConfigurationInformation;
use App\Services\AppConfigurationInformationService\UpdateAppConfigurationInformation;

use App\Services\MaintenanceAssetService\StartMaintenanceAsset;
use App\Services\MaintenanceAssetService\GetMaintenanceAsset;
use App\Services\MaintenanceAssetService\UpdateMaintenanceAssetReport;
use App\Services\MaintenanceAssetService\ApproveOrRejectMaintenanceAsset;
use App\Services\MaintenanceAssetService\MultipleApproveMaintenanceAsset;
use App\Services\MaintenanceAssetService\MultipleRejectMaintenanceAsset;
use App\Services\MaintenanceAssetService\UpdateIsgantiSparepartStatus;

use App\Services\ReportService\GetTechnicianPerformance;
use App\Services\ReportService\GetTotalAset;
use App\Services\ReportService\GetTotalMerk;
use App\Services\ReportService\TeknisiPerMAintenanceSelesaiChart;
use App\Services\ReportService\TotalJadwalKerja;
use App\Services\ReportService\TotalKomplain;


use App\Services\HandlingTypeTemplateService\StoreHandlingTypeTemplate;
use App\Services\HandlingTypeTemplateService\GetHandlingTypeTemplate;
use App\Services\HandlingTypeTemplateService\UpdateHandlingTypeTemplate;
use App\Services\HandlingTypeTemplateService\DeleteHandlingTypeTemplate;

use App\Services\HandlingTypeTemplateItemService\StoreHandlingTypeTemplateItem;
use App\Services\HandlingTypeTemplateItemService\GetHandlingTypeTemplateItem;
use App\Services\HandlingTypeTemplateItemService\UpdateHandlingTypeTemplateItem;
use App\Services\HandlingTypeTemplateItemService\DeleteHandlingTypeTemplateItem;
use App\Services\HandlingTypeTemplateItemService\ReOrderHandlingTypeTemplateItem;

use App\Services\TechnicianSiteService\AddTechnicianToSite;
use App\Services\TechnicianSiteService\RemoveTechnicianFromSite;
use App\Services\TechnicianSiteService\ListSiteTechnician;
use App\Services\TechnicianSiteService\TechnicianSiteToggleNotification;

use App\Services\AttendanceService\StoreAttendance;
use App\Services\AttendanceService\DeleteAttendance;
use App\Services\AttendanceService\UpdateAttendance;
use App\Services\AttendanceService\GetAttendance;
use App\Services\AttendanceService\DoAbsent;
use App\Services\AttendanceService\GetAttendanceForTechnician;
use App\Services\AttendanceService\GetAttendanceListPerTechnician;

use App\Services\IncidentReportService\DeleteIncidentReport;
use App\Services\IncidentReportService\GetIncidentReport;
use App\Services\IncidentReportService\UpdateIncidentReport;
use App\Services\IncidentReportService\StoreIncidentReport;
use App\Services\IncidentReportService\ApproveIncidentReport;

use App\Services\AreaService\DeleteArea;
use App\Services\AreaService\GetArea;
use App\Services\AreaService\UpdateArea;
use App\Services\AreaService\StoreArea;
use App\Services\AreaService\GenerateComplaintFormQrImage;

use App\Services\AreaSiteAssetService\DeleteAreaSiteAsset;
use App\Services\AreaSiteAssetService\GetAreaSiteAsset;
use App\Services\AreaSiteAssetService\StoreAreaSiteAsset;

use App\Services\ComplaintService\DeleteComplaint;
use App\Services\ComplaintService\StoreComplaint;
use App\Services\ComplaintService\UpdateComplaint;
use App\Services\ComplaintService\GetComplaint;

use App\Services\CustomerServiceSiteService\AddCustomerServiceToSite;
use App\Services\CustomerServiceSiteService\CustomerServiceSiteToggleNotification;
use App\Services\CustomerServiceSiteService\ListSiteCustomerService;
use App\Services\CustomerServiceSiteService\RemoveCustomerServiceFromSite;
use App\Services\MaintenanceRecurrenceTypeService\GetMaintenanceRecurrenceType;
use App\Services\MaintenanceScheduleService\DeleteMaintenanceScheduleByDateRange;
use App\Services\MaintenanceScheduleService\ListTechnicianAttendanceTodayService;
use App\Services\MaintenanceScheduleService\MultipleAsset\ApproveOrRejectMultipleAssetMaintenanceSchedule;
use App\Services\MaintenanceScheduleService\MultipleAsset\CreateMultipleAssetComplaintMaintenanceSchedule;
use App\Services\MaintenanceScheduleService\MultipleAsset\CreateRecurringMaintenanceSchedule;
use App\Services\MaintenanceScheduleService\MultipleAsset\EditMultipleAssetComplaintMaintenanceSchedule;
use App\Services\MaintenanceScheduleService\MultipleAsset\PendingMultipleAssetMaintenanceSchedule;
use App\Services\MaintenanceScheduleService\MultipleAsset\RequestApprovalMultipleAssetMaintenanceSchedule;
use App\Services\MaintenanceScheduleService\MultipleAsset\StartMultipleAssetMaintenanceSchedule;
use App\Services\MaintenanceTitleService\DeleteMaintenanceTitle;
use App\Services\MaintenanceTitleService\GetMaintenanceTitle;
use App\Services\MaintenanceTitleService\StoreMaintenanceTitle;
use App\Services\MaintenanceTitleService\UpdateMaintenanceTitle;
use App\Services\SiteService\GetTotalEngineeringImageSizeService;
use App\Services\SiteService\GetTotalHousekeepingImageSizeService;
use App\Services\SiteService\GetTotalSecurityImageSizeService;
use App\Services\SiteService\GetTotalSiteImageSizeService;
use App\Services\TechnicianOnMaintenanceAsset\AddTechnicianOnMaintenanceAsset;
use App\Services\TechnicianOnMaintenanceAsset\RemoveTechnicianOnMaintenanceAsset;

class AppServiceProvider extends ServiceProvider
{
    /**
    * Register any application services.
    *
    * @return void
    */

    public function register()
    {
        $this->registerService('AddTechnicianToSite', AddTechnicianToSite::class);
        $this->registerService('RemoveTechnicianFromSite', RemoveTechnicianFromSite::class);
        $this->registerService('ListSiteTechnician', ListSiteTechnician::class);
        $this->registerService('TechnicianSiteToggleNotification', TechnicianSiteToggleNotification::class);

        $this->registerService('GetNotification', GetNotification::class);
        $this->registerService('ReadNotification', ReadNotification::class);

        $this->registerService('DoLogin', DoLogin::class);
        $this->registerService('DoLogout', DoLogout::class);

        $this->registerService('GetUser', GetUser::class);
        $this->registerService('StoreUser', StoreUser::class);
        $this->registerService('UpdateUser', UpdateUser::class);
        $this->registerService('DeleteUser', DeleteUser::class);
        $this->registerService('CheckIfUserCanReceiveNotification', CheckIfUserCanReceiveNotification::class);

        $this->registerService('StoreFileStorage', StoreFileStorage::class);
        $this->registerService('DeleteFileStorage', DeleteFileStorage::class);

        $this->registerService('GetRole', GetRole::class);
        $this->registerService('StoreRole', StoreRole::class);
        $this->registerService('UpdateRole', UpdateRole::class);
        $this->registerService('DeleteRole', DeleteRole::class);

        $this->registerService('GetListPermissionModule',GetListPermissionModule::class);
        $this->registerService('UpdateRolePermission',UpdateRolePermission::class);

        $this->registerService('AddUserRole', AddUserRole::class);
        $this->registerService('RemoveUserRole', RemoveUserRole::class);

        $this->registerService('AddRolePermission', AddRolePermission::class);
        $this->registerService('RemoveRolePermission', RemoveRolePermission::class);

        $this->registerService('GetSiteCategory', GetSiteCategory::class);
        $this->registerService('StoreSiteCategory', StoreSiteCategory::class);
        $this->registerService('UpdateSiteCategory', UpdateSiteCategory::class);
        $this->registerService('DeleteSiteCategory', DeleteSiteCategory::class);

        $this->registerService('GetAssetBrand', GetAssetBrand::class);
        $this->registerService('StoreAssetBrand', StoreAssetBrand::class);
        $this->registerService('UpdateAssetBrand', UpdateAssetBrand::class);
        $this->registerService('DeleteAssetBrand', DeleteAssetBrand::class);

        $this->registerService('GetAssetCategory', GetAssetCategory::class);
        $this->registerService('StoreAssetCategory', StoreAssetCategory::class);
        $this->registerService('UpdateAssetCategory', UpdateAssetCategory::class);
        $this->registerService('DeleteAssetCategory', DeleteAssetCategory::class);

        $this->registerService('GetAssetSubCategory', GetAssetSubCategory::class);
        $this->registerService('StoreAssetSubCategory', StoreAssetSubCategory::class);
        $this->registerService('UpdateAssetSubCategory', UpdateAssetSubCategory::class);
        $this->registerService('DeleteAssetSubCategory', DeleteAssetSubCategory::class);

        $this->registerService('GetMaintenanceAssetHandlingType', GetMaintenanceAssetHandlingType::class);
        $this->registerService('StoreMaintenanceAssetHandlingType', StoreMaintenanceAssetHandlingType::class);
        $this->registerService('UpdateMaintenanceAssetHandlingType', UpdateMaintenanceAssetHandlingType::class);
        $this->registerService('DeleteMaintenanceAssetHandlingType', DeleteMaintenanceAssetHandlingType::class);

        $this->registerService('GetSiteAssetFile', GetSiteAssetFile::class);
        $this->registerService('StoreSiteAssetFile', StoreSiteAssetFile::class);
        $this->registerService('UpdateSiteAssetFile', UpdateSiteAssetFile::class);
        $this->registerService('DeleteSiteAssetFile', DeleteSiteAssetFile::class);
        $this->registerService('GenerateQrImage', GenerateQrImage::class);

        $this->registerService('GetSiteAssetImage', GetSiteAssetImage::class);
        $this->registerService('StoreSiteAssetImage', StoreSiteAssetImage::class);
        $this->registerService('UpdateSiteAssetImage', UpdateSiteAssetImage::class);
        $this->registerService('DeleteSiteAssetImage', DeleteSiteAssetImage::class);

        $this->registerService('AddSiteAssetHandlingType', AddSiteAssetHandlingType::class);
        $this->registerService('RemoveSiteAssetHandlingType', RemoveSiteAssetHandlingType::class);
        $this->registerService('ListSiteAssetHandlingType', ListSiteAssetHandlingType::class);

        $this->registerService('GetSiteAsset', GetSiteAsset::class);
        $this->registerService('StoreSiteAsset', StoreSiteAsset::class);
        $this->registerService('UpdateSiteAsset', UpdateSiteAsset::class);
        $this->registerService('DeleteSiteAsset', DeleteSiteAsset::class);

        $this->registerService('GetSite', GetSite::class);
        $this->registerService('StoreSite', StoreSite::class);
        $this->registerService('UpdateSite', UpdateSite::class);
        $this->registerService('DeleteSite', DeleteSite::class);
        $this->registerService('GetSiteMaintenanceStatusCounter', GetSiteMaintenanceStatusCounter::class);
        $this->registerService('GetSiteAssetCategoryCounter', GetSiteAssetCategoryCounter::class);
        $this->registerService('GetTotalSiteImageSizeService', GetTotalSiteImageSizeService::class);
        $this->registerService('GetTotalEngineeringImageSizeService', GetTotalEngineeringImageSizeService::class);
        $this->registerService('GetTotalSecurityImageSizeService', GetTotalSecurityImageSizeService::class);
        $this->registerService('GetTotalHousekeepingImageSizeService', GetTotalHousekeepingImageSizeService::class);

        $this->registerService('AddManagerToSite', AddManagerToSite::class);
        $this->registerService('ListSiteManager', ListSiteManager::class);
        $this->registerService('RemoveManagerFromSite', RemoveManagerFromSite::class);
        $this->registerService('ManagerSiteToggleNotification', ManagerSiteToggleNotification::class);

        $this->registerService('AddAdminToSite', AddAdminToSite::class);
        $this->registerService('ListSiteAdmin', ListSiteAdmin::class);
        $this->registerService('RemoveAdminFromSite', RemoveAdminFromSite::class);
        $this->registerService('AdminSiteToggleNotification', AdminSiteToggleNotification::class);

        $this->registerService('GetReminderType', GetReminderType::class);

        $this->registerService('GetMaintenanceReminder', GetMaintenanceReminder::class);
        $this->registerService('StoreMaintenanceReminder', StoreMaintenanceReminder::class);
        $this->registerService('UpdateMaintenanceReminder', UpdateMaintenanceReminder::class);
        $this->registerService('DeleteMaintenanceReminder', DeleteMaintenanceReminder::class);

        $this->registerService('GetMaintenanceSchedule', GetMaintenanceSchedule::class);
        $this->registerService('StoreMaintenanceSchedule', StoreMaintenanceSchedule::class);
        $this->registerService('UpdateMaintenanceSchedule', UpdateMaintenanceSchedule::class);
        $this->registerService('DeleteMaintenanceSchedule', DeleteMaintenanceSchedule::class);
        $this->registerService('CheckIfAssetHaveSchedule', CheckIfAssetHaveSchedule::class);
        $this->registerService('CreateComplaintMaintenanceSchedule', CreateComplaintMaintenanceSchedule::class);
        $this->registerService('EditComplaintMaintenanceSchedule', EditComplaintMaintenanceSchedule::class);
        $this->registerService('CreateMaintenanceSchedule', CreateMaintenanceSchedule::class);
        $this->registerService('GetAvailableTechnician', GetAvailableTechnician::class);

        $this->registerService('GetMaintenanceType', GetMaintenanceType::class);

        $this->registerService('GetAppConfigurationInformation',GetAppConfigurationInformation::class);
        $this->registerService('UpdateAppConfigurationInformation', UpdateAppConfigurationInformation::class);

        $this->registerService('StartMaintenanceAsset', StartMaintenanceAsset::class);
        $this->registerService('GetMaintenanceAsset', GetMaintenanceAsset::class);
        $this->registerService('ApproveOrRejectMaintenanceAsset', ApproveOrRejectMaintenanceAsset::class);
        $this->registerService('MultipleApproveMaintenanceAsset', MultipleApproveMaintenanceAsset::class);
        $this->registerService('MultipleRejectMaintenanceAsset', MultipleRejectMaintenanceAsset::class);
        $this->registerService('UpdateIsgantiSparepartStatus', UpdateIsgantiSparepartStatus::class);



        $this->registerService('GetTechnicianPerformance', GetTechnicianPerformance::class);
        $this->registerService('ListTechnicianAttendanceTodayService', ListTechnicianAttendanceTodayService::class);
        
        $this->registerService('UpdateMaintenanceAssetReport', UpdateMaintenanceAssetReport::class);
        $this->registerService('FinishMaintenanceSchedule', FinishMaintenanceSchedule::class);

        $this->registerService('GetTotalAset', GetTotalAset::class);
        $this->registerService('GetTotalMerk', GetTotalMerk::class);
        $this->registerService('TeknisiPerMAintenanceSelesaiChart', TeknisiPerMAintenanceSelesaiChart::class);
        $this->registerService('TotalJadwalKerja', TotalJadwalKerja::class);
        $this->registerService('TotalKomplain', TotalKomplain::class);

        $this->registerService('StoreHandlingTypeTemplate', StoreHandlingTypeTemplate::class);
        $this->registerService('GetHandlingTypeTemplate', GetHandlingTypeTemplate::class);
        $this->registerService('UpdateHandlingTypeTemplate', UpdateHandlingTypeTemplate::class);
        $this->registerService('DeleteHandlingTypeTemplate', DeleteHandlingTypeTemplate::class);

        $this->registerService('StoreHandlingTypeTemplateItem', StoreHandlingTypeTemplateItem::class);
        $this->registerService('GetHandlingTypeTemplateItem', GetHandlingTypeTemplateItem::class);
        $this->registerService('UpdateHandlingTypeTemplateItem', UpdateHandlingTypeTemplateItem::class);
        $this->registerService('DeleteHandlingTypeTemplateItem', DeleteHandlingTypeTemplateItem::class);
        $this->registerService('ReOrderHandlingTypeTemplateItem', ReOrderHandlingTypeTemplateItem::class);

        $this->registerService('StoreAttendance', StoreAttendance::class);
        $this->registerService('UpdateAttendance', UpdateAttendance::class);
        $this->registerService('GetAttendance', GetAttendance::class);
        $this->registerService('DeleteAttendance', DeleteAttendance::class);
        $this->registerService('DoAbsent', DoAbsent::class);
        $this->registerService('GetAttendanceForTechnician', GetAttendanceForTechnician::class);
        $this->registerService('GetAttendanceListPerTechnician', GetAttendanceListPerTechnician::class);
        $this->registerService('GetBulkAttendanceForReportService', \App\Services\AttendanceService\GetBulkAttendanceForReportService::class);

        $this->registerService('DeleteIncidentReport', DeleteIncidentReport::class);
        $this->registerService('GetIncidentReport', GetIncidentReport::class);
        $this->registerService('UpdateIncidentReport', UpdateIncidentReport::class);
        $this->registerService('StoreIncidentReport', StoreIncidentReport::class);
        $this->registerService('ApproveIncidentReport', ApproveIncidentReport::class);

        $this->registerService('DeleteArea', DeleteArea::class);
        $this->registerService('GetArea', GetArea::class);
        $this->registerService('UpdateArea', UpdateArea::class);
        $this->registerService('StoreArea', StoreArea::class);
        $this->registerService('GenerateComplaintFormQrImage', GenerateComplaintFormQrImage::class);

        $this->registerService('DeleteAreaSiteAsset', DeleteAreaSiteAsset::class);
        $this->registerService('GetAreaSiteAsset', GetAreaSiteAsset::class);
        $this->registerService('StoreAreaSiteAsset', StoreAreaSiteAsset::class);

        $this->registerService('DeleteComplaint', DeleteComplaint::class);
        $this->registerService('StoreComplaint', StoreComplaint::class);
        $this->registerService('UpdateComplaint', UpdateComplaint::class);
        $this->registerService('GetComplaint', GetComplaint::class);

        $this->registerService('AddCustomerServiceToSite', AddCustomerServiceToSite::class);
        $this->registerService('CustomerServiceSiteToggleNotification', CustomerServiceSiteToggleNotification::class);
        $this->registerService('ListSiteCustomerService', ListSiteCustomerService::class);
        $this->registerService('RemoveCustomerServiceFromSite', RemoveCustomerServiceFromSite::class);

        $this->registerService('DeleteMaintenanceTitle', DeleteMaintenanceTitle::class);
        $this->registerService('StoreMaintenanceTitle', StoreMaintenanceTitle::class);
        $this->registerService('UpdateMaintenanceTitle', UpdateMaintenanceTitle::class);
        $this->registerService('GetMaintenanceTitle', GetMaintenanceTitle::class);

        $this->registerService('GetMaintenanceRecurrenceType', GetMaintenanceRecurrenceType::class);
        $this->registerService('CreateRecurringMaintenanceSchedule', CreateRecurringMaintenanceSchedule::class);

        $this->registerService('AddTechnicianOnMaintenanceAsset', AddTechnicianOnMaintenanceAsset::class);
        $this->registerService('RemoveTechnicianOnMaintenanceAsset', RemoveTechnicianOnMaintenanceAsset::class);

        $this->registerService('CreateMultipleAssetComplaintMaintenanceSchedule', CreateMultipleAssetComplaintMaintenanceSchedule::class);
        $this->registerService('StartMultipleAssetMaintenanceSchedule', StartMultipleAssetMaintenanceSchedule::class);
        $this->registerService('RequestApprovalMultipleAssetMaintenanceSchedule', RequestApprovalMultipleAssetMaintenanceSchedule::class);
        $this->registerService('PendingMultipleAssetMaintenanceSchedule', PendingMultipleAssetMaintenanceSchedule::class);
        $this->registerService('EditMultipleAssetComplaintMaintenanceSchedule', EditMultipleAssetComplaintMaintenanceSchedule::class);
        $this->registerService('ApproveOrRejectMultipleAssetMaintenanceSchedule', ApproveOrRejectMultipleAssetMaintenanceSchedule::class);
        $this->registerService('DeleteMaintenanceScheduleByDateRange', DeleteMaintenanceScheduleByDateRange::class);

        $this->registerService('AddSCRAreaToAreaService', \App\Services\AreaService\AreaSecurityArea\AddSCRAreaToAreaService::class);
        $this->registerService('ListAreaSecurityAreaService', \App\Services\AreaService\AreaSecurityArea\ListAreaSecurityAreaService::class);
        $this->registerService('RemoveSCRAreaFromAreaService', \App\Services\AreaService\AreaSecurityArea\RemoveSCRAreaFromAreaService::class);

        $this->registerService('AddHSKAreaToAreaService', \App\Services\AreaService\AreaHousekeepingArea\AddHSKAreaToAreaService::class);
        $this->registerService('ListAreaHousekeepingAreaService', \App\Services\AreaService\AreaHousekeepingArea\ListAreaHousekeepingAreaService::class);
        $this->registerService('RemoveHSKAreaFromAreaService', \App\Services\AreaService\AreaHousekeepingArea\RemoveHSKAreaFromAreaService::class);

        $this->app->register(\App\Providers\RegisterService\RegisterDepartmentFeatService::class);
        $this->app->register(\App\Providers\RegisterService\RegisterSecurityModService::class);
        $this->app->register(\App\Providers\RegisterService\RegisterHousekeepingModService::class);
        $this->app->register(\App\Providers\RegisterService\Security\RegisterPatrolFeatService::class);
        $this->app->register(\App\Providers\RegisterService\Housekeeping\RegisterUpkeepFeatService::class);
        $this->app->register(\App\Providers\RegisterService\Security\RegisterSCRComplaintFeatService::class);
        $this->app->register(\App\Providers\RegisterService\Housekeeping\RegisterHSKComplaintFeatService::class);
        $this->app->register(\App\Providers\RegisterService\RegisterHomeModService::class);
        $this->app->register(\App\Providers\RegisterService\RegisterConfigService::class);

    }

    /** 
    * Bootstrap any application services.
    *
    * @return void
    */
    public function boot()
    {
        //
    }

    protected function registerService($serviceName, $className)
    {
        $this->app->singleton($serviceName, function () use ($className) {
            return new $className();
        });
    }
}
