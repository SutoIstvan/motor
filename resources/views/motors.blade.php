@extends('layouts.pages')

@section('title', 'Márka Motorcenter - Összes motor')
@section('description', 'Vállalkozásunk használt nagy motorokkal, új robogókkal, teljes körű szerviz, műszaki és eredetiség vizsga, biztosítás, átírás lebonyolításával várja ügyfeleit!')

@section('stylesheet')

<link rel="stylesheet" href="assets/css/sidebars.css" />

    <style>
        .form-check-input[type='checkbox']:checked {
            background-color: #ea7575;
            border-color: #ea7575;
        }

        .form-check-input[type='checkbox']:focus {
            outline: none;
            border-color: #ea7575;
            box-shadow: 0 0 5px #ea7575;
        }

        .form-outline input[type='number']:focus {
            outline: none;
            border-color: #ea7575;
            box-shadow: 0 0 5px #ea7575;
        }

        .btn_wrapper_filter .getstarted_btn {
            margin-right: 12px;
            font-size: 16px;
            line-height: 18px;
            padding: 10px 18px;
            text-align: center;
            color: var(--e-global-color-white);
            display: inline-block;
            background-color: #d74949;
            border-radius: 50px;
            transition: all 0.3s ease-in-out;
        }

        .btn_wrapper_filter_reset .getstarted_btn {
            margin-right: 12px;
            font-size: 16px;
            line-height: 18px;
            padding: 10px 18px;
            text-align: center;
            color: var(--e-global-color-white);
            display: inline-block;
            background-color: #ababab;
            border-radius: 50px;
            transition: all 0.3s ease-in-out;
        }

        .btn_wrapper_filter_reset .getstarted_btn:hover {
            margin-right: 12px;
            font-size: 16px;
            line-height: 18px;
            padding: 10px 18px;
            text-align: center;
            color: var(--e-global-color-white);
            display: inline-block;
            background-color: #707070;
            border-radius: 50px;
            transition: all 0.3s ease-in-out;
        }

        .page-link {
            color: #d74949;
        }

        .page-link:focus {
            outline: none;
            border-color: #ea7575 !important;
            box-shadow: 0 0 5px #ea7575 !important;
        }

        .col-12 {
            max-width: 15%;
        }

        .card_box {
            background-color: var(--e-global-color-white);
            position: absolute;
            /* width: 78%; */
            display: inline-block;
            align-items: center;
            padding: 26px 40px 30px;
            /* left: 40px; */
            bottom: -185px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0px 0px 100px 0px rgb(226 228 231);
            border-bottom: 2px solid var(--e-global-color-accent);
        }

        .tile {
            width: 100%;
            /* background: #fff; */
            background: #f7f7f7;

            border-radius: 5px;
            border-bottom: 1px solid var(--e-global-color-accent);
            box-shadow: 0px 0px 3px -1px rgb(139 139 139 / 40%);
            /* box-shadow: 0px 2px 3px -1px rgba(151, 171, 187, 0.7); */
            /* box-shadow: 1px 0px 5px -1px rgba(151, 171, 187, 0.7);  */
            float: left;
            transform-style: preserve-3d;
            /* margin: 10px 5px; */

        }

        .header {
            border-bottom: 1px solid #ebeff2;
            padding: 19px 0;
            text-align: center;
            color: #59687f;
            font-size: 600;
            font-size: 19px;
            position: relative;
        }

        .price {
            font-family: 'Jost', sans-serif;
            font-size: 20px;
            line-height: 30px;

            color: #d74949;
        }

        .card-title {
            /* height: 32px; */
            font-size: 1.3vw;
            font-weight: 700;
            color: var(--e-global-color-primary);
        }

        .banner-img {
            /* padding: 5px 5px 0; */
            padding: 0px 0px 0;
        }

        .banner-img img {
            width: 100%;
            border-radius: 0px;
        }

        .dates {
            /* border: 1px solid #ebeff2; */
            border-radius: 5px;
            /* padding: 20px 0px; */
            margin: 10px 15px !important;
            /* padding: 10px 0px !important;
            margin: 0px 0px !important; */
            font-size: 14px;
            /* color: #5aadef; */
            /* font-weight: 600; */
            overflow: auto;
            /* padding: 0px 10px 0px 10px !important; */
        }

        .dateslist {
            /* border: 1px solid #ebeff2; */
            border-radius: 5px;
            /* padding: 20px 0px;
            margin: 10px 20px; */
            padding: 10px 0px !important;
            margin: 0px 0px !important;
            font-size: 14px;
            /* color: #5aadef; */
            /* font-weight: 600; */
            overflow: auto;
            /* padding: 0px 10px 0px 10px !important; */
        }

        .dates div {
            /* float: left; */
            /* width: 100%; */
            /* text-align: center; */
            position: relative;
        }

        .dates strong,
        .stats strong {
            display: block;
            color: #adb8c2;
            font-size: 11px;
            font-weight: 700;
        }

        .dates span {
            width: 1px;
            height: 40px;
            position: absolute;
            right: 0;
            top: 0;
            background: #ebeff2;
        }

        stats {
            border-top: 1px solid #ebeff2;
            background: #f7f8fa;
            overflow: auto;
            padding: 15px 0;
            font-size: 16px;
            color: #59687f;
            font-weight: 600;
            /* border-radius: 0 0 5px 5px; */
            border-bottom: 0.0625rem solid #dddddd;
        }

        .statslist {
            border-top: 0px solid #f7f7f7 !important;
            background: #f7f7f7 !important;
            overflow: auto;
            padding: 0px 0px !important;
            font-size: 16px;
            color: #59687f;
            font-weight: 600;
            /* border-radius: 0 0 5px 5px; */
            border-bottom: 0 solid #f7f7f7 !important;
        }

        .stats div {
            /* border-right: 1px solid #ebeff2; */
            border-right: 0.0625rem solid #dddddd;
            width: 25% !important;
            float: left;
            text-align: center
        }

        .stats div:nth-of-type(3) {
            border-right: 0.0625rem solid #dddddd !important;
        }
        .stats div:nth-of-type(4) {
            border-right: 0.0625rem solid #dddddd;
            border: none !important;
        }

        div.footer {
            text-align: right;
            position: relative;
            margin: 20px 5px;
        }

        div.footer a.Cbtn {
            padding: 10px 25px;
            background-color: #DADADA;
            color: #666;
            margin: 10px 2px;
            text-transform: uppercase;
            font-weight: bold;
            text-decoration: none;
            border-radius: 3px;
        }

        div.footer a.Cbtn-primary {
            background-color: #5AADF2;
            color: #FFF;
        }

        div.footer a.Cbtn-primary:hover {
            background-color: #7dbef5;
        }

        div.footer a.Cbtn-danger {
            background-color: #fc5a5a;
            color: #FFF;
        }

        div.footer a.Cbtn-danger:hover {
            background-color: #fd7676;
        }

        .our_choose_box_content img {
            width: 70%;
            /* Ширина изображения по умолчанию */
            opacity: 0.5;
        }

        @media (max-width: 768px) {
            .our_choose_box_content img {
                width: 100%;
                /* Ширина изображения для экранов менее 500px */
            }
        }

        @media (max-width: 576px) {
            .our_choose_box_content img {
                width: 130%;
                /* Ширина изображения для экранов менее 500px */
            }
        }

        .new-product-corner {
            position: absolute;
            top: 0px;
            /* Регулируйте верхнее расположение изображения */
            right: 0px;
            /* Регулируйте правое расположение изображения */
            max-width: 20%;
            /* Регулируйте максимальную ширину изображения */
            opacity: 70%;
        }

        .banner-img {
            position: relative;
        }

        .imgc img {
            width: 100%;
            /* Ширина картинки 100% от родительского контейнера */
            height: 200px;
            /* Фиксированная высота картинки */
            object-fit: cover;
            /* Заполнение контейнера, сохраняя пропорции картинки и обрезая лишнее */

            @media (max-width: 768px) {
                height: auto;
                /* object-fit: cover; */
                height: 65vw !important;
                max-height: 290px;
                /* Ограничение высоты до 100% */
            }

        }

        .active>.page-link, .page-link.active {
            z-index: 3;
            color: var(--bs-pagination-active-color);
            background-color: #f76f6f !important;
            border-color: #d74949 !important;
        }

        .select:focus, .select.active, .open>.dropdown-toggle.select {
            background-color: #ffffff !important;
            border-color: #ced4da !important;
            border-radius: 5px !important;
            box-shadow: 0 0 0 0.23rem rgba(254, 167, 167, 0.5) !important;
        }
        .form-select:focus, .select.active, .open>.dropdown-toggle.select {
            background-color: #ffffff !important;
            border-color: #ced4da !important;
            border-radius: 5px !important;
            box-shadow: 0 0 0 0.23rem rgba(254, 167, 167, 0.5) !important;
        }

        /* Grid-карточка: одинаковая высота во всех рядах */
        .motor-card-link {
            display: flex;
            width: 100%;
            text-decoration: none;
            color: inherit;
        }

        .motor-card {
            float: none;
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        .motor-card-body {
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
        }

        /* название — блок высотой 2 строки; длинное не обрезается, а уменьшается шрифт (fitMotorCardTitles) */
        .motor-card-title {
            line-height: 1.3;
            height: 2.6em;
            overflow-wrap: anywhere;
        }

        .motor-card-price {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 8px;
        }

        .motor-card-old-price {
            text-decoration: line-through;
            font-size: 13px;
            white-space: nowrap;
        }

        /* описание — всегда место под 2 строки */
        .motor-card-desc {
            color: #727272;
            font-size: 13px;
            line-height: 1.4;
            min-height: 2.8em;
        }

        .motor-card-desc > div {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            overflow: hidden;
        }

        .motor-card .stats div {
            white-space: nowrap;
        }

        .view-switch {
            align-items: center;
            border: 1px solid #ced4da;
            border-radius: 5px;
            overflow: hidden;
            background: #fff;
        }

        .view-switch-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 38px;
            color: #6c757d;
            text-decoration: none;
            transition: background-color .2s ease-in-out, color .2s ease-in-out;
        }

        .view-switch-btn + .view-switch-btn {
            border-left: 1px solid #ced4da;
        }

        .view-switch-btn:hover {
            color: #d74949;
            background: #f7f7f7;
        }

        .view-switch-btn.active {
            color: #fff;
            background: #d74949;
            pointer-events: none;
        }

        .tilelist {
            width: 100%;
            background: #f7f7f7;
            border-radius: 0px !important;
            border-bottom: 0px solid var(--e-global-color-accent) !important;
            box-shadow: 0px 0px 3px -1px rgb(139 139 139 / 40%);
            float: left;
            transform-style: preserve-3d;
        }

    </style>
