<?php

namespace App\Providers\RegisterService\Housekeeping;

use App\Providers\AppServiceProvider;

class RegisterMasterDataFeatService extends AppServiceProvider
{
    public function register(): void
    {
        /** Check Up Item */
        $this->registerService('GetHSKCheckUpItemService', \App\Services\Housekeeping\MasterData\CheckUpItem\GetHSKCheckUpItemService::class);
        $this->registerService('StoreHSKCheckUpItemService', \App\Services\Housekeeping\MasterData\CheckUpItem\StoreHSKCheckUpItemService::class);
        $this->registerService('UpdateHSKCheckUpItemService', \App\Services\Housekeeping\MasterData\CheckUpItem\UpdateHSKCheckUpItemService::class);
        $this->registerService('DeleteHSKCheckUpItemService', \App\Services\Housekeeping\MasterData\CheckUpItem\DeleteHSKCheckUpItemService::class);
        $this->registerService('CreateHSKCheckUpItemService', \App\Services\Housekeeping\MasterData\CheckUpItem\CreateHSKCheckUpItemService::class);
        $this->registerService('EditHSKCheckUpItemService', \App\Services\Housekeeping\MasterData\CheckUpItem\EditHSKCheckUpItemService::class);
        $this->registerService('RemoveHSKCheckUpItemService', \App\Services\Housekeeping\MasterData\CheckUpItem\RemoveHSKCheckUpItemService::class);

        /** Check Up Item Condition */
        $this->registerService('GetHSKCheckUpItemConditionService', \App\Services\Housekeeping\MasterData\CheckUpItemCondition\GetHSKCheckUpItemConditionService::class);
        $this->registerService('StoreHSKCheckUpItemConditionService', \App\Services\Housekeeping\MasterData\CheckUpItemCondition\StoreHSKCheckUpItemConditionService::class);
        $this->registerService('DeleteHSKCheckUpItemConditionService', \App\Services\Housekeeping\MasterData\CheckUpItemCondition\DeleteHSKCheckUpItemConditionService::class);

        /** Area Location */
        $this->registerService('GetHSKAreaLocationService', \App\Services\Housekeeping\MasterData\AreaLocation\GetHSKAreaLocationService::class);
        $this->registerService('StoreHSKAreaLocationService', \App\Services\Housekeeping\MasterData\AreaLocation\StoreHSKAreaLocationService::class);
        $this->registerService('UpdateHSKAreaLocationService', \App\Services\Housekeeping\MasterData\AreaLocation\UpdateHSKAreaLocationService::class);
        $this->registerService('DeleteHSKAreaLocationService', \App\Services\Housekeeping\MasterData\AreaLocation\DeleteHSKAreaLocationService::class);
        $this->registerService('RemoveHSKAreaLocationService', \App\Services\Housekeeping\MasterData\AreaLocation\RemoveHSKAreaLocationService::class);

        /** Area */
        $this->registerService('GetHSKAreaService', \App\Services\Housekeeping\MasterData\Area\GetHSKAreaService::class);
        $this->registerService('StoreHSKAreaService', \App\Services\Housekeeping\MasterData\Area\StoreHSKAreaService::class);
        $this->registerService('UpdateHSKAreaService', \App\Services\Housekeeping\MasterData\Area\UpdateHSKAreaService::class);
        $this->registerService('DeleteHSKAreaService', \App\Services\Housekeeping\MasterData\Area\DeleteHSKAreaService::class);

        /** Check Up Item Area */
        $this->registerService('AddAreaToHSKCheckUpItemService', \App\Services\Housekeeping\MasterData\CheckUpItemArea\AddAreaToCheckUpItemService::class);
        $this->registerService('ListHSKCheckUpItemAreaService', \App\Services\Housekeeping\MasterData\CheckUpItemArea\ListCheckUpItemAreaService::class);
        $this->registerService('RemoveAreaFromHSKCheckUpItemService', \App\Services\Housekeeping\MasterData\CheckUpItemArea\RemoveAreaFromCheckUpItemService::class);

        /** Check Up Template */
        $this->registerService('GetHSKCheckUpTemplateService', \App\Services\Housekeeping\MasterData\CheckUpTemplate\GetHSKCheckUpTemplateService::class);
        $this->registerService('StoreHSKCheckUpTemplateService', \App\Services\Housekeeping\MasterData\CheckUpTemplate\StoreHSKCheckUpTemplateService::class);
        $this->registerService('UpdateHSKCheckUpTemplateService', \App\Services\Housekeeping\MasterData\CheckUpTemplate\UpdateHSKCheckUpTemplateService::class);
        $this->registerService('DeleteHSKCheckUpTemplateService', \App\Services\Housekeeping\MasterData\CheckUpTemplate\DeleteHSKCheckUpTemplateService::class);
        $this->registerService('CreateHSKCheckUpTemplateService', \App\Services\Housekeeping\MasterData\CheckUpTemplate\CreateHSKCheckUpTemplateService::class);
        $this->registerService('EditHSKCheckUpTemplateService', \App\Services\Housekeeping\MasterData\CheckUpTemplate\EditHSKCheckUpTemplateService::class);
        $this->registerService('RemoveHSKCheckUpTemplateService', \App\Services\Housekeeping\MasterData\CheckUpTemplate\RemoveHSKCheckUpTemplateService::class);

        /** Check Up Template Item */
        $this->registerService('GetHSKCheckUpTemplateItemService', \App\Services\Housekeeping\MasterData\CheckUpTemplateItem\GetHSKCheckUpTemplateItemService::class);
        $this->registerService('StoreHSKCheckUpTemplateItemService', \App\Services\Housekeeping\MasterData\CheckUpTemplateItem\StoreHSKCheckUpTemplateItemService::class);
        $this->registerService('DeleteHSKCheckUpTemplateItemService', \App\Services\Housekeeping\MasterData\CheckUpTemplateItem\DeleteHSKCheckUpTemplateItemService::class);
    }
}