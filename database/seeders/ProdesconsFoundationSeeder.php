<?php

namespace Database\Seeders;

use App\Enums\SliderType;
use App\Models\CompanyContent;
use App\Models\Client;
use App\Models\PricingPlan;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\SiteAsset;
use App\Models\Slider;
use App\Models\Testimonial;
use App\Services\WebsiteSettingsService;
use App\Settings\ContactSettings;
use App\Settings\HomepageSettings;
use Illuminate\Database\Seeder;

class ProdesconsFoundationSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedContactSettings();
        $this->seedHomepageSettings();
        $this->seedSiteAssets();
        $this->seedHeroSlider();
        $serviceCategories = $this->seedServiceCategories();
        $services = $this->seedServices($serviceCategories);
        $this->seedProjects();
        $this->seedPosts();
        $this->seedPartnersAndTestimonials();
        $pricingPlans = $this->seedPricingPlans();
        $this->attachPricingPlanServices($pricingPlans, $services);
        $this->seedManagementContent();

        app(WebsiteSettingsService::class)->refresh();
    }

    private function seedContactSettings(): void
    {
        $contact = app(ContactSettings::class);
        $contact->facebook = 'https://www.facebook.com/webappbacninh';
        $contact->zalo = 'https://zalo.me/0965625210';
        $contact->save();
    }

    private function seedHomepageSettings(): void
    {
        $homepage = app(HomepageSettings::class);
        $homepage->homepage_stats = [
            ['value' => '200', 'suffix' => '+', 'label' => 'Dự án', 'icon' => 'fa-solid fa-building'],
            ['value' => '1000', 'suffix' => '+', 'label' => 'Mẫu nhà đẹp', 'icon' => 'fa-solid fa-compass-drafting'],
            ['value' => '500', 'suffix' => '+', 'label' => 'Khách hàng', 'icon' => 'fa-solid fa-users'],
            ['value' => '6', 'suffix' => '+', 'label' => 'Dịch vụ chính', 'icon' => 'fa-solid fa-screwdriver-wrench'],
        ];
        $homepage->homepage_about_title = ['vi' => 'Về chúng tôi'];
        $homepage->homepage_about_text = ['vi' => 'Chúng tôi bắt đầu bằng việc làm rõ nhu cầu sử dụng, khu đất và mức đầu tư để đưa ra phương án phù hợp, dễ theo dõi.'];
        $homepage->homepage_about_supporting_text = ['vi' => 'Thiết kế, dự toán, thi công và nghiệm thu được kết nối trong một luồng công việc thống nhất.'];
        $homepage->save();
    }

    private function seedSiteAssets(): void
    {
        $siteAsset = SiteAsset::query()->create(['key' => 'site']);

        $this->attachSiteAsset($siteAsset, 'logo', public_path('assets/images/prodescons/logo-prodescons.png'));
        $this->attachSiteAsset($siteAsset, 'logo_footer', public_path('assets/images/prodescons/logo-prodescons.png'));
        $this->attachSiteAsset($siteAsset, 'favicon', public_path('assets/images/prodescons/prodescons-favicon.svg'));
        $this->attachSiteAsset($siteAsset, 'about_image', public_path('assets/images/prodescons/mau-villa-hien-dai.png'));
    }

    private function seedHeroSlider(): void
    {
        Slider::query()->create([
            'key' => SliderType::HomepageHero->value,
            'name' => ['vi' => 'Slider chính trang chủ'],
            'is_active' => true,
        ]);
    }

    /** @return array<string, ServiceCategory> */
    private function seedServiceCategories(): array
    {
        $categories = [
            'design_legal' => ['name' => 'Thiết kế & pháp lý', 'description' => 'Tư vấn phương án, thiết kế kiến trúc và hồ sơ cần thiết trước khi triển khai.'],
            'construction' => ['name' => 'Thi công xây dựng', 'description' => 'Thi công phần thô, hoàn thiện và phối hợp các hạng mục công trình.'],
            'interior_renovation' => ['name' => 'Nội thất & cải tạo', 'description' => 'Tối ưu không gian sống, cải tạo hiện trạng và hoàn thiện nội thất.'],
        ];

        return collect($categories)->mapWithKeys(function (array $definition, string $key): array {
            $category = ServiceCategory::query()->create([
                'name' => ['vi' => $definition['name']],
                'description' => ['vi' => $definition['description']],
                'sort_order' => (array_search($key, array_keys(Service::GROUPS), true) + 1) * 10,
                'is_active' => true,
            ]);

            return [$key => $category];
        })->all();
    }

    /** @param array<string, ServiceCategory> $categories @return array<string, Service> */
    private function seedServices(array $categories): array
    {
        $definitions = [
            'architecture' => ['name' => 'Tư vấn & thiết kế kiến trúc', 'group' => 'design_legal', 'summary' => 'Định hình công năng, phong cách và giải pháp không gian trước khi thi công.', 'items' => ['Khảo sát và tư vấn mặt bằng', 'Mặt bằng công năng và phối cảnh', 'Hồ sơ triển khai theo hạng mục']],
            'permit' => ['name' => 'Hồ sơ xin phép xây dựng', 'group' => 'design_legal', 'summary' => 'Chuẩn bị hồ sơ theo yêu cầu và phối hợp các bước thủ tục cần thiết.', 'items' => ['Tư vấn điều kiện hồ sơ', 'Bản vẽ theo yêu cầu', 'Phối hợp hoàn thiện thủ tục']],
            'rough-construction' => ['name' => 'Thi công phần thô', 'group' => 'construction', 'summary' => 'Tổ chức hạng mục nền móng, kết cấu, xây tô và hệ thống kỹ thuật cơ bản.', 'items' => ['Lập kế hoạch thi công', 'Nền móng, kết cấu và xây tô', 'Theo dõi tiến độ theo giai đoạn']],
            'finishing-construction' => ['name' => 'Thi công hoàn thiện', 'group' => 'construction', 'summary' => 'Hoàn thiện các hạng mục vật liệu và chi tiết để đưa ngôi nhà vào sử dụng.', 'items' => ['Hoàn thiện bề mặt và thiết bị', 'Phối hợp vật tư theo lựa chọn', 'Nghiệm thu từng hạng mục']],
            'interior' => ['name' => 'Thiết kế & thi công nội thất', 'group' => 'interior_renovation', 'summary' => 'Tổ chức không gian, vật liệu và đồ nội thất theo thói quen sử dụng của gia đình.', 'items' => ['Bố trí công năng nội thất', 'Phối hợp vật liệu và chi tiết', 'Thi công theo hồ sơ đã chốt']],
            'renovation' => ['name' => 'Cải tạo nhà ở', 'group' => 'interior_renovation', 'summary' => 'Đánh giá hiện trạng và tối ưu lại không gian sống theo nhu cầu mới.', 'items' => ['Khảo sát hiện trạng', 'Đề xuất phương án cải tạo', 'Thi công theo phạm vi thống nhất']],
        ];

        return collect($definitions)->mapWithKeys(function (array $definition, string $key) use ($categories, $definitions): array {
            $service = Service::query()->create([
                'group' => $definition['group'],
                'service_category_id' => $categories[$definition['group']]->id,
                'name' => ['vi' => $definition['name']],
                'summary' => ['vi' => $definition['summary']],
                'intro' => ['vi' => '<p>'.$definition['summary'].'</p>'],
                'problems' => ['vi' => []],
                'audiences' => ['vi' => []],
                'work_items' => ['vi' => $definition['items']],
                'deliverables' => ['vi' => $definition['items']],
                'benefits' => ['vi' => ['Phạm vi rõ ràng', 'Dễ theo dõi tiến độ', 'Phù hợp với nhu cầu thực tế']],
                'process_steps' => ['vi' => ['Tiếp nhận nhu cầu', 'Tư vấn phương án', 'Thống nhất phạm vi', 'Triển khai và nghiệm thu']],
                'faqs' => ['vi' => []],
                'seo_title' => ['vi' => $definition['name'].' | ProDesCons'],
                'seo_description' => ['vi' => $definition['summary']],
                'seo_keywords' => ['vi' => 'ProDesCons, '.$definition['name']],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => (array_search($key, array_keys($definitions), true) + 1) * 10,
            ]);

            return [$key => $service];
        })->all();
    }

    private function seedProjects(): void
    {
        $categories = collect([
            'townhouse' => ['name' => 'Nhà phố', 'description' => 'Mẫu nhà phố tối ưu mặt tiền và công năng theo chiều sâu khu đất.'],
            'garden-house' => ['name' => 'Nhà vườn', 'description' => 'Mẫu nhà ưu tiên sự kết nối với sân vườn và không gian sinh hoạt chung.'],
            'villa' => ['name' => 'Biệt thự', 'description' => 'Mẫu nhà có không gian mở và giải pháp hoàn thiện chỉn chu.'],
        ])->mapWithKeys(function (array $definition, string $key): array {
            $category = ProjectCategory::query()->create([
                'name' => ['vi' => $definition['name']],
                'description' => ['vi' => $definition['description']],
                'sort_order' => (array_search($key, ['townhouse', 'garden-house', 'villa'], true) + 1) * 10,
                'is_active' => true,
            ]);

            return [$key => $category];
        })->all();

        $projects = [
            ['name' => 'Mẫu nhà phố 3 tầng hiện đại', 'category' => 'townhouse', 'summary' => 'Mặt tiền gọn, lấy sáng tự nhiên và phân tầng công năng rõ ràng cho gia đình trẻ.', 'image' => 'mau-nha-pho-3-tang.png', 'video_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ'],
            ['name' => 'Mẫu nhà vườn một tầng', 'category' => 'garden-house', 'summary' => 'Không gian sinh hoạt mở, kết nối sân vườn và phù hợp với nhịp sống thư thái.', 'image' => 'mau-nha-vuon-1-tang.png', 'video_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ'],
            ['name' => 'Mẫu biệt thự mái Nhật', 'category' => 'villa', 'summary' => 'Tổ chức hình khối cân đối, mái dốc thanh thoát và sân vườn vừa đủ cho sinh hoạt gia đình.', 'image' => 'mau-biet-thu-mai-nhat.png', 'video_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ'],
            ['name' => 'Mẫu villa hiện đại hai tầng', 'category' => 'villa', 'summary' => 'Ngôn ngữ kiến trúc tối giản, thông thoáng và linh hoạt theo nhu cầu từng gia đình.', 'image' => 'mau-villa-hien-dai.png', 'video_url' => null],
        ];

        foreach ($projects as $sortOrder => $definition) {
            $project = Project::query()->create([
                'project_category_id' => $categories[$definition['category']]->id,
                'name' => ['vi' => $definition['name']],
                'summary' => ['vi' => $definition['summary']],
                'context' => ['vi' => '<p>Đây là mẫu nhà tham khảo để gia chủ hình dung về phong cách, công năng và cách tổ chức không gian.</p>'],
                'solution' => ['vi' => '<p>Phương án thực tế sẽ được điều chỉnh theo khu đất, nhu cầu sử dụng, vật tư và ngân sách.</p>'],
                'work_items' => ['vi' => ['Tư vấn phương án', 'Thiết kế và dự toán', 'Thi công theo phạm vi thống nhất']],
                'results' => ['vi' => ['Mẫu tham khảo về phong cách', 'Gợi ý về công năng', 'Cơ sở để trao đổi phương án thực tế']],
                'industry' => 'Mẫu tham khảo',
                'completed_year' => null,
                'video_url' => $definition['video_url'],
                'seo_title' => ['vi' => $definition['name'].' | ProDesCons'],
                'seo_description' => ['vi' => $definition['summary']],
                'seo_keywords' => ['vi' => 'mẫu nhà đẹp, ProDesCons'],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => ($sortOrder + 1) * 10,
                'published_at' => now(),
            ]);

            $image = public_path('assets/images/prodescons/'.$definition['image']);
            if (is_file($image)) {
                $project->addMedia($image)->preservingOriginal()->toMediaCollection('cover');
            }
        }
    }

    private function seedPosts(): void
    {
        $categories = [
            'building' => ['name' => 'Kinh nghiệm xây nhà', 'description' => 'Những ghi chú thực tế giúp gia chủ chuẩn bị trước khi xây nhà.', 'is_home' => true],
            'events' => ['name' => 'Sự kiện & hoạt động', 'description' => 'Các hoạt động, mốc trao đổi và ghi nhận trong quá trình triển khai.', 'is_home' => true],
            'renovation' => ['name' => 'Cải tạo & hoàn thiện', 'description' => 'Các lưu ý khi khảo sát, tối ưu và hoàn thiện không gian đang sử dụng.', 'is_home' => false],
        ];

        $postCategories = collect($categories)->mapWithKeys(function (array $definition, string $key) use ($categories): array {
            $category = PostCategory::query()->create([
                'name' => ['vi' => $definition['name']],
                'description' => ['vi' => $definition['description']],
                'seo_title' => ['vi' => $definition['name'].' | ProDesCons'],
                'seo_description' => ['vi' => $definition['description']],
                'sort_order' => (array_search($key, array_keys($categories), true) + 1) * 10,
                'is_home' => (bool) ($definition['is_home'] ?? false),
                'is_active' => true,
            ]);

            return [$key => $category];
        })->all();

        $posts = [
            [
                'category' => 'building',
                'name' => '5 bước chuẩn bị trước khi xây nhà',
                'summary' => 'Làm rõ nhu cầu, khu đất, ngân sách và cách phối hợp để việc chuẩn bị không bị rời rạc.',
                'content' => '<p>Trước khi làm hồ sơ hoặc chọn vật tư, gia chủ nên thống nhất nhu cầu sử dụng, số người ở, ưu tiên không gian và mức đầu tư dự kiến.</p><p>Khảo sát khu đất, xác định các hạng mục cần làm rõ và trao đổi với đơn vị chuyên môn sẽ giúp phương án phù hợp hơn khi triển khai.</p>',
                'image' => 'mau-nha-pho-3-tang.png',
            ],
            [
                'category' => 'building',
                'name' => 'Lập ngân sách xây nhà: nên bắt đầu từ đâu?',
                'summary' => 'Ngân sách cần đi cùng phạm vi công việc, mức hoàn thiện và những khoản dự phòng cần thiết.',
                'content' => '<p>Thay vì chốt một con số tổng quát, hãy tách ngân sách theo phần thiết kế, xây thô, hoàn thiện, nội thất và các hạng mục phát sinh.</p><p>Phạm vi rõ ràng từ đầu giúp việc lựa chọn vật tư và kiểm soát tiến độ thực tế hơn.</p>',
                'image' => 'mau-villa-hien-dai.png',
            ],
            [
                'category' => 'renovation',
                'name' => 'Cải tạo nhà ở: những hạng mục cần khảo sát',
                'summary' => 'Hiện trạng kết cấu, hệ thống kỹ thuật và nhu cầu sử dụng mới là ba điểm cần xem xét trước khi cải tạo.',
                'content' => '<p>Nhà cải tạo cần được khảo sát kỹ phần kết cấu, điện nước, chống thấm và khả năng thay đổi công năng trước khi đề xuất giải pháp.</p><p>Sự thống nhất về phạm vi và trình tự thi công giúp giảm ảnh hưởng đến sinh hoạt của gia đình.</p>',
                'image' => 'mau-nha-vuon-1-tang.png',
            ],
            [
                'category' => 'building',
                'name' => 'Khi nào nên làm hồ sơ thiết kế trước khi thi công?',
                'summary' => 'Hồ sơ thiết kế giúp thống nhất công năng, vật tư và những đầu việc cần phối hợp trước khi ra công trường.',
                'content' => '<p>Gia chủ nên làm hồ sơ thiết kế sau khi đã có thông tin cơ bản về khu đất, nhu cầu sử dụng và mức đầu tư dự kiến.</p><p>Bản vẽ rõ ràng giúp các bên trao đổi cùng một phương án và hạn chế thay đổi thiếu kiểm soát khi thi công.</p>',
                'image' => 'mau-biet-thu-mai-nhat.png',
            ],
            [
                'category' => 'building',
                'name' => 'Chuẩn bị mặt bằng sử dụng trước khi chốt phương án',
                'summary' => 'Nhu cầu ở, thói quen sinh hoạt và ưu tiên từng không gian nên được làm rõ trước khi phát triển phương án.',
                'content' => '<p>Mặt bằng không chỉ là số phòng hay diện tích. Gia chủ nên thống nhất các ưu tiên sử dụng để phương án kiến trúc phù hợp với sinh hoạt lâu dài.</p><p>Những ghi chú ngắn về nếp sinh hoạt giúp buổi trao đổi đầu tiên đi đúng trọng tâm hơn.</p>',
                'image' => 'mau-nha-vuon-1-tang.png',
            ],
            [
                'category' => 'renovation',
                'name' => 'Chọn vật liệu hoàn thiện theo mức đầu tư',
                'summary' => 'Vật liệu nên được lựa chọn theo vị trí sử dụng, mức độ vận hành và khả năng bảo trì lâu dài.',
                'content' => '<p>Mỗi hạng mục hoàn thiện cần được so sánh theo công năng, độ bền, thẩm mỹ và ngân sách thay vì chỉ nhìn vào đơn giá.</p><p>Danh mục vật tư được chốt theo từng nhóm giúp gia chủ dễ theo dõi và điều chỉnh khi cần.</p>',
                'image' => 'mau-villa-hien-dai.png',
            ],
            [
                'category' => 'renovation',
                'name' => 'Những lưu ý khi cải tạo nhà đang sử dụng',
                'summary' => 'Cần dự trù lộ trình sinh hoạt, che chắn và thứ tự thi công để giảm ảnh hưởng trong thời gian cải tạo.',
                'content' => '<p>Với nhà đang sử dụng, khảo sát hiện trạng và phân chia khu vực thi công là bước quan trọng để hạn chế bụi, tiếng ồn và gián đoạn sinh hoạt.</p><p>Tiến độ theo hạng mục giúp gia chủ chủ động sắp xếp không gian và thời gian phù hợp.</p>',
                'image' => 'mau-nha-pho-3-tang.png',
            ],
            [
                'category' => 'events',
                'name' => 'Nhật ký công trình: khảo sát hiện trạng trước khi lên phương án',
                'summary' => 'Ghi nhận hiện trạng giúp các bên cùng xác định điểm cần giữ lại, cần xử lý và hướng triển khai phù hợp.',
                'content' => '<p>Khảo sát hiện trạng là thời điểm tổng hợp thông tin về kết cấu, công năng, hệ thống kỹ thuật và những ưu tiên của gia chủ.</p><p>Các ghi nhận được dùng làm dữ liệu trao đổi trước khi chốt phương án thực hiện.</p>',
                'image' => 'mau-biet-thu-mai-nhat.png',
            ],
            [
                'category' => 'events',
                'name' => 'Buổi trao đổi phương án cùng gia chủ',
                'summary' => 'Các lựa chọn về công năng, phong cách và mức đầu tư được trao đổi trên cùng một phương án minh hoạ.',
                'content' => '<p>Buổi trao đổi phương án tập trung vào những lựa chọn ảnh hưởng trực tiếp đến cách sử dụng ngôi nhà và mức đầu tư dự kiến.</p><p>Ý kiến của gia chủ được tổng hợp trước khi chuyển sang bước triển khai tiếp theo.</p>',
                'image' => 'mau-villa-hien-dai.png',
            ],
            [
                'category' => 'events',
                'name' => 'Nghiệm thu hạng mục trước khi bàn giao',
                'summary' => 'Từng hạng mục được đối chiếu theo phạm vi đã thống nhất để gia chủ nắm rõ trước khi bàn giao.',
                'content' => '<p>Nghiệm thu giúp kiểm tra lại các hạng mục đã thực hiện, ghi nhận các nội dung cần hoàn thiện và thống nhất bước bàn giao.</p><p>Việc đối chiếu theo phạm vi từ đầu giúp quá trình rõ ràng hơn cho các bên.</p>',
                'image' => 'mau-nha-pho-3-tang.png',
            ],
        ];

        foreach ($posts as $sortOrder => $definition) {
            $post = Post::query()->create([
                'post_category_id' => $postCategories[$definition['category']]->id,
                'name' => ['vi' => $definition['name']],
                'summary' => ['vi' => $definition['summary']],
                'content' => ['vi' => $definition['content']],
                'seo_title' => ['vi' => $definition['name'].' | ProDesCons'],
                'seo_description' => ['vi' => $definition['summary']],
                'seo_keywords' => ['vi' => 'ProDesCons, kinh nghiệm xây nhà, cải tạo nhà'],
                'is_featured' => $sortOrder === 0,
                'is_active' => true,
                'published_at' => now()->subDays($sortOrder),
            ]);

            $image = public_path('assets/images/prodescons/'.$definition['image']);

            if (is_file($image)) {
                $post->addMedia($image)->preservingOriginal()->toMediaCollection('post_image');
            }
        }
    }

    private function seedPartnersAndTestimonials(): void
    {
        $partners = [
            ['name' => 'Đối tác vật liệu & hoàn thiện', 'industry' => 'Vật liệu hoàn thiện', 'description' => 'Đầu mối tham khảo vật liệu và phương án hoàn thiện theo từng hạng mục.'],
            ['name' => 'Đối tác thiết bị điện nước', 'industry' => 'Hệ thống kỹ thuật', 'description' => 'Phối hợp lựa chọn giải pháp điện nước và thiết bị theo nhu cầu sử dụng.'],
            ['name' => 'Đối tác nhôm kính kiến trúc', 'industry' => 'Nhôm kính', 'description' => 'Cung cấp giải pháp cửa, vách kính và các chi tiết kiến trúc liên quan.'],
            ['name' => 'Đối tác nội thất theo thiết kế', 'industry' => 'Nội thất', 'description' => 'Phối hợp sản xuất và lắp đặt nội thất theo phương án đã thống nhất.'],
            ['name' => 'Đối tác cảnh quan sân vườn', 'industry' => 'Cảnh quan', 'description' => 'Tư vấn cây xanh, sân vườn và không gian ngoài nhà phù hợp với tổng thể.'],
            ['name' => 'Đối tác tư vấn pháp lý xây dựng', 'industry' => 'Tư vấn pháp lý', 'description' => 'Hỗ trợ tham khảo hồ sơ, thủ tục và điều kiện triển khai theo từng trường hợp.'],
        ];

        foreach ($partners as $sortOrder => $partner) {
            Client::query()->create([
                'name' => ['vi' => $partner['name']],
                'industry' => $partner['industry'],
                'description' => ['vi' => $partner['description']],
                'quote' => ['vi' => 'Nội dung đối tác mẫu, có thể thay bằng thông tin hợp tác thực tế trong quản trị.'],
                'quote_author' => 'ProDesCons',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => ($sortOrder + 1) * 10,
            ]);
        }

        $testimonials = [
            ['name' => 'Gia chủ nhà phố', 'label' => 'Nội dung phản hồi mẫu', 'content' => 'Quá trình tư vấn giúp gia đình làm rõ công năng, mức đầu tư và các hạng mục cần ưu tiên trước khi triển khai.', 'rating' => 5],
            ['name' => 'Gia chủ nhà vườn', 'label' => 'Nội dung phản hồi mẫu', 'content' => 'Phương án được giải thích theo từng bước nên gia đình dễ trao đổi, lựa chọn vật liệu và theo dõi tiến độ.', 'rating' => 5],
            ['name' => 'Gia chủ cải tạo nhà ở', 'label' => 'Nội dung phản hồi mẫu', 'content' => 'Việc khảo sát hiện trạng và thống nhất phạm vi từ đầu giúp quá trình cải tạo chủ động hơn cho sinh hoạt gia đình.', 'rating' => 5],
        ];

        foreach ($testimonials as $sortOrder => $testimonial) {
            Testimonial::query()->create([
                'name' => $testimonial['name'],
                'label' => $testimonial['label'],
                'content' => $testimonial['content'],
                'rating' => $testimonial['rating'],
                'sort_order' => ($sortOrder + 1) * 10,
                'is_active' => true,
            ]);
        }
    }

    /** @return array<string, PricingPlan> */
    private function seedPricingPlans(): array
    {
        $definitions = [
            'design' => ['name' => 'Thiết kế kiến trúc', 'summary' => 'Phương án mặt bằng, phối cảnh và hồ sơ triển khai theo nhu cầu thực tế.', 'price' => 'Từ 120.000đ/m²', 'note' => 'Mức tham khảo; phụ thuộc diện tích và mức độ hồ sơ.', 'features' => ['Tư vấn công năng', 'Mặt bằng và phối cảnh', 'Hồ sơ theo phạm vi thống nhất']],
            'rough' => ['name' => 'Thi công phần thô', 'summary' => 'Hạng mục nền móng, kết cấu, xây tô và công tác kỹ thuật cơ bản.', 'price' => 'Từ 3.800.000đ/m²', 'note' => 'Khảo sát để xác định khối lượng, kết cấu và điều kiện thi công.', 'features' => ['Kế hoạch thi công', 'Theo dõi theo giai đoạn', 'Nghiệm thu các hạng mục chính']],
            'finish' => ['name' => 'Thi công hoàn thiện', 'summary' => 'Hoàn thiện vật liệu, thiết bị và chi tiết theo lựa chọn của gia chủ.', 'price' => 'Khảo sát để báo giá', 'note' => 'Vật tư và khối lượng được thống nhất trước khi triển khai.', 'features' => ['Báo giá theo vật tư', 'Tiến độ theo hạng mục', 'Nghiệm thu trước bàn giao']],
            'renovation' => ['name' => 'Cải tạo & nội thất', 'summary' => 'Tối ưu lại không gian sống, vật liệu và công năng sử dụng hiện tại.', 'price' => 'Khảo sát để báo giá', 'note' => 'Phù hợp cho từng hiện trạng và nhu cầu thay đổi.', 'features' => ['Khảo sát hiện trạng', 'Đề xuất phương án cải tạo', 'Thi công theo phạm vi thống nhất']],
        ];

        return collect($definitions)->mapWithKeys(function (array $definition, string $key) use ($definitions): array {
            $plan = PricingPlan::query()->create([
                'name' => $definition['name'],
                'summary' => $definition['summary'],
                'price' => $definition['price'],
                'price_note' => $definition['note'],
                'features' => $definition['features'],
                'is_featured' => $key === 'rough',
                'is_active' => true,
                'sort_order' => (array_search($key, array_keys($definitions), true) + 1) * 10,
            ]);

            return [$key => $plan];
        })->all();
    }

    /** @param array<string, PricingPlan> $pricingPlans @param array<string, Service> $services */
    private function attachPricingPlanServices(array $pricingPlans, array $services): void
    {
        $pricingPlans['design']->services()->attach([$services['architecture']->id, $services['permit']->id]);
        $pricingPlans['rough']->services()->attach([$services['rough-construction']->id]);
        $pricingPlans['finish']->services()->attach([$services['finishing-construction']->id]);
        $pricingPlans['renovation']->services()->attach([$services['interior']->id, $services['renovation']->id]);
    }

    private function seedManagementContent(): void
    {
        $roles = [
            ['slug' => 'dieu-hanh-du-an', 'title' => 'Điều hành dự án', 'summary' => 'Điều phối thông tin, tiến độ và các đầu việc cần thống nhất với gia chủ.'],
            ['slug' => 'ky-thuat-chat-luong', 'title' => 'Kỹ thuật & chất lượng', 'summary' => 'Theo dõi giải pháp kỹ thuật, vật tư và điểm nghiệm thu theo từng giai đoạn.'],
            ['slug' => 'khach-hang-bao-hanh', 'title' => 'Khách hàng & bảo hành', 'summary' => 'Tiếp nhận thông tin, phối hợp bàn giao và hỗ trợ sau khi hoàn thành hạng mục.'],
        ];

        foreach ($roles as $sortOrder => $role) {
            CompanyContent::query()->create([
                'slug' => $role['slug'],
                'type' => 'management',
                'title' => ['vi' => $role['title']],
                'summary' => ['vi' => $role['summary']],
                'content' => ['vi' => '<p>'.$role['summary'].'</p>'],
                'seo_title' => ['vi' => $role['title'].' | ProDesCons'],
                'seo_description' => ['vi' => $role['summary']],
                'seo_keywords' => ['vi' => 'ProDesCons, ban quản lý'],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => ($sortOrder + 1) * 10,
                'published_at' => now(),
            ]);
        }
    }

    private function attachSiteAsset(SiteAsset $siteAsset, string $collection, string $path): void
    {
        if (is_file($path)) {
            $siteAsset->addMedia($path)->preservingOriginal()->toMediaCollection($collection);
        }
    }
}
