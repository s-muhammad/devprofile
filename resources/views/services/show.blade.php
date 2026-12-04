@extends('partials.layout')

@section('seo_title', $service->meta_title ?: $service->title . ' | ' . setting('site_title'))
@section('seo_description', $service->meta_description ?: $service->summary)

@push('head')
    <noscript>
        <style>
            .reveal { opacity: 1 !important; transform: none !important; }
        </style>
    </noscript>
@endpush

@section('main')
    @php
        $contactUrl = url('/') . '#contact';
        $relatedServices = \App\Models\Service::active()
            ->whereIn('slug', $service->related ?? [])
            ->ordered()
            ->get();

        $serviceSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $service->title,
            'description' => $service->meta_description ?: $service->summary,
            'serviceType' => $service->title,
            'areaServed' => 'IR',
            'url' => $service->routeUrl(),
            'provider' => [
                '@type' => 'Organization',
                'name' => setting('site_title') ?: 'DevProfile',
                'url' => url('/'),
            ],
        ];

        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'خانه', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'خدمات', 'item' => url('/') . '#services'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $service->title, 'item' => $service->routeUrl()],
            ],
        ];
    @endphp

    {{-- ============ SERVICE HERO ============ --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-brand-50/70 via-white to-white">
        <div class="pointer-events-none absolute -top-24 -left-24 h-72 w-72 rounded-full bg-brand-100/50 blur-3xl"></div>
        <div class="relative max-w-6xl mx-auto px-4 py-8 md:py-14">
            <nav class="flex flex-wrap items-center gap-2 text-[11px] text-slate-400" aria-label="مسیر صفحه">
                <a href="{{ url('/') }}" class="transition-colors hover:text-brand-600">خانه</a>
                <span>/</span>
                <a href="{{ url('/') }}#services" class="transition-colors hover:text-brand-600">خدمات</a>
                <span>/</span>
                <span class="text-slate-600">{{ $service->title }}</span>
            </nav>

            <div class="mt-6 grid items-center gap-8 lg:grid-cols-2 lg:gap-12">
                <div class="reveal">
                    <span class="inline-flex items-center gap-2 rounded-full border border-brand-100 bg-white px-3 py-1.5 text-[11px] font-bold text-brand-600">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                        خدمت تخصصی DevProfile
                    </span>

                    <h1 class="mt-5 text-2xl font-extrabold leading-snug text-slate-900 sm:text-3xl md:text-4xl">{{ $service->title }}</h1>
                    <p class="mt-3 text-sm font-bold text-brand-600 sm:text-base">{{ $service->tagline }}</p>

                    @foreach ($service->paragraphs() as $paragraph)
                        <p class="mt-4 text-xs leading-7 text-slate-600 sm:text-sm sm:leading-8">{{ $paragraph }}</p>
                    @endforeach

                    @if (! empty($service->chips))
                        <div class="mt-6 flex flex-wrap gap-2">
                            @foreach ($service->chips as $chip)
                                <span class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-[11px] text-slate-600">
                                    <svg class="h-3 w-3 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    {{ $chip }}
                                </span>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ $contactUrl }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-brand-500/30 transition hover:bg-brand-700">
                            شروع این پروژه
                            <svg class="h-4 w-4 rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                        <a href="{{ url('/') }}#portfolio" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-medium text-slate-700 transition hover:border-brand-300 hover:text-brand-700">
                            مشاهده نمونه‌کارها
                        </a>
                    </div>
                </div>

                <div class="reveal relative" style="transition-delay: 120ms">
                    <div class="relative overflow-hidden rounded-[2rem] border border-slate-200/80 bg-gradient-to-b from-[#fafbfc] to-[#eef3f5] p-5 sm:p-7">
                        <img src="{{ $service->imageUrl() }}"
                             alt="تصویر خدمت {{ $service->title }}"
                             class="h-56 w-full max-w-full object-contain sm:h-72 md:h-80"
                             loading="eager" decoding="async">
                    </div>
                    <div class="absolute -bottom-4 right-4 flex items-center gap-2.5 rounded-2xl border border-slate-100 bg-white px-4 py-3 shadow-xl shadow-slate-900/5 sm:right-7">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-4.5 w-4.5" style="width:18px;height:18px" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <span class="text-right">
                            <b class="block text-xs text-slate-900">تحویل با تضمین کیفیت</b>
                            <span class="text-[10px] text-slate-500">همراهی حتی بعد از تحویل</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ FEATURES ============ --}}
    @if (! empty($service->features))
        <section class="py-12 md:py-16">
            <div class="max-w-6xl mx-auto px-4">
                <div class="reveal max-w-xl">
                    <span class="text-xs text-brand-600">چه چیزی دریافت می‌کنید؟</span>
                    <h2 class="mt-2 text-lg font-extrabold text-slate-900 sm:text-xl md:text-2xl">این خدمت دقیقاً چه کاری برای شما انجام می‌دهد؟</h2>
                </div>

                <div class="mt-7 grid gap-4 sm:grid-cols-2">
                    @foreach ($service->features as $feature)
                        <article class="reveal card p-5" style="transition-delay: {{ $loop->index * 70 }}ms">
                            <div class="flex items-start gap-3">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">{{ $feature['title'] }}</h3>
                                    <p class="mt-1.5 text-xs leading-6 text-slate-500">{{ $feature['text'] }}</p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============ DELIVERABLES + PROCESS ============ --}}
    @if (! empty($service->deliverables) || ! empty($service->process))
        <section class="bg-slate-50 py-12 md:py-16">
            <div class="max-w-6xl mx-auto px-4 grid gap-5 lg:grid-cols-2">
                @if (! empty($service->deliverables))
                    <div class="reveal rounded-3xl border border-slate-100 bg-white p-6 sm:p-8">
                        <span class="text-xs text-brand-600">خروجی کار</span>
                        <h2 class="mt-2 text-lg font-extrabold text-slate-900 sm:text-xl">چه چیزی تحویل می‌گیرید؟</h2>
                        <ul class="mt-5 space-y-3.5">
                            @foreach ($service->deliverables as $item)
                                <li class="flex items-start gap-3 text-xs leading-6 text-slate-600 sm:text-sm">
                                    <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-50 text-emerald-600">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    {{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (! empty($service->process))
                    <div class="reveal rounded-3xl border border-slate-100 bg-white p-6 sm:p-8" style="transition-delay: 100ms">
                        <span class="text-xs text-brand-600">فرآیند کار</span>
                        <h2 class="mt-2 text-lg font-extrabold text-slate-900 sm:text-xl">مسیر اجرای این خدمت</h2>
                        <ol class="mt-5 space-y-5">
                            @foreach ($service->process as $step)
                                <li class="relative flex gap-3.5">
                                    <div class="flex flex-col items-center">
                                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-brand-50 text-[11px] font-extrabold text-brand-600">{{ ['۰۱', '۰۲', '۰۳', '۰۴'][$loop->index] ?? $loop->iteration }}</span>
                                        @unless ($loop->last)
                                            <span class="mt-1 h-full w-px flex-1 bg-slate-100"></span>
                                        @endunless
                                    </div>
                                    <div class="pb-1">
                                        <h3 class="text-xs font-bold text-slate-900 sm:text-sm">{{ $step['title'] }}</h3>
                                        <p class="mt-1 text-[11px] leading-6 text-slate-500 sm:text-xs">{{ $step['text'] }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- ============ FAQ ============ --}}
    @if (! empty($service->faqs))
        <section class="py-12 md:py-16">
            <div class="max-w-3xl mx-auto px-4">
                <div class="reveal text-center">
                    <span class="text-xs text-brand-600">سؤالات متداول</span>
                    <h2 class="mt-2 text-lg font-extrabold text-slate-900 sm:text-xl md:text-2xl">پرسش‌های رایج درباره {{ $service->title }}</h2>
                </div>

                <div class="mt-6 space-y-3 md:mt-8">
                    @foreach ($service->faqs as $faq)
                        <details class="reveal group rounded-2xl border border-slate-100 bg-white px-5 py-4 shadow-sm">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-3">
                                <h3 class="text-xs font-bold text-slate-900 sm:text-sm">{{ $faq['q'] }}</h3>
                                <span class="text-lg leading-none text-brand-600 transition group-open:rotate-45">+</span>
                            </summary>
                            <p class="mt-3 text-xs leading-7 text-slate-600 sm:text-sm">{{ $faq['a'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============ RELATED SERVICES ============ --}}
    @if ($relatedServices->isNotEmpty())
        <section class="pb-12 md:pb-16">
            <div class="max-w-6xl mx-auto px-4">
                <div class="reveal flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <span class="text-xs text-brand-600">ادامه مسیر</span>
                        <h2 class="mt-2 text-lg font-extrabold text-slate-900 sm:text-xl">خدمات مرتبط</h2>
                    </div>
                    <a href="{{ url('/') }}#services" class="text-xs font-bold text-brand-600">مشاهده همه خدمات ←</a>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    @foreach ($relatedServices as $related)
                        <a href="{{ $related->routeUrl() }}"
                           class="reveal group flex items-center gap-4 rounded-2xl border border-slate-200/90 bg-gradient-to-l from-[#fafbfc] to-[#f3f6f7] p-3 transition duration-300 hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-lg hover:shadow-slate-900/5 sm:p-4"
                           style="transition-delay: {{ $loop->index * 70 }}ms">
                            <div class="grid h-24 w-24 shrink-0 place-items-center overflow-hidden rounded-xl bg-white/70 sm:h-28 sm:w-28">
                                <img src="{{ $related->imageUrl() }}"
                                     alt="خدمت {{ $related->title }}"
                                     loading="lazy" decoding="async"
                                     class="h-full w-full object-contain transition-transform duration-500 group-hover:scale-105">
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-sm font-extrabold text-slate-900 transition-colors group-hover:text-brand-700">{{ $related->title }}</h3>
                                <p class="mt-1.5 text-[11px] leading-6 text-slate-500 line-clamp-2">{{ $related->summary }}</p>
                                <span class="mt-2 inline-flex items-center gap-1 text-[11px] font-bold text-brand-600">
                                    مشاهده خدمت
                                    <svg class="h-3 w-3 rotate-180 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============ CTA ============ --}}
    <section class="pb-14">
        <div class="max-w-6xl mx-auto px-4">
            <div class="reveal relative overflow-hidden rounded-[2rem] border border-white/10 bg-gradient-to-l from-[#0d0b26] via-[#15123c] to-[#0a0918] p-7 text-center sm:p-10">
                <div class="pointer-events-none absolute -top-24 -right-16 h-64 w-64 rounded-full bg-brand-500/30 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-28 -left-10 h-64 w-64 rounded-full bg-cyan-400/15 blur-3xl"></div>
                <div class="relative">
                    <h2 class="text-xl font-extrabold text-white sm:text-2xl">برای «{{ $service->title }}» آماده شروع هستیم</h2>
                    <p class="mx-auto mt-3 max-w-lg text-xs leading-7 text-white/60 sm:text-sm">نیازتان را بگویید؛ در کمتر از یک روز کاری با یک پیشنهاد شفاف و زمان‌بندی مشخص پاسخ می‌دهم.</p>
                    <div class="mt-6 flex flex-col items-stretch justify-center gap-3 sm:flex-row sm:items-center">
                        <a href="{{ $contactUrl }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-6 py-3 text-sm font-bold text-[#11132B] transition hover:-translate-y-0.5 hover:bg-brand-50">
                            درخواست مشاوره
                            <svg class="h-4 w-4 rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                        @if (setting('site_phone'))
                            <a href="tel:{{ setting('site_phone') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/5 px-6 py-3 text-sm font-bold text-white transition hover:border-white/35 hover:bg-white/10">
                                تماس تلفنی
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script type="application/ld+json">{!! json_encode($serviceSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection
