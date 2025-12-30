<?php

namespace Patrimeo\AddonCommandSimpleBalance;

use Patrimeo\Contracts\AddonRegistrar;
use Illuminate\Support\ServiceProvider;
use Patrimeo\AddonCommandSimpleBalance\CommandSimpleBalanceDescriptor;

final class CommandSimpleBalanceServiceProvider extends ServiceProvider
{

    public function boot(AddonRegistrar $addonRegistrar)
    {
        $addonRegistrar->register(new CommandSimpleBalanceDescriptor());
    }
}
