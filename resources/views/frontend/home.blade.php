@extends('layouts.master')

@section('title', $homepageTitle)
@section('meta_description', $homepageDescription)
@section('canonical', url('/'))
@section('og_type', 'website')

@push('structured_data')
    <script type="application/ld+json">{!! json_encode($homepageSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            window.AOS?.init({ duration: 650, easing: 'ease-out-cubic', once: true, offset: 70 });

            document.querySelectorAll('[data-home-counter]').forEach((counter) => {
                const target = Number(counter.dataset.homeCounter || 0);
                const suffix = counter.dataset.homeSuffix || '';
                const observer = new IntersectionObserver((entries, instance) => {
                    if (!entries[0].isIntersecting) return;
                    const startedAt = performance.now();
                    const animate = (now) => {
                        const progress = Math.min((now - startedAt) / 850, 1);
                        counter.textContent = `${Math.round(target * (1 - Math.pow(1 - progress, 3)))}${suffix}`;
                        if (progress < 1) window.requestAnimationFrame(animate);
                    };
                    window.requestAnimationFrame(animate);
                    instance.disconnect();
                }, { threshold: .65 });
                observer.observe(counter);
            });

            document.querySelectorAll('[data-home-tabs]').forEach((tabGroup) => {
                const tabs = tabGroup.querySelectorAll('[data-home-tab-target]');
                const panels = tabGroup.querySelectorAll('[data-home-tab-panel]');

                tabs.forEach((tab) => {
                    tab.addEventListener('click', () => {
                        const target = tab.dataset.homeTabTarget;

                        tabs.forEach((item) => {
                            const isActive = item === tab;
                            item.classList.toggle('is-active', isActive);
                            item.setAttribute('aria-selected', String(isActive));
                        });

                        panels.forEach((panel) => {
                            const isActive = panel.id === target;
                            panel.classList.toggle('is-active', isActive);
                            panel.hidden = !isActive;
                        });
                    });
                });
            });

            document.querySelectorAll('[data-home-service-accordion]').forEach((accordion) => {
                const items = [...accordion.querySelectorAll('[data-home-service-item]')];
                const defaultItem = items[0];
                const activate = (item) => items.forEach((entry) => entry.classList.toggle('is-active', entry === item));

                items.forEach((item) => {
                    item.addEventListener('pointerenter', () => {
                        if (window.matchMedia('(hover: hover)').matches) activate(item);
                    });
                    item.addEventListener('focusin', () => activate(item));
                });

                accordion.addEventListener('pointerleave', () => {
                    if (window.matchMedia('(hover: hover)').matches && defaultItem) activate(defaultItem);
                });
            });

            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                const parallaxSections = [...document.querySelectorAll('[data-home-parallax]')];
                let parallaxFrame;

                const updateParallax = () => {
                    parallaxSections.forEach((section) => {
                        const bounds = section.getBoundingClientRect();
                        const offset = Math.max(-56, Math.min(56, ((bounds.top + (bounds.height / 2)) - (window.innerHeight / 2)) * -.12));
                        section.style.setProperty('--home-why-parallax-y', `${Math.round(offset)}px`);
                    });
                    parallaxFrame = undefined;
                };

                const requestParallaxUpdate = () => {
                    if (!parallaxFrame) parallaxFrame = window.requestAnimationFrame(updateParallax);
                };

                requestParallaxUpdate();
                window.addEventListener('scroll', requestParallaxUpdate, { passive: true });
                window.addEventListener('resize', requestParallaxUpdate);
            }
        });
    </script>
@endpush

