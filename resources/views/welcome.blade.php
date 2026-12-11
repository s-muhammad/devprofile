@extends('partials.layout')

@section('seo_title', 'DevProfile | طراحی سایت حرفه‌ای، سئو و توسعه وب')
@section('seo_description', 'DevProfile (devprofile) با تجربه در طراحی سایت، سئو و توسعه وب، از اولین مشاوره تا پشتیبانی پس از تحویل همراه شماست. طراحی مدرن، سرعت بالا و سئوی اصولی؛ همین حالا پروژه‌تان را شروع کنید.')
@section('seo_keywords', 'devprofile, DevProfile, دیو پروفایل, طراحی سایت, سئو, بهینه‌سازی سایت, توسعه وب, طراحی سایت حرفه‌ای, شرکت طراحی سایت')

@push('head')
    <style>
        #home, #services, #portfolio, #about, #process, #testimonials, #blog, #contact { scroll-margin-top: 80px; }

        /* --- contact card --- */
        .contact-card{
            background:
                radial-gradient(120% 130% at 85% 0%, rgba(99,102,241,.38), transparent 58%),
                radial-gradient(110% 120% at 0% 100%, rgba(34,211,238,.16), transparent 55%),
                linear-gradient(160deg, #0d0b26 0%, #15123c 48%, #0a0918 100%);
        }
        .contact-grid{
            background-image:
                linear-gradient(to right, rgba(255,255,255,.055) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255,255,255,.055) 1px, transparent 1px);
            background-size: 48px 48px;
            -webkit-mask-image: radial-gradient(ellipse 85% 75% at 50% 40%, #000 25%, transparent 78%);
                    mask-image: radial-gradient(ellipse 85% 75% at 50% 40%, #000 25%, transparent 78%);
        }
        .contact-orb{ animation: contact-float 11s ease-in-out infinite; }
        .contact-orb--slow{ animation-duration: 15s; animation-direction: reverse; }
        @keyframes contact-float{
            0%,100%{ transform: translate3d(0,0,0) scale(1); }
            50%{ transform: translate3d(0,-26px,0) scale(1.06); }
        }
        @media (prefers-reduced-motion: reduce){
            .contact-orb{ animation: none; }
        }
    </style>
    <noscript>
        <style>
            .reveal { opacity: 1 !important; transform: none !important; }
        </style>
    </noscript>
@endpush

@section('main')
    @php
        $phone = setting('site_phone');
        $email = setting('site_email');
        $address = setting('site_address');

        $contactSocials = array_values(array_filter([
            [
                'title' => 'گیت‌هاب',
                'href' => setting('social_github'),
                'icon' => '<path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12c0 4.42 2.865 8.166 6.839 9.489.5.092.682-.217.682-.482 0-.237-.008-.866-.013-1.7-2.782.603-3.369-1.34-3.369-1.34-.454-1.156-1.11-1.462-1.11-1.462-.908-.62.069-.608.069-.608 1.003.07 1.531 1.03 1.531 1.03.892 1.529 2.341 1.087 2.91.831.092-.646.35-1.086.636-1.336-2.22-.253-4.555-1.11-4.555-4.943 0-1.091.39-1.984 1.029-2.683-.103-.253-.446-1.27.098-2.647 0 0 .84-.269 2.75 1.025A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.294 2.747-1.025 2.747-1.025.546 1.377.203 2.394.1 2.647.64.699 1.028 1.592 1.028 2.683 0 3.842-2.339 4.687-4.566 4.935.359.309.678.919.678 1.852 0 1.336-.012 2.415-.012 2.743 0 .267.18.577.688.479C19.138 20.164 22 16.418 22 12c0-5.523-4.477-10-10-10z"/>',
            ],
            [
                'title' => 'لینکدین',
                'href' => setting('social_linkedin'),
                'icon' => '<path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.6 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452z"/>',
            ],
            [
                'title' => 'اینستاگرام',
                'href' => setting('social_instagram'),
                'icon' => '<path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>',
            ],
            [
                'title' => 'یوتیوب',
                'href' => setting('social_youtube'),
                'icon' => '<path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>',
            ],
        ], fn ($social) => filled($social['href'])));

        $fallbackProjects = [
            ['title' => 'سایت شخصی و رزومه', 'description' => 'طراحی سایت رزومه و معرفی مهارت‌ها', 'tag' => 'طراحی سایت', 'gradient' => 'from-purple-900 to-fuchsia-600'],
            ['title' => 'پروژه سئو فروشگاهی', 'description' => 'افزایش رتبه در گوگل و رشد ترافیک ارگانیک', 'tag' => 'سئو', 'gradient' => 'from-indigo-600 to-sky-500'],
            ['title' => 'سایت شرکتی صنعتی', 'description' => 'طراحی و توسعه سایت شرکتی با پنل مدیریت', 'tag' => 'طراحی سایت', 'gradient' => 'from-slate-900 to-slate-700'],
        ];

        $fallbackBlogs = [
            ['title' => 'راهنمای کامل سئو برای سایت‌های تازه‌کار', 'date' => '۱۴۰۴/۰۴/۲۸', 'gradient' => 'from-slate-900 to-brand-700'],
            ['title' => '۵ اشتباه رایج در طراحی سایت که باید از آن‌ها اجتناب کرد', 'date' => '۱۴۰۴/۰۴/۲۴', 'gradient' => 'from-stone-400 to-stone-700'],
            ['title' => 'چگونه از هوش مصنوعی در سئو استفاده کنیم؟', 'date' => '۱۴۰۴/۰۴/۲۵', 'gradient' => 'from-cyan-700 to-slate-900'],
        ];
    @endphp

    {{-- ============ HERO ============ --}}
    <section id="home" class="relative overflow-hidden bg-gradient-to-b from-brand-50/60 to-white">
        <div class="max-w-6xl mx-auto px-4 py-12 md:py-24 grid md:grid-cols-2 gap-10 md:gap-12 items-center">
            <div>
                <span class="inline-block text-xs bg-brand-50 text-brand-600 rounded-md px-3 py-1 mb-5">DevProfile | طراحی سایت، سئو و توسعه وب</span>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold leading-snug text-slate-900">
                    طراحی سایت حرفه‌ای با <span class="text-brand-600" dir="ltr">DevProfile</span>،<br>
                    ظاهری مدرن و <span class="text-brand-600">سئوی اصولی</span>
                </h1>
                <p class="mt-5 text-sm sm:text-base text-slate-600 leading-8 max-w-md">
                    در DevProfile با تجربه‌ی طراحی سایت و سئو، کمک می‌کنم کسب‌وکار آنلاین شما به بهترین شکل راه‌اندازی شود و در گوگل دیده شوید.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row flex-wrap gap-3">
                    <a href="#contact" class="inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl px-6 py-3 shadow-lg shadow-brand-500/30 transition">
                        مشاوره و شروع پروژه
                        <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                    <a href="#portfolio" class="inline-flex items-center justify-center gap-2 bg-white border border-slate-200 hover:border-brand-500 text-slate-700 text-sm font-medium rounded-xl px-6 py-3 transition">
                        مشاهده نمونه‌کارها
                        <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </div>
                <div class="mt-8 flex flex-wrap gap-2.5 text-xs text-slate-600">
                    <span class="flex items-center gap-2 bg-white border border-slate-100 rounded-xl px-3.5 py-2.5">⏱ تحویل به موقع</span>
                    <span class="flex items-center gap-2 bg-white border border-slate-100 rounded-xl px-3.5 py-2.5">🎧 پشتیبانی واقعی</span>
                    <span class="flex items-center gap-2 bg-white border border-slate-100 rounded-xl px-3.5 py-2.5">🛡 قیمت منصفانه</span>
                </div>
            </div>

            {{-- Hero visual --}}
            <div class="hidden lg:grid relative h-64 sm:h-72 md:h-96">
                <img src="/Hero-Mockup.png" width="1536" height="1024" alt="نمونه سایت ریسپانسیو و بهینه‌شده برای سئو روی لپ‌تاپ و موبایل - DevProfile" fetchpriority="high" decoding="async">
                <div class="absolute top-0 left-0 sm:left-4 bg-white rounded-xl shadow-xl px-3 py-2 sm:px-4 sm:py-3 text-[11px] sm:text-xs flex items-center gap-2">
                    <span class="text-green-500 text-base sm:text-lg">↗</span>
                    <div><b class="block">SEO</b><span class="text-slate-500">رتبه بهتر در گوگل</span></div>
                </div>
                <div class="absolute bottom-0 right-0 sm:right-4 bg-white rounded-xl shadow-xl px-3 py-2 sm:px-4 sm:py-3 text-[11px] sm:text-xs flex items-center gap-2">
                    <span class="font-bold">+۵۰</span> پروژه‌های موفق
                </div>
            </div>
        </div>
    </section>

    {{-- ============ SERVICES (BENTO) ============ --}}
    @php
        $bentoLayout = $services->count() === 5;
    @endphp
    @if ($services->isNotEmpty())
        <section id="services" class="py-12 md:py-16">
            <div class="max-w-6xl mx-auto px-4">
                <div class="reveal text-center">
                    <span class="inline-block text-xs bg-brand-50 text-brand-600 rounded-md px-3 py-1">خدمات ما</span>
                    <h2 class="mt-4 text-xl sm:text-2xl md:text-3xl font-extrabold">هر خدمت، یک مسیر روشن برای رشد</h2>
                    <p class="mt-3 text-xs sm:text-sm text-slate-500">از طراحی سایت تا سئو و مشاوره فنی؛ روی هر کارت کلیک کنید و جزئیات کامل آن خدمت را ببینید.</p>
                </div>

                <div class="mt-8 md:mt-10 grid grid-cols-1 gap-3 text-right md:gap-4 {{ $bentoLayout ? 'md:grid-cols-12' : 'sm:grid-cols-2 lg:grid-cols-3' }}">
                    @foreach ($services as $service)
                        <a href="{{ $service->routeUrl() }}"
                           class="reveal group flex min-w-0 flex-col overflow-hidden rounded-2xl border border-slate-200/90 bg-gradient-to-b from-[#fafbfc] to-[#f3f6f7] p-4 sm:p-5 transition duration-300 hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_24px_50px_-32px_rgba(15,23,42,.5)] {{ $bentoLayout ? ($loop->index === 0 ? 'md:col-span-5' : ($loop->index === 1 ? 'md:col-span-7' : 'md:col-span-4')) : '' }}"
                           style="transition-delay: {{ 60 + $loop->index * 70 }}ms">
                            <div class="flex items-center justify-center overflow-hidden rounded-xl {{ $bentoLayout && $loop->index < 2 ? 'h-44 sm:h-52' : 'h-36 sm:h-40' }}">
                                <img src="{{ $service->imageUrl() }}"
                                     alt="خدمت {{ $service->title }}"
                                     loading="lazy" decoding="async"
                                     class="h-full w-full max-w-full object-contain transition-transform duration-500 ease-out group-hover:scale-[1.05]">
                            </div>

                            <div class="mt-4 flex-1 px-0.5">
                                <div class="flex items-center gap-2">
                                    <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                                    <h3 class="text-base font-extrabold text-slate-900 transition-colors group-hover:text-brand-700 sm:text-lg">{{ $service->title }}</h3>
                                </div>
                                <p class="mt-2 text-[11px] leading-6 text-slate-500 sm:text-xs">{{ $service->summary }}</p>
                            </div>

                            <span class="mt-4 inline-flex items-center gap-1.5 px-0.5 text-[11px] font-bold text-brand-600 sm:text-xs">
                                مشاهده خدمت
                                <svg class="h-3.5 w-3.5 rotate-180 transition-transform duration-300 group-hover:-translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </span>
                        </a>
                    @endforeach
                </div>

                <p class="reveal mt-6 text-center text-[11px] text-slate-500 sm:text-xs">
                    مطمئن نیستید کدام خدمت مناسب شماست؟
                    <a href="#contact" class="font-bold text-brand-600 hover:text-brand-700">مشاوره رایگان بگیرید ←</a>
                </p>
            </div>
        </section>
    @endif

    {{-- ============ PORTFOLIO ============ --}}
    <section id="portfolio" class="py-12 md:py-16">
        <div class="max-w-6xl mx-auto px-4">
            <div class="reveal mx-auto max-w-2xl text-center">
                <span class="inline-block text-xs bg-brand-50 text-brand-600 rounded-md px-3 py-1">نمونه‌کارهای ما</span>
                <h2 class="mt-4 text-xl sm:text-2xl md:text-3xl font-extrabold">پروژه‌هایی که با وسواس ساخته شده‌اند</h2>
                <p class="mt-3 text-xs sm:text-sm text-slate-500">نمونه‌ای از طراحی سایت، سئو و توسعه وب؛ روی هر پروژه کلیک کنید تا نتیجه کار را ببینید.</p>
            </div>

            <div class="mt-8 md:mt-10 grid grid-cols-1 gap-3 sm:grid-cols-2 md:gap-4 lg:grid-cols-3">
                @forelse ($projects as $project)
                    @php $isWide = $loop->last && $loop->count % 2 === 1; @endphp
                    <article class="reveal group flex min-w-0 flex-col overflow-hidden rounded-2xl border border-slate-200/90 bg-gradient-to-b from-[#fafbfc] to-[#f3f6f7] p-3 transition duration-300 hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_24px_50px_-32px_rgba(15,23,42,.5)] {{ $isWide ? 'sm:col-span-2 lg:col-span-1' : '' }}"
                             style="transition-delay: {{ 60 + $loop->index * 70 }}ms">
                        <div class="relative aspect-[4/3] overflow-hidden rounded-xl bg-gradient-to-br from-slate-100 to-indigo-100 {{ $isWide ? 'sm:aspect-[16/6] lg:aspect-[4/3]' : '' }}">
                            @if ($project->image)
                                <img src="{{ asset($project->image) }}" alt="نمونه‌کار {{ $project->title }}" loading="lazy" decoding="async"
                                     class="h-full w-full object-cover object-top transition-transform duration-500 ease-out group-hover:scale-[1.04]">
                            @else
                                <div class="grid h-full w-full place-items-center bg-gradient-to-br from-slate-900 to-brand-700">
                                    <span class="text-4xl font-black text-white/25" dir="ltr">&lt;/&gt;</span>
                                </div>
                            @endif

                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-slate-900/50 via-transparent to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>

                            <span class="absolute right-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-bold text-brand-600 shadow-sm backdrop-blur">
                                <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                                پروژه
                            </span>

                            @if ($project->url)
                                <a href="{{ $project->url }}" target="_blank" rel="noopener" class="absolute inset-0" aria-label="مشاهده پروژه {{ $project->title }}"></a>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col px-1.5 pb-1 pt-4">
                            <h3 class="text-sm font-extrabold text-slate-900 transition-colors group-hover:text-brand-700 sm:text-base">
                                @if ($project->url)
                                    <a href="{{ $project->url }}" target="_blank" rel="noopener">{{ $project->title }}</a>
                                @else
                                    {{ $project->title }}
                                @endif
                            </h3>
                            <p class="mt-2 line-clamp-2 flex-1 text-[11px] leading-6 text-slate-500 sm:text-xs">{{ $project->description }}</p>

                            <span class="mt-4 inline-flex items-center gap-1.5 text-[11px] font-bold text-brand-600 sm:text-xs">
                                مشاهده پروژه
                                <svg class="h-3.5 w-3.5 rotate-180 transition-transform duration-300 group-hover:-translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </span>
                        </div>
                    </article>
                @empty
                    @foreach ($fallbackProjects as $project)
                        @php $isWide = $loop->last && $loop->count % 2 === 1; @endphp
                        <article class="reveal group flex min-w-0 flex-col overflow-hidden rounded-2xl border border-slate-200/90 bg-gradient-to-b from-[#fafbfc] to-[#f3f6f7] p-3 transition duration-300 hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_24px_50px_-32px_rgba(15,23,42,.5)] {{ $isWide ? 'sm:col-span-2 lg:col-span-1' : '' }}"
                                 style="transition-delay: {{ 60 + $loop->index * 70 }}ms">
                            <div class="relative aspect-[4/3] overflow-hidden rounded-xl bg-gradient-to-br {{ $project['gradient'] }} {{ $isWide ? 'sm:aspect-[16/6] lg:aspect-[4/3]' : '' }}">
                                <div class="grid h-full w-full place-items-center">
                                    <span class="text-4xl font-black text-white/25" dir="ltr">&lt;/&gt;</span>
                                </div>
                                <span class="absolute right-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-bold text-brand-600 shadow-sm backdrop-blur">
                                    <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                                    {{ $project['tag'] }}
                                </span>
                            </div>
                            <div class="flex flex-1 flex-col px-1.5 pb-1 pt-4">
                                <h3 class="text-sm font-extrabold text-slate-900 sm:text-base">{{ $project['title'] }}</h3>
                                <p class="mt-2 line-clamp-2 flex-1 text-[11px] leading-6 text-slate-500 sm:text-xs">{{ $project['description'] }}</p>
                                <span class="mt-4 inline-flex items-center gap-1.5 text-[11px] font-bold text-brand-600 sm:text-xs">
                                    مشاهده پروژه
                                    <svg class="h-3.5 w-3.5 rotate-180 transition-transform duration-300 group-hover:-translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </span>
                            </div>
                        </article>
                    @endforeach
                @endforelse
            </div>

            <p class="reveal mt-6 text-center text-[11px] text-slate-500 sm:text-xs">
                پروژه شما می‌تواند نفر بعدی باشد.
                <a href="#contact" class="font-bold text-brand-600 hover:text-brand-700">شروع کنیم ←</a>
            </p>
        </div>
    </section>

    {{-- ============ WHY ME ============ --}}
    <section id="about" class="py-12 md:py-16">
        <div class="max-w-6xl mx-auto px-4">
            <div class="reveal mx-auto max-w-2xl text-center">
                <span class="inline-block text-xs bg-brand-50 text-brand-600 rounded-md px-3 py-1">چرا من؟</span>
                <h2 class="mt-4 text-xl sm:text-2xl md:text-3xl font-extrabold">تجربه، تخصص، تعهد</h2>
                <p class="mt-3 text-xs sm:text-sm text-slate-500">با تمرکز بر کیفیت، تجربه کاربری و سئو، پروژه شما با دقت، سرعت و تعهد کامل انجام می‌شود.</p>
            </div>

            <div class="mt-8 grid gap-3 md:mt-10 md:gap-4 lg:grid-cols-12">
                {{-- intro card --}}
                <div class="reveal relative flex flex-col overflow-hidden rounded-2xl border border-slate-200/90 bg-gradient-to-b from-[#fafbfc] to-[#f3f6f7] p-6 sm:p-7 lg:col-span-5">
                    <span class="pointer-events-none absolute -left-16 -top-16 h-44 w-44 rounded-full bg-brand-500/10 blur-2xl"></span>

                    <h3 class="text-lg font-extrabold text-slate-900 sm:text-xl">همراهی واقعی، از اولین مشاوره تا بعد از تحویل</h3>
                    <p class="mt-3 text-xs leading-6 text-slate-500 sm:text-sm sm:leading-7">
                        سال‌هاست در کنار کسب‌وکارها سایت می‌سازم؛ با گوش دادن دقیق به نیازها، انتخاب درست تکنولوژی و رعایت اصول سئو از روز اول.
                    </p>

                    <ul class="mt-5 space-y-2.5 text-[11px] text-slate-600 sm:text-xs">
                        <li class="flex items-center gap-2">
                            <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-brand-50 text-brand-600">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            ارتباط مستقیم و بدون واسطه
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-brand-50 text-brand-600">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            گزارش شفاف در طول پروژه
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-brand-50 text-brand-600">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            تمرکز روی نتیجه، نه فقط تحویل
                        </li>
                    </ul>

                    <div class="relative mt-6 flex flex-1 items-end justify-center">
                        <img src="/developer.png" width="1536" height="1024" alt="توسعه‌دهنده وب در حال کدنویسی - DevProfile" loading="lazy" decoding="async"
                             class="mx-auto h-auto max-h-56 w-auto object-contain sm:max-h-64">
                    </div>
                </div>

                {{-- feature cards --}}
                <div class="grid gap-3 sm:grid-cols-2 md:gap-4 lg:col-span-7">
                    <div class="reveal group relative overflow-hidden rounded-2xl border border-slate-200/90 bg-gradient-to-b from-[#fafbfc] to-[#f3f6f7] p-5 transition duration-300 hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_24px_50px_-32px_rgba(15,23,42,.5)]" style="transition-delay: 60ms">
                        <span class="grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-brand-500 to-indigo-500 text-white shadow-lg shadow-brand-500/25">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15a6 6 0 100-12 6 6 0 000 12z"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.2 13.4L7 22l5-3 5 3-1.2-8.6"/></svg>
                        </span>
                        <h3 class="mt-4 text-sm font-extrabold text-slate-900 sm:text-base">تجربه کاری بالا</h3>
                        <p class="mt-2 text-[11px] leading-6 text-slate-500 sm:text-xs">سال‌ها تجربه در طراحی سایت و سئو، روی پروژه‌های واقعی.</p>
                        <span class="pointer-events-none absolute -bottom-10 -left-10 h-28 w-28 rounded-full bg-brand-500/5 transition-colors group-hover:bg-brand-500/10"></span>
                    </div>

                    <div class="reveal group relative overflow-hidden rounded-2xl border border-slate-200/90 bg-gradient-to-b from-[#fafbfc] to-[#f3f6f7] p-5 transition duration-300 hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_24px_50px_-32px_rgba(15,23,42,.5)]" style="transition-delay: 130ms">
                        <span class="grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-sky-500 to-cyan-400 text-white shadow-lg shadow-sky-500/25">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l-3 3 3 3M16 9l3 3-3 3M13.5 5l-3 14"/></svg>
                        </span>
                        <h3 class="mt-4 text-sm font-extrabold text-slate-900 sm:text-base">تسلط بر ابزارهای مدرن</h3>
                        <p class="mt-2 text-[11px] leading-6 text-slate-500 sm:text-xs">استفاده از جدیدترین تکنولوژی‌ها برای سایتی سریع و قابل توسعه.</p>
                        <span class="pointer-events-none absolute -bottom-10 -left-10 h-28 w-28 rounded-full bg-sky-500/5 transition-colors group-hover:bg-sky-500/10"></span>
                    </div>

                    <div class="reveal group relative overflow-hidden rounded-2xl border border-slate-200/90 bg-gradient-to-b from-[#fafbfc] to-[#f3f6f7] p-5 transition duration-300 hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_24px_50px_-32px_rgba(15,23,42,.5)]" style="transition-delay: 200ms">
                        <span class="grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-400 text-white shadow-lg shadow-emerald-500/25">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 13a8 8 0 1116 0"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 13v3a2 2 0 002 2h1a1 1 0 001-1v-4a1 1 0 00-1-1H4zM20 13v3a2 2 0 01-2 2h-1a1 1 0 01-1-1v-4a1 1 0 011-1h3z"/></svg>
                        </span>
                        <h3 class="mt-4 text-sm font-extrabold text-slate-900 sm:text-base">پشتیبانی واقعی</h3>
                        <p class="mt-2 text-[11px] leading-6 text-slate-500 sm:text-xs">پاسخگویی سریع و همراهی حتی بعد از تحویل پروژه.</p>
                        <span class="pointer-events-none absolute -bottom-10 -left-10 h-28 w-28 rounded-full bg-emerald-500/5 transition-colors group-hover:bg-emerald-500/10"></span>
                    </div>

                    <div class="reveal group relative overflow-hidden rounded-2xl border border-slate-200/90 bg-gradient-to-b from-[#fafbfc] to-[#f3f6f7] p-5 transition duration-300 hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_24px_50px_-32px_rgba(15,23,42,.5)]" style="transition-delay: 270ms">
                        <span class="grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-amber-500 to-orange-400 text-white shadow-lg shadow-amber-500/25">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 8-8"/><path stroke-linecap="round" stroke-linejoin="round" d="M14 7h7v7"/></svg>
                        </span>
                        <h3 class="mt-4 text-sm font-extrabold text-slate-900 sm:text-base">رعایت اصول سئو</h3>
                        <p class="mt-2 text-[11px] leading-6 text-slate-500 sm:text-xs">سایت‌های بهینه و آماده رشد در نتایج گوگل از همان روز اول.</p>
                        <span class="pointer-events-none absolute -bottom-10 -left-10 h-28 w-28 rounded-full bg-amber-500/5 transition-colors group-hover:bg-amber-500/10"></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ PROCESS ============ --}}
    <section id="process" class="py-12 md:py-16 bg-gradient-to-b from-brand-50/60 to-white">
        <div class="max-w-6xl mx-auto px-4">
            <div class="reveal mx-auto max-w-2xl text-center">
                <span class="inline-block text-xs bg-white text-brand-600 border border-brand-100 rounded-md px-3 py-1">فرآیند کار</span>
                <h2 class="mt-4 text-xl sm:text-2xl md:text-3xl font-extrabold">از ایده تا اجرا، در چند قدم ساده</h2>
                <p class="mt-3 text-xs sm:text-sm text-slate-500">با یک برنامه‌ریزی دقیق، پروژه شما بدون دردسر و در زمان توافق‌شده تحویل داده می‌شود.</p>
            </div>

            <ol class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-2 md:mt-10 md:gap-4 lg:grid-cols-4">
                <li class="reveal group relative rounded-2xl border border-slate-200/90 bg-white p-5 transition duration-300 hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_24px_50px_-32px_rgba(15,23,42,.5)]" style="transition-delay: 60ms">
                    <div class="flex items-start justify-between gap-3">
                        <span class="grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-brand-500 to-indigo-500 text-white shadow-lg shadow-brand-500/25">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a8 8 0 01-8 8H5l-2 2V12a8 8 0 018-8h2a8 8 0 018 8z"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5"/></svg>
                        </span>
                        <span class="text-2xl font-black tabular-nums text-slate-200 transition-colors group-hover:text-brand-200">۰۱</span>
                    </div>
                    <h3 class="mt-4 text-sm font-extrabold text-slate-900 sm:text-base">مشاوره و بررسی نیازها</h3>
                    <p class="mt-2 text-[11px] leading-6 text-slate-500 sm:text-xs">بررسی دقیق نیازها و ارائه بهترین راهکار برای پروژه شما.</p>
                    <span class="pointer-events-none absolute -left-4 top-9 hidden h-4 w-4 text-brand-300 lg:block">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="h-4 w-4 rotate-180"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </span>
                </li>

                <li class="reveal group relative rounded-2xl border border-slate-200/90 bg-white p-5 transition duration-300 hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_24px_50px_-32px_rgba(15,23,42,.5)]" style="transition-delay: 130ms">
                    <div class="flex items-start justify-between gap-3">
                        <span class="grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-sky-500 to-cyan-400 text-white shadow-lg shadow-sky-500/25">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l-3 3 3 3M16 9l3 3-3 3M13.5 5l-3 14"/></svg>
                        </span>
                        <span class="text-2xl font-black tabular-nums text-slate-200 transition-colors group-hover:text-brand-200">۰۲</span>
                    </div>
                    <h3 class="mt-4 text-sm font-extrabold text-slate-900 sm:text-base">طراحی و توسعه</h3>
                    <p class="mt-2 text-[11px] leading-6 text-slate-500 sm:text-xs">شروع طراحی و توسعه با گزارش شفاف از روند کار.</p>
                    <span class="pointer-events-none absolute -left-4 top-9 hidden h-4 w-4 text-brand-300 lg:block">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="h-4 w-4 rotate-180"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </span>
                </li>

                <li class="reveal group relative rounded-2xl border border-slate-200/90 bg-white p-5 transition duration-300 hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_24px_50px_-32px_rgba(15,23,42,.5)]" style="transition-delay: 200ms">
                    <div class="flex items-start justify-between gap-3">
                        <span class="grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-400 text-white shadow-lg shadow-emerald-500/25">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.5l2 2 4-4.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l2.1 1.6 2.6-.2 1 2.4 2.3 1.3-.7 2.5.7 2.5-2.3 1.3-1 2.4-2.6-.2L12 21l-2.1-1.6-2.6.2-1-2.4L4 15.9l.7-2.5L4 10.9l2.3-1.3 1-2.4 2.6.2L12 3z"/></svg>
                        </span>
                        <span class="text-2xl font-black tabular-nums text-slate-200 transition-colors group-hover:text-brand-200">۰۳</span>
                    </div>
                    <h3 class="mt-4 text-sm font-extrabold text-slate-900 sm:text-base">تست و بررسی نهایی</h3>
                    <p class="mt-2 text-[11px] leading-6 text-slate-500 sm:text-xs">اطمینان از کیفیت، سرعت و بهینه‌بودن برای سئو.</p>
                    <span class="pointer-events-none absolute -left-4 top-9 hidden h-4 w-4 text-brand-300 lg:block">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="h-4 w-4 rotate-180"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </span>
                </li>

                <li class="reveal group relative rounded-2xl border border-slate-200/90 bg-white p-5 transition duration-300 hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_24px_50px_-32px_rgba(15,23,42,.5)]" style="transition-delay: 270ms">
                    <div class="flex items-start justify-between gap-3">
                        <span class="grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-amber-500 to-orange-400 text-white shadow-lg shadow-amber-500/25">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15c-1.5.8-3 2.5-4 4 1.5 1 3.2-.5 4-2M14 4c3.5 0 6 2.5 6 6 0 4.5-4.5 8-8 8-2 0-4-1-4-1l-3-3s-1-2-1-4c0-3.5 3.5-6 10-6z"/><circle cx="15" cy="9" r="1.5"/></svg>
                        </span>
                        <span class="text-2xl font-black tabular-nums text-slate-200 transition-colors group-hover:text-brand-200">۰۴</span>
                    </div>
                    <h3 class="mt-4 text-sm font-extrabold text-slate-900 sm:text-base">تحویل و پشتیبانی</h3>
                    <p class="mt-2 text-[11px] leading-6 text-slate-500 sm:text-xs">تحویل پروژه در زمان مقرر و پشتیبانی پس از اجرا.</p>
                </li>
            </ol>

            <p class="reveal mt-6 text-center text-[11px] text-slate-500 sm:text-xs">
                در هر مرحله در جریان پیشرفت کار قرار می‌گیرید.
                <a href="#contact" class="font-bold text-brand-600 hover:text-brand-700">شروع پروژه ←</a>
            </p>
        </div>
    </section>

    {{-- ============ TESTIMONIALS ============ --}}
    {{-- <section id="testimonials" class="py-12 md:py-16">
        <div class="max-w-6xl mx-auto px-4 grid lg:grid-cols-[2.5fr_1fr] gap-8 md:gap-10 items-center">
            <div class="grid sm:grid-cols-3 gap-4 order-2 lg:order-1">
                <figure class="reveal rounded-2xl border border-slate-100 p-5 shadow-sm" style="transition-delay: 60ms">
                    <blockquote class="text-xs text-slate-600 leading-6">سایت ما با کمک شما رشد داشته و در گوگل رتبه خوبی می‌گیرد.</blockquote>
                    <figcaption class="mt-4 flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-slate-200"></span><div><b class="text-xs block">محمد رضایی</b><span class="text-[10px] text-slate-500">مدیر استارتاپ</span></div></figcaption>
                </figure>
                <figure class="reveal rounded-2xl border border-slate-100 p-5 shadow-sm" style="transition-delay: 120ms">
                    <blockquote class="text-xs text-slate-600 leading-6">تخصص و پشتیبانی عالی، پیشنهاد می‌کنم.</blockquote>
                    <figcaption class="mt-4 flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-slate-200"></span><div><b class="text-xs block">سارا احمدی</b><span class="text-[10px] text-slate-500">بیزینس کوچ</span></div></figcaption>
                </figure>
                <figure class="reveal rounded-2xl border border-slate-100 p-5 shadow-sm" style="transition-delay: 180ms">
                    <blockquote class="text-xs text-slate-600 leading-6">کاری حرفه‌ای، دقیق و با کیفیت. کاملاً راضی هستم.</blockquote>
                    <figcaption class="mt-4 flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-slate-200"></span><div><b class="text-xs block">علی محمدی</b><span class="text-[10px] text-slate-500">مدیر فروشگاه آنلاین</span></div></figcaption>
                </figure>
            </div>
            <div class="reveal order-1 lg:order-2">
                <span class="text-xs text-brand-600">نظرات شما</span>
                <h2 class="mt-2 text-lg sm:text-xl font-extrabold">اعتماد شما، بزرگ‌ترین انگیزه ماست</h2>
                <p class="mt-2 text-sm text-slate-500">رضایت مشتریان، بهترین گواه کیفیت کار ماست.</p>
            </div>
        </div>
    </section> --}}

    {{-- ============ BLOG ============ --}}
    <section id="blog" class="py-12 md:pb-16">
        <div class="max-w-6xl mx-auto px-4">
            <div class="reveal flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="inline-block text-xs bg-brand-50 text-brand-600 rounded-md px-3 py-1">مقالات و آموزش‌ها</span>
                    <h2 class="mt-4 text-xl sm:text-2xl md:text-3xl font-extrabold">آخرین مقالات و نکات کاربردی</h2>
                    <p class="mt-3 max-w-xl text-xs sm:text-sm text-slate-500">تجربه‌ها و آموخته‌هایم از طراحی سایت و سئو را اینجا می‌نویسم.</p>
                </div>
                <a href="{{ url('blog') }}" class="group inline-flex shrink-0 items-center justify-center gap-2 self-start rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-xs font-bold text-slate-700 transition hover:border-brand-500 hover:text-brand-600 sm:self-auto">
                    مشاهده همه مقالات
                    <svg class="h-4 w-4 rotate-180 transition-transform duration-300 group-hover:-translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-2 md:mt-10 md:gap-4 lg:grid-cols-3">
                @forelse ($blogs as $blog)
                    @php $isWide = $loop->last && $loop->count % 2 === 1; @endphp
                    <article class="reveal group flex min-w-0 flex-col overflow-hidden rounded-2xl border border-slate-200/90 bg-gradient-to-b from-[#fafbfc] to-[#f3f6f7] p-3 transition duration-300 hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_24px_50px_-32px_rgba(15,23,42,.5)] {{ $isWide ? 'sm:col-span-2 lg:col-span-1' : '' }}"
                             style="transition-delay: {{ 60 + $loop->index * 70 }}ms">
                        <a href="{{ $blog->routeUrl() }}" class="relative block aspect-[16/10] overflow-hidden rounded-xl bg-gradient-to-br from-slate-900 to-brand-700 {{ $isWide ? 'sm:aspect-[16/6] lg:aspect-[16/10]' : '' }}" tabindex="-1" aria-hidden="true">
                            @if ($blog->image)
                                <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}" loading="lazy" decoding="async"
                                     class="h-full w-full object-cover object-top transition-transform duration-500 ease-out group-hover:scale-[1.04]">
                            @else
                                <div class="grid h-full w-full place-items-center bg-gradient-to-br from-slate-900 to-brand-700">
                                    <svg class="h-10 w-10 text-white/20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h7v14H4zM13 5h7v14h-7z"/><path stroke-linecap="round" stroke-linejoin="round" d="M7 9h1M7 13h1M16 9h1M16 13h1"/></svg>
                                </div>
                            @endif
                            <span class="absolute right-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-bold text-brand-600 shadow-sm backdrop-blur">
                                <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                                مقاله
                            </span>
                        </a>

                        <div class="flex flex-1 flex-col px-1.5 pb-1 pt-4">
                            <h3 class="text-sm font-extrabold leading-6 text-slate-900 transition-colors group-hover:text-brand-700">
                                <a href="{{ $blog->routeUrl() }}" class="line-clamp-2">{{ $blog->title }}</a>
                            </h3>
                            <p class="mt-2 line-clamp-2 flex-1 text-[11px] leading-6 text-slate-500 sm:text-xs">
                                {{ \Illuminate\Support\Str::limit(strip_tags($blog->summary ?: $blog->description), 110) }}
                            </p>

                            <div class="mt-4 flex items-center justify-between gap-2 border-t border-slate-200/80 pt-3 text-[10px] text-slate-500 sm:text-[11px]">
                                <time class="inline-flex items-center gap-1.5" datetime="{{ $blog->created_at?->toDateString() }}">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3.5" y="5" width="17" height="16" rx="2.5"/><path stroke-linecap="round" d="M8 3v4M16 3v4M3.5 10h17"/></svg>
                                    {{ jalali_date($blog->created_at) }}
                                </time>
                                <span class="inline-flex items-center gap-1 font-bold text-brand-600 transition-transform duration-300 group-hover:-translate-x-0.5">
                                    مطالعه مقاله
                                    <svg class="h-3 w-3 rotate-180" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </span>
                            </div>
                        </div>
                    </article>
                @empty
                    @foreach ($fallbackBlogs as $blog)
                        @php $isWide = $loop->last && $loop->count % 2 === 1; @endphp
                        <article class="reveal group flex min-w-0 flex-col overflow-hidden rounded-2xl border border-slate-200/90 bg-gradient-to-b from-[#fafbfc] to-[#f3f6f7] p-3 transition duration-300 hover:-translate-y-1 hover:border-brand-500/40 hover:shadow-[0_24px_50px_-32px_rgba(15,23,42,.5)] {{ $isWide ? 'sm:col-span-2 lg:col-span-1' : '' }}"
                                 style="transition-delay: {{ 60 + $loop->index * 70 }}ms">
                            <div class="relative aspect-[16/10] overflow-hidden rounded-xl bg-gradient-to-br {{ $blog['gradient'] }} {{ $isWide ? 'sm:aspect-[16/6] lg:aspect-[16/10]' : '' }}">
                                <div class="grid h-full w-full place-items-center">
                                    <svg class="h-10 w-10 text-white/25" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h7v14H4zM13 5h7v14h-7z"/><path stroke-linecap="round" stroke-linejoin="round" d="M7 9h1M7 13h1M16 9h1M16 13h1"/></svg>
                                </div>
                                <span class="absolute right-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-bold text-brand-600 shadow-sm backdrop-blur">
                                    <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                                    مقاله
                                </span>
                            </div>
                            <div class="flex flex-1 flex-col px-1.5 pb-1 pt-4">
                                <h3 class="text-sm font-extrabold leading-6 text-slate-900">{{ $blog['title'] }}</h3>
                                <div class="mt-4 flex items-center justify-between gap-2 border-t border-slate-200/80 pt-3 text-[10px] text-slate-500 sm:text-[11px]">
                                    <time class="inline-flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3.5" y="5" width="17" height="16" rx="2.5"/><path stroke-linecap="round" d="M8 3v4M16 3v4M3.5 10h17"/></svg>
                                        {{ $blog['date'] }}
                                    </time>
                                    <span class="inline-flex items-center gap-1 font-bold text-brand-600">
                                        مطالعه مقاله
                                        <svg class="h-3 w-3 rotate-180" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                    </span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    {{-- ============ FAQ ============ --}}
    @php
        $faqs = [
            ['q' => 'هزینه طراحی سایت چقدر است؟', 'a' => 'هزینه به نوع سایت، تعداد صفحات، امکانات اختصاصی و میزان سئوی موردنیاز بستگی دارد. بعد از بررسی نیازهای شما، برآورد دقیق هزینه و زمان ارائه می‌شود.'],
            ['q' => 'طراحی سایت چقدر زمان می‌برد؟', 'a' => 'زمان تحویل به پیچیدگی پروژه بستگی دارد و بعد از مشاوره اولیه، یک زمان‌بندی مشخص و توافق‌شده به شما اعلام می‌شود.'],
            ['q' => 'آیا سایت برای سئو بهینه تحویل داده می‌شود؟', 'a' => 'بله. ساختار هدینگ‌ها، سرعت بارگذاری، تگ‌های عنوان و توضیحات، نقشه سایت و ریسپانسیو بودن از ابتدا در طراحی رعایت می‌شود.'],
            ['q' => 'آیا بعد از تحویل پروژه پشتیبانی دارید؟', 'a' => 'بله، پشتیبانی بعد از تحویل شامل رفع مشکلات احتمالی و راهنمایی برای مدیریت سایت است.'],
            ['q' => 'آیا می‌توانم محتوای سایت را خودم مدیریت کنم؟', 'a' => 'بله. سایت همراه با پنل مدیریت تحویل داده می‌شود تا بتوانید مطالب، تصاویر و صفحات را بدون دانش برنامه‌نویسی ویرایش کنید.'],
        ];

        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($f) => [
                '@type' => 'Question',
                'name' => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ], $faqs),
        ];
    @endphp
    <section id="faq" class="pb-12 md:pb-16">
        <div class="max-w-3xl mx-auto px-4">
            <div class="reveal text-center">
                <span class="text-xs text-brand-600">سؤالات متداول</span>
                <h2 class="mt-2 text-lg sm:text-xl font-extrabold">پاسخ به پرسش‌های رایج درباره طراحی سایت و سئو</h2>
            </div>
            <div class="mt-6 md:mt-8 space-y-3">
                @foreach ($faqs as $faq)
                    <details class="reveal group rounded-2xl border border-slate-100 bg-white px-5 py-4 shadow-sm">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-bold text-slate-900">
                            <h3 class="text-sm font-bold">{{ $faq['q'] }}</h3>
                            <span class="text-brand-600 transition group-open:rotate-45 text-lg leading-none">+</span>
                        </summary>
                        <p class="mt-3 text-sm leading-7 text-slate-600">{{ $faq['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    </section>

    {{-- ============ CONTACT ============ --}}
    <section id="contact" class="py-12 md:py-16">
        <div class="max-w-6xl mx-auto px-4">
            <div class="reveal contact-card relative overflow-hidden rounded-[2rem] border border-white/10 shadow-2xl shadow-indigo-950/30 before:pointer-events-none before:absolute before:inset-x-12 before:top-0 before:h-px before:bg-gradient-to-l before:from-transparent before:via-white/40 before:to-transparent">
                {{-- decor --}}
                <div class="contact-grid pointer-events-none absolute inset-0"></div>
                <div class="contact-orb pointer-events-none absolute -top-32 -right-24 h-80 w-80 rounded-full bg-brand-500/40 blur-[100px]"></div>
                <div class="contact-orb contact-orb--slow pointer-events-none absolute -bottom-40 -left-24 h-96 w-96 rounded-full bg-cyan-400/20 blur-[110px]"></div>

                <div class="relative grid gap-8 p-6 sm:p-9 md:p-12 lg:grid-cols-[1.05fr_.95fr] lg:gap-12 lg:items-center">
                    {{-- copy + CTA --}}
                    <div class="min-w-0 text-center lg:text-right">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-[11px] font-bold text-white/90 backdrop-blur">
                            <span class="relative flex h-2 w-2">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                            </span>
                            آماده پذیرش پروژه‌های جدید
                        </span>

                        <h2 class="mt-5 text-2xl font-extrabold leading-snug text-white text-balance sm:text-3xl md:text-[2.35rem]">
                            ایده‌ات را بگو،
                            <span class="block bg-gradient-to-l from-sky-300 via-brand-200 to-white bg-clip-text text-transparent sm:inline-block">با هم می‌سازیمش</span>
                        </h2>
                        <p class="mx-auto mt-4 max-w-md text-sm leading-7 text-white/60 lg:mx-0">
                            برای مشاوره و شروع پروژه کافیست تماس بگیرید؛ معمولاً کمتر از یک روز کاری پاسخ می‌دهم.
                        </p>

                        <div class="mt-7 flex flex-col items-stretch justify-center gap-3 sm:flex-row sm:items-center lg:justify-start">
                            @if ($phone)
                                <a href="tel:{{ $phone }}"
                                   class="group inline-flex items-center justify-center gap-2.5 rounded-2xl bg-white px-6 py-3.5 text-sm font-bold text-[#11132B] shadow-xl shadow-black/25 transition hover:-translate-y-0.5 hover:bg-brand-50 hover:shadow-brand-500/25">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h2.28a1 1 0 01.95.68l1.5 4.5a1 1 0 01-.24 1L8.2 10.7a11 11 0 005.1 5.1l1.52-1.29a1 1 0 011-.24l4.5 1.5a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.6 21 3 14.4 3 6V5z"/>
                                    </svg>
                                    تماس تلفنی
                                </a>
                            @endif
                            @if ($email)
                                <a href="mailto:{{ $email }}"
                                   class="group inline-flex items-center justify-center gap-2.5 rounded-2xl border border-white/20 bg-white/[0.06] px-6 py-3.5 text-sm font-bold text-white backdrop-blur transition hover:-translate-y-0.5 hover:border-white/35 hover:bg-white/[0.12]">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.9 5.27a2 2 0 002.2 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    ارسال ایمیل
                                </a>
                            @endif
                        </div>

                        @if (count($contactSocials))
                            <div class="mt-8 flex flex-col items-center justify-center gap-3 border-t border-white/10 pt-6 sm:flex-row lg:justify-start">
                                <span class="text-[11px] text-white/40">من را در شبکه‌های اجتماعی دنبال کنید</span>
                                <div class="flex gap-2">
                                    @foreach ($contactSocials as $social)
                                        <a href="{{ $social['href'] }}" target="_blank" rel="noopener" title="{{ $social['title'] }}" aria-label="{{ $social['title'] }}"
                                           class="grid h-9 w-9 place-items-center rounded-xl border border-white/10 bg-white/5 text-white/70 transition hover:-translate-y-0.5 hover:border-transparent hover:bg-white hover:text-[#11132B]">
                                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">{!! $social['icon'] !!}</svg>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- contact info --}}
                    <div class="mx-auto w-full min-w-0 max-w-md space-y-3 lg:mx-0 lg:max-w-none">
                        @if ($phone)
                            <a href="tel:{{ $phone }}"
                               class="group flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[0.04] p-4 transition hover:border-white/25 hover:bg-white/[0.09]">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-brand-500 to-indigo-500 text-white shadow-lg shadow-brand-900/50">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h2.28a1 1 0 01.95.68l1.5 4.5a1 1 0 01-.24 1L8.2 10.7a11 11 0 005.1 5.1l1.52-1.29a1 1 0 011-.24l4.5 1.5a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.6 21 3 14.4 3 6V5z"/>
                                    </svg>
                                </span>
                                <span class="min-w-0 flex-1 text-right">
                                    <span class="block text-[11px] text-white/45">شماره تماس</span>
                                    <span class="mt-0.5 block truncate text-sm font-bold text-white" dir="ltr">{{ $phone }}</span>
                                </span>
                                <svg class="h-4 w-4 shrink-0 text-white/25 transition group-hover:-translate-x-0.5 group-hover:text-white/70 rtl:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/>
                                </svg>
                            </a>
                        @endif

                        @if ($email)
                            <a href="mailto:{{ $email }}"
                               class="group flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[0.04] p-4 transition hover:border-white/25 hover:bg-white/[0.09]">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-sky-500 to-cyan-400 text-white shadow-lg shadow-sky-900/50">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.9 5.27a2 2 0 002.2 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </span>
                                <span class="min-w-0 flex-1 text-right">
                                    <span class="block text-[11px] text-white/45">ایمیل</span>
                                    <span class="mt-0.5 block break-words text-sm font-bold text-white" dir="ltr">{{ $email }}</span>
                                </span>
                                <svg class="h-4 w-4 shrink-0 text-white/25 transition group-hover:-translate-x-0.5 group-hover:text-white/70 rtl:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/>
                                </svg>
                            </a>
                        @endif

                        @if ($address)
                            <div class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[0.04] p-4 transition hover:border-white/20 hover:bg-white/[0.07]">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-400 text-white shadow-lg shadow-emerald-900/50">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.25 7-11a7 7 0 10-14 0c0 5.75 7 11 7 11z"/>
                                        <circle cx="12" cy="10" r="2.5"/>
                                    </svg>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-[11px] text-white/45">آدرس</span>
                                    <span class="mt-0.5 block text-sm font-bold leading-6 text-white">{{ $address }}</span>
                                </span>
                            </div>
                        @endif

                        <div class="flex items-center gap-3 rounded-2xl border border-dashed border-white/15 px-4 py-3.5 text-[11px] text-white/50">
                            <svg class="h-4 w-4 shrink-0 text-white/40" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                            </svg>
                            ساعت پاسخگویی: شنبه تا پنجشنبه، ۹ تا ۱۸
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ STRUCTURED DATA ============ --}}
    @php
        $siteUrl = url('/');
        $siteLogo = setting('site_logo') ? asset(setting('site_logo')) : asset('android-chrome-512x512.png');

        $organizationSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            '@id' => $siteUrl . '#organization',
            'name' => 'DevProfile',
            'alternateName' => ['devprofile', 'Dev Profile', 'دیو پروفایل'],
            'url' => $siteUrl,
            'image' => asset('Hero-Mockup.png'),
            'logo' => $siteLogo,
            'description' => 'DevProfile ارائه‌دهنده خدمات طراحی سایت، سئو، توسعه وب و مشاوره فنی با تمرکز بر سرعت، تجربه کاربری و بهینه‌سازی برای موتورهای جستجو.',
            'areaServed' => ['@type' => 'Country', 'name' => 'ایران'],
            'knowsLanguage' => 'fa-IR',
            'priceRange' => '$$',
            'sameAs' => array_values(array_filter([
                setting('social_instagram'),
                setting('social_linkedin'),
                setting('social_github'),
                setting('social_youtube'),
            ])),
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'خدمات DevProfile',
                'itemListElement' => $services->values()->map(fn ($service, $index) => [
                    '@type' => 'Offer',
                    'position' => $index + 1,
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => $service->title,
                        'url' => $service->routeUrl(),
                    ],
                ])->all(),
            ],
        ];

        foreach ([
            'email' => setting('site_email'),
            'telephone' => setting('site_phone'),
            'address' => setting('site_address')
                ? ['@type' => 'PostalAddress', 'streetAddress' => setting('site_address'), 'addressCountry' => 'IR']
                : null,
        ] as $key => $value) {
            if (filled($value)) {
                $organizationSchema[$key] = $value;
            }
        }

        $websiteSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $siteUrl . '#website',
            'url' => $siteUrl,
            'name' => 'DevProfile',
            'alternateName' => 'devprofile',
            'inLanguage' => 'fa-IR',
            'publisher' => ['@id' => $siteUrl . '#organization'],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($organizationSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($websiteSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection
