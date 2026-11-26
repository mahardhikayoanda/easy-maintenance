<?php

namespace App\Providers\RegisterService\Security;

use App\Providers\AppServiceProvider;

class RegisterPatrolFeatService extends AppServiceProvider
{
    public function register(): void
    {
        /** Patrol Title */
        $this->registerService('GetPatrolTitleService', \App\Services\Security\Patrol\PatrolTitle\GetPatrolTitleService::class);
        $this->registerService('StorePatrolTitleService', \App\Services\Security\Patrol\PatrolTitle\StorePatrolTitleService::class);
        $this->registerService('UpdatePatrolTitleService', \App\Services\Security\Patrol\PatrolTitle\UpdatePatrolTitleService::class);
        $this->registerService('DeletePatrolTitleService', \App\Services\Security\Patrol\PatrolTitle\DeletePatrolTitleService::class);

        /** Patrol Recurrence Type */
        $this->registerService('GetPatrolRecurrenceTypeService', \App\Services\Security\Patrol\PatrolRecurrenceType\GetPatrolRecurrenceTypeService::class);

        /** Patrol Type */
        $this->registerService('GetPatrolTypeService', \App\Services\Security\Patrol\PatrolType\GetPatrolTypeService::class);

        /** Patrol Schedule */
        $this->registerService('GetPatrolScheduleService', \App\Services\Security\Patrol\PatrolSchedule\GetPatrolScheduleService::class);
        $this->registerService('StorePatrolScheduleService', \App\Services\Security\Patrol\PatrolSchedule\StorePatrolScheduleService::class);
        $this->registerService('UpdatePatrolScheduleService', \App\Services\Security\Patrol\PatrolSchedule\UpdatePatrolScheduleService::class);
        $this->registerService('DeletePatrolScheduleService', \App\Services\Security\Patrol\PatrolSchedule\DeletePatrolScheduleService::class);
    
        /** Patrol Schedule Area */
        $this->registerService('GetPatrolScheduleAreaService', \App\Services\Security\Patrol\PatrolScheduleArea\GetPatrolScheduleAreaService::class);
        $this->registerService('StorePatrolScheduleAreaService', \App\Services\Security\Patrol\PatrolScheduleArea\StorePatrolScheduleAreaService::class);
        $this->registerService('UpdatePatrolScheduleAreaService', \App\Services\Security\Patrol\PatrolScheduleArea\UpdatePatrolScheduleAreaService::class);
        $this->registerService('DeletePatrolScheduleAreaService', \App\Services\Security\Patrol\PatrolScheduleArea\DeletePatrolScheduleAreaService::class);
    
        /** Security On Area Patrol */
        $this->registerService('AddSecurityOnAreaPatrolService', \App\Services\Security\Patrol\SecurityOnAreaPatrol\AddSecurityOnAreaPatrolService::class);
        $this->registerService('RemoveSecurityOnAreaPatrolService', \App\Services\Security\Patrol\SecurityOnAreaPatrol\RemoveSecurityOnAreaPatrolService::class);

        /** Patrol Schedule Area Report*/
        $this->registerService('GetPatrolScheduleAreaReportService', \App\Services\Security\Patrol\PatrolScheduleAreaReport\GetPatrolScheduleAreaReportService::class);
        $this->registerService('StorePatrolScheduleAreaReportService', \App\Services\Security\Patrol\PatrolScheduleAreaReport\StorePatrolScheduleAreaReportService::class);
        $this->registerService('UpdatePatrolScheduleAreaReportService', \App\Services\Security\Patrol\PatrolScheduleAreaReport\UpdatePatrolScheduleAreaReportService::class);
        $this->registerService('DeletePatrolScheduleAreaReportService', \App\Services\Security\Patrol\PatrolScheduleAreaReport\DeletePatrolScheduleAreaReportService::class);

        /** Patrol Area Activities */
        $this->registerService('GetPatrolAreaActivitiesService', \App\Services\Security\Patrol\GetPatrolAreaActivitiesService::class);

        /** Patrol Schedule Area Report Image */
        $this->registerService('AddPatrolScheduleAreaReportImageService', \App\Services\Security\Patrol\PatrolScheduleAreaReportImage\AddPatrolScheduleAreaReportImageService::class);
        $this->registerService('RemovePatrolScheduleAreaReportImageService', \App\Services\Security\Patrol\PatrolScheduleAreaReportImage\RemovePatrolScheduleAreaReportImageService::class);

        /** Patrol Report Condition */
        $this->registerService('AddPatrolReportConditionService', \App\Services\Security\Patrol\PatrolReportCondition\AddPatrolReportConditionService::class);
        $this->registerService('RemovePatrolReportConditionService', \App\Services\Security\Patrol\PatrolReportCondition\RemovePatrolReportConditionService::class);

        /** Patrol Schedule Area Complaint Informatiom*/
        $this->registerService('GetPatrolScheduleAreaComplaintInformationService', \App\Services\Security\Patrol\PatrolScheduleAreaComplaintInformation\GetPatrolScheduleAreaComplaintInformationService::class);
        $this->registerService('StorePatrolScheduleAreaComplaintInformationService', \App\Services\Security\Patrol\PatrolScheduleAreaComplaintInformation\StorePatrolScheduleAreaComplaintInformationService::class);
        $this->registerService('UpdatePatrolScheduleAreaComplaintInformationService', \App\Services\Security\Patrol\PatrolScheduleAreaComplaintInformation\UpdatePatrolScheduleAreaComplaintInformationService::class);
        $this->registerService('DeletePatrolScheduleAreaComplaintInformationService', \App\Services\Security\Patrol\PatrolScheduleAreaComplaintInformation\DeletePatrolScheduleAreaComplaintInformationService::class);

        /** Patrol Schedule Area Complaint Image */
        $this->registerService('AddPatrolScheduleAreaComplaintImageService', \App\Services\Security\Patrol\PatrolScheduleAreaComplaintImage\AddPatrolScheduleAreaComplaintImageService::class);
        $this->registerService('RemovePatrolScheduleAreaComplaintImageService', \App\Services\Security\Patrol\PatrolScheduleAreaComplaintImage\RemovePatrolScheduleAreaComplaintImageService::class);

        /** Patrol Schedule Area Complaint Image */
        $this->registerService('AddSecurityPatrolScheduleService', \App\Services\Security\Patrol\SecurityPatrolSchedule\AddSecurityPatrolScheduleService::class);
        $this->registerService('RemoveSecurityPatrolScheduleService', \App\Services\Security\Patrol\SecurityPatrolSchedule\RemoveSecurityPatrolScheduleService::class);

        /** Business Logic Services */
        $this->registerService('GetSecurityService', \App\Services\Security\Patrol\PatrolSchedule\GetSecurityService::class);
        $this->registerService('GetAvailableSecurityService', \App\Services\Security\Patrol\PatrolSchedule\GetAvailableSecurityService::class);
        $this->registerService('CreateRecurringPatrolScheduleService', \App\Services\Security\Patrol\PatrolSchedule\CreateRecurringPatrolScheduleService::class);
        $this->registerService('CreateComplaintPatrolScheduleService', \App\Services\Security\Patrol\PatrolComplaint\CreateComplaintPatrolScheduleService::class);
        $this->registerService('CreatePatrolScheduleAreaService', \App\Services\Security\Patrol\PatrolScheduleArea\CreatePatrolScheduleAreaService::class);
        $this->registerService('CreateComplaintPatrolInformationService', \App\Services\Security\Patrol\PatrolComplaint\CreateComplaintPatrolInformationService::class);
        $this->registerService('DetailPatrolScheduleService', \App\Services\Security\Patrol\PatrolSchedule\DetailPatrolScheduleService::class);
        $this->registerService('DetailPatrolComplaintService', \App\Services\Security\Patrol\PatrolComplaint\DetailPatrolComplaintService::class);
        $this->registerService('StartPatrolScheduleService', \App\Services\Security\Patrol\PatrolSchedule\StartPatrolScheduleService::class);
        $this->registerService('ReportPatrolScheduleService', \App\Services\Security\Patrol\PatrolSchedule\ReportPatrolScheduleService::class);
        $this->registerService('RequestApprovalPatrolScheduleService', \App\Services\Security\Patrol\PatrolSchedule\RequestApprovalPatrolScheduleService::class);
        $this->registerService('ApproveOrRejectPatrolScheduleService', \App\Services\Security\Patrol\PatrolSchedule\ApproveOrRejectPatrolScheduleService::class);
        $this->registerService('PendingPatrolScheduleAreaService', \App\Services\Security\Patrol\PatrolScheduleArea\PendingPatrolScheduleAreaService::class);
        $this->registerService('EditPatrolScheduleService', \App\Services\Security\Patrol\PatrolSchedule\EditPatrolScheduleService::class);
        $this->registerService('EditPatrolScheduleComplaintService', \App\Services\Security\Patrol\PatrolSchedule\EditPatrolScheduleComplaintService::class);
        $this->registerService('GetPatrolCounterService', \App\Services\Security\Patrol\GetPatrolCounterService::class);
        $this->registerService('GetPatrolStatusCounterService', \App\Services\Security\Patrol\GetPatrolStatusCounterService::class);
        $this->registerService('SecurityPerPatrolSelesaiChartService', \App\Services\ReportService\Security\SecurityPerPatrolSelesaiChartService::class);
        $this->registerService('SecurityComplaintTotalChartService', \App\Services\ReportService\Security\SecurityComplaintTotalChartService::class);
        $this->registerService('SecurityTotalVisitorChartService', \App\Services\ReportService\Security\SecurityTotalVisitorChartService::class);
        $this->registerService('SecurityStatisticChartService', \App\Services\ReportService\Security\SecurityStatisticChartService::class);
        $this->registerService('ListSecurityAttendanceTodayService', \App\Services\Security\Patrol\PatrolSchedule\ListSecurityAttendanceTodayService::class);

        //Delete Patrol Schedule By Date Range
        $this->registerService('DeletePatrolScheduleByDateRange', \App\Services\Security\Patrol\PatrolSchedule\DeletePatrolScheduleByDateRange::class);
    }
}