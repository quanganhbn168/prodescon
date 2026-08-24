<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('homepage.homepage_stats', [
            ['value' => '200', 'suffix' => '+', 'label' => 'Dự án', 'icon' => 'fa-solid fa-building'],
            ['value' => '1000', 'suffix' => '+', 'label' => 'Mẫu nhà đẹp', 'icon' => 'fa-solid fa-compass-drafting'],
            ['value' => '500', 'suffix' => '+', 'label' => 'Khách hàng', 'icon' => 'fa-solid fa-users'],
            ['value' => '6', 'suffix' => '+', 'label' => 'Dịch vụ chính', 'icon' => 'fa-solid fa-screwdriver-wrench'],
        ]);
        $this->migrator->add('homepage.homepage_about_title', [
            'vi' => 'Về chúng tôi',
        ]);
        $this->migrator->add('homepage.homepage_about_text', [
            'vi' => 'Chúng tôi bắt đầu bằng việc làm rõ nhu cầu sử dụng, khu đất và mức đầu tư để đưa ra phương án phù hợp, dễ theo dõi.',
        ]);
        $this->migrator->add('homepage.homepage_about_supporting_text', [
            'vi' => 'Thiết kế, dự toán, thi công và nghiệm thu được kết nối trong một luồng công việc thống nhất.',
        ]);
    }
};