@section('content')
<div class="home-page">
    <section class="home-hero" id="home" aria-label="ProDesCons">
        <div class="swiper home-hero-swiper" data-home-hero-swiper data-slide-count="{{ $homeHeroSlides->count() }}">
            <div class="swiper-wrapper">
                @foreach($homeHeroSlides as $slide)
                    <div class="swiper-slide">
                        <div class="home-hero__media" aria-hidden="true"><picture>@if($slide['mobile_image'])<source media="(max-width: 767px)" srcset="{{ $slide['mobile_image'] }}">@endif<img src="{{ $slide['image'] }}" alt="" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif width="1920" height="760"></picture></div>
                        <div class="home-hero__content"><div class="container mx-auto px-4 sm:px-6 lg:px-8"><div class="max-w-3xl" @if($loop->first) data-aos="fade-up" @endif>@if($loop->first)<h1>{{ $slide['title'] }}</h1>@else<h2>{{ $slide['title'] }}</h2>@endif@if($slide['sub_title'])<p class="home-hero__lead">{{ $slide['sub_title'] }}</p>@endif@if($slide['buttons'])<div class="flex flex-wrap gap-3">@foreach($slide['buttons'] as $button)<a class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full px-6 py-3 text-sm font-bold leading-tight transition duration-200 {{ $loop->first ? 'border border-transparent bg-secondary text-white shadow-sm hover:-translate-y-px hover:bg-primary hover:shadow-md' : 'border border-white/60 bg-transparent text-white hover:border-white hover:bg-white hover:text-ink' }}" href="{{ $button['link'] }}">{{ $button['text'] }} <i class="fa-solid {{ $loop->first ? 'fa-arrow-right' : 'fa-arrow-down' }}" aria-hidden="true"></i></a>@endforeach</div>@endif</div></div></div>
                    </div>
                @endforeach
            </div>
            @if($homeHeroSlides->count() > 1)
                <button class="home-hero-prev" type="button" aria-label="Slide trước"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button><button class="home-hero-next" type="button" aria-label="Slide tiếp theo"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button><div class="swiper-pagination"></div>
            @endif
        </div>
    </section>

    @if($homepageStats->isNotEmpty())
        <section class="home-proof" aria-label="Cam kết triển khai">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8"><div class="home-proof__inner"><div class="grid grid-cols-2 lg:grid-cols-4 text-center">
                @foreach($homepageStats as $stat)
                    @php($statValue = (string) data_get($stat, 'value', ''))
                    @php($statSuffix = (string) data_get($stat, 'suffix', ''))
                    <div class="home-proof__item"><i class="{{ data_get($stat, 'icon', 'fa-solid fa-circle-check') }} home-proof__icon" aria-hidden="true"></i><div class="home-proof__content"><strong @if(is_numeric($statValue)) data-home-counter="{{ $statValue }}" data-home-suffix="{{ $statSuffix }}" @endif>{{ is_numeric($statValue) ? '0'.$statSuffix : $statValue }}</strong><span>{{ data_get($stat, 'label') }}</span></div></div>
                @endforeach
            </div></div></div>
        </section>
    @endif

    <section class="section-space" id="home-projects">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="section-heading-row" data-aos="fade-up"><div><h2 class="section-title section-title--small">Dự án</h2><p class="section-lead">Các dự án mẫu giúp anh/chị bắt đầu ý tưởng; phương án thực tế sẽ được điều chỉnh theo khu đất, ngân sách và nhu cầu sử dụng.</p></div><a class="home-link" href="{{ route('projects.index') }}">Xem tất cả dự án <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
            <div data-home-tabs="projects">
                <div class="home-tabs" role="tablist" aria-label="Danh mục dự án" data-aos="fade-up">
                    <button class="home-tabs__button is-active" id="projects-tab-all" type="button" role="tab" aria-selected="true" aria-controls="projects-all" data-home-tab-target="projects-all">Dự án mẫu</button>
                    @foreach($projectFilters as $projectFilter)
                        <button class="home-tabs__button" id="projects-tab-{{ $projectFilter['slug'] }}" type="button" role="tab" aria-selected="false" aria-controls="projects-{{ $projectFilter['slug'] }}" data-home-tab-target="projects-{{ $projectFilter['slug'] }}">{{ $projectFilter['label'] }}</button>
                    @endforeach
                </div>
                @foreach($projectGroups as $projectGroup => $projects)
                    <div class="home-tab-view {{ $projectGroup === 'all' ? 'is-active' : '' }}" id="projects-{{ $projectGroup }}" role="tabpanel" aria-labelledby="projects-tab-{{ $projectGroup }}" data-home-tab-panel @if($projectGroup !== 'all') hidden @endif>
                        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                            @forelse($projects as $project)
                                <a class="home-project-card" href="{{ route('projects.show', $project->getSlug('vi')) }}" style="--project-image: url('{{ $project->card_image }}')" data-aos="fade-up" @if($loop->index > 0) data-aos-delay="{{ min($loop->index * 75, 225) }}" @endif>
                                    <div class="home-project-card__body"><small>{{ $project->category?->getTranslation('name', 'vi') ?: 'Dự án mẫu' }}</small><h3>{{ $project->getTranslation('name', 'vi') }}</h3>@if($project->getTranslation('summary', 'vi'))<p>{{ $project->getTranslation('summary', 'vi') }}</p>@endif<div class="home-project-card__meta"><span>{{ $project->industry ?: 'Nhà ở' }}</span><span>Xem dự án <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></span></div></div>
                                </a>
                            @empty
                                <div class="md:col-span-2 xl:col-span-4"><div class="empty-state"><i class="fa-solid fa-house" aria-hidden="true"></i><h3>Dự án mẫu đang được cập nhật</h3><p>Các dự án sẽ được quản lý và hiển thị tại đây.</p></div></div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-space home-services" id="home-services">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="section-heading-row" data-aos="fade-up"><div><h2 class="section-title section-title--small">Dịch vụ</h2><p class="section-lead">Chọn từng hạng mục hoặc phương án đồng hành theo đúng giai đoạn gia chủ đang cần.</p></div><a class="home-link" href="{{ route('services.index') }}">Xem tất cả dịch vụ <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
            <div class="home-service-accordion" data-home-service-accordion data-aos="fade-up" aria-label="Các dịch vụ chính của ProDesCons">
                @forelse($homeServices->take(6) as $service)
                    <a class="home-service-accordion__item {{ $loop->first ? 'is-active' : '' }}" href="{{ route('services.show', $service->getSlug('vi')) }}" style="--service-image: url('{{ $service->card_image }}')" data-home-service-item aria-label="Xem dịch vụ {{ $service->getTranslation('name', 'vi') }}">
                        <div class="home-service-accordion__content"><small>{{ $service->category?->getTranslation('name', 'vi') ?: 'Dịch vụ ProDesCons' }}</small><h3>{{ $service->getTranslation('name', 'vi') }}</h3>@if($service->getTranslation('summary', 'vi'))<p>{{ $service->getTranslation('summary', 'vi') }}</p>@endif<span class="home-service-accordion__action">Xem phạm vi công việc <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></span></div>
                        <div class="home-service-accordion__rail" aria-hidden="true"><span>{{ $service->getTranslation('name', 'vi') }}</span><i class="fa-solid fa-arrow-up-right-from-square"></i></div>
                    </a>
                @empty
                    <div class="empty-state"><i class="fa-solid fa-compass-drafting" aria-hidden="true"></i><h3>Dịch vụ đang được cập nhật</h3><p>Danh mục dịch vụ sẽ được quản lý và hiển thị tại đây.</p></div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section-space home-pricing" id="home-pricing">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="section-heading-row" data-aos="fade-up"><div><h2 class="section-title section-title--small">Báo giá rõ hạng mục, rõ phạm vi.</h2><p class="section-lead">Mức dưới đây để tham khảo và lựa chọn điểm bắt đầu. ProDesCons sẽ khảo sát trước khi chốt khối lượng, vật tư và tiến độ.</p></div><a class="home-link" href="{{ route('pricing') }}">Xem báo giá <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                @forelse($pricingPlans as $plan)
                    <article id="pricing-plan-{{ $plan->id }}" class="home-pricing-card {{ $plan->is_featured ? 'home-pricing-card--featured' : '' }}" data-aos="fade-up" @if($loop->index > 0) data-aos-delay="{{ min($loop->index * 80, 240) }}" @endif><h3>{{ $plan->name }}</h3>@if($plan->summary)<p>{{ $plan->summary }}</p>@endif<div class="home-pricing-card__price">{{ $plan->price ?: 'Khảo sát để báo giá' }}</div>@if($plan->price_note)<small class="home-pricing-card__price-note">{{ $plan->price_note }}</small>@endif@if($plan->features)<ul>@foreach($plan->features as $feature)<li>{{ $feature }}</li>@endforeach</ul>@endif<a class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-full border border-secondary bg-transparent px-5 py-3 text-sm font-bold leading-tight text-secondary transition hover:bg-secondary hover:text-white" href="{{ route('pricing') }}#pricing-plan-{{ $plan->id }}">Xem hạng mục <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></article>
                @empty
                    <div class="md:col-span-2 xl:col-span-4"><div class="empty-state"><i class="fa-solid fa-file-invoice-dollar" aria-hidden="true"></i><h3>Báo giá đang được cập nhật</h3><p>Vui lòng liên hệ để nhận phương án phù hợp với khu đất và nhu cầu của anh/chị.</p><a class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full border border-transparent bg-primary px-5 py-3 text-sm font-bold leading-tight text-white" href="{{ route('contact') }}">Liên hệ tư vấn</a></div></div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section-space" id="home-about">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8"><div class="grid items-center gap-12 lg:grid-cols-12"><div class="lg:col-span-6" data-aos="fade-right"><p class="home-about__eyebrow">{{ $homepageAboutTitle }}</p><h2 class="section-title home-about__company">{{ $companyName }}</h2><p class="section-lead">{{ $homepageAboutText }}</p>@if($homepageAboutSupportingText)<p class="mt-4 text-muted">{{ $homepageAboutSupportingText }}</p>@endif<div class="flex flex-wrap gap-3 mt-6"><a class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full border border-transparent bg-primary px-5 py-3 text-sm font-bold leading-tight text-white transition hover:bg-primary-hover" href="{{ route('about') }}">Tìm hiểu về {{ $websiteName }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a><a class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full border border-primary bg-transparent px-5 py-3 text-sm font-bold leading-tight text-primary transition hover:bg-primary-soft" href="{{ $companyProfileUrl }}" download>Tải về profile <i class="fa-solid fa-download" aria-hidden="true"></i></a></div></div><div class="lg:col-span-6" data-aos="fade-left"><div class="home-intro__visual"><img src="{{ $homepageAboutImage }}" alt="Không gian nhà ở hiện đại" loading="lazy"></div></div></div></div>
    </section>

    <section class="section-space home-why" id="home-why" style="--home-why-background: url('{{ $homepageWhyBackground }}')" data-home-parallax>
        <div class="container mx-auto px-4 sm:px-6 lg:px-8"><div class="mx-auto max-w-3xl text-center" data-aos="fade-up"><h2 class="section-title home-why__title">Vì sao gia chủ chọn {{ $websiteName }}?</h2><p class="section-lead home-why__lead">Tập trung vào cách làm minh bạch, dễ theo dõi và có trách nhiệm với từng hạng mục đã thống nhất.</p></div><div class="home-why__grid mt-10" data-aos="fade-up">@forelse($homepageReasons as $reason)<article class="home-why__item"><span class="home-why__icon"><img src="{{ $homepageReasonIcons[$loop->index % count($homepageReasonIcons)] }}" alt="" width="64" height="64"></span><h3>{{ $reason }}</h3></article>@empty<article class="home-why__item"><span class="home-why__icon"><img src="{{ $homepageReasonIcons[0] }}" alt="" width="64" height="64"></span><h3>Phạm vi công việc được làm rõ trước khi triển khai.</h3></article>@endforelse</div></div>
    </section>

    <section class="section-space home-process" id="home-process">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8"><div class="mx-auto max-w-3xl text-center" data-aos="fade-up"><h2 class="section-title">Quy trình làm việc</h2><p class="section-lead">Các bước cơ bản để gia chủ dễ theo dõi từ lúc trao đổi đến khi bàn giao.</p></div><div class="home-process__steps mt-10" data-aos="fade-up">@forelse($homepageProcess as $step)<article class="home-process__step"><strong>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</strong><h3>{{ $step }}</h3><p>Thống nhất thông tin cần thiết trước khi chuyển sang bước tiếp theo.</p></article>@empty<article class="home-process__step"><strong>01</strong><h3>Tiếp nhận nhu cầu</h3><p>Trao đổi nhu cầu, hiện trạng và thời điểm dự kiến triển khai.</p></article>@endforelse</div></div>
    </section>

    <section class="home-franchise" id="home-franchise" style="--home-franchise-background: url('{{ asset('assets/images/prodescons/franchise-partnership-banner.png') }}')">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="home-franchise__content" data-aos="fade-up">
                <p class="home-franchise__label">Cơ hội hợp tác</p>
                <h2>Nhượng quyền cùng {{ $websiteName }}</h2>
                <p>Đồng hành cùng một mô hình thiết kế và thi công nhà ở được chuẩn hoá, minh bạch và đặt chất lượng công trình làm trọng tâm.</p>
                <a class="home-franchise__action" href="{{ route('contact') }}">Trao đổi cơ hội nhượng quyền <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>

    <section class="section-space" id="home-clients">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8"><div class="section-heading-row" data-aos="fade-up"><div><h2 class="section-title section-title--small">Đối tác và khách hàng.</h2><p class="section-lead">Danh sách đối tác và phản hồi khách hàng sẽ được bổ sung, duyệt trực tiếp trong quản trị.</p></div><a class="home-link" href="{{ route('clients.index') }}">Xem đối tác <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
            @if($useClientMarquee)
                <div class="home-client-marquees mb-8" data-aos="fade-up" aria-label="Logo đối tác">@foreach($clientMarqueeRows as $rowIndex => $clientMarqueeRow)<div class="home-client-marquee"><div class="home-client-marquee__track {{ $rowIndex % 2 === 1 ? 'home-client-marquee__track--reverse' : '' }}"><div class="home-client-marquee__set">@foreach($clientMarqueeRow as $client)<a class="home-client-marquee__item" href="{{ $client->website_url ?: route('clients.index') }}" @if($client->website_url) target="_blank" rel="noopener" @endif><img src="{{ $client->getFirstMediaUrl('logo') }}" alt="{{ $client->getTranslation('name', 'vi') }}" loading="lazy"></a>@endforeach</div><div class="home-client-marquee__set" aria-hidden="true">@foreach($clientMarqueeRow as $client)<div class="home-client-marquee__item"><img src="{{ $client->getFirstMediaUrl('logo') }}" alt="" loading="lazy"></div>@endforeach</div></div></div>@endforeach</div>
            @else
                <div class="home-client-list mb-8" data-aos="fade-up">@forelse($featuredClients as $client)<a class="home-client-list__item" href="{{ $client->website_url ?: route('clients.index') }}" @if($client->website_url) target="_blank" rel="noopener" @endif>@if($client->getFirstMediaUrl('logo'))<img src="{{ $client->getFirstMediaUrl('logo') }}" alt="{{ $client->getTranslation('name', 'vi') }}" loading="lazy">@else<span>{{ $client->getTranslation('name', 'vi') }}</span>@endif</a>@empty<div class="empty-state home-client-list__empty"><i class="fa-solid fa-handshake" aria-hidden="true"></i><p>Đối tác đang được cập nhật trong quản trị.</p></div>@endforelse</div>
            @endif
            <div class="grid gap-6 md:grid-cols-3">@forelse($testimonials as $testimonial)<article class="home-testimonial" data-aos="fade-up"><div class="home-testimonial__stars" aria-label="{{ $testimonial->rating }} trên 5 sao">{{ str_repeat('★', $testimonial->rating) }}</div><blockquote>“{{ strip_tags($testimonial->content) }}”</blockquote><footer><strong>{{ $testimonial->name }}</strong>@if($testimonial->label)<small>{{ $testimonial->label }}</small>@endif</footer></article>@empty<div class="md:col-span-3"><div class="empty-state"><i class="fa-solid fa-comment-dots" aria-hidden="true"></i><h3>Đánh giá khách hàng đang được cập nhật</h3><p>Những phản hồi được duyệt trong quản trị sẽ tự động hiển thị ở đây.</p></div></div>@endforelse</div>
        </div>
    </section>

    <section class="section-space home-videos" id="home-videos">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8"><div class="section-heading-row" data-aos="fade-up"><div><h2 class="section-title section-title--small">Video thực tế</h2><p class="section-lead">Những thước phim công trình được cập nhật trực tiếp từ các dự án có video YouTube.</p></div><a class="home-link" href="{{ route('projects.index') }}">Xem dự án <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div><div class="home-video-grid mt-10">@forelse($homeVideos as $video)<article class="home-video-card" data-aos="fade-up" @if($loop->index > 0) data-aos-delay="{{ min($loop->index * 80, 160) }}" @endif><a class="home-video-card__media glightbox" href="{{ $video['url'] }}" data-gallery="home-project-videos" data-title="{{ $video['title'] }}" data-description="{{ $video['summary'] }}" aria-label="Xem video {{ $video['title'] }}"><img src="{{ $video['thumbnail'] }}" alt="{{ $video['title'] }}" loading="lazy" width="800" height="450"><span class="home-video-card__play"><i class="fa-solid fa-play" aria-hidden="true"></i></span><span class="home-video-card__source"><i class="fa-brands fa-youtube" aria-hidden="true"></i> YouTube</span></a><div class="home-video-card__body"><h3>{{ $video['title'] }}</h3>@if($video['summary'])<p>{{ $video['summary'] }}</p>@endif</div></article>@empty<div class="empty-state home-video-empty"><i class="fa-brands fa-youtube" aria-hidden="true"></i><h3>Video thực tế đang được cập nhật</h3><p>Thêm link YouTube tại một Dự án trong quản trị để video tự hiển thị tại đây.</p></div>@endforelse</div></div>
    </section>

    <section class="section-space home-news" id="home-news">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8"><div class="section-heading-row" data-aos="fade-up"><div><h2 class="section-title section-title--small">Tin tức &amp; kinh nghiệm</h2></div><a class="home-link" href="{{ route('news.index') }}">Xem tất cả tin <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>@forelse($homeNewsCategories->take(1) as $category)<div class="home-news-layout mt-10"><section class="home-news-primary-category" data-aos="fade-up"><div class="home-news-category__heading"><h3>{{ $category['name'] }}</h3>@if($category['description'])<p>{{ $category['description'] }}</p>@endif</div><div class="home-news-primary-grid">@foreach($category['articles']->take(1) as $article)<article class="home-news-primary-card"><a class="home-news-primary-card__image" href="{{ route('content.show', ['domain' => $article['domain'] ?? 'tin-tuc', 'slug' => $article['slug']]) }}"><img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" loading="lazy" width="960" height="600"><span class="home-news-card__badge">{{ $article['category'] ?: 'Tin tức' }}</span></a><div class="home-news-primary-card__body"><time>{{ $article['date'] }}</time><h3><a href="{{ route('content.show', ['domain' => $article['domain'] ?? 'tin-tuc', 'slug' => $article['slug']]) }}">{{ $article['title'] }}</a></h3>@if($article['excerpt'])<p>{{ $article['excerpt'] }}</p>@endif<a class="text-link" href="{{ route('content.show', ['domain' => $article['domain'] ?? 'tin-tuc', 'slug' => $article['slug']]) }}">Đọc bài viết <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div></article>@endforeach<div class="home-news-compact-list">@foreach($category['articles']->slice(1, 3) as $article)<article class="home-news-compact-card"><a class="home-news-compact-card__image" href="{{ route('content.show', ['domain' => $article['domain'] ?? 'tin-tuc', 'slug' => $article['slug']]) }}"><img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" loading="lazy" width="320" height="220"><span class="home-news-card__badge">{{ $article['category'] ?: 'Tin tức' }}</span></a><div class="home-news-compact-card__body"><time>{{ $article['date'] }}</time><h3><a href="{{ route('content.show', ['domain' => $article['domain'] ?? 'tin-tuc', 'slug' => $article['slug']]) }}">{{ $article['title'] }}</a></h3></div></article>@endforeach</div></div></section><aside class="home-news-sidebar" aria-label="Các chuyên mục tin tức khác">@foreach($homeNewsCategories as $sideCategory)@if(!$loop->first)<section class="home-news-side-category" data-aos="fade-up"><div class="home-news-category__heading"><h3>{{ $sideCategory['name'] }}</h3>@if($sideCategory['description'])<p>{{ $sideCategory['description'] }}</p>@endif</div><div class="home-news-side-list">@foreach($sideCategory['articles']->take(3) as $article)<article class="home-news-side-card"><a class="home-news-side-card__image" href="{{ route('content.show', ['domain' => $article['domain'] ?? 'tin-tuc', 'slug' => $article['slug']]) }}"><img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" loading="lazy" width="260" height="180"><span class="home-news-card__badge">{{ $article['category'] ?: 'Tin tức' }}</span></a><div><time>{{ $article['date'] }}</time><h4><a href="{{ route('content.show', ['domain' => $article['domain'] ?? 'tin-tuc', 'slug' => $article['slug']]) }}">{{ $article['title'] }}</a></h4></div></article>@endforeach</div></section>@endif@endforeach</aside></div>@empty<div class="mt-10"><div class="empty-state"><i class="fa-solid fa-newspaper" aria-hidden="true"></i><h3>Chưa có chuyên mục tin tức hiển thị tại trang chủ</h3><p>Bật “Hiển thị trên trang chủ” tại Chuyên mục tin tức để nội dung xuất hiện ở đây.</p></div></div>@endforelse</div>
    </section>

    <section class="home-contact-strip" id="home-contact" style="--home-contact-background: url('{{ $homepageContactBackground }}')">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="home-contact-strip__layout" data-aos="fade-up">
                <div class="home-contact-strip__content">
                    <p class="home-contact-strip__label">Liên hệ với {{ $websiteName }}</p>
                    <h2>Trao đổi nhu cầu xây hoặc cải tạo nhà.</h2>
                    <div class="home-contact-strip__details">
                        @if($contactPhones->isNotEmpty())
                            <div><i class="fa-solid fa-phone" aria-hidden="true"></i><span>@foreach($contactPhones as $contactPhone)@if(!$loop->first)<span aria-hidden="true"> · </span>@endif<a href="tel:{{ preg_replace('/[^0-9+]/', '', (string) $contactPhone['number']) }}">{{ $contactPhone['number'] }}</a>@endforeach</span></div>
                        @endif
                        @if(filled($website['email'] ?? null))
                            <div><i class="fa-solid fa-envelope" aria-hidden="true"></i><a href="mailto:{{ $website['email'] }}">{{ $website['email'] }}</a></div>
                        @endif
                    </div>
                </div>
                <form class="home-contact-strip__form" action="{{ route('contact.submit') }}" method="POST">
                    @csrf
                    <input class="hidden" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <input type="hidden" name="message" value="Yêu cầu tư vấn từ biểu mẫu liên hệ nhanh trang chủ.">
                    <label class="sr-only" for="home-strip-name">Họ và tên</label>
                    <input id="home-strip-name" name="name" value="{{ old('name') }}" required placeholder="Họ và tên">
                    <label class="sr-only" for="home-strip-phone">Số điện thoại</label>
                    <input id="home-strip-phone" name="phone" value="{{ old('phone') }}" type="tel" required placeholder="Số điện thoại">
                    <button type="submit">Gửi yêu cầu <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
                </form>
            </div>
        </div>
    </section>

    <section class="section-space home-contact home-contact--legacy" id="home-contact-legacy" style="--home-contact-background: url('{{ $homepageContactBackground }}')">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8"><div class="home-contact__panel" data-aos="fade-up"><h2 class="section-title text-white">Liên hệ với {{ $websiteName }}</h2><p class="home-contact__helper">Anh/chị đang chuẩn bị xây hoặc cải tạo nhà? Hãy chia sẻ nhu cầu cơ bản để {{ $websiteName }} cùng xác định phương án, phạm vi và bước tiếp theo.</p><div class="home-contact__details">@if($contactPhones->isNotEmpty())<div class="home-contact__detail"><i class="fa-solid fa-phone" aria-hidden="true"></i><span class="home-contact__phone-list">@foreach($contactPhones as $contactPhone)@if(!$loop->first)<span aria-hidden="true"> · </span>@endif<a href="tel:{{ preg_replace('/[^0-9+]/', '', (string) $contactPhone['number']) }}">{{ $contactPhone['number'] }}</a>@endforeach</span></div>@endif@if(filled($website['email'] ?? null))<div class="home-contact__detail"><i class="fa-solid fa-envelope" aria-hidden="true"></i><a href="mailto:{{ $website['email'] }}">{{ $website['email'] }}</a></div>@endif</div><div class="home-contact__form"><form class="grid gap-4 md:grid-cols-2" action="{{ route('contact.submit') }}" method="POST">@csrf<input class="hidden" name="website" tabindex="-1" autocomplete="off" aria-hidden="true"><div><label class="ui-label" for="home-name">Họ và tên</label><input class="ui-input" id="home-name" name="name" value="{{ old('name') }}" required></div><div><label class="ui-label" for="home-phone">Số điện thoại</label><input class="ui-input" id="home-phone" name="phone" value="{{ old('phone') }}" type="tel" required></div><div><label class="ui-label" for="home-project-type">Nhu cầu</label><select class="ui-select" id="home-project-type" name="service_id"><option value="">Chọn hạng mục cần tư vấn</option>@foreach($homeServices as $service)<option value="{{ $service->id }}" @selected((string) old('service_id') === (string) $service->id)>{{ $service->getTranslation('name', 'vi') }}</option>@endforeach</select></div><div><label class="ui-label" for="home-budget">Ngân sách dự kiến</label><select class="ui-select" id="home-budget" name="budget"><option value="">Chưa xác định</option><option>Dưới 500 triệu</option><option>500 triệu – 1 tỷ</option><option>1 – 2 tỷ</option><option>Trên 2 tỷ</option></select></div><div class="md:col-span-2"><label class="ui-label" for="home-message">Thông tin khu đất hoặc nhu cầu</label><textarea class="ui-input" id="home-message" name="message" rows="4" required placeholder="Diện tích, vị trí, số tầng dự kiến hoặc hạng mục cần cải tạo...">{{ old('message') }}</textarea></div><div class="md:col-span-2"><button class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full border border-transparent bg-secondary px-6 py-3 text-sm font-bold leading-tight text-white shadow-sm transition hover:bg-primary" type="submit">Gửi yêu cầu tư vấn <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></button></div></form></div></div></div>
    </section>
</div>
@endsection
