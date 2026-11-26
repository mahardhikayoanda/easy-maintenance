<?php

namespace App\Providers\RegisterService\Security;

use App\Providers\AppServiceProvider;

class RegisterMasterDataFeatService extends AppServiceProvider
{
    public function register(): void
    {
        /** Check Up Item */
        $this->registerService('GetSCRCheckUpItemService', \App\Services\Security\MasterData\CheckUpItem\GetSCRCheckUpItemService::class);
        $this->registerService('StoreSCRCheckUpItemService', \App\Services\Security\MasterData\CheckUpItem\StoreSCRCheckUpItemService::class);
        $this->registerService('UpdateSCRCheckUpItemService', \App\Services\Security\MasterData\CheckUpItem\UpdateSCRCheckUpItemService::class);
        $this->registerService('DeleteSCRCheckUpItemService', \App\Services\Security\MasterData\CheckUpItem\DeleteSCRCheckUpItemService::class);
        $this->registerService('CreateSCRCheckUpItemService', \App\Services\Security\MasterData\CheckUpItem\CreateSCRCheckUpItemService::class);
        $this->registerService('EditSCRCheckUpItemService', \App\Services\Security\MasterData\CheckUpItem\EditSCRCheckUpItemService::class);
        $this->registerService('RemoveSCRCheckUpItemService', \App\Services\Security\MasterData\CheckUpItem\RemoveSCRCheckUpItemService::class);

        /** Check Up Item Condition */
        $this->registerService('GetSCRCheckUpItemConditionService', \App\Services\Security\MasterData\CheckUpItemCondition\GetSCRCheckUpItemConditionService::class);
        $this->registerService('StoreSCRCheckUpItemConditionService', \App\Services\Security\MasterData\CheckUpItemCondition\StoreSCRCheckUpItemConditionService::class);
        $this->registerService('DeleteSCRCheckUpItemConditionService', \App\Services\Security\MasterData\CheckUpItemCondition\DeleteSCRCheckUpItemConditionService::class);

        /** Area Location */
        $this->registerService('GetSCRAreaLocationService', \App\Services\Security\MasterData\AreaLocation\GetSCRAreaLocationService::class);
        $this->registerService('StoreSCRAreaLocationService', \App\Services\Security\MasterData\AreaLocation\StoreSCRAreaLocationService::class);
        $this->registerService('UpdateSCRAreaLocationService', \App\Services\Security\MasterData\AreaLocation\UpdateSCRAreaLocationService::class);
        $this->registerService('DeleteSCRAreaLocationService', \App\Services\Security\MasterData\AreaLocation\DeleteSCRAreaLocationService::class);
        $this->registerService('RemoveSCRAreaLocationService', \App\Services\Security\MasterData\AreaLocation\RemoveSCRAreaLocationService::class);

        /** Area */
        $this->registerService('GetSCRAreaService', \App\Services\Security\MasterData\Area\GetSCRAreaService::class);
        $this->registerService('StoreSCRAreaService', \App\Services\Security\MasterData\Area\StoreSCRAreaService::class);
        $this->registerService('UpdateSCRAreaService', \App\Services\Security\MasterData\Area\UpdateSCRAreaService::class);
        $this->registerService('DeleteSCRAreaService', \App\Services\Security\MasterData\Area\DeleteSCRAreaService::class);

        /** Check Up Template */
        $this->registerService('GetSCRCheckUpTemplateService', \App\Services\Security\MasterData\CheckUpTemplate\GetSCRCheckUpTemplateService::class);
        $this->registerService('StoreSCRCheckUpTemplateService', \App\Services\Security\MasterData\CheckUpTemplate\StoreSCRCheckUpTemplateService::class);
        $this->registerService('UpdateSCRCheckUpTemplateService', \App\Services\Security\MasterData\CheckUpTemplate\UpdateSCRCheckUpTemplateService::class);
        $this->registerService('DeleteSCRCheckUpTemplateService', \App\Services\Security\MasterData\CheckUpTemplate\DeleteSCRCheckUpTemplateService::class);
        $this->registerService('CreateSCRCheckUpTemplateService', \App\Services\Security\MasterData\CheckUpTemplate\CreateSCRCheckUpTemplateService::class);
        $this->registerService('EditSCRCheckUpTemplateService', \App\Services\Security\MasterData\CheckUpTemplate\EditSCRCheckUpTemplateService::class);
        $this->registerService('RemoveSCRCheckUpTemplateService', \App\Services\Security\MasterData\CheckUpTemplate\RemoveSCRCheckUpTemplateService::class);

        /** Check Up Template Item */
        $this->registerService('GetSCRCheckUpTemplateItemService', \App\Services\Security\MasterData\CheckUpTemplateItem\GetSCRCheckUpTemplateItemService::class);
        $this->registerService('StoreSCRCheckUpTemplateItemService', \App\Services\Security\MasterData\CheckUpTemplateItem\StoreSCRCheckUpTemplateItemService::class);
        $this->registerService('DeleteSCRCheckUpTemplateItemService', \App\Services\Security\MasterData\CheckUpTemplateItem\DeleteSCRCheckUpTemplateItemService::class);

         /** Check Up Item Area */
        $this->registerService('AddAreaToCheckUpItemService', \App\Services\Security\MasterData\CheckUpItemArea\AddAreaToCheckUpItemService::class);
        $this->registerService('ListCheckUpItemAreaService', \App\Services\Security\MasterData\CheckUpItemArea\ListCheckUpItemAreaService::class);
        $this->registerService('RemoveAreaFromCheckUpItemService', \App\Services\Security\MasterData\CheckUpItemArea\RemoveAreaFromCheckUpItemService::class);
    }
}