<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\SliderType;
use App\Models\Client;
use App\Models\PricingPlan;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteAsset;
use App\Models\Slider;
use App\Models\Testimonial;
use App\Services\WebsiteSettingsService;
use App\Settings\ContactSettings;
use App\Settings\HomepageSettings;
use App\Support\MapEmbed;
use App\Support\SchemaMarkup;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Illuminate\Support\Facades\Schema;

class HomeController extends FrontendController
{
    public function index(): View
    {
        $homeNewsCategories = $this->homeNewsCategories();

        $website = app(WebsiteSettingsService::class)->all();
        $contactPhones = $this->homeContactPhones($website);
        $contactSettings = Schema::hasTable('settings') ? app(ContactSettings::class) : null;
        $homeMapEmbedUrl = MapEmbed::url($contactSettings?->map_embed);
        $siteAssets = Schema::hasTable('site_assets') ? SiteAsset::current() : null;
        $homepageSettings = Schema::hasTable('settings') ? app(HomepageSettings::class) : null;
        $homepageSections = collect($homepageSettings?->homepage_sections ?? []);
        $homepageSectionTitles = $homepageSettings?->homepage_section_titles ?? [];
        $homepageStats = collect($homepageSettings?->homepage_stats ?? [])
            ->filter(fn (mixed $stat): bool => is_array($stat) && filled($stat['value'] ?? null) && filled($stat['label'] ?? null))
            ->values();
        $homepageReasons = collect(preg_split('/\R/u', (string) data_get($homepageSettings?->homepage_reasons, 'vi', '')) ?: [])
            ->map(fn (string $reason): string => trim($reason))
            ->filter()
            ->values();
        $homepageProcess = collect(preg_split('/\R/u', (string) data_get($homepageSettings?->homepage_process, 'vi', '')) ?: [])
            ->map(fn (string $step): string => trim($step))
            ->filter()
            ->values();
        $homepageReasonIcons = [
            asset('assets/images/prodescons/why-icons/site-plan.svg'),
            asset('assets/images/prodescons/why-icons/scope-document.svg'),
            asset('assets/images/prodescons/why-icons/build-quality.svg'),
            asset('assets/images/prodescons/why-icons/handover-key.svg'),
        ];
        $homepageAboutTitle = trim((string) data_get($homepageSettings?->homepage_about_title, 'vi', 'ProDesCons — thiết kế và thi công nhà ở theo nhu cầu thực tế.'));
        $homepageAboutText = trim((string) data_get($homepageSettings?->homepage_about_text, 'vi', 'Chúng tôi đồng hành từ tư vấn mặt bằng, thiết kế, dự toán đến tổ chức thi công và bàn giao nhà ở.'));
        $homepageAboutSupportingText = trim((string) data_get($homepageSettings?->homepage_about_supporting_text, 'vi', 'Mỗi hạng mục được làm rõ phạm vi, vật tư và tiến độ để gia chủ chủ động trong suốt quá trình triển khai.'));
        $homepageAboutImage = $siteAssets?->getFirstMediaUrl('about_image') ?: asset('assets/images/prodescons/mau-villa-hien-dai.png');
        $heroSlider = Slider::activeFor(SliderType::HomepageHero);
        $homeProjects = Project::query()
            ->visibleOnSite()
            ->with(['client', 'category.slugs', 'cover', 'shareImage', 'media', 'slugs'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest('published_at')
            ->take(12)
            ->get();
        $projectFallbackImages = [
            asset('assets/images/prodescons/mau-nha-pho-3-tang.png'),
            asset('assets/images/prodescons/mau-nha-vuon-1-tang.png'),
            asset('assets/images/prodescons/mau-biet-thu-mai-nhat.png'),
            asset('assets/images/prodescons/mau-villa-hien-dai.png'),
        ];
        $homeProjects->each(function (Project $project, int $index) use ($projectFallbackImages): void {
            $project->setAttribute(
                'card_image',
                $project->cover?->url
                    ?: $project->getFirstMediaUrl('cover')
                    ?: $projectFallbackImages[$index % count($projectFallbackImages)],
            );
        });
        $homeHeroImage = $homeProjects->first()?->cover?->url
            ?: $homeProjects->first()?->getFirstMediaUrl('cover')
            ?: asset('assets/images/prodescons/mau-nha-pho-3-tang.png');
        $defaultHeroTitle = 'Thiết kế và thi công nhà ở rõ ràng từ bản vẽ đến bàn giao.';
        $defaultHeroSubtitle = 'ProDesCons giúp gia chủ hình dung ngôi nhà, kiểm soát phạm vi triển khai và chọn phương án phù hợp với nhu cầu thực tế.';
        $defaultHeroButtons = [
            ['text' => 'Nhận báo giá tham khảo', 'link' => route('pricing')],
            ['text' => 'Xem dự án mẫu', 'link' => '#home-projects'],
        ];
        $homeHeroSlides = collect($heroSlider?->items ?? [])
            ->map(function ($item) use ($defaultHeroTitle, $defaultHeroSubtitle, $defaultHeroButtons): ?array {
                $image = $item->getFirstMediaUrl('slide_image');

                if (! filled($image)) {
                    return null;
                }

                $buttons = collect($item->buttons ?? [])
                    ->map(function (mixed $button): ?array {
                        $text = trim((string) (data_get($button, 'text.vi') ?: data_get($button, 'text')));
                        $link = trim((string) data_get($button, 'link'));

                        return filled($text) && filled($link) ? ['text' => $text, 'link' => $link] : null;
                    })
                    ->filter()
                    ->values()
                    ->all();

                return [
                    'image' => $image,
                    'mobile_image' => $item->getFirstMediaUrl('slide_image_mobile') ?: null,
                    'title' => trim((string) $item->getTranslation('title', 'vi')) ?: $defaultHeroTitle,
                    'sub_title' => trim((string) $item->getTranslation('sub_title', 'vi')) ?: $defaultHeroSubtitle,
                    'buttons' => $buttons ?: $defaultHeroButtons,
                ];
            })
            ->filter()
            ->values();

        if ($homeHeroSlides->isEmpty()) {
            $homeHeroSlides = collect([[
                'image' => $homeHeroImage,
                'mobile_image' => null,
                'title' => $defaultHeroTitle,
                'sub_title' => $defaultHeroSubtitle,
                'buttons' => $defaultHeroButtons,
            ]]);
        }
        $homeServices = Service::query()
            ->where('is_active', true)
            ->with(['category', 'thumbnail', 'slugs'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(6)
            ->get();
        $homeServices->each(function (Service $service, int $index) use ($projectFallbackImages): void {
            $service->setAttribute(
                'card_image',
                $service->thumbnail?->url
                    ?: $service->getFirstMediaUrl('thumbnail')
                    ?: $projectFallbackImages[$index % count($projectFallbackImages)],
            );
        });
        $homeVideos = Project::query()
            ->visibleOnSite()
            ->whereNotNull('video_url')
            ->where('video_url', '<>', '')
            ->with(['cover', 'media', 'slugs'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest('published_at')
            ->take(6)
            ->get()
            ->map(function (Project $project, int $index) use ($projectFallbackImages): array {
                return [
                    'title' => $project->getTranslation('name', 'vi'),
                    'summary' => $project->getTranslation('summary', 'vi'),
                    'thumbnail' => $project->cover?->url
                        ?: $project->getFirstMediaUrl('cover')
                        ?: $projectFallbackImages[$index % count($projectFallbackImages)],
                    'url' => $project->video_url,
                ];
            });
        $projectGroups = collect(['all' => $homeProjects]);
        $projectFilters = $homeProjects
            ->groupBy(fn (Project $project): string => $project->category?->getSlug('vi') ?: 'other')
            ->map(fn (Collection $projects, string $slug): array => [
                'slug' => $slug,
                'label' => $projects->first()?->category?->getTranslation('name', 'vi') ?: 'Khác',
                'projects' => $projects,
            ])
            ->values();

        foreach ($projectFilters as $projectFilter) {
            $projectGroups->put($projectFilter['slug'], $projectFilter['projects']);
        }

        $featuredClients = Client::query()
            ->where('is_active', true)
            ->with('media')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(16)
            ->get();
        $clientLogoItems = $featuredClients
            ->filter(fn (Client $client): bool => filled($client->getFirstMediaUrl('logo')))
            ->values();
        $useClientMarquee = $clientLogoItems->count() >= 8;
        $clientMarqueeRows = $useClientMarquee ? $clientLogoItems->split(2)->values() : collect();
        $testimonials = Testimonial::query()
            ->where('is_active', true)
            ->with('media')
            ->orderBy('sort_order')
            ->latest('id')
            ->take(6)
            ->get();
        $ratingValues = Testimonial::query()
            ->where('is_active', true)
            ->whereBetween('rating', [1, 5])
            ->pluck('rating');
        $homepageRating = $ratingValues->isEmpty() ? null : [
            'ratingValue' => round((float) $ratingValues->avg(), 1),
            'ratingCount' => $ratingValues->count(),
        ];
        $pricingPlans = Schema::hasTable('pricing_plans')
            ? PricingPlan::query()->where('is_active', true)->orderByDesc('is_featured')->orderBy('sort_order')->get()
            : collect();
        $homepageTitle = trim((string) ($website['seo_title'] ?? '')) ?: 'ProDesCons | Thiết kế và thi công nhà ở';
        $homepageDescription = trim((string) ($website['seo_description'] ?? '')) ?: 'ProDesCons tư vấn, thiết kế, thi công và cải tạo nhà ở với phạm vi công việc, vật tư và tiến độ rõ ràng.';
        $websiteName = trim((string) ($website['name'] ?? '')) ?: 'ProDesCons';
        $companyName = trim((string) ($website['company'] ?? '')) ?: $websiteName;

        return view('frontend.home', [
            'heroSlider' => $heroSlider,
            'homeNewsCategories' => $homeNewsCategories,
            'homeProjects' => $homeProjects,
            'homeHeroSlides' => $homeHeroSlides,
            'homeServices' => $homeServices,
            'homeVideos' => $homeVideos,
            'projectGroups' => $projectGroups,
            'projectFilters' => $projectFilters,
            'featuredClients' => $featuredClients,
            'clientLogoItems' => $clientLogoItems,
            'useClientMarquee' => $useClientMarquee,
            'clientMarqueeRows' => $clientMarqueeRows,
            'testimonials' => $testimonials,
            'pricingPlans' => $pricingPlans,
            'contactPhones' => $contactPhones,
            'homeMapEmbedUrl' => $homeMapEmbedUrl,
            'homepageSections' => $homepageSections,
            'homepageSectionTitles' => $homepageSectionTitles,
            'homepageStats' => $homepageStats,
            'homepageReasons' => $homepageReasons,
            'homepageReasonIcons' => $homepageReasonIcons,
            'homepageProcess' => $homepageProcess,
            'homepageAboutTitle' => $homepageAboutTitle,
            'homepageAboutText' => $homepageAboutText,
            'homepageAboutSupportingText' => $homepageAboutSupportingText,
            'homepageAboutImage' => $homepageAboutImage,
            'homepageTitle' => $homepageTitle,
            'homepageDescription' => $homepageDescription,
            'websiteName' => $websiteName,
            'companyName' => $companyName,
            'companyProfileUrl' => asset('assets/documents/prodescons-profile.pdf'),
            'homepageWhyBackground' => asset('assets/images/prodescons/why-prodescons-background.png'),
            'homepageContactBackground' => asset('assets/images/prodescons/contact-prodescons-background.png'),
            'homepageSchema' => SchemaMarkup::homepage(
                $website,
                $siteAssets?->getFirstMediaUrl('logo'),
                $siteAssets?->getFirstMediaUrl('seo_image') ?: $siteAssets?->getFirstMediaUrl('about_image'),
                $homepageTitle,
                $homepageDescription,
                $homepageRating,
            ),
        ]);
    }

    private function homeContactPhones(array $website): Collection
    {
        $phones = $website['phones'] ?? [];

        if (empty($phones) && filled($website['phone'] ?? null)) {
            $phones = [['number' => $website['phone']]];
        }

        return collect($phones)
            ->filter(fn (mixed $phone): bool => is_array($phone) && filled($phone['number'] ?? null))
            ->values();
    }
}
