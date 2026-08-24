<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('seo.seo_title', ['vi' => 'ProDesCons | Thiết kế và thi công nhà ở']);
        $this->migrator->add('seo.seo_description', [
            'vi' => 'ProDesCons tư vấn, thiết kế, thi công và cải tạo nhà ở với phạm vi công việc, vật tư và tiến độ rõ ràng.',
        ]);
        $this->migrator->add('seo.seo_keywords', [
            'vi' => 'ProDesCons, thiết kế nhà, thi công nhà, cải tạo nhà, nội thất',
        ]);
        $this->migrator->add('seo.google_analytics_code', null);
    }
};