@endsection

@section('content')
    <section class="send_message_section" style="padding: 0px 0px 65px 0px;">

        <div class="container py-2">

            <div class="d-none d-lg-block p-3 mt-3">
                <!-- Breadcrumb -->
                <nav class="d-flex justify-content-end">

                    <div class="col-3">
                        {{-- <div class="">
                            <select class="form-select" id="floatingSelectGrid" onchange="changeOrder()">
                                <option selected>Válassza ki a sorrendet</option>
                                <option value="asc">Ár (a legalacsonyabb előbb)</option>
                                <option value="desc">Ár (a legmagasabb először)</option>
                                <option value="name_asc">Név (A-Z)</option>
                                <option value="name_desc">Név (Z-A)</option>
                                <option value="year_asc">Év (a legalacsonyabb előbb)</option>
                                <option value="year_desc">Év (a legmagasabb először)</option>
                            </select>
                        </div> --}}
                        <div class="">
                            <select class="form-select" id="floatingSelectGrid" onchange="changeOrder()">
                                <option value="" {{ $order === '' ? 'selected' : '' }}>Válassza ki a sorrendet</option>
                                <option value="asc" {{ $order === 'asc' ? 'selected' : '' }}>Ár (a legalacsonyabb előbb)</option>
                                <option value="desc" {{ $order === 'desc' ? 'selected' : '' }}>Ár (a legmagasabb először)</option>
                                <option value="name_asc" {{ $order === 'name_asc' ? 'selected' : '' }}>Név (A-Z)</option>
                                <option value="name_desc" {{ $order === 'name_desc' ? 'selected' : '' }}>Név (Z-A)</option>
                                <option value="year_asc" {{ $order === 'year_asc' ? 'selected' : '' }}>Év (a legfiatalabbat előbb)</option>
                                <option value="year_desc" {{ $order === 'year_desc' ? 'selected' : '' }}>Év (a legidősebb először)</option>
                                <option value="cylinders_cm3_asc" {{ $order === 'cylinders_cm3_asc' ? 'selected' : '' }}>cm3 (a legalacsonyabb előbb)</option>
                                <option value="cylinders_cm3_desc" {{ $order === 'cylinders_cm3_desc' ? 'selected' : '' }}>cm3 (a legmagasabb először)</option>
                            </select>
                            {{-- <label for="floatingSelectGrid">Válassza ki a sorrendet</label> --}}
                        </div>

                    </div>
                    <div class="col-1 ms-3 d-none d-md-block">
                        <select class="form-select" id="floatingSelectperPage" onchange="changeperPage()">
                            <option value="24" {{ $perPageOption === '24' ? 'selected' : '' }}>25</option>
                            <option value="48" {{ $perPageOption === '48' ? 'selected' : '' }}>50</option>
                            <option value="99" {{ $perPageOption === '99' ? 'selected' : '' }}>100</option>
                            <option value="all" {{ $perPageOption === 'all' ? 'selected' : '' }}>Összes</option>
                        </select>
                    </div>
                    {{-- <div class="col-1 ms-3">
                        <div class="">
                            <form method="get" action="{{ url()->current() }}">
                                <select class="form-select" name="perPage" id="perPage" onchange="this.form.submit()">
                                    <option value="24" {{ request('perPage') == 24 ? 'selected' : '' }}>25</option>
                                    <option value="48" {{ request('perPage') == 48 ? 'selected' : '' }}>50</option>
                                    <option value="99" {{ request('perPage') == 99 ? 'selected' : '' }}>100</option>
                                    <option value="{{ $motorcount }}" {{ request('perPage') == $motorcount ? 'selected' : '' }}>Összes</option>


                                </select>
                            </form>
                        </div>
                    </div> --}}

                    {{-- <div class="col-1 ms-3 d-none d-md-block">
                        <div class="">
                            <form method="get" action="{{ url()->current() }}">
                                <input type="hidden" name="queryString" value="{{ request()->getQueryString() }}">

                                <select class="form-select" name="view" id="view" onchange="changeOrder()">
                                    <option value="">Nézet</option>
                                    <option value="list" {{ request('view') == 'list' ? 'selected' : '' }}>Lista</option>
                                    <option value="grid" {{ request('view') == 'grid' ? 'selected' : '' }}>Rács</option>
                                </select>
                            </form>
                        </div>
                    </div> --}}

                    {{-- Переключатель вида: обычные ссылки, выбор сохраняется сервером в cookie motors_view (только при согласии на cookie) --}}
                    <div class="ms-3 d-none d-md-flex view-switch" role="group" aria-label="Nézet">
                        <a href="{{ request()->fullUrlWithQuery(['view' => 'grid']) }}"
                           class="view-switch-btn {{ $view === 'grid' ? 'active' : '' }}"
                           title="Rács nézet" aria-label="Rács nézet"
                           @if ($view === 'grid') aria-current="true" @endif>
                            <i class="fa-solid fa-table-cells-large"></i>
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['view' => 'list']) }}"
                           class="view-switch-btn {{ $view === 'list' ? 'active' : '' }}"
                           title="Lista nézet" aria-label="Lista nézet"
                           @if ($view === 'list') aria-current="true" @endif>
                            <i class="fa-solid fa-list"></i>
                        </a>
                    </div>

                    {{-- <h6 class="mb-0">
                        <a href="{{ url()->current() }}?orderBy={{ request('orderBy') == 'asc' ? 'desc' : 'asc' }}" class="small" style="color: #666; text-decoration: none;">
                            Dátum
                        </a>
                        <span>/</span>
                        <a href="{{ url()->current() }}?orderDir={{ request('orderDir') == 'asc' ? 'desc' : 'asc' }}" class="small" style="color: #666; text-decoration: none;">
                            Ár
                        </a>
                    </h6> --}}
                </nav>
                <!-- Breadcrumb -->
            </div>
        </div>

        <div class="conteiner">
            <form action="{{ route('motors') }}" method="GET" id="myForm">
                <div class="d-lg-none conteiner mt-3" >
                    <div class="row mx-1">

                        <div class="col-lg-4 col-md-4 col-xs-12 mb-2 form-floating">
                            <select name="brand_id[]" class="form-select select mb-1" id="brand" aria-label="Large select example">
                                <option  value="">Összes márka</option>

                                {{-- @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach --}}

                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}" @if(request()->has('brand_id') && in_array($brand->id, request()->get('brand_id'))) selected @endif>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach


                            </select>
                            <label for="marka" style="left: 12px;">Márka</label>
                        </div>

                        <div class="col-lg-4 col-md-4 col-xs-12 mb-2 form-floating">
                            {{-- <select name="category_id[]" class="form-select select mb-1" id="marka" aria-label="Large select example">
                                <option value="">Összes kivitel</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select> --}}
                            <select name="category_id[]" class="form-select select mb-1" id="marka" aria-label="Large select example">
                                <option value="">Összes kivitel</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @if(request()->has('category_id') && in_array($category->id, request()->get('category_id'))) selected @endif>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            <label for="marka" style="left: 12px;">Kivitel</label>
                        </div>

                        <div class="col-lg-4 col-md-4 col-xs-12 mb-2 form-floating">
                            <select name="performance" class="form-select select mb-1" id="performance" aria-label="Large select example">
                                <option value="">Összes teljesítmény</option>
                                {{-- <option value="35">A2-es kategória (35 kW-ig)</option> --}}
                                <option value="35" {{ request('performance') == '35' ? 'selected' : '' }}>A2-es kategória (35 kW-ig)</option>

                            </select>
                            <label for="marka" style="left: 12px;">Teljesítmény</label>
                        </div>

                        <div class="btn_wrapper_filter mt-3 mb-4 d-flex justify-content-center">
                            <button type="submit" class="search-btn text-decoration-none getstarted_btn">
                                Keresés
                            </button>
                        </div>
                    </div>
                </div>

            </form>
    </div>
        {{-- <div class="d-lg-none container">
            <div class="row mx-1">
                <div class="col-lg-4 col-md-4 col-xs-12 mb-2 form-floating">
                    <select class="form-select select mb-1" id="marka" aria-label="Large select example">
                        <option value="1">Összes márka</option>
                        <option value="2">Aprilia</option>
                        <option value="3">BMW</option>
                        <option value="4">KTM</option>
                    </select>
                    <label for="marka" style="left: 12px;">Márka</label>
                </div>

                <div class="col-lg-4 col-md-4 col-xs-12 mb-2 form-floating">
                    <select class="form-select select mb-1" id="marka" aria-label="Large select example">
                        <option value="1">Összes kivitel</option>
                        <option value="2">Enduro</option>
                        <option value="3">Sport</option>
                        <option value="4">Naked</option>
                    </select>
                    <label for="marka" style="left: 12px;">Kivitel</label>
                </div>

                <div class="col-lg-4 col-md-4 col-xs-12 mb-2 form-floating">
                    <select class="form-select select mb-1" id="marka" aria-label="Large select example">
                        <option value="1">Nem szükséges</option>
                        <option value="2">A1 kategóriás</option>
                        <option value="2">A2 kategóriás</option>
                        <option value="2">AM kategóriás</option>

                    </select>
                    <label for="marka" style="left: 12px;">Vezetői engedély</label>
                </div>

            </div>
            <div class="btn_wrapper_filter mb-3 d-flex justify-content-center">
                <a class="text-decoration-none getstarted_btn" href="#">
                    Keresés
                </a>
            </div>
        </div> --}}

        <!-- MOTOR SECTION -->
        <div class="container">
            <div class="row">

                <div class="col-lg-3 d-none d-lg-block">

                    <form action="{{ route('motors') }}" method="GET">

                        @if(request()->has('order'))
                            <input type="hidden" name="order" value="{{ request('order') }}">
                        @endif
                        @if(request()->has('perPage'))
                            <input type="hidden" name="perPage" value="{{ request('perPage') }}">
                        @endif
                        @if(request()->has('view'))
                            <input type="hidden" name="view" value="{{ request('view') }}">
                        @endif

                        <div class="flex-shrink-0">

                            <ul class="list-unstyled ps-0">
                                <li class="mb-1">
                                    <div class="btn btn-toggle d-inline-flex align-items-center rounded border-0 "
                                        data-bs-toggle="collapse" data-bs-target="#home-collapse" aria-expanded="true">
                                        Márka
                                    </div>
                                    <div class="collapse show" id="home-collapse">

                                        {{-- @foreach ($brands as $brand)
                                            @if ($brand->motorcycles->count() > 0)
                                                <label class="list-group-item d-flex gap-2 px-4">
                                                    <input name="brands[]" class="form-check-input flex-shrink-0"
                                                        type="checkbox" value="{{ $brand->id }}"
                                                        {{ in_array($brand->id, $selectedBrands) ? 'checked' : '' }}>
                                                    <span class="small mt-1">
                                                        {{ $brand->name }} ({{ $brand->motorcycles->count() }})
                                                    </span>
                                                </label>
                                            @endif
                                        @endforeach --}}
                                        @foreach ($brands as $brand)
                                            @if ($brand->motorcycles_count > 0)
                                                <label class="list-group-item d-flex gap-2 px-4">
                                                    <input name="brand_id[]" class="form-check-input flex-shrink-0" type="checkbox" value="{{ $brand->id }}"
                                                    @if(request()->has('brand_id') && in_array($brand->id, request()->get('brand_id'))) checked @endif>

                                                    {{-- {{ in_array($brand->id, $selectedBrands) ? 'checked' : '' }}> --}}
                                                    <span class="small mt-1">
                                                        {{ $brand->name }} ({{ $brand->motorcycles_count }})
                                                    </span>
                                                </label>
                                            @endif
                                        @endforeach


                                        {{-- @foreach ($brands as $brand)
                                            <label class="list-group-item d-flex gap-2 px-4">
                                                <input name="brands[]" class="form-check-input flex-shrink-0"
                                                    type="checkbox" value="{{ $brand->id }}"
                                                    {{ in_array($brand->id, $selectedBrands) ? 'checked' : '' }}>
                                                <span class="small mt-1">
                                                    {{ $brand->name }} ({{ $brand->motorcycles->count() }})
                                                </span>
                                            </label>
                                        @endforeach --}}

                                    </div>
                                </li>

                                <li class="mb-1">
                                    <div
                                        class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed"
                                        data-bs-toggle="collapse" data-bs-target="#dashboard-collapse" aria-expanded="true">
                                        Kivitel
                                    </div>
                                    <div class="collapse show" id="dashboard-collapse">

                                        @foreach ($categories as $category)
                                            @if ($category->motorcycles_count > 0)
                                                <label class="list-group-item d-flex gap-2 px-4">
                                                    <input name="category_id[]" class="form-check-input flex-shrink-0"
                                                        type="checkbox" value="{{ $category->id }}"
                                                        @if(request()->has('category_id') && in_array($category->id, request()->get('category_id'))) checked @endif>

                                                        {{-- {{ in_array($category->id, $selectedCategories) ? 'checked' : '' }}> --}}
                                                    <span class="small mt-1">
                                                        {{ $category->name }} ({{ $category->motorcycles_count }})
                                                    </span>
                                                </label>
                                            @endif
                                        @endforeach

                                    </div>
                                </li>
                                {{-- <li class="mb-1">
                                    <div
                                        class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed"
                                        data-bs-toggle="collapse" data-bs-target="#orders-collapse" aria-expanded="true">
                                        Vezetői engedély
                                    </div>
                                    <div class="collapse show" id="orders-collapse">

                                        <label class="list-group-item d-flex gap-2 px-4">
                                            <input class="form-check-input flex-shrink-0" type="checkbox" value="">
                                            <span class="small mt-1">
                                                Szükséges
                                            </span>
                                        </label>

                                        <label class="list-group-item d-flex gap-2 px-4">
                                            <input class="form-check-input flex-shrink-0" type="checkbox" value="">
                                            <span class="small mt-1">
                                                Nem szükséges
                                            </span>
                                        </label>

                                    </div>
                                </li> --}}
                                <!-- <li class="border-top my-3"></li> -->

                                {{-- Price --}}

                                <li class="mb-1">

                                    <div class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#account-collapse" aria-expanded="true">
                                        Szürök
                                    </div>


                                    {{-- <label class="list-group-item d-flex gap-2 px-4">
                                        <input class="form-check-input flex-shrink-0" type="checkbox" value="">
                                        <span class="small mt-1">
                                            A2-es kategória (35 kW-ig)
                                        </span>
                                    </label> --}}
                                    {{-- <label class="list-group-item d-flex gap-2 px-4 mt-1">
                                        <input class="form-check-input flex-shrink-0" type="checkbox" value="35" name="performance"
                                        @if(request()->has('performance') && request()->get('performance') === '35') checked @endif
                                        >
                                        <span class="small mt-1">
                                            A2-es kategória (35 kW-ig)
                                        </span>
                                    </label>
                                    <label class="list-group-item d-flex gap-2 px-4">
                                        <input class="form-check-input flex-shrink-0" type="checkbox" value="yes" name="discount_price"
                                        @if(request()->has('discount_price') && request()->get('discount_price') === 'yes') checked @endif
                                        >
                                        <span class="small mt-1">
                                            Akciós motorok
                                        </span>
                                    </label> --}}
                                    <li class=" ms-3 me-3"></li>
                                    <div class="collapse show" id="account-collapse">
                                        <label class="list-group-item d-flex gap-2 px-4 mt-1">
                                            <input class="form-check-input flex-shrink-0" type="checkbox" value="11" name="performance11"
                                            @if(request()->has('performance11') && request()->get('performance11') === '11') checked @endif
                                            >
                                            <span class="small mt-1">
                                                A1-es kategória (11 kW-ig)
                                            </span>
                                        </label>
                                        <label class="list-group-item d-flex gap-2 px-4 mt-1">
                                            <input class="form-check-input flex-shrink-0" type="checkbox" value="35" name="performance"
                                            @if(request()->has('performance') && request()->get('performance') === '35') checked @endif
                                            >
                                            <span class="small mt-1">
                                                A2-es kategória (35 kW-ig)
                                            </span>
                                        </label>
                                        <label class="list-group-item d-flex gap-2 px-4">
                                            <input class="form-check-input flex-shrink-0" type="checkbox" value="yes" name="discount_price"
                                            @if(request()->has('discount_price') && request()->get('discount_price') === 'yes') checked @endif
                                            >
                                            <span class="small mt-1">
                                                Akciós motorok
                                            </span>
                                        </label>
                                        <label class="list-group-item d-flex gap-2 px-4 mt-1">
                                            <input class="form-check-input flex-shrink-0" type="checkbox" value="35" name="performancem"
                                            @if(request()->has('performancem') && request()->get('performancem') === '35') checked @endif
                                            >
                                            <span class="small mt-1">
                                                Moped (50 cm<sup>3</sup>-ig)
                                            </span>
                                        </label>
                                        <li class="border-top mt-3 ms-3 me-3"></li>
                                    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                                        <div class="row px-4 mt-2">
                                            {{-- <input type="range" id="priceRange" min="0" max="1000000" value="500000" step="1000">
                                            <input type="text" id="priceDisplay" readonly> --}}

                                            <div class="mb-1">Ár forintban</div>

                                            <div class="col-6">

                                                {{-- <select class="form-select " aria-label=".form-select-sm example">
                                                    <option selected>{{ $priceFrom }} ft</option>
                                                    <option value="1">1 000 000 ft</option>
                                                    <option value="2">2 000 000 ft</option>
                                                    <option value="3">3 000 000 ft</option>
                                                </select> --}}

                                            <div class="form-outline">
                                                <input type="" id="typeNumber" class="form-control"
                                                name="price_from"
                                                value="{{ request()->has('price_from') ? request('price_from') : '' }}">
                                                {{-- value="{{ request()->has('price_from') ? request('price_from') : $priceFrom }}"> --}}
                                                {{-- <input type="" id="typeNumber" class="form-control" value="{{ $priceFrom }}"> --}}
                                                {{-- <input type="number" id="typeNumber" class="form-control" value="{{ $priceFrom }}"> --}}

                                                {{-- <label class="form-label" for="typeNumber" style="margin-left: 0px;">$0</label> --}}
                                            <div class="form-notch"><div class="form-notch-leading" style="width: 9px;"></div><div class="form-notch-middle" style="width: 22.4px;"></div><div class="form-notch-trailing"></div></div></div>
                                            <p class="mb-0 ms-1 small">
                                                tól
                                            </p>
                                            </div>
                                            <div class="col-6">
                                                {{-- <select class="form-select " aria-label=".form-select-sm example">
                                                    <option selected>1 000 000 ft</option>
                                                    <option value="1">2 000 000 ft</option>
                                                    <option value="2">3 000 000 ft</option>
                                                    <option value="3">{{ $priceTo }} ft</option>
                                                </select> --}}
                                            <div class="form-outline">
                                                <input type="" id="typeNumber" class="form-control"
                                                name="price_to"
                                                value="{{ request()->has('price_to') ? request('price_to') : '' }}">
                                                {{-- value="{{ request()->has('price_to') ? request('price_to') : $priceTo }}"> --}}
                                                {{-- <label class="form-label" for="typeNumber" style="margin-left: 0px;">$1,0000</label> --}}
                                            <div class="form-notch"><div class="form-notch-leading" style="width: 9px;"></div><div class="form-notch-middle" style="width: 54.4px;"></div><div class="form-notch-trailing"></div></div></div>
                                            <p class="mb-0 ms-1 small">
                                                ig
                                            </p>
                                            </div>
                                        </div>
                                    </ul>

                                    <li class="border-top mt-1 ms-3 me-3"></li>

                                    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                                        <div class="row px-4 mt-2">
                                            <div class="mb-2">Évjarat</div>
                                            <div class="col-6">

                                            <div class="form-outline">
                                                <input type="number" id="typeNumber" class="form-control"
                                                name="year_from"
                                                value="{{ request()->has('year_from') ? request('year_from') : '' }}">
                                                {{-- value="{{ request()->has('year_from') ? request('year_from') : $yearFrom }}"> --}}

                                                {{-- <label class="form-label" for="typeNumber" style="margin-left: 0px;">2007</label> --}}
                                            <div class="form-notch"><div class="form-notch-leading" style="width: 9px;"></div><div class="form-notch-middle" style="width: 22.4px;"></div><div class="form-notch-trailing"></div></div></div>
                                            <p class="mb-0 ms-1 small">
                                                tól
                                            </p>
                                            </div>
                                            <div class="col-6">

                                            <div class="form-outline">
                                                <input type="number" id="typeNumber" class="form-control"
                                                name="year_to"
                                                value="{{ request()->has('year_to') ? request('year_to') : '' }}">
                                                {{-- value="{{ request()->has('year_to') ? request('year_to') : $yearTo }}"> --}}
                                                {{-- <label class="form-label" for="typeNumber" style="margin-left: 0px;">2021</label> --}}
                                            <div class="form-notch"><div class="form-notch-leading" style="width: 9px;"></div><div class="form-notch-middle" style="width: 54.4px;"></div><div class="form-notch-trailing"></div></div></div>
                                            <p class="mb-0 ms-1 small">
                                                ig
                                            </p>
                                            </div>
                                        </div>
                                    </ul>

                                    <li class="border-top mt-1 ms-3 me-3"></li>

                                    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                                        <div class="row px-4 mt-2">
                                            <div class="mb-2">Hengerűrtartalom cm3</div>
                                            <div class="col-6">

                                            <div class="form-outline">
                                                <input type="number" id="typeNumber" class="form-control"
                                                name="cm3_from"
                                                value="{{ request()->has('cm3_from') ? request('cm3_from') : '' }}">
                                                {{-- value="{{ request()->has('cm3_from') ? request('cm3_from') : $cm3From }}"> --}}
                                                {{-- <label class="form-label" for="typeNumber" style="margin-left: 0px;">2007</label> --}}
                                            <div class="form-notch"><div class="form-notch-leading" style="width: 9px;"></div><div class="form-notch-middle" style="width: 22.4px;"></div><div class="form-notch-trailing"></div></div></div>
                                            <p class="mb-0 ms-1 small">
                                                tól
                                            </p>
                                            </div>
                                            <div class="col-6">

                                            <div class="form-outline">
                                                <input type="number" id="typeNumber" class="form-control"
                                                name="cm3_to"
                                                value="{{ request()->has('cm3_to') ? request('cm3_to') : '' }}">
                                                {{-- value="{{ request()->has('cm3_to') ? request('cm3_to') : $cm3To }}"> --}}

                                                {{-- <label class="form-label" for="typeNumber" style="margin-left: 0px;">2021</label> --}}
                                            <div class="form-notch"><div class="form-notch-leading" style="width: 9px;"></div><div class="form-notch-middle" style="width: 54.4px;"></div><div class="form-notch-trailing"></div></div></div>
                                            <p class="mb-0 ms-1 small">
                                                ig
                                            </p>
                                            </div>
                                        </div>
                                    </ul>

                                    </div>
                                </li>
                            </ul>
                        </div>

                        <div class="btn_wrapper_filter mt-4 d-flex justify-content-center">
                            <button type="submit" class="search-btn text-decoration-none getstarted_btn">
                                Keresés
                            </button>
                        </div>
                        <div class="btn_wrapper_filter_reset mt-3 d-flex justify-content-center">
                            <a class="text-decoration-none getstarted_btn" href="{{ route('motors') }}">Szűrők törlése</a>
                        </div>

                    </form>

                </div>

                <div class="col-lg-9">
                    {{-- удалить контейнер для мобильного для уменьшения отсупов --}}
                    <div class="container p-xs-0">
                        <div class="row">
                            @include('layouts.card')
                        </div>
                    </div>

                    <div class="d-flex justify-content-center pb-3 mt-3">
                        {{-- {{ $motors->links() }} --}}
                        {{ $motors->appends(request()->query())->links() }}

                    </div>

                    {{-- «сохранённый поиск»: подписка на новые мотоциклы с текущими фильтрами --}}
                    <div class="px-2">
                        @include('partials.newsletter.catalog')
                    </div>

                    {{-- <div class="d-flex justify-content-center mb-4 mt-3">
                        <nav aria-label="Page navigation example">
                            <ul class="pagination">
                                <li class="page-item">
                                    <a class="page-link" href="#" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                                <li class="page-item"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                <li class="page-item">
                                    <a class="page-link" href="#" aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div> --}}

    </section>

    <script>
        // Отримуємо елементи ползунка та інпуту
