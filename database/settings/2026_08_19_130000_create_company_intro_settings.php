<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('about.about_page_label', [
            'vi' => 'Giới thiệu',
        ]);
        $this->migrator->add('about.about_page_title', [
            'vi' => 'Cách ProDesCons đồng hành cùng gia chủ từ ý tưởng đến bàn giao',
        ]);
        $this->migrator->add('about.about_page_intro', [
            'vi' => 'Tập trung vào giải pháp nhà ở phù hợp với nhu cầu thực tế và quá trình triển khai minh bạch.',
        ]);
    }
};
