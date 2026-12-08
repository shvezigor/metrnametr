@extends('client.layouts.main')
@section('content')

    <section class="item-cont">

        @include('client.shared.breadcrumb', ['breadcrumbs' => $breadcrumbs ?? []])

        <div class="container">
            <div class="row">

                <div class="col-xs-12 col-md-6">
                    <ul class="dot-slider owl-carousel owl-theme">

                        @foreach($product->images as $image)
                            <li class=""
                                data-dot="<div><img src='{{ $image->location }}' alt='{{ $product->title }}'></div><span>{{ $product->title }}</span>">
                                <a href="{{ $image->location }}" data-fancybox="group" data-fancybox
                                   data-caption="{{ $product->title }}" class="img-box">
                                    <img src="{{ $image->location }}" alt="{{ $product->title }}" title="{{ $product->title }}" loading="lazy">
                                </a>
                            </li>
                        @endforeach

                    </ul>
                </div>

                <div class="col-xs-12 col-md-6 main-content">

                    <h1>{{ $product->title }}</h1>

                    <p class="product-intro">Підберемо комплектацію, покриття та розмір під ваш об’єкт. Можна замовити консультацію або уточнити ціну перед покупкою.</p>

                    <div class="product-page-badges">
                        @if($productKind === \App\Support\ProductPresentation::ENTRY)
                            <span>ДСТУ</span>
                        @endif
                        <span>Гарантія</span>
                        <span>Виробник</span>
                        <span>Доставка</span>
                    </div>

                    <div class="feature-list">
                        {!! $product->text !!}
                    </div>

                    <div class="row product-cta-row">
                        <div class="col-xs-6 product-price">
                            <span class="product-price">{{ $product->price_text }}</span>
                        </div>
                        <div class="col-xs-6 text-right product-cta-buttons">
                            <button
                                class="yellow-btn blue-hover"
                                data-toggle="modal"
                                data-target="#order-form"
                                data-id="{{$product->id}}"
                            >
                                Запитати ціну
                            </button>
                            <button
                                class="blue-btn"
                                data-toggle="modal"
                                data-target="#order-form"
                                data-id="{{$product->id}}"
                            >
                                Отримати консультацію
                            </button>
                        </div>
                    </div>

                    @if($productKind === \App\Support\ProductPresentation::ENTRY)
                        <div class="ps-box">
                            <p>
                                Використання дверей з МДФ накладками на вулиці, тільки при наявності накриття над дверима і
                                виключення попадання опадів.
                            </p>
                        </div>
                    @endif

                    @if(!empty($extra))
                        <div class="product-seo-block">
                            <div class="product-decision-grid">
                                <div class="product-decision-card">
                                    <h2>Кому підходить</h2>
                                    <p>{{ $extra['audience'] }}</p>
                                </div>

                                <div class="product-decision-card">
                                    <h2>Переваги моделі</h2>
                                    <ul>
                                        @foreach($extra['benefits'] as $benefit)
                                            <li>{{ $benefit }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                            @if(!empty(array_filter($extra['specs'])))
                                <h2>Технічні характеристики</h2>
                                <table class="table table-bordered product-spec-table">
                                    <tbody>
                                        @foreach($extra['specs'] as $name => $value)
                                            @if(!empty($value))
                                                <tr>
                                                    <th>{{ $name }}</th>
                                                    <td>{{ $value }}</td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif

                            @if($productKind === \App\Support\ProductPresentation::INTERIOR)
                                <h2>Рекомендовані статті</h2>
                                <ul>
                                    <li><a href="{{ route('knowledge.show', ['slug' => 'yak-vybraty-mizhkimnatni-dveri-dlia-kvartyry']) }}">Як вибрати міжкімнатні двері для квартири</a></li>
                                </ul>
                            @elseif($productKind === \App\Support\ProductPresentation::ENTRY)
                                <h2>Рекомендовані статті</h2>
                                <ul>
                                    <li><a href="{{ route('knowledge.show', ['slug' => 'yak-vybraty-vkhidni-dveri-dlia-kvartyry']) }}">Як вибрати вхідні двері для квартири</a></li>
                                    <li><a href="{{ route('knowledge.show', ['slug' => 'yaka-tovshchyna-metalu-u-dveriakh']) }}">Яка товщина металу має бути у вхідних дверях</a></li>
                                    <li><a href="{{ route('knowledge.show', ['slug' => 'montazh-vkhidnykh-dverei']) }}">Як проходить монтаж вхідних дверей</a></li>
                                </ul>
                            @endif
                        </div>
                    @endif

                </div>

                <div class="clearfix"></div>

            </div>
        </div>

    </section>

    @if($list && count($list) > 0)
        <section class="wrap-popular">
            <div class="container">

                <div class="row">
                    <div class="col-xs-12">
                        <div class="small-title black">Популярні товари</div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xs-12 wrap-grid">

                        @foreach($list as $item)
                            <div class="grid-items">
                                <div class="inner-wrap">
                                    <div class="bg-wrap">

                                        @if($item->label !== 0)
                                            <div
                                                class="label-box {{ $item->label_class }}">{{ $item->label_text }}</div>
                                        @endif

                                        <div class="social-box">
                                            <span>Поділитись</span> <i class="fa fa-share-alt" aria-hidden="true"></i>
                                            <ul>
                                                <li><a href="{{ $item->facebook_share_link }}" target="_blank"><i
                                                            class="fa fa-facebook-f"></i></a></li>
                                                <li><a href="{{ $item->twitter_share_link }}" target="_blank"><i
                                                            class="fa fa-twitter"></i></a></li>
                                                <li><a href="{{ $item->telegram_share_link }}" target="_blank"><i
                                                            class="fa fa-telegram"></i></a></li>
                                            </ul>
                                        </div>

                                        <div class="img-box product-image product-item">
                                            <a href="{{ $item->location }}">
                                                <img src="{{ $item->cover }}" alt="{{ $item->title }}">
                                            </a>
                                        </div>

                                        <div class="button-wrap">
                                            <div class="price">{{ $item->price_text }}</div>
                                            <div class="order">
                                                <a href="#order-form" data-toggle="modal" data-target="#order-form"
                                                   data-id="{{$item->id}}">Запитати ціну</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="title-box">
                                        <a href="{{ $item->location }}">{{ $item->title }}</a>
                                        @include('client.products.shared.card-type', ['cardProduct' => $item])
                                        <div class="product-card-actions">
                                            <a href="{{ $item->location }}" class="product-card-details">Детальніше</a>
                                            <a href="#order-form" class="product-card-consult" data-toggle="modal" data-target="#order-form" data-id="{{$item->id}}">Запитати ціну</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

            </div>
        </section>
    @endif

    @include('client.shared.faq', ['faq' => $faq ?? []])

    @include('client.products.shared.modal')

@endsection
