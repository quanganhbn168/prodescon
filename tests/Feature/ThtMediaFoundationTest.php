<?php

namespace Tests\Feature;

use App\Models\PricingPlan;
use App\Models\Project;
use App\Models\Service;
use App\Models\CompanyContent;
use App\Models\Client;
use App\Models\Slider;
use App\Models\Testimonial;
use App\Settings\CompanySettings;
use App\Settings\ContactSettings;
use App\Settings\HomepageSettings;
use App\Settings\SeoSettings;
use App\Settings\TrackingSettings;
use App\Settings\WebsiteSettings;
use App\Models\Post;
use App\Models\PostCategory;
use App\Services\CompanyContentService;
use App\Services\WebsiteSettingsService;
use Database\Seeders\ProdesconsFoundationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ThtMediaFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_foundation_seeder_creates_the_prodescons_scaffold(): void
    {
        $this->seed(ProdesconsFoundationSeeder::class);

        $this->assertSame('CÔNG TY TNHH XÂY DỰNG PRODESCONS', app(CompanySettings::class)->company_name);
        $this->assertSame('ProDesCons', app(WebsiteSettings::class)->site_name['vi']);
        $this->assertFalse(app(WebsiteSettings::class)->multilingual_enabled);
        $this->assertSame('028.38405568', app(ContactSettings::class)->phone);
        $this->assertSame('https://www.facebook.com/webappbacninh', app(ContactSettings::class)->facebook);
        $this->assertSame('https://zalo.me/0965625210', app(ContactSettings::class)->zalo);
        $this->assertSame('ProDesCons | Thiết kế và thi công nhà ở', app(SeoSettings::class)->seo_title['vi']);
        $this->assertContains('services', app(HomepageSettings::class)->homepage_sections);
        $this->assertContains('projects', app(HomepageSettings::class)->homepage_sections);
        $this->assertContains('pricing', app(HomepageSettings::class)->homepage_sections);
        $this->assertContains('consultation', app(HomepageSettings::class)->homepage_sections);
        $this->assertSame([
            ['value' => '200', 'suffix' => '+', 'label' => 'Dự án', 'icon' => 'fa-solid fa-building'],
            ['value' => '1000', 'suffix' => '+', 'label' => 'Mẫu nhà đẹp', 'icon' => 'fa-solid fa-compass-drafting'],
            ['value' => '500', 'suffix' => '+', 'label' => 'Khách hàng', 'icon' => 'fa-solid fa-users'],
            ['value' => '6', 'suffix' => '+', 'label' => 'Dịch vụ chính', 'icon' => 'fa-solid fa-screwdriver-wrench'],
        ], app(HomepageSettings::class)->homepage_stats);
        $this->assertSame(['vi' => 'Về chúng tôi'], app(HomepageSettings::class)->homepage_about_title);
        $this->assertSame(6, Service::query()->count());
        $this->assertSame(4, Project::query()->count());
        $this->assertSame(4, PricingPlan::query()->count());
        $this->assertSame(10, Post::query()->count());
        $this->assertSame(2, PostCategory::query()->where('is_home', true)->count());
        $this->assertSame(6, Client::query()->count());
        $this->assertSame(3, Testimonial::query()->count());
        $this->assertSame(1, Slider::query()->where('key', 'homepage_hero')->count());
        $this->assertSame(3, CompanyContent::query()->where('type', 'management')->count());

        foreach (['products', 'brands', 'orders', 'payments', 'carts', 'combos', 'contact_channels'] as $table) {
            $this->assertFalse(Schema::hasTable($table), "Bảng {$table} không thuộc khung ProDesCons.");
        }
    }

    public function test_foundation_seeder_populates_a_fresh_database_with_starter_content(): void
    {
        $this->seed(ProdesconsFoundationSeeder::class);

        $this->assertDatabaseCount('company_contents', 3);
        $this->assertDatabaseCount('posts', 10);
        $this->assertDatabaseCount('clients', 6);
        $this->assertDatabaseCount('testimonials', 3);
        $this->assertSame(3, CompanyContent::query()->where('type', 'management')->count());
    }

    public function test_public_home_uses_the_prodescons_identity(): void
    {
        $this->seed();
        Project::query()->firstOrFail()->update([
            'video_url' => 'https://www.youtube.com/watch?v=homevideotest',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('ProDesCons')
            ->assertSee('data-home-hero-swiper', false)
            ->assertSee('Dự án')
            ->assertSee('Dịch vụ')
            ->assertSee('data-home-counter="200"', false)
            ->assertSee('data-home-counter="1000"', false)
            ->assertSee('data-home-counter="500"', false)
            ->assertSee('prodescons-profile.pdf', false)
            ->assertSee('Liên hệ với ProDesCons')
            ->assertSee('data-home-service-accordion', false)
            ->assertDontSee('data-home-tabs="services"', false)
            ->assertSee('data-home-parallax', false)
            ->assertSee('Đối tác vật liệu & hoàn thiện')
            ->assertSee('Gia chủ nhà phố')
            ->assertSee('home-videos', false)
            ->assertSee('glightbox', false)
            ->assertSee('Tin tức &amp; kinh nghiệm', false)
            ->assertSee('home-news-layout', false)
            ->assertSee('Kinh nghiệm xây nhà')
            ->assertSee('Sự kiện &amp; hoạt động', false)
            ->assertSee('5 bước chuẩn bị trước khi xây nhà')
            ->assertSee('home-why__title', false)
            ->assertSee('why-prodescons-background.png', false)
            ->assertSee('contact-prodescons-background.png', false);
    }

    public function test_about_page_renders_company_content_records(): void
    {
        $this->seed();

        CompanyContent::query()->create([
            'type' => 'team',
            'slug' => 'doi-ngu-san-xuat',
            'title' => ['vi' => 'Đội ngũ sản xuất'],
            'summary' => ['vi' => 'Phụ trách kết nối tiền kỳ, hiện trường và hậu kỳ.'],
            'is_active' => true,
        ]);
        CompanyContent::query()->create([
            'type' => 'facility',
            'slug' => 'studio-san-xuat',
            'title' => ['vi' => 'Studio sản xuất'],
            'summary' => ['vi' => 'Không gian phục vụ quay, chụp và livestream.'],
            'is_active' => true,
        ]);
        CompanyContent::query()->create([
            'type' => 'faq',
            'slug' => 'prodescons-trien-khai-tu-giai-doan-nao',
            'title' => ['vi' => 'ProDesCons triển khai từ giai đoạn nào?'],
            'content' => ['vi' => '<p>Từ tư vấn phương án đến nghiệm thu hạng mục.</p>'],
            'is_active' => true,
        ]);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Đội ngũ sản xuất')
            ->assertSee('Studio sản xuất')
            ->assertSee('ProDesCons triển khai từ giai đoạn nào?')
            ->assertSee('Từ tư vấn phương án đến nghiệm thu hạng mục.');
    }

    public function test_company_content_has_an_article_like_detail_page(): void
    {
        $this->seed();

        $content = CompanyContent::query()->create([
            'type' => 'article',
            'slug' => 'cau-chuyen-thuong-hieu',
            'title' => ['vi' => 'Câu chuyện thương hiệu'],
            'summary' => ['vi' => 'Một câu chuyện ngắn về ProDesCons.'],
            'content' => ['vi' => '<p>Nội dung bài viết công ty.</p>'],
            'is_active' => true,
        ]);

        $this->get(route('about.content.show', ['slug' => $content->routeSlug('vi')]))
            ->assertOk()
            ->assertSee('Câu chuyện thương hiệu')
            ->assertSee('Nội dung bài viết công ty.');

        $this->assertSame('cau-chuyen-thuong-hieu', $content->getSlug('vi'));
        $this->assertDatabaseHas('slugs', [
            'sluggable_type' => CompanyContent::class,
            'sluggable_id' => $content->id,
            'locale' => 'vi',
            'slug' => 'cau-chuyen-thuong-hieu',
        ]);
    }

    public function test_company_content_slug_is_unique_across_company_contents(): void
    {
        $this->seed();
        $service = app(CompanyContentService::class);

        $first = $service->create([
            'title' => ['vi' => 'Bài viết trùng đường dẫn'],
            'is_active' => true,
        ]);
        $second = $service->create([
            'title' => ['vi' => 'Bài viết trùng đường dẫn'],
            'is_active' => true,
        ]);

        $this->assertSame('bai-viet-trung-duong-dan', $first->routeSlug('vi'));
        $this->assertSame('bai-viet-trung-duong-dan-1', $second->routeSlug('vi'));
    }

    public function test_contact_directory_renders_multiple_phones_and_active_branches(): void
    {
        $this->seed();

        $contact = app(ContactSettings::class);
        $contact->address = 'Trụ sở chính';
        $contact->phone = '0900000000';
        $contact->phones = [
            ['label' => 'Hotline', 'number' => '0900000000', 'is_primary' => true],
            ['label' => 'Kinh doanh', 'number' => '0911111111', 'is_primary' => false],
        ];
        $contact->branches = [
            ['name' => 'Chi nhánh Hà Nội', 'address' => 'Hà Nội', 'is_active' => true],
            ['name' => 'Chi nhánh ẩn', 'address' => 'Không hiển thị', 'is_active' => false],
        ];
        $contact->save();
        app(WebsiteSettingsService::class)->refresh();

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('0900000000')
            ->assertSee('0911111111')
            ->assertSee('Chi nhánh Hà Nội')
            ->assertDontSee('Chi nhánh ẩn')
            ->assertDontSee('Không hiển thị');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Trụ sở chính:')
            ->assertSee('Chi nhánh Hà Nội')
            ->assertSee('Hà Nội')
            ->assertSee('0911111111');
    }

    public function test_frontend_master_only_renders_generic_metadata(): void
    {
        $this->seed();
        $master = File::get(resource_path('views/layouts/master.blade.php'));

        $this->assertStringNotContainsString('SearchAction', $master);
        $this->assertStringNotContainsString('product:', $master);
        $this->assertStringNotContainsString('san-pham', $master);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<html lang="'.str_replace('_', '-', app()->currentLocale()).'">', false)
            ->assertSee('property="og:type" content="website"', false)
            ->assertSee('schema.org', false);
    }

    public function test_tracking_codes_are_rendered_in_their_frontend_locations(): void
    {
        $this->seed();

        $tracking = app(TrackingSettings::class);
        $tracking->head_code = '<meta name="tracking-head-test" content="1">';
        $tracking->body_open_code = '<div id="tracking-body-open-test"></div>';
        $tracking->body_close_code = '<div id="tracking-body-close-test"></div>';
        $tracking->meta_pixel_code = '<script id="meta-pixel-test">window.__metaPixelTest = true;</script>';
        $tracking->save();

        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertStringContainsString('tracking-head-test', $html);
        $this->assertStringContainsString('tracking-body-open-test', $html);
        $this->assertStringContainsString('tracking-body-close-test', $html);
        $this->assertStringContainsString('id="meta-pixel-test"', $html);
        $this->assertLessThan(strpos($html, '</head>'), strpos($html, 'tracking-head-test'));
        $this->assertGreaterThan(strpos($html, '<body>'), strpos($html, 'tracking-body-open-test'));
        $this->assertLessThan(strpos($html, '</body>'), strpos($html, 'tracking-body-close-test'));
    }
}
