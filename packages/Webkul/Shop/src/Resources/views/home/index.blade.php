@php
    $channel = core()->getCurrentChannel();
@endphp

<!-- SEO Meta Content -->
@push ('meta')
    <meta
        name="title"
        content="{{ $channel->home_seo['meta_title'] ?? '' }}"
    />

    <meta
        name="description"
        content="{{ $channel->home_seo['meta_description'] ?? '' }}"
    />

    <meta
        name="keywords"
        content="{{ $channel->home_seo['meta_keywords'] ?? '' }}"
    />
@endPush

@push('styles')
    <style>
        html, body {
            background-color: #ffffffff;
        }

        .layout-wrapper {
            position: absolute;
            z-index: 1;
            background-image: url('https://wallpapermural.com/cdn/shop/products/Subtle-Botany_Artwork.jpg?v=1754396666');
            background-size: 200px 200px;
            background-repeat: repeat;
            background-attachment: fixed;
        }

        [x-cloak] {
            display: none;
        }
    </style>
@endpush

@push('scripts')
    <script>
        localStorage.setItem('categories', JSON.stringify(@json($categories)));
    </script>
@endpush

<x-shop::layouts>
    <!-- Page Title -->
    <x-slot:title>
        {{  $channel->home_seo['meta_title'] ?? '' }}
    </x-slot>

    <!-- Loop over the theme customization -->
    @foreach ($customizations as $customization)
        @php ($data = $customization->options) @endphp

        <!-- Static content -->
        @switch ($customization->type)
            @case ($customization::IMAGE_CAROUSEL)
                <!-- Image Carousel -->
                <x-shop::carousel
                    :options="$data"
                    aria-label="{{ trans('shop::app.home.index.image-carousel') }}"
                />

                @break
            @case ($customization::STATIC_CONTENT)
                <!-- push style -->
                @if (! empty($data['css']))
                    @push ('styles')
                        <style>
                            {{ $data['css'] }}
                        </style>
                    @endpush
                @endif

                <!-- render html -->
                @if (! empty($data['html']))
                    {!! $data['html'] !!}
                @endif

                @break
            @case ($customization::CATEGORY_CAROUSEL)
                <!-- Categories carousel -->
                <x-shop::categories.carousel
                    :title="$data['title'] ?? ''"
                    :src="route('shop.api.categories.index', $data['filters'] ?? [])"
                    :navigation-link="route('shop.home.index')"
                    aria-label="{{ trans('shop::app.home.index.categories-carousel') }}"
                />

                @break
            @case ($customization::PRODUCT_CAROUSEL)
                <!-- Product Carousel -->
                <x-shop::products.carousel
                    :title="$data['title'] ?? ''"
                    :src="route('shop.api.products.index', $data['filters'] ?? [])"
                    :navigation-link="route('shop.search.index', $data['filters'] ?? [])"
                    aria-label="{{ trans('shop::app.home.index.product-carousel') }}"
                />

                @break
        @endswitch
    @endforeach

    <!-- FAQ Section -->
    <section id="home-faq" class="w-full px-4 py-12" style="background-image: url('https://img1.picmix.com/output/stamp/normal/3/4/2/7/2187243_fc2f7.gif'); background-position: center; background-size: cover;">
        <div class="max-w-4xl mx-auto bg-[#f6e8ff] rounded-xl p-6 shadow-sm">
            <h2 class="text-center text-2xl font-semibold text-[#5b1b74] mb-6">الأسئلة الشائعة</h2>

            <div class="space-y-3">
                <details class="bg-white rounded-lg p-4 border border-[#e9d9f2]">
                    <summary class="flex justify-between items-center cursor-pointer text-base font-medium text-[#5b1b74]">ما هي أنواع المنتجات التي توفرونها في المتجر؟ <span class="text-[#5b1b74]">+</span></summary>
                    <div class="mt-3 text-sm text-[#111827]">نوفر تشكيلة واسعة من المنتجات تشمل الإلكترونيات، الملابس، المستلزمات المنزلية، وغيرها.</div>
                </details>

                <details class="bg-white rounded-lg p-4 border border-[#e9d9f2]">
                    <summary class="flex justify-between items-center cursor-pointer text-base font-medium text-[#5b1b74]">هل بإمكاني طلب منتج غير متوفر في المتجر؟ <span class="text-[#5b1b74]">+</span></summary>
                    <div class="mt-3 text-sm text-[#111827]">يمكنك التواصل مع خدمة العملاء لطلب منتجات خاصة أو استفسار عن توافرها.</div>
                </details>

                <details class="bg-white rounded-lg p-4 border border-[#e9d9f2]">
                    <summary class="flex justify-between items-center cursor-pointer text-base font-medium text-[#5b1b74]">ما هي طرق الدفع المتاحة؟ <span class="text-[#5b1b74]">+</span></summary>
                    <div class="mt-3 text-sm text-[#111827]">نقبل بطاقات الائتمان، الدفع عند الاستلام (حسب البلد)، وبعض بوابات الدفع الإلكترونية.</div>
                </details>

                <details class="bg-white rounded-lg p-4 border border-[#e9d9f2]">
                    <summary class="flex justify-between items-center cursor-pointer text-base font-medium text-[#5b1b74]">هل تقدمون خدمات الشحن لدول الخليج؟ <span class="text-[#5b1b74]">+</span></summary>
                    <div class="mt-3 text-sm text-[#111827]">نعم، نقدم خدمات شحن لدول الخليج بحسب سياسة الشحن المتاحة لكل منتج.</div>
                </details>

                <details class="bg-white rounded-lg p-4 border border-[#e9d9f2]">
                    <summary class="flex justify-between items-center cursor-pointer text-base font-medium text-[#5b1b74]">كيف يمكنني استرجاع منتج؟ <span class="text-[#5b1b74]">+</span></summary>
                    <div class="mt-3 text-sm text-[#111827]">اطلع على سياسة الاسترجاع داخل صفحة الشروط والأحكام أو تواصل مع الدعم لتقديم طلب استرجاع.</div>
                </details>

                <details class="bg-white rounded-lg p-4 border border-[#e9d9f2]">
                    <summary class="flex justify-between items-center cursor-pointer text-base font-medium text-[#5b1b74]">كيف يمكنني التواصل مع خدمة العملاء؟ <span class="text-[#5b1b74]">+</span></summary>
                    <div class="mt-3 text-sm text-[#111827]">يمكنك التواصل معنا عبر صفحة الاتصال أو رقم الهاتف والبريد الإلكتروني الموجود في تذييل الموقع.</div>
                </details>
            </div>

            <div class="mt-6 rounded-b-lg bg-[#5b1b74] text-white p-4 text-center">
                <p class="text-sm">للمزيد من المساعدة تواصل معنا أو تابعنا على وسائل التواصل الاجتماعي</p>
            </div>
        </div>
    </section>

</x-shop::layouts>