// const priceRange = document.getElementById('priceRange');
// const priceDisplay = document.getElementById('priceDisplay');

// // Оновлення ціни на сторінці при переміщенні ползунка
// priceRange.addEventListener('input', function() {
//     priceDisplay.value = formatPrice(this.value);
// });

// // Функція для форматування ціни
// function formatPrice(price) {
//     return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
// }

// // Ініціалізація значення
// priceDisplay.value = formatPrice(priceRange.value);


        // Названия в grid-карточках: высота блока фиксирована (2 строки базового шрифта).
        // Подбираем размер шрифта, при котором помещается самое длинное название,
        // и ставим его ВСЕМ названиям — чтобы шрифт был одинаковый во всех карточках.
        (function () {
            var MIN_SCALE = 0.55;

            function setSize(el, size) {
                // !important — в mediaqueries.css размер .card-title задан с !important
                el.style.setProperty('font-size', size + 'px', 'important');
            }

            function fitMotorCardTitles() {
                var titles = document.querySelectorAll('.motor-card-title');
                if (!titles.length) {
                    return;
                }

                titles.forEach(function (el) {
                    el.style.fontSize = '';
                    el.style.height = '';
                });

                var cs = getComputedStyle(titles[0]);
                var baseSize = parseFloat(cs.fontSize);
                var minSize = baseSize * MIN_SCALE;
                var size = baseSize;

                // фиксируем высоту в px, иначе она уменьшалась бы вместе со шрифтом (2.6em)
                titles.forEach(function (el) {
                    el.style.height = cs.height;
                });

                // общий размер = наименьший из нужных; уже подобранный размер переиспользуем для следующих
                titles.forEach(function (el) {
                    setSize(el, size);
                    while (el.scrollHeight > el.clientHeight + 1 && size > minSize) {
                        size -= 0.5;
                        setSize(el, size);
                    }
                });

                titles.forEach(function (el) {
                    setSize(el, size);
                });
            }

            fitMotorCardTitles();

            // после загрузки веб-шрифтов ширина текста меняется
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(fitMotorCardTitles);
            }

            var resizeTimer;
            window.addEventListener('resize', function () {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(fitMotorCardTitles, 150);
            });
        })();

        // смена сортировки/количества: сервер сохранит выбор в cookie (при согласии), страница — с первой
        function setListingParam(name, value) {
            var urlParams = new URLSearchParams(window.location.search);
            urlParams.set(name, value);
            urlParams.delete('page');
            window.location.search = urlParams.toString();
        }

        function changeOrder() {
            setListingParam('order', document.getElementById('floatingSelectGrid').value);
        }

        function changeperPage() {
            setListingParam('perPage', document.getElementById('floatingSelectperPage').value);
        }

        // настройки выбраны до согласия на cookie — запоминаем их сразу после нажатия «Elfogadom»
        document.addEventListener('cookieconsent:change', function (e) {
            if (e.detail.value !== 'accepted' || !window.CookieConsent) {
                return;
            }

            @php
                // значения по умолчанию не сохраняем
                $currentListingPrefs = [
                    \App\Support\CookieConsent::MOTORS_VIEW => $view === 'grid' ? null : $view,
                    \App\Support\CookieConsent::MOTORS_ORDER => $order === '' ? null : $order,
                    \App\Support\CookieConsent::MOTORS_PER_PAGE => $perPageOption === '24' ? null : $perPageOption,
                ];
            @endphp
            var current = @json($currentListingPrefs);

            Object.keys(current).forEach(function (name) {
                if (current[name] !== null) {
                    window.CookieConsent.setOptional(name, current[name]);
                }
            });
        });

        document.getElementById('myForm').addEventListener('submit', function(event) {
            var categorySelect = document.getElementById('marka');
            var performanceSelect = document.getElementById('performance');
            var brandSelect = document.getElementById('brand');


            if (brandSelect.value === '') {
                brandSelect.removeAttribute('name');
            }
            if (categorySelect.value === '') {
                categorySelect.removeAttribute('name');
            }

            if (performanceSelect.value === '') {
                performanceSelect.removeAttribute('name');
            }
        });
    </script>

@endsection
