<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('contact.phones', [[
            'label' => 'Văn phòng',
            'number' => '028.38405568',
            'is_primary' => true,
        ]]);
        $this->migrator->add('contact.branches', []);
    }
};
