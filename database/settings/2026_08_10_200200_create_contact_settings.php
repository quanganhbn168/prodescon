<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('contact.address', '318/20 Điện Biên Phủ, phường Gia Định, Tp HCM.');
        $this->migrator->add('contact.phone', '028.38405568');
        $this->migrator->add('contact.email', 'Prodescons318@gmail.com');
        $this->migrator->add('contact.map_embed', null);
        $this->migrator->add('contact.working_hours', 'Theo lịch hẹn');
        $this->migrator->add('contact.facebook', 'https://www.facebook.com/webappbacninh');
        $this->migrator->add('contact.instagram', null);
        $this->migrator->add('contact.youtube', null);
        $this->migrator->add('contact.tiktok', null);
        $this->migrator->add('contact.zalo', 'https://zalo.me/0965625210');
    }
};
