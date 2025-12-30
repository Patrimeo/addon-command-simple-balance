<?php

namespace Patrimeo\AddonCommandSimpleBalance;


use Patrimeo\Contracts\AssetBalance;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Patrimeo\Contracts\Errors\AddonError;

class CommandSimpleBalanceService implements AssetBalance
{
    protected ?string $command;

    public function __construct(array $attributes)
    {
        $this->command = $attributes['command'] ?? null;
        if (empty($this->command)) {
            throw new AddonError(__('Command is required'), null);
        }
    }

    public static function getFields(): array
    {
        return [
            'command' => TextInput::make('command')
                ->label(__('Command'))
                ->helperText(__('Command that returns a simple numeric balance value')),
        ];
    }

    public static function getSettingFields(): ?Section
    {
        return Section::make(__('Command Simple Balance Integration'))
            ->schema([]);
    }



    public function getBalance(): float
    {
        $output = [];
        $returnCode = 0;
        \exec($this->command, $output, $returnCode);
        if ($returnCode !== 0) {
            throw new AddonError(__('Command failed with return code ' . $returnCode), null);
        }
        return (float) $output[0];
    }
}
