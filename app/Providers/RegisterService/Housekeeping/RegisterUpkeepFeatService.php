<?php

namespace App\Providers\RegisterService\Housekeeping;

use App\Providers\AppServiceProvider;

class RegisterUpkeepFeatService extends AppServiceProvider
{
    public function register(): void
    {
        /** Upkeep Title */
        $this->registerService('GetUpkeepTitleService', \App\Services\Housekeeping\Upkeep\UpkeepTitle\GetUpkeepTitleService::class);
        $this->registerService('StoreUpkeepTitleService', \App\Services\Housekeeping\Upkeep\UpkeepTitle\StoreUpkeepTitleService::class);
        $this->registerService('UpdateUpkeepTitleService', \App\Services\Housekeeping\Upkeep\UpkeepTitle\UpdateUpkeepTitleService::class);
        $this->registerService('DeleteUpkeepTitleService', \App\Services\Housekeeping\Upkeep\UpkeepTitle\DeleteUpkeepTitleService::class);

        /** Upkeep Recurrence Type */
        $this->registerService('GetUpkeepRecurrenceTypeService', \App\Services\Housekeeping\Upkeep\UpkeepRecurrenceType\GetUpkeepRecurrenceTypeService::class);

        /** Upkeep Type */
        $this->registerService('GetUpkeepTypeService', \App\Services\Housekeeping\Upkeep\UpkeepType\GetUpkeepTypeService::class);

        /** Upkeep Schedule */
        $this->registerService('GetUpkeepScheduleService', \App\Services\Housekeeping\Upkeep\UpkeepSchedule\GetUpkeepScheduleService::class);
        $this->registerService('StoreUpkeepScheduleService', \App\Services\Housekeeping\Upkeep\UpkeepSchedule\StoreUpkeepScheduleService::class);
        $this->registerService('UpdateUpkeepScheduleService', \App\Services\Housekeeping\Upkeep\UpkeepSchedule\UpdateUpkeepScheduleService::class);
        $this->registerService('DeleteUpkeepScheduleService', \App\Services\Housekeeping\Upkeep\UpkeepSchedule\DeleteUpkeepScheduleService::class);
        $this->registerService('DeleteUpkeepScheduleByDateRange', \App\Services\Housekeeping\Upkeep\UpkeepSchedule\DeleteUpkeepScheduleByDateRange::class);
    
        /** Upkeep Schedule Area */
        $this->registerService('GetUpkeepScheduleAreaService', \App\Services\Housekeeping\Upkeep\UpkeepScheduleArea\GetUpkeepScheduleAreaService::class);
        $this->registerService('StoreUpkeepScheduleAreaService', \App\Services\Housekeeping\Upkeep\UpkeepScheduleArea\StoreUpkeepScheduleAreaService::class);
        $this->registerService('UpdateUpkeepScheduleAreaService', \App\Services\Housekeeping\Upkeep\UpkeepScheduleArea\UpdateUpkeepScheduleAreaService::class);
        $this->registerService('DeleteUpkeepScheduleAreaService', \App\Services\Housekeeping\Upkeep\UpkeepScheduleArea\DeleteUpkeepScheduleAreaService::class);
    
        /** Housekeeping On Area Upkeep */
        $this->registerService('AddHousekeepingOnAreaUpkeepService', \App\Services\Housekeeping\Upkeep\HousekeepingOnAreaUpkeep\AddHousekeepingOnAreaUpkeepService::class);
        $this->registerService('RemoveHousekeepingOnAreaUpkeepService', \App\Services\Housekeeping\Upkeep\HousekeepingOnAreaUpkeep\RemoveHousekeepingOnAreaUpkeepService::class);

        /** Upkeep Schedule Area Report*/
        $this->registerService('GetUpkeepScheduleAreaReportService', \App\Services\Housekeeping\Upkeep\UpkeepScheduleAreaReport\GetUpkeepScheduleAreaReportService::class);
        $this->registerService('StoreUpkeepScheduleAreaReportService', \App\Services\Housekeeping\Upkeep\UpkeepScheduleAreaReport\StoreUpkeepScheduleAreaReportService::class);
        $this->registerService('UpdateUpkeepScheduleAreaReportService', \App\Services\Housekeeping\Upkeep\UpkeepScheduleAreaReport\UpdateUpkeepScheduleAreaReportService::class);
        $this->registerService('DeleteUpkeepScheduleAreaReportService', \App\Services\Housekeeping\Upkeep\UpkeepScheduleAreaReport\DeleteUpkeepScheduleAreaReportService::class);

        /** Upkeep Schedule Area Report Image */
        $this->registerService('AddUpkeepScheduleAreaReportImageService', \App\Services\Housekeeping\Upkeep\UpkeepScheduleAreaReportImage\AddUpkeepScheduleAreaReportImageService::class);
        $this->registerService('RemoveUpkeepScheduleAreaReportImageService', \App\Services\Housekeeping\Upkeep\UpkeepScheduleAreaReportImage\RemoveUpkeepScheduleAreaReportImageService::class);

        /** Upkeep Report Condition */
        $this->registerService('AddUpkeepReportConditionService', \App\Services\Housekeeping\Upkeep\UpkeepReportCondition\AddUpkeepReportConditionService::class);
        $this->registerService('RemoveUpkeepReportConditionService', \App\Services\Housekeeping\Upkeep\UpkeepReportCondition\RemoveUpkeepReportConditionService::class);

        /** Upkeep Schedule Area Complaint Informatiom*/
        $this->registerService('GetUpkeepScheduleAreaComplaintInformationService', \App\Services\Housekeeping\Upkeep\UpkeepScheduleAreaComplaintInformation\GetUpkeepScheduleAreaComplaintInformationService::class);
        $this->registerService('StoreUpkeepScheduleAreaComplaintInformationService', \App\Services\Housekeeping\Upkeep\UpkeepScheduleAreaComplaintInformation\StoreUpkeepScheduleAreaComplaintInformationService::class);
        $this->registerService('UpdateUpkeepScheduleAreaComplaintInformationService', \App\Services\Housekeeping\Upkeep\UpkeepScheduleAreaComplaintInformation\UpdateUpkeepScheduleAreaComplaintInformationService::class);
        $this->registerService('DeleteUpkeepScheduleAreaComplaintInformationService', \App\Services\Housekeeping\Upkeep\UpkeepScheduleAreaComplaintInformation\DeleteUpkeepScheduleAreaComplaintInformationService::class);

        /** Upkeep Schedule Area Complaint Image */
        $this->registerService('AddUpkeepScheduleAreaComplaintImageService', \App\Services\Housekeeping\Upkeep\UpkeepScheduleAreaComplaintImage\AddUpkeepScheduleAreaComplaintImageService::class);
        $this->registerService('RemoveUpkeepScheduleAreaComplaintImageService', \App\Services\Housekeeping\Upkeep\UpkeepScheduleAreaComplaintImage\RemoveUpkeepScheduleAreaComplaintImageService::class);

        /** Upkeep Housekeeping Upkeep Schedule Image */
        $this->registerService('AddHousekeepingUpkeepScheduleService', \App\Services\Housekeeping\Upkeep\HousekeepingUpkeepSchedule\AddHousekeepingUpkeepScheduleService::class);
        $this->registerService('RemoveHousekeepingUpkeepScheduleService', \App\Services\Housekeeping\Upkeep\HousekeepingUpkeepSchedule\RemoveHousekeepingUpkeepScheduleService::class);

        /** Business Logic Services */
        $this->registerService('GetHousekeepingService', \App\Services\Housekeeping\Upkeep\UpkeepSchedule\GetHousekeepingService::class);
        $this->registerService('GetAvailableHousekeepingService', \App\Services\Housekeeping\Upkeep\UpkeepSchedule\GetAvailableHousekeepingService::class);
        $this->registerService('CreateRecurringUpkeepScheduleService', \App\Services\Housekeeping\Upkeep\UpkeepSchedule\CreateRecurringUpkeepScheduleService::class);
        $this->registerService('CreateComplaintUpkeepScheduleService', \App\Services\Housekeeping\Upkeep\UpkeepComplaint\CreateComplaintUpkeepScheduleService::class);
        $this->registerService('CreateUpkeepScheduleAreaService', \App\Services\Housekeeping\Upkeep\UpkeepScheduleArea\CreateUpkeepScheduleAreaService::class);
        $this->registerService('CreateComplaintUpkeepInformationService', \App\Services\Housekeeping\Upkeep\UpkeepComplaint\CreateComplaintUpkeepInformationService::class);
        $this->registerService('DetailUpkeepScheduleService', \App\Services\Housekeeping\Upkeep\UpkeepSchedule\DetailUpkeepScheduleService::class);
        $this->registerService('DetailUpkeepComplaintService', \App\Services\Housekeeping\Upkeep\UpkeepComplaint\DetailUpkeepComplaintService::class);
        $this->registerService('StartUpkeepScheduleService', \App\Services\Housekeeping\Upkeep\UpkeepSchedule\StartUpkeepScheduleService::class);
        $this->registerService('ReportUpkeepScheduleService', \App\Services\Housekeeping\Upkeep\UpkeepSchedule\ReportUpkeepScheduleService::class);
        $this->registerService('RequestApprovalUpkeepScheduleService', \App\Services\Housekeeping\Upkeep\UpkeepSchedule\RequestApprovalUpkeepScheduleService::class);
        $this->registerService('ApproveOrRejectUpkeepScheduleService', \App\Services\Housekeeping\Upkeep\UpkeepSchedule\ApproveOrRejectUpkeepScheduleService::class);
        $this->registerService('PendingUpkeepScheduleAreaService', \App\Services\Housekeeping\Upkeep\UpkeepScheduleArea\PendingUpkeepScheduleAreaService::class);
        $this->registerService('EditUpkeepScheduleService', \App\Services\Housekeeping\Upkeep\UpkeepSchedule\EditUpkeepScheduleService::class);
        $this->registerService('EditUpkeepScheduleComplaintService', \App\Services\Housekeeping\Upkeep\UpkeepSchedule\EditUpkeepScheduleComplaintService::class);
        $this->registerService('GetUpkeepCounterService', \App\Services\Housekeeping\Upkeep\GetUpkeepCounterService::class);
        $this->registerService('GetUpkeepStatusCounterService', \App\Services\Housekeeping\Upkeep\GetUpkeepStatusCounterService::class);
        $this->registerService('HousekeepingPerUpkeepSelesaiChartService', \App\Services\ReportService\Housekeeping\HousekeepingPerUpkeepSelesaiChartService::class);
        $this->registerService('HousekeepingComplaintTotalChartService', \App\Services\ReportService\Housekeeping\HousekeepingComplaintTotalChartService::class);
        $this->registerService('HousekeepingTotalCheckUpChartService', \App\Services\ReportService\Housekeeping\HousekeepingTotalCheckUpChartService::class);
        $this->registerService('HousekeepingStatisticChartService', \App\Services\ReportService\Housekeeping\HousekeepingStatisticChartService::class);
        $this->registerService('ListHousekeepingAttendanceTodayService', \App\Services\Housekeeping\Upkeep\UpkeepSchedule\ListHousekeepingAttendanceTodayService::class);
    }
}