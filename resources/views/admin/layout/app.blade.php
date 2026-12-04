<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>پنل مدیریت</title>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@100;400;700;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/ckeditor.js'])
    <link rel="stylesheet" href="{{ asset('font/fontawesome-free-7.3.1-web/css/all.min.css') }}">
</head>
<body class="bg-gradient-to-br from-gray-50 to-indigo-50 font-sans text-gray-800">

@php
    $routeName = request()->route()?->getName() ?? '';
    $pageTitle = match (true) {
        $routeName === 'admin.' => 'داشبورد',
        str_starts_with($routeName, 'admin.user.') => 'مدیریت کاربران',
        str_starts_with($routeName, 'admin.comments.') => 'مدیریت نظرات',
        str_starts_with($routeName, 'admin.blog.') => 'مدیریت مقالات',
        str_starts_with($routeName, 'admin.projects.') => 'مدیریت پروژه‌ها',
        str_starts_with($routeName, 'admin.services.') => 'مدیریت خدمات',
        str_starts_with($routeName, 'admin.seo.') => 'ابزارهای سئو',
        str_starts_with($routeName, 'admin.settings.') => 'تنظیمات',
        default => 'پنل مدیریت',
    };
    $adminName = auth()->user()->name ?? 'مدیر';
    $adminEmail = auth()->user()->email ?? '';
@endphp

<div class="flex h-screen antialiased">
    @include('admin.layout.sidebar')

    <div class="flex flex-1 flex-col overflow-hidden">
        {{-- نوار بالا --}}
        <header class="relative z-20 shrink-0 border-b border-slate-200/80 bg-white/90 backdrop-blur">
            <div class="flex items-center justify-between gap-4 px-4 py-3 md:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button id="sidebar-toggle" type="button"
                            class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200 text-slate-600 transition-colors hover:bg-slate-50 hover:text-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 md:hidden">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="min-w-0">
                        <h1 class="truncate text-base font-extrabold text-slate-800 md:text-lg">{{ $pageTitle }}</h1>
                        <p class="truncate text-[11px] text-slate-400">خوش آمدید، {{ $adminName }} 👋</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 transition-all duration-200 hover:border-indigo-200 hover:text-indigo-600 hover:shadow-sm">
                        <i class="fas fa-arrow-up-right-from-square text-[11px]"></i>
                        <span class="hidden sm:inline">مشاهده سایت</span>
                    </a>

                    <div class="relative" id="admin-menu-wrap">
                        <button id="admin-menu-button" type="button" aria-haspopup="true" aria-expanded="false"
                                class="flex items-center gap-2 rounded-xl bg-slate-50 px-2.5 py-1.5 transition-colors hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500/40">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-indigo-500 to-blue-600 text-xs font-bold text-white">
                                {{ mb_substr($adminName, 0, 1) }}
                            </span>
                            <div class="hidden text-right leading-tight sm:block">
                                <p class="text-[11px] font-bold text-slate-700">{{ $adminName }}</p>
                                <p class="text-[10px] text-slate-400">مدیر سایت</p>
                            </div>
                            <i id="admin-menu-chevron" class="fas fa-chevron-down text-[10px] text-slate-400 transition-transform duration-200"></i>
                        </button>

                        <div id="admin-menu"
                             class="absolute left-0 z-30 mt-2 hidden w-56 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl shadow-slate-900/10">
                            <div class="border-b border-slate-100 px-4 py-3">
                                <p class="truncate text-sm font-bold text-slate-800">{{ $adminName }}</p>
                                <p class="truncate text-[11px] text-slate-400" dir="ltr">{{ $adminEmail }}</p>
                            </div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="flex w-full items-center gap-2.5 px-4 py-3 text-right text-sm font-bold text-red-600 transition-colors hover:bg-red-50">
                                    <i class="fas fa-power-off text-xs"></i>
                                    خروج از حساب
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        @yield('main')
    </div>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebar-toggle');

    // باز/بسته کردن سایدبار در موبایل
    if (sidebar && sidebarToggle) {
        sidebarToggle.addEventListener('click', (event) => {
            event.stopPropagation();
            sidebar.classList.toggle('hidden');
        });
    }

    // بستن سایدبار با کلیک بیرون از آن در موبایل
    if (sidebar) {
        document.addEventListener('click', (event) => {
            if (window.innerWidth >= 768) {
                return;
            }

            const isSidebarOpen = !sidebar.classList.contains('hidden');
            const clickedInsideSidebar = sidebar.contains(event.target);
            const clickedOnToggle = sidebarToggle && sidebarToggle.contains(event.target);

            if (isSidebarOpen && !clickedInsideSidebar && !clickedOnToggle) {
                sidebar.classList.add('hidden');
            }
        });
    }

    // دراپ‌داون ادمین در نوار بالا
    const adminMenuButton = document.getElementById('admin-menu-button');
    const adminMenu = document.getElementById('admin-menu');
    const adminMenuChevron = document.getElementById('admin-menu-chevron');

    if (adminMenuButton && adminMenu) {
        const closeAdminMenu = () => {
            adminMenu.classList.add('hidden');
            adminMenuButton.setAttribute('aria-expanded', 'false');
            if (adminMenuChevron) {
                adminMenuChevron.classList.remove('rotate-180');
            }
        };

        adminMenuButton.addEventListener('click', (event) => {
            event.stopPropagation();
            const isOpen = !adminMenu.classList.contains('hidden');
            adminMenu.classList.toggle('hidden');
            adminMenuButton.setAttribute('aria-expanded', String(!isOpen));
            if (adminMenuChevron) {
                adminMenuChevron.classList.toggle('rotate-180');
            }
        });

        document.addEventListener('click', (event) => {
            if (!adminMenu.contains(event.target) && !adminMenuButton.contains(event.target)) {
                closeAdminMenu();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeAdminMenu();
            }
        });
    }
</script>

</body>
</html>
