<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('about.about_story', [
            'vi' => '<p>ProDesCons cung cấp dịch vụ tư vấn, thiết kế, thi công và cải tạo nhà ở. Mỗi dự án bắt đầu từ việc làm rõ nhu cầu sử dụng, hiện trạng và khả năng đầu tư để các quyết định quan trọng được thống nhất trước khi triển khai.</p>',
        ]);
        $this->migrator->add('about.about_history', ['vi' => '']);
        $this->migrator->add('about.about_mission', [
            'vi' => 'Đưa quá trình xây và cải tạo nhà ở về một lộ trình dễ hiểu, rõ hạng mục và sát nhu cầu của gia chủ.',
        ]);
        $this->migrator->add('about.about_vision', [
            'vi' => 'Trở thành đối tác đáng tin cậy khi gia chủ cần hiện thực hóa không gian sống của mình.',
        ]);
        $this->migrator->add('about.about_core_values', ['vi' => '<div class="grid gap-4 md:grid-cols-3"><div class="content-card"><h3>Rõ ràng</h3><p>Thống nhất nhu cầu, phạm vi và cách phối hợp ngay từ đầu.</p></div><div class="content-card"><h3>Thực tế</h3><p>Ưu tiên phương án phù hợp với khu đất, công năng và mức đầu tư.</p></div><div class="content-card"><h3>Trách nhiệm</h3><p>Theo dõi công việc theo từng bước và bàn giao đúng hạng mục đã thống nhất.</p></div></div>']);
    }
};
