<aside id="sidebar"
       class="fixed inset-y-0 right-0 z-50 hidden w-72 flex-col border-l border-slate-800/70 bg-slate-900 text-slate-300 shadow-2xl transition-all duration-300 ease-in-out md:relative md:flex">

    {{-- برند --}}
    <div class="flex shrink-0 items-center gap-3 border-b border-white/10 px-5 py-4">
        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-indigo-500 to-blue-600 shadow-lg shadow-indigo-900/40">
            <i class="fas fa-cube text-lg text-white"></i>
        </span>
        <div class="min-w-0">
            <a href="{{ url('/') }}" target="_blank"
               class="block truncate text-base font-extrabold text-white transition-colors hover:text-indigo-200">
                {{ setting('site_title') }}
            </a>
            <span class="text-[10px] font-medium tracking-wide text-slate-400">پنل مدیریت</span>
        </div>
    </div>

    {{-- منو --}}
    <nav class="flex-1 px-3 py-3">
        @php
            $primaryLinks = [
                'admin.' => ['label' => 'داشبورد', 'icon' => 'fas fa-chart-line'],
                'admin.user.index' => ['label' => 'کاربران', 'icon' => 'fas fa-users', 'match' => 'admin.user.*'],
                'admin.comments.index' => ['label' => 'نظرات', 'icon' => 'fas fa-comments', 'match' => 'admin.comments.*'],
                'admin.blog.index' => ['label' => 'مقالات', 'icon' => 'fas fa-newspaper', 'match' => 'admin.blog.*'],
                'admin.projects.index' => ['label' => 'پروژه‌ها', 'icon' => 'fas fa-handshake', 'match' => 'admin.projects.*'],
                'admin.services.index' => ['label' => 'خدمات', 'icon' => 'fas fa-layer-group', 'match' => 'admin.services.*'],
            ];

            $secondaryLinks = [
                'admin.seo.keywords.index' => ['label' => 'سئو', 'icon' => 'fas fa-search', 'match' => 'admin.seo.*'],
                'admin.settings.index' => ['label' => 'تنظیمات', 'icon' => 'fas fa-cog', 'match' => 'admin.settings.*'],
            ];
        @endphp

        <p class="px-3 pb-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">منوی اصلی</p>
        <div class="space-y-0.5">
            @foreach($primaryLinks as $route => $data)
                @php
                    $isActive = request()->routeIs($route)
                        || (isset($data['match']) && request()->routeIs($data['match']));
                @endphp
                <a href="{{ route($route) }}"
                   class="group relative flex items-center gap-3 rounded-xl px-3 py-2 text-[13px] font-medium transition-all duration-200
                          {{ $isActive
                             ? 'bg-gradient-to-l from-indigo-500/25 to-blue-500/5 text-white'
                             : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    @if($isActive)
                        <span class="absolute right-0 top-1/2 h-6 w-1 -translate-y-1/2 rounded-full bg-indigo-400"></span>
                    @endif
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg transition-transform duration-200 group-hover:scale-105
                                 {{ $isActive ? 'bg-indigo-500/25 text-indigo-200' : 'bg-white/5 text-slate-400 group-hover:text-indigo-300' }}">
                        <i class="{{ $data['icon'] }} text-sm"></i>
                    </span>
                    <span class="truncate">{{ $data['label'] }}</span>
                </a>
            @endforeach
        </div>

        <p class="mt-5 px-3 pb-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">ابزارها</p>
        <div class="space-y-0.5">
            @foreach($secondaryLinks as $route => $data)
                @php
                    $isActive = request()->routeIs($route)
                        || (isset($data['match']) && request()->routeIs($data['match']));
                @endphp
                <a href="{{ route($route) }}"
                   class="group relative flex items-center gap-3 rounded-xl px-3 py-2 text-[13px] font-medium transition-all duration-200
                          {{ $isActive
                             ? 'bg-gradient-to-l from-indigo-500/25 to-blue-500/5 text-white'
                             : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    @if($isActive)
                        <span class="absolute right-0 top-1/2 h-6 w-1 -translate-y-1/2 rounded-full bg-indigo-400"></span>
                    @endif
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg transition-transform duration-200 group-hover:scale-105
                                 {{ $isActive ? 'bg-indigo-500/25 text-indigo-200' : 'bg-white/5 text-slate-400 group-hover:text-indigo-300' }}">
                        <i class="{{ $data['icon'] }} text-sm"></i>
                    </span>
                    <span class="truncate">{{ $data['label'] }}</span>
                </a>
            @endforeach

            <a href="{{ route('sitemap') }}" target="_blank" rel="noopener noreferrer"
               class="group flex items-center gap-3 rounded-xl px-3 py-2 text-[13px] font-medium text-slate-400 transition-all duration-200 hover:bg-white/5 hover:text-white">
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white/5 text-slate-400 transition-transform duration-200 group-hover:scale-105 group-hover:text-indigo-300">
                    <i class="fas fa-sitemap text-sm"></i>
                </span>
                <span class="truncate">مشاهده سایت‌مپ</span>
                <i class="fas fa-arrow-up-right-from-square mr-auto text-[10px] text-slate-500"></i>
            </a>
        </div>
    </nav>

</aside>
