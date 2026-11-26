<?php

namespace App\Providers\RegisterService;

use App\Providers\AppServiceProvider;

class RegisterDepartmentFeatService extends AppServiceProvider
{
    public function register(): void
    {
        /** Department */
        $this->registerService('StoreDepartmentService', \App\Services\Department\Department\StoreDepartmentService::class);
        $this->registerService('UpdateDepartmentService', \App\Services\Department\Department\UpdateDepartmentService::class);
        $this->registerService('DeleteDepartmentService', \App\Services\Department\Department\DeleteDepartmentService::class);
        $this->registerService('GetDepartmentService', \App\Services\Department\Department\GetDepartmentService::class);
    }
}