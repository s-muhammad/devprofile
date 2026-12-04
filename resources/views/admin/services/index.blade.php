@extends('admin.layout.app')
@section('main')
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 md:p-10">

        @if (session('success'))
            <div class="bg-green-50 border-r-4 border-green-500 text-green-700 p-4 rounded-lg mb-8 shadow-md transition-all duration-300">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-xl ml-3"></i>
                    <p class="font-semibold text-sm">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <div class="flex flex-col gap-4 sm:flex-row sm:justify-between sm:items-center mb-8 pb-4 border-b border-gray-200">
            <h2 class="text-3xl font-extrabold text-gray-800">
                <i class="fas fa-layer-group text-indigo-600 ml-3"></i>
                لیست خدمات
            </h2>
            <a href="{{ route('admin.services.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-indigo-500/50 transition duration-300 transform hover:scale-[1.02] flex items-center gap-2 justify-center">
                <i class="fas fa-plus"></i>
                ایجاد خدمت جدید
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-6 md:p-8 overflow-x-auto">
            <table class="min-w-full text-right divide-y divide-gray-200">
                <thead>
                <tr class="bg-gray-100 text-gray-600 text-sm uppercase font-semibold tracking-wider">
                    <th class="py-4 px-4 rounded-r-xl">#</th>
                    <th class="py-4 px-4">عنوان</th>
                    <th class="py-4 px-4">اسلاگ</th>
                    <th class="py-4 px-4">ترتیب</th>
                    <th class="py-4 px-4 text-center">وضعیت نمایش</th>
                    <th class="py-4 px-4 text-center">تصویر</th>
                    <th class="py-4 px-4 rounded-l-xl text-center">عملیات</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse($services as $service)
                    <tr class="hover:bg-indigo-50/50 transition-colors duration-200">
                        <td class="py-4 px-4 text-gray-500">{{ $services->firstItem() + $loop->index }}</td>
                        <td class="py-4 px-4 font-semibold text-gray-800">
                            {{ $service->title }}
                            @if ($service->summary)
                                <p class="mt-1 text-xs font-normal text-gray-500 max-w-xs">{{ Str::limit($service->summary, 70) }}</p>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-gray-600 text-sm" dir="ltr">{{ $service->slug }}</td>
                        <td class="py-4 px-4 text-gray-600 text-sm">{{ $service->sort_order }}</td>
                        <td class="py-4 px-4 text-center">
                            <form action="{{ route('admin.services.toggleActive', $service) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        title="{{ $service->is_active ? 'غیرفعال کردن نمایش در سایت' : 'فعال کردن نمایش در سایت' }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold transition duration-200
                                        {{ $service->is_active
                                            ? 'bg-green-100 text-green-700 hover:bg-green-200'
                                            : 'bg-gray-200 text-gray-600 hover:bg-gray-300' }}">
                                    <i class="fas {{ $service->is_active ? 'fa-toggle-on' : 'fa-toggle-off' }} text-base"></i>
                                    {{ $service->is_active ? 'فعال' : 'غیرفعال' }}
                                </button>
                            </form>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <img src="{{ $service->imageUrl() }}" alt="{{ $service->title }}" class="w-16 h-12 object-contain rounded-md shadow-sm mx-auto bg-gray-50">
                        </td>
                        <td class="py-4 px-4 text-center">
                            <div class="flex items-center justify-center space-x-3 space-x-reverse">
                                <a href="{{ route('services.show', $service) }}" target="_blank" rel="noopener noreferrer" title="مشاهده در سایت" class="text-gray-600 hover:text-gray-800 p-2 rounded-full hover:bg-gray-100 transition duration-200">
                                    <i class="fas fa-eye text-lg"></i>
                                </a>
                                <a href="{{ route('admin.services.edit', $service) }}" title="ویرایش" class="text-blue-600 hover:text-blue-800 p-2 rounded-full hover:bg-blue-100 transition duration-200">
                                    <i class="fas fa-edit text-lg"></i>
                                </a>
                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('آیا مطمئن هستید که می‌خواهید خدمت {{ $service->title }} را حذف کنید؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="حذف" class="text-red-600 hover:text-red-800 p-2 rounded-full hover:bg-red-100 transition duration-200 focus:outline-none">
                                        <i class="fas fa-trash-alt text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-gray-500 text-lg">
                            <i class="fas fa-tools mb-3 text-3xl text-gray-300"></i>
                            <p>هیچ خدمتی برای نمایش وجود ندارد.</p>
                            <p class="text-sm mt-1">از دکمه بالا برای اضافه کردن اولین خدمت استفاده کنید.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($services, 'links'))
            <div class="mt-8 flex justify-center">
                {{ $services->links() }}
            </div>
        @endif

    </main>
@endsection
