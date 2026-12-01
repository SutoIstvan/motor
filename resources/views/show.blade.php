@extends('layouts.pages')

@section('title', 'Márka Motorcenter - ' .$motor->name)
@section('description', $motor->description)

@section('stylesheet')
<meta property="og:title"              content="{{ $motor->name }}" />
<meta property="og:description"        content="{{ $motor->short_description }}" />
<meta property="og:image"              content="{{ asset( $motor->main_image) }}" />
<meta property="og:type"               content="product" />
<meta property="og:url"                content="{{ route('motor.show', $motor) }}" />

@php
    // schema.org разметка для Google: товар с фото, ценой и брендом + хлебные крошки
    $schemaImages = collect([$motor->main_image])
        ->merge($motor->images->pluck('url'))
        ->filter()
        ->take(10)
        ->map(fn ($path) => asset($path))
        ->values()
        ->all();

    $schemaProduct = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $motor->name,
        'description' => $motor->short_description,
        'image' => $schemaImages,
        'sku' => (string) $motor->id,
        'url' => route('motor.show', $motor),
        'category' => $motor->category?->name,
        'brand' => $motor->brand ? ['@type' => 'Brand', 'name' => $motor->brand->name] : null,
        'productionDate' => $motor->year ? (string) $motor->year : null,
        'additionalProperty' => array_values(array_filter([
            $motor->cylinders_cm3 ? ['@type' => 'PropertyValue', 'name' => 'Hengerűrtartalom', 'value' => $motor->cylinders_cm3, 'unitText' => 'cm3'] : null,
            $motor->performance ? ['@type' => 'PropertyValue', 'name' => 'Teljesítmény', 'value' => $motor->performance, 'unitText' => 'kW'] : null,
            $motor->km !== null ? ['@type' => 'PropertyValue', 'name' => 'Futott km', 'value' => $motor->km, 'unitText' => 'km'] : null,
        ])),
        'offers' => [
            '@type' => 'Offer',
            'price' => (string) (int) $motor->price,
            'priceCurrency' => 'HUF',
            'availability' => 'https://schema.org/InStock',
            'url' => route('motor.show', $motor),
            'seller' => ['@type' => 'Organization', 'name' => 'Márka Motorcenter'],
        ],
    ];
    $schemaProduct = array_filter($schemaProduct, fn ($v) => $v !== null && $v !== []);

    $schemaBreadcrumbs = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => array_values(array_filter([
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Címlap', 'item' => route('index')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Motorok', 'item' => route('motors')],
            $motor->brand ? ['@type' => 'ListItem', 'position' => 3, 'name' => $motor->brand->name, 'item' => route('motors', ['brand_id[]' => $motor->brand->id])] : null,
            ['@type' => 'ListItem', 'position' => $motor->brand ? 4 : 3, 'name' => $motor->name, 'item' => route('motor.show', $motor)],
        ])),
    ];

    $jsonFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG;
