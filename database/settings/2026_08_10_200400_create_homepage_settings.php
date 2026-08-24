<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('homepage.homepage_banner_type', 'static_image');
        $this->migrator->add('homepage.homepage_sections', [
            'projects', 'services', 'pricing', 'intro', 'reasons', 'process',
            'clients', 'videos', 'posts', 'consultation',
        ]);
        $this->migrator->add('homepage.homepage_section_titles', [
            'projects' => ['vi' => 'Dự án mẫu'],
            'services' => ['vi' => 'Dịch vụ ProDesCons cung cấp'],
            'pricing' => ['vi' => 'Báo giá tham khảo'],
            'reasons' => ['vi' => 'Vì sao gia chủ chọn ProDesCons'],
            'process' => ['vi' => 'Quy trình làm việc'],
            'clients' => ['vi' => 'Đối tác và khách hàng'],
            'videos' => ['vi' => 'Video thực tế'],
            'posts' => ['vi' => 'Tin tức và kinh nghiệm'],
            'consultation' => ['vi' => 'Liên hệ với ProDesCons'],
        ]);
        $this->migrator->add('homepage.homepage_intro_title', [
            'vi' => 'Nhà ở là bài toán của công năng, thẩm mỹ và khả năng thi công.',
        ]);
        $this->migrator->add('homepage.homepage_intro_text', [
            'vi' => 'ProDesCons giúp gia chủ đưa các ưu tiên đó về một phương án rõ ràng trước khi bắt đầu.',
        ]);
        $this->migrator->add('homepage.homepage_reasons', [
            'vi' => "Tư vấn dựa trên khu đất, nhu cầu sử dụng và mức đầu tư dự kiến.\nLàm rõ từng hạng mục, vật tư và điểm nghiệm thu trước khi triển khai.\nMột đầu mối phối hợp xuyên suốt từ thiết kế đến bàn giao.\nDễ trao đổi, dễ theo dõi và linh hoạt điều chỉnh theo thực tế.",
        ]);
        $this->migrator->add('homepage.homepage_process', [
            'vi' => "Tiếp nhận nhu cầu\nTư vấn phương án\nDự toán & ký kết\nThi công & giám sát\nNghiệm thu & bàn giao",
        ]);
        $this->migrator->add('homepage.homepage_capacity', [
            'vi' => "Thiết kế kiến trúc\nThi công xây dựng\nNội thất và cải tạo\nTư vấn, giám sát theo hạng mục",
        ]);
        $this->migrator->add('homepage.homepage_consultation_title', [
            'vi' => 'Chia sẻ nhu cầu xây hoặc cải tạo nhà của anh/chị.',
        ]);
        $this->migrator->add('homepage.homepage_consultation_text', [
            'vi' => 'ProDesCons sẽ liên hệ để cùng xác định phương án và bước triển khai phù hợp.',
        ]);
    }
};
