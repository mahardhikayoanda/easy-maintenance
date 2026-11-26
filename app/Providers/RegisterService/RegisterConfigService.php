<?php

namespace App\Providers\RegisterService;

use App\Providers\AppServiceProvider;

class RegisterConfigService extends AppServiceProvider
{
    public function register(): void
    {
        $this->registerService('GenerateQrInternalAreaImage', \App\Services\Config\GenerateQrInternalAreaImage::class);
    }
}