@endphp
<script type="application/ld+json">{!! json_encode($schemaProduct, $jsonFlags) !!}</script>
<script type="application/ld+json">{!! json_encode($schemaBreadcrumbs, $jsonFlags) !!}</script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />

    <style>
    .imgc img {
        width: 100%; /* Ширина картинки 100% от родительского контейнера */
        height: 43px; /* Фиксированная высота картинки */
        object-fit: cover; /* Заполнение контейнера, сохраняя пропорции картинки и обрезая лишнее */

        /* @media (max-width: 768px) {
            height: auto;
            max-height: 290px;
        } */

    }

    /* блок «Hasonló motorok» */
    .similar-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        background: #f7f7f7;
        border-radius: 5px;
        border-bottom: 1px solid var(--e-global-color-accent);
        box-shadow: 0px 0px 3px -1px rgb(139 139 139 / 40%);
        color: inherit;
        text-decoration: none;
        overflow: hidden;
        transition: box-shadow 0.2s ease-in-out;
    }
    .similar-card:hover {
        color: inherit;
    }
    .similar-card__img img {
        display: block;
        width: 100%;
        aspect-ratio: 4 / 3;
        height: auto;
        object-fit: cover;
    }
    .similar-card__body {
        padding: 10px 12px 12px;
    }
    .similar-card__title {
        font-weight: 700;
        font-size: 15px;
        line-height: 1.3;
        min-height: 2.6em;
        color: var(--e-global-color-primary);
    }
    .similar-card__price {
        font-family: 'Jost', sans-serif;
        font-size: 18px;
        color: #d74949;
        margin: 4px 0 6px;
    }
    .similar-card__price small {
        font-size: 12px;
        text-decoration: line-through;
        margin-left: 6px;
    }
    .similar-card__meta {
        display: flex;
        flex-wrap: wrap;
        gap: 4px 12px;
        font-size: 13px;
        color: #727272;
    }

    /* Hover zoom (inner zoom): главное фото увеличивается и двигается за курсором */
    .hover-zoom {
        display: block;
        overflow: hidden;
        border-radius: inherit;
    }
    .hover-zoom img {
        display: block;
        width: 100%;
        /* Высота главного фото: пропорция ширина / высота.
           Больше первое число — ниже фото (напр. 16 / 10 ниже, чем 3 / 2; 4 / 3 выше). */
        aspect-ratio: 16 / 11;
        height: auto;
        object-fit: cover;
        transition: transform 0.25s ease-out;
        transform-origin: center center;
        will-change: transform;
    }
    @media (hover: hover) and (pointer: fine) {
        .hover-zoom { cursor: zoom-in; }
        .hover-zoom.is-zooming img {
            transform: scale(1.6);
            transition: transform 0.15s ease-out;
        }
    }

    .play-icon {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    fill: #fff; /* цвет иконки play */
    width: 40px; /* ширина иконки play */
    height: 40px; /* высота иконки play */
}


    </style>

@endsection

@section('content')

