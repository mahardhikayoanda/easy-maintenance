<?php

namespace Database\Seeders;

use App\Models\AssetBrand;
use App\Models\GlobalParameter;
use App\Models\ReminderType;
use Database\Seeders\Backup\MaintenanceScheduleDataAdjustmentSeeder;
use Database\Seeders\Department\DepartmentSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(Backup\AssetBrandSeeder::class);
        // $this->call(Backup\AssetCategoriesSeeder::class);
        // $this->call(Backup\AssetSubCategoriesSeeder::class);
        // // $this->call(Backup\FileStorageSeeder::class);
        // $this->call(Backup\GlobalParameterSeeder::class);
        // $this->call(Backup\HandlingTypeTemplateItemsSeeder::class);
        // $this->call(Backup\HandlingTypeTemplateSeeder::class);
        // $this->call(Backup\MaintenanceAssetComplaintImageSeeder::class);
        // $this->call(Backup\MaintenanceAssetComplaintInformationSeeder::class);
        // $this->call(Backup\MaintenanceAssetHandlingTypeSeeder::class);
        // $this->call(Backup\MaintenanceAssetReportImageSeeder::class);
        // $this->call(Backup\MaintenanceAssetReportSeeder::class);
        // $this->call(Backup\MaintenanceAssetSeeder::class);
        // $this->call(Backup\MaintenanceScheduleSeeder::class);
        // $this->call(Backup\ManagerIsInChargeOfSiteSeeder::class);
        // $this->call(Backup\ManagerIsInChargeOfSiteSeeder::class);
        // $this->call(Backup\NotificationSeeder::class);
        // $this->call(Backup\RolePermissionSeeder::class);
        // $this->call(Backup\RoleSeeder::class);
        // $this->call(Backup\SiteAssetFileSeeder::class);
        // $this->call(Backup\SiteAssetImageSeeder::class);
        // $this->call(Backup\SiteAssetSeeder::class);
        // $this->call(Backup\SiteCategorySeeder::class);
        // $this->call(Backup\SiteSeeder::class);
        // $this->call(Backup\TechnicianIsInChargeOfSiteSeeder::class);
        // $this->call(Backup\TechnicianWhoInChargeOfMaintenanceSeeder::class);
        // $this->call(Backup\UserRoleSeeder::class);
        // $this->call(Backup\UserSeeder::class);
        // /////
        $this->call(PermissionSeeder::class);
        $this->call(MaintenanceAssetStatusSeeder::class);
        $this->call(MaintenanceTypeSeeder::class);
        $this->call(ReminderTypeSeeder::class);
        $this->call(Backup\MaintenanceScheduleDataAdjustmentSeeder::class);
        /////
        $this->call(RoleSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(UserRoleSeeder::class);
        $this->call(RolePermissionSeeder::class);
        $this->call(SiteCategorySeeder::class);
        $this->call(AssetCategorySeeder::class);
        $this->call(AssetSubCategorySeeder::class);
        $this->call(AssetBrandSeeder::class);
        $this->call(SiteSeeder::class);
        $this->call(GlobalParameterSeeder::class);


        $this->call(SiteAssetSeeder::class);
        $this->call(SiteManagerSeeder::class);
        $this->call(SiteAssetHandlingTypeSeeder::class);
        $this->call(MaintenanceAssetHandlingTypeSeeder::class);

        $this->call(AreaSeeder::class);
        $this->call(AreaSiteAssetSeeder::class);

        $this->call(MaintenanceRecurrenceTypeSeeder::class);

        $this->call(DepartmentSeeder::class);
    }
}
