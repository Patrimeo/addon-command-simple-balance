<?php

namespace Patrimeo\AddonCommandSimpleBalance;

use Composer\InstalledVersions;
use Patrimeo\Contracts\AddonDescriptor;
use Patrimeo\Contracts\Enums\Capability;
use Patrimeo\AddonCommandSimpleBalance\CommandSimpleBalanceService;

final class CommandSimpleBalanceDescriptor implements AddonDescriptor
{
    public function getKey(): string
    {
        return 'command-simple-balance';
    }

    public function getCapability(): Capability
    {
        return Capability::ASSET_BALANCE;
    }

    public function getLabel(): string
    {
        return 'Command Simple Balance';
    }

    public function getServiceClass(): string
    {
        return CommandSimpleBalanceService::class;
    }

    public function getVersion(): string
    {
        return InstalledVersions::getPrettyVersion(
            'patrimeo/addon-command-simple-balance'
        ) ?? 'dev';
    }

    public function getDefaultSettings(): array
    {
        return [];
    }
}