<section class="">

    <div class="">

        {{-- @dump($motor) --}}

        <div class="container py-2">

            <div class="p-3 mt-3">
                <!-- Breadcrumb -->
                <nav class="d-flex">
                  <h6 class="mb-0">
                    <a href="{{ route('index') }}" class="" style="color: #666; text-decoration: none;">Címlap</a>
                    <span>/</span>
                    <a href="{{ route('motors') }}" class="" style="color: #666; text-decoration: none;">Motorok</a>
                    <span>/</span>
                    <a href="{{ route('motors', ['category_id[]' => $motor->category->id]) }}" class="" style="color: #666; text-decoration: none;">{{ $motor->category->name }}</a>
                    <span>/</span>
                    <a href="{{ route('motors', ['brand_id[]' => $motor->brand->id]) }}" class="" style="color: #666; text-decoration: none;">{{ $motor->brand->name }}</a>

                  </h6>
                </nav>
            </div>
        </div>

        <section class="">
            <div class="container">
                <div class="row">
                    <aside class="col-lg-6">
                        <div class=" d-flex justify-content-center">
                            <div class="container-fluid mt-2 mb-3">
                                <div class="row no-gutters">
                                    <div class="pr-2">
                                        <div class="rounded-3">
                                            <a href="{{ asset( $motor->main_image) }}" class="glightbox col-sm-12 hover-zoom" data-gallery="gallery1" data-zoomable="true">
                                                <img src="{{ asset( $motor->main_image) }}" alt="{{ $motor->name }}" class="img-fluid"/>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- thumbs-wrap.// -->
                        <div class="container ">
                            <div class="row justify-content-center mb-2">

                                  <!-- Gallery -->
                                {{-- <a href="{{ asset( $motor->main_image) }}" class="glightbox col imgc" data-gallery="gallery1">
                                    <img src="{{ asset( $motor->main_image) }}" alt="image" class="img-fluid"/>
                                </a> --}}
                                @if (!empty($motor->video))
                                    <a style="margin-left: 10px;" href="{{ $motor->video }}" class="glightbox col imgc" data-gallery="gallery1">
                                        <svg class="mb-1" xmlns="http://www.w3.org/2000/svg" height="46" width="40" viewBox="0 0 576 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path fill="#b81e1e" d="M549.7 124.1c-6.3-23.7-24.8-42.3-48.3-48.6C458.8 64 288 64 288 64S117.2 64 74.6 75.5c-23.5 6.3-42 24.9-48.3 48.6-11.4 42.9-11.4 132.3-11.4 132.3s0 89.4 11.4 132.3c6.3 23.7 24.8 41.5 48.3 47.8C117.2 448 288 448 288 448s170.8 0 213.4-11.5c23.5-6.3 42-24.2 48.3-47.8 11.4-42.9 11.4-132.3 11.4-132.3s0-89.4-11.4-132.3zm-317.5 213.5V175.2l142.7 81.2-142.7 81.2z"/></svg>
                                    </a>

                                @endif

                                {{-- @if (!empty($motor->video))
                                    <div class="position-relative glightbox col imgc">
                                        <a href="{{ $motor->video }}" class="glightbox col imgc" data-gallery="gallery1">
                                            <img src="{{ asset( $motor->main_image) }}" alt="image" class="img-fluid"/>
                                        </a>
                                        <svg class="mb-1 play-icon" xmlns="http://www.w3.org/2000/svg" height="32" width="32" viewBox="0 0 448 512">
                                            <path fill="#ff3333" d="M424.4 214.7L72.4 6.6C43.8-10.3 0 6.1 0 47.9V464c0 37.5 40.7 60.1 72.4 41.3l352-208c31.4-18.5 31.5-64.1 0-82.6z"/>
                                        </svg>
                                    </div>
                                @endif --}}



                                {{-- @foreach ($motor->images as $image)
                                    <a href="{{ asset( $image->url) }}" class="glightbox col imgc" data-gallery="gallery1">
                                        <img src="{{ asset( $image->url) }}" alt="image" class="img-fluid"/>
                                    </a>
                                @endforeach --}}

                                @php $counter = 0; $totalImages = count($motor->images); @endphp

                                @foreach ($motor->images as $image)
                                    @php $counter++; @endphp

                                    <a href="{{ asset($image->url) }}" class="glightbox col imgc" data-gallery="gallery1" style=" color: #5f5f5f; text-decoration: none; {{ $counter > 7 ? 'display:none;' : '' }}">
                                        {{-- превью — миниатюра (lazy: скрытые после 7-го не скачиваются), по клику в лайтбоксе — оригинал --}}
                                        <img src="{{ \App\Services\ThumbnailService::url($image->url) }}" alt="{{ $motor->name }} – {{ $counter + 1 }}. kép" class="img-fluid" loading="lazy" decoding="async"/>
                                        @if ($counter == 7)
                                            <div class="mt-2 ms-2">
                                                <small>+ {{ $totalImages - 7 }} </small>
                                            </div>
                                        @endif
                                    </a>
                                @endforeach

                            </div>
                        </div>
                        <!-- gallery-wrap .end// -->
                    </aside>
                    <!-- <main class="col-lg-6" style="margin-left: 13px;"> -->

                    <main class="col-lg-6">
                        <div class="container">
                            <h4 class="title text-dark mt-2">
                               {{ $motor->name }}
                            </h4>
                            <div class="mb-3 mt-3">
                                <span class="h5 text-danger">{{ number_format($motor->price, 0, '.', ' ') }} Ft</span>
                                <span style="color: #666; text-decoration: none;">/ {{ number_format($motor->price / $euro, 0, '.', ' ') }} €</span>

                                @if($motor->discount_price)
                                    <span class="price ms-3" style="text-decoration: line-through; font-size: 14px;">
                                        {{ number_format($motor->discount_price, 0, '.', ' ') }} Ft
                                        <span style="color: #666; text-decoration: none;">/ régi ár</span>
                                    </span>
                                @endif
                            </div>
                            <p>
                                {{ $motor->short_description }}
                            </p>

                            <div class="row">
                                <dt class="col-6">Hengerűrtartalom:</dt>
                                <dd class="col-6">{{ $motor->cylinders_cm3 }} cm3</dd>

                                <dt class="col-6">Munkaütem:</dt>
                                <dd class="col-6">{{ $motor->cylinders }}</dd>

                                <dt class="col-6">Kivitel:</dt>
                                <dd class="col-6">{{ $motor->category->name }}</dd>

                                <dt class="col-6">Évjárat:</dt>
                                <dd class="col-6">{{ $motor->year }} {{ $motor->driver_license }}</dd>
                            </div>

                            <!-- <hr /> -->

                            <div class="row">
                                <dt class="col-6">Futott km:</dt>
                                <dd class="col-6">{{ number_format($motor->km, 0, '', ' ') }}</dd>

                                <dt class="col-6">Teljesítmény:</dt>
                                <dd class="col-6">{{ $motor->performance }} kW ({{ round($motor->performance * 1.36) }} LE)</dd>

                                <dt class="col-6">Állapot:</dt>
                                <dd class="col-6">{{ $motor->condition }}</dd>
                            </div>

                            <div>
                                Amennyiben felkeltette érdeklődését, kérjük lépjen kapcsolatba velünk az alábbi telefonszámon
                                <a href="tel:( {{ $contacts->phone }} )" class="text-decoration-none">
                                    {{ $contacts->phone }}
                                </a>
                                és
                                <a href="mailto:{{ $contacts->email }}"
                                    class="text-decoration-none">{{ $contacts->email }}
                                </a>
                            </div>

                            <div>
                                <br>
                                <!-- <div class="fb-share-button" data-href="http://muka.neeka.org/motor.html" data-layout="" data-size="large">
                                    <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=http%3A%2F%2Fmuka.neeka.org%2Fmotor.html&amp;src=sdkpreparse" class="fb-xfbml-parse-ignore" style="color: #1a1a1a; text-decoration: none;">

                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16">
                                            <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                                        </svg>
                                        Megosztás
                                    </a>
                                </div> -->

                                <!-- <a href="https://www.facebook.com/sharer/sharer.php?u=http://muka.neeka.org/motor.html" class="share-button" target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16">
                                        <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                                    </svg>
                                    Megosztás
                                </a> -->

                                <div>
                                    {{-- <iframe src="https://www.facebook.com/plugins/share_button.php?href=http%3A%2F%2Fmuka.neeka.org%2Fmotor.html&layout&size&width=77&height=20&appId&locale=hu_HU" width="120" height="40" class="fbbutton" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe> --}}

                                    {{-- <a href="https://www.facebook.com/sharer/sharer.php?u=#url" target="_blank">
                                        Share
                                    </a> --}}
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=https://www.markamotor.hu/motor/{{$motor->id}}" class="btn btn-outline-secondary btn-sm mb-2" target="_blank" >
                                        <i class="fa-brands fa-facebook" style="color: blue;"></i>
                                        Facebook
                                    </a>

                                    <a id="viber_share" class="btn btn-outline-secondary btn-sm mb-2">
                                        <i class="fa-brands fa-viber" style="color: rgb(129, 0, 168);"></i>
                                        Viber
                                    </a>

                                    <a id="whatsappShareButton" class="btn btn-outline-secondary btn-sm mb-2" href="#" target="_blank">
                                        {{-- <i class="fab fa-whatsapp-square" style="color: rgb(12, 214, 12);"></i> --}}
                                        <i class="fa-brands fa-whatsapp" style="color: rgb(12, 214, 12);"></i>
                                        WhatsApp
                                    </a>

                                    <a id="copyLinkButton" class="btn btn-outline-secondary btn-sm mb-2">
                                        <i class="fa-regular fa-copy"></i>
                                        link másolása
                                    </a>

                                </div>

                            </div>

                        </div>
                    </main>


                </div>
            </div>

        <div class="container">
            <!-- <hr> -->

            <h4 class="title text-dark d-flex justify-content-center mb-3 mt-5">
                Részletes leírás
            </h4>

            <div class="row gx-4">
                <div class="mb-4">
                    <div class="px-3 py-2 bg-white ">
                            {!! $motor->description !!}
                    </div>
                </div>
            </div>

    </div>

    @if ($similarMotors->isNotEmpty())
        <div class="container mb-5">
            <h4 class="title text-dark d-flex justify-content-center mb-4 mt-4">
                Hasonló motorok
            </h4>

            <div class="row g-3">
                @foreach ($similarMotors as $similar)
                    <div class="col-6 col-lg-3">
                        <a href="{{ route('motor.show', $similar) }}" class="similar-card">
                            <div class="similar-card__img">
                                <img src="{{ \App\Services\ThumbnailService::url($similar->main_image) }}"
                                     alt="{{ $similar->name }}" loading="lazy" decoding="async" width="400" height="300">
                            </div>
                            <div class="similar-card__body">
                                <div class="similar-card__title">{{ $similar->name }}</div>
                                <div class="similar-card__price">
                                    {{ number_format($similar->price, 0, '.', ' ') }} Ft
                                    @if ($similar->discount_price)
                                        <small>{{ number_format($similar->discount_price, 0, '.', ' ') }} Ft</small>
                                    @endif
                                </div>
                                <div class="similar-card__meta">
                                    <span>{{ $similar->year }}</span>
                                    <span>{{ $similar->cylinders_cm3 }} cm<sup>3</sup></span>
                                    <span>{{ number_format($similar->km, 0, '', ' ') }} km</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>


        </div>
    @endif

