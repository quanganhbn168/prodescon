@extends('layouts.master')

@section('title', 'Báo giá | ProDesCons')
@section('meta_description', 'Mức báo giá tham khảo cho các hạng mục thiết kế, thi công và cải tạo nhà ở tại ProDesCons.')
@section('canonical', route('pricing'))
@section('og_type', 'website')

@php
    $pricingSchemaPlans = $pricingPlans->map(fn ($plan): array => ['id' => $plan->id, 'name' => $plan->name, 'summary' => $plan->summary])->all();
@endphp
@include('partials.frontend.structured-data', ['schema' => \App\Support\SchemaMarkup::pricing('Báo giá dịch vụ', 'Mức tham khảo cho các hạng mục thiết kế, thi công và cải tạo nhà ở của ProDesCons.', route('pricing'), $pricingSchemaPlans)])

@section('content')
<div class="page-shell pricing-page">
    <section class="page-hero"><div class="container mx-auto px-4 sm:px-6 lg:px-8"><h1>Báo giá theo hạng mục, khảo sát trước khi chốt.</h1><p>Các mức dưới đây để anh/chị tham khảo. Phương án cuối cùng được làm rõ theo khu đất, diện tích, hiện trạng, vật tư và phạm vi thực tế.</p></div></section>
    <x-frontend.breadcrumb :items="[['label' => 'Trang chủ', 'url' => route('home')], ['label' => 'Báo giá']]" />
    <section class="section-space"><div class="container mx-auto px-4 sm:px-6 lg:px-8">
        @forelse($pricingPlans as $plan)
            <article id="pricing-plan-{{ $plan->id }}" class="pricing-plan-card {{ $plan->is_featured ? 'pricing-plan-card--featured' : '' }}"><div class="pricing-plan-card__content"><h2>{{ $plan->name }}</h2>@if($plan->summary)<p>{{ $plan->summary }}</p>@endif@if($plan->features)<ul>@foreach($plan->features as $feature)<li>{{ $feature }}</li>@endforeach</ul>@endif</div><div class="pricing-plan-card__aside"><strong>{{ $plan->price ?: 'Khảo sát để báo giá' }}</strong>@if($plan->price_note)<span>{{ $plan->price_note }}</span>@endif<a class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full border border-transparent bg-primary px-5 py-3 text-sm font-bold leading-tight text-white transition hover:bg-primary-hover" href="{{ route('contact') }}">Trao đổi hạng mục <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div></article>
        @empty
            <div class="empty-state"><i class="fa-solid fa-file-invoice-dollar" aria-hidden="true"></i><h2>Báo giá đang được cập nhật</h2><p>Vui lòng liên hệ để nhận phương án phù hợp với nhu cầu của anh/chị.</p><a class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full border border-transparent bg-primary px-5 py-3 text-sm font-bold leading-tight text-white" href="{{ route('contact') }}">Liên hệ tư vấn</a></div>
        @endforelse
    </div></section>
</div>
@endsection
