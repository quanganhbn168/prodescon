@extends('layouts.master')

@section('title', 'Dịch vụ thiết kế và thi công — '.$website['name'])
@section('meta_description', 'Các hạng mục tư vấn, thiết kế, thi công, nội thất và cải tạo nhà ở của ProDesCons.')
@php
    $serviceSchemaItems = $serviceGroups->flatten()->map(fn ($service): array => ['name' => $service->getTranslation('name', 'vi'), 'url' => route('services.show', $service->getSlug('vi'))])->all();
@endphp
@include('partials.frontend.structured-data', ['schema' => \App\Support\SchemaMarkup::collection('Dịch vụ ProDesCons', 'Các hạng mục tư vấn, thiết kế, thi công, nội thất và cải tạo nhà ở của ProDesCons.', $serviceSchemaItems, route('services.index'))])

@section('content')
<section class="page-hero"><div class="container mx-auto px-4 sm:px-6 lg:px-8"><h1>Dịch vụ thiết kế và thi công theo từng hạng mục.</h1><p>Từ tư vấn phương án đến thi công, cải tạo và nội thất, ProDesCons giúp gia chủ xác định phạm vi công việc rõ ràng trước khi triển khai.</p></div></section>
<x-frontend.breadcrumb :items="[['label' => 'Trang chủ', 'url' => route('home')], ['label' => 'Dịch vụ']]" />
@forelse($serviceGroups as $services)
    @php($firstService = $services->first())
    @php($groupTitle = $firstService?->category?->getTranslation('name', 'vi') ?: (\App\Models\Service::GROUPS[$firstService?->group] ?? 'Dịch vụ'))
    <section class="section-space {{ $loop->even ? 'bg-soft' : '' }}"><div class="container mx-auto px-4 sm:px-6 lg:px-8"><x-section-heading :title="$groupTitle" :href="$firstService?->category ? route('services.show', $firstService->category->getSlug('vi')) : null" link-text="Xem danh mục" /><div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">@foreach($services as $service)<div>@include('partials.frontend.service-card')</div>@endforeach</div></div></section>
@empty
    <section class="section-space"><div class="container mx-auto px-4 sm:px-6 lg:px-8"><div class="content-card text-center">Danh sách dịch vụ đang được cập nhật.</div></div></section>
@endforelse
<section class="section-space bg-soft"><div class="container mx-auto px-4 sm:px-6 lg:px-8"><div class="conversion-panel"><div><h2>Chưa biết nên bắt đầu từ hạng mục nào?</h2><p>Chia sẻ nhu cầu, khu đất hoặc hiện trạng nhà để ProDesCons cùng đề xuất bước tiếp theo phù hợp.</p></div><a class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full border border-transparent bg-primary px-5 py-3 text-sm font-bold leading-tight text-white shadow-sm transition hover:-translate-y-px hover:bg-primary-hover hover:shadow-md" href="{{ route('contact') }}">Nhận tư vấn</a></div></div></section>
@endsection