</section>

@endsection

@section('js')


<script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>

<script type="text/javascript">
    const lightbox = GLightbox({
        touchNavigation: true,
        loop: true,
        autoplayVideos: true,
        closeOnOutsideClick: true,
    });

    // Hover zoom: при наведении фото увеличивается, точка увеличения следует за курсором.
    // Только для мыши (на тач-устройствах остаётся обычное открытие галереи по тапу).
    (function () {
        if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

        document.querySelectorAll('.hover-zoom').forEach(function (box) {
            var img = box.querySelector('img');
            if (!img) return;

            box.addEventListener('mouseenter', function () {
                box.classList.add('is-zooming');
            });
            box.addEventListener('mousemove', function (e) {
                var rect = box.getBoundingClientRect();
                var x = ((e.clientX - rect.left) / rect.width) * 100;
                var y = ((e.clientY - rect.top) / rect.height) * 100;
                img.style.transformOrigin = x + '% ' + y + '%';
            });
            box.addEventListener('mouseleave', function () {
                box.classList.remove('is-zooming');
                img.style.transformOrigin = 'center center';
            });
        });
    })();

    // Copy lynk
    document.getElementById('copyLinkButton').addEventListener('click', function() {
        // Получаем текущий URL страницы
        const pageUrl = window.location.href;
        
        // Создаем временный элемент для копирования текста
        const tempInput = document.createElement('input');
        tempInput.value = pageUrl;
        document.body.appendChild(tempInput);
        
        // Выделяем текст и копируем его в буфер обмена
        tempInput.select();
        tempInput.setSelectionRange(0, 99999); // Для мобильных устройств
        
        // Копируем текст
        document.execCommand('copy');
        
        // Удаляем временный элемент
        document.body.removeChild(tempInput);

        // Отображаем сообщение о копировании
        // alert('Ссылка скопирована в буфер обмена: ' + pageUrl);
    });

    // WhatsApp Share 
    document.getElementById('whatsappShareButton').addEventListener('click', function(event) {
        // Предотвращаем переход по ссылке
        event.preventDefault();

        // Получаем текущий URL страницы
        const pageUrl = window.location.href;

        // Текст сообщения для отправки в WhatsApp
        const message = 'Motor: ' + pageUrl;

        // Ссылка для отправки сообщения в WhatsApp
        const whatsappUrl = 'https://wa.me/?text=' + encodeURIComponent(message);

        // Открываем WhatsApp с текстом сообщения
        window.open(whatsappUrl, '_blank');
    });

</script>

<!-- Viber -->

<script>
    var buttonID = "viber_share";
    var text = "Motor: ";
    document.getElementById(buttonID)
        .setAttribute('href',"viber://forward?text=" + encodeURIComponent(text + " " + window.location.href));
</script>

<!-- Facebook -->
{{-- <div id="fb-root"></div>
<script>(function(d, s, id) {
    var js, fjs = d.getElementsByTagName(s)[0];
    if (d.getElementById(id)) return;
    js = d.createElement(s); js.id = id;
    js.src = "https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v3.0";
    fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));
</script> --}}

<!-- Latest compiled JavaScript -->
{{-- <script src='https://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js'></script> --}}
@endsection

