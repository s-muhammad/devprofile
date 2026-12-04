@php
    $editing = isset($service) && $service;
    $chipsValue = old('chips', $editing ? implode("\n", $service->chips ?? []) : '');
    $featuresValue = old('features', $editing
        ? collect($service->features ?? [])->map(fn ($item) => ($item['title'] ?? '') . ' | ' . ($item['text'] ?? ''))->implode("\n")
        : '');
    $deliverablesValue = old('deliverables', $editing ? implode("\n", $service->deliverables ?? []) : '');
    $processValue = old('process', $editing
        ? collect($service->process ?? [])->map(fn ($item) => ($item['title'] ?? '') . ' | ' . ($item['text'] ?? ''))->implode("\n")
        : '');
    $faqsValue = old('faqs', $editing
        ? collect($service->faqs ?? [])->map(fn ($item) => ($item['q'] ?? '') . ' | ' . ($item['a'] ?? ''))->implode("\n")
        : '');
    $relatedValue = old('related', $editing ? implode(', ', $service->related ?? []) : '');
@endphp

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 md:p-8">
    <div class="w-full max-w-4xl mx-auto">
        <div class="flex items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900 ml-4">{{ $title }}</h2>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 md:p-8">
            <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if (! empty($method))
                    @method($method)
                @endif

                @if ($errors->any())
                    <div class="bg-red-100 border-r-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle ml-2"></i>
                            <span class="font-bold">خطا:</span>
                        </div>
                        <ul class="mt-2 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- اطلاعات اصلی --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="title" class="block text-gray-700 text-sm font-semibold mb-2">عنوان خدمت <span class="text-red-500">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title', $editing ? $service->title : '') }}"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200"
                               placeholder="مثلاً: طراحی سایت" required>
                    </div>

                    <div>
                        <label for="slug" class="block text-gray-700 text-sm font-semibold mb-2">اسلاگ (آدرس صفحه)</label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug', $editing ? $service->slug : '') }}"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200"
                               placeholder="web-design" dir="ltr">
                        <p class="text-xs text-gray-500 mt-1">فقط حروف انگلیسی، عدد و خط تیره. خالی بگذارید تا خودکار ساخته شود.</p>
                    </div>
                </div>

                <div class="mt-6">
                    <label for="tagline" class="block text-gray-700 text-sm font-semibold mb-2">شعار کوتاه</label>
                    <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $editing ? $service->tagline : '') }}"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200"
                           placeholder="سایتی که در نگاه اول اعتماد می‌سازد">
                </div>

                <div class="mt-6">
                    <label for="summary" class="block text-gray-700 text-sm font-semibold mb-2">توضیح کوتاه (کارت صفحه اصلی)</label>
                    <textarea id="summary" name="summary" rows="3"
                              class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200"
                              placeholder="توضیح کوتاه خدمت برای نمایش روی کارت">{{ old('summary', $editing ? $service->summary : '') }}</textarea>
                </div>

                <div class="mt-6">
                    <label for="description" class="block text-gray-700 text-sm font-semibold mb-2">توضیحات کامل</label>
                    <textarea id="description" name="description" rows="7"
                              class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200"
                              placeholder="هر پاراگراف را با یک خط خالی از پاراگراف بعدی جدا کنید.">{{ old('description', $editing ? $service->description : '') }}</textarea>
                </div>

                {{-- سئو --}}
                <div class="mt-8 pt-6 border-t border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">تنظیمات سئو</h3>
                    <div class="space-y-6">
                        <div>
                            <label for="meta_title" class="block text-gray-700 text-sm font-semibold mb-2">عنوان متا</label>
                            <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $editing ? $service->meta_title : '') }}"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200"
                                   placeholder="عنوان صفحه در نتایج گوگل">
                        </div>
                        <div>
                            <label for="meta_description" class="block text-gray-700 text-sm font-semibold mb-2">توضیح متا</label>
                            <textarea id="meta_description" name="meta_description" rows="2"
                                      class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200"
                                      placeholder="توضیح صفحه در نتایج گوگل">{{ old('meta_description', $editing ? $service->meta_description : '') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- محتوای ساختاریافته --}}
                <div class="mt-8 pt-6 border-t border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800 mb-1">محتوای صفحه خدمت</h3>
                    <p class="text-xs text-gray-500 mb-4">هر آیتم را در یک خط جداگانه وارد کنید.</p>

                    <div class="space-y-6">
                        <div>
                            <label for="chips" class="block text-gray-700 text-sm font-semibold mb-2">برچسب‌ها</label>
                            <textarea id="chips" name="chips" rows="2"
                                      class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200"
                                      placeholder="طراحی اختصاصی&#10;سرعت بالا">{{ $chipsValue }}</textarea>
                        </div>

                        <div>
                            <label for="features" class="block text-gray-700 text-sm font-semibold mb-2">ویژگی‌ها</label>
                            <textarea id="features" name="features" rows="5"
                                      class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200"
                                      placeholder="عنوان ویژگی | توضیح ویژگی">{{ $featuresValue }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">قالب هر خط: <code dir="ltr">عنوان | توضیح</code></p>
                        </div>

                        <div>
                            <label for="deliverables" class="block text-gray-700 text-sm font-semibold mb-2">خروجی‌ها</label>
                            <textarea id="deliverables" name="deliverables" rows="4"
                                      class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200"
                                      placeholder="هر خروجی در یک خط">{{ $deliverablesValue }}</textarea>
                        </div>

                        <div>
                            <label for="process" class="block text-gray-700 text-sm font-semibold mb-2">مراحل اجرا</label>
                            <textarea id="process" name="process" rows="5"
                                      class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200"
                                      placeholder="عنوان مرحله | توضیح مرحله">{{ $processValue }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">قالب هر خط: <code dir="ltr">عنوان | توضیح</code></p>
                        </div>

                        <div>
                            <label for="faqs" class="block text-gray-700 text-sm font-semibold mb-2">سؤالات متداول</label>
                            <textarea id="faqs" name="faqs" rows="5"
                                      class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200"
                                      placeholder="سؤال | پاسخ">{{ $faqsValue }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">قالب هر خط: <code dir="ltr">سؤال | پاسخ</code></p>
                        </div>

                        <div>
                            <label for="related" class="block text-gray-700 text-sm font-semibold mb-2">خدمات مرتبط</label>
                            <input type="text" id="related" name="related" value="{{ $relatedValue }}"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200"
                                   placeholder="seo, content-management" dir="ltr">
                            <p class="text-xs text-gray-500 mt-1">اسلاگ خدمات مرتبط را با کاما جدا کنید.</p>
                        </div>
                    </div>
                </div>

                {{-- تصویر و ترتیب --}}
                <div class="mt-8 pt-6 border-t border-gray-100 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="image" class="block text-gray-700 text-sm font-semibold mb-2">تصویر خدمت</label>
                        <div class="flex items-center">
                            <label class="cursor-pointer bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg font-semibold transition-colors duration-200">
                                <span>انتخاب فایل</span>
                                <input type="file" id="image" name="image" class="hidden" accept="image/*">
                            </label>
                            @if ($editing && $service->image)
                                <img src="{{ asset($service->image) }}" alt="{{ $service->title }}" class="mr-4 h-16 w-24 object-contain rounded-md shadow bg-gray-50">
                            @endif
                        </div>
                        @if ($editing && $service->image)
                            <label class="mt-3 inline-flex items-center gap-2 text-xs text-red-600 cursor-pointer">
                                <input type="checkbox" name="remove_image" value="1" class="rounded border-gray-300">
                                حذف تصویر فعلی
                            </label>
                        @endif
                        <p class="text-xs text-gray-500 mt-1">اگر تصویری انتخاب نشود، تصویر پیش‌فرض نمایش داده می‌شود.</p>
                    </div>

                    <div>
                        <label for="sort_order" class="block text-gray-700 text-sm font-semibold mb-2">ترتیب نمایش</label>
                        <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $editing ? $service->sort_order : 0) }}"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200">
                        <p class="text-xs text-gray-500 mt-1">عدد کوچک‌تر زودتر نمایش داده می‌شود.</p>
                    </div>
                </div>

                {{-- وضعیت --}}
                <div class="mt-6">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">وضعیت نمایش در سایت</label>
                    <div class="flex items-center gap-6">
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="is_active" value="1" {{ (string) old('is_active', $editing ? (int) $service->is_active : 1) === '1' ? 'checked' : '' }}
                            class="w-4 h-4 text-green-600 focus:ring-green-500 border-gray-300">
                            <span class="mr-2 text-gray-700">فعال</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="is_active" value="0" {{ (string) old('is_active', $editing ? (int) $service->is_active : 1) === '0' ? 'checked' : '' }}
                            class="w-4 h-4 text-green-600 focus:ring-green-500 border-gray-300">
                            <span class="mr-2 text-gray-700">غیرفعال</span>
                        </label>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">فقط خدمات فعال در صفحه اصلی، صفحه خدمت و سایت‌مپ نمایش داده می‌شوند.</p>
                </div>

                <div class="mt-8 flex justify-between space-x-4 space-x-reverse">
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-8 rounded-full shadow-lg transition-colors duration-200">
                        <i class="fas fa-save ml-2"></i> ذخیره
                    </button>
                    <a href="{{ route('admin.services.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-3 px-8 rounded-full transition-colors duration-200">
                        <i class="fas fa-arrow-right ml-2"></i> انصراف
                    </a>
                </div>
            </form>
        </div>
    </div>
</main>
