@extends('layouts.frontend.master')
@section('title', 'KAZIBUFAST NETWORKS | Providing Simple Solution')

@section('styles')
    <style>
        .text-white {
            color: white !important;
        }
    </style>
@endsection

@section('content')
<div class="page-wrapper">
    <header class="main-header-four">
        <nav class="main-menu">
            <div class="container">
                <div class="main-menu__wrapper clearfix">
                    <div class="main-menu__left">
                        <div class="main-menu__logo">
                            <a href="#"><img src="{{ asset('img/kazibufastnet.png') }}"  alt="KAZIBUFASTNET" width="100" height="100"></a>
                        </div>
                    </div>
                    <div class="main-menu__main-menu-box">
                        <ul class="main-menu__list one-page-scroll-menu">
                            <li class="current scrollToLink"><a href="#home">Home </a></li>
                            <li class="scrollToLink">
                                <a href="#billing-tracker">Billing Tracker</a>
                            </li>
                            <li class="scrollToLink">
                                <a href="#online-payment">Pay Bills</a>
                            </li>
                            <li class="scrollToLink">
                                <a href="#pricing">Pricing</a>
                            </li>
                            <li class="scrollToLink">
                                <a href="#testimonial">Testimonial</a>
                            </li>
                        </ul>
                    </div>
                    <div class="main-header-four__right">
                        <a href="#" class="mobile-nav__toggler"><i class="fa fa-bars"></i></a>
                        {{-- <a href="cart.html" class="main-menu__search"><i class="zeinet-icons-two-cart"></i></a> --}}
                        <a style="margin-right: 100px; padding: 20px 80px; font-weight: 700;" href="#"  data-bs-toggle="modal" data-bs-target="#applyPlansModal" class="thm-btn thm-btn--home-four rounded">Apply Now</a>

                        {{-- <div class="offer-one__content__info-wrapper thm-btn thm-btn--home-four" style="margin-right: 50px;">
                            <div class="offer-one__content__info">
                                <div class="offer-one__content__info__icon"><img src="{{ asset('frontend/images/shapes/info-icon.png') }}" alt="zeinet"></div>
                                <h5 class="offer-one__content__info__text"><a href="tel:09305401449">(+63) 930 540 1449</a></h5>
                            </div>
                        </div> --}}
                        {{-- <a class="thm-btn thm-btn--home-four" href="tel:09505358971">+639505358971</a> --}}
                    </div>
                </div>
            </div>
        </nav>
    </header>
    <div class="stricky-header stricked-menu main-menu main-header-four">
        <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
    </div><!-- /.stricky-header -->

    <!--Main Slider Start-->
    <!--Main Slider Start-->
    <section class="main-slider-four clearfix" id="home">
        <div class="swiper-container thm-swiper__slider" data-swiper-options='{"slidesPerView": 1, "loop": true,
            "effect": "fade",
            "pagination": {
            "el": "#main-slider-pagination",
            "type": "bullets",
            "clickable": true
            },
            "navigation": {
            "nextEl": "#main-slider__swiper-button-next",
            "prevEl": "#main-slider__swiper-button-prev"
            }'>
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="main-slider-four__bg" style="background-image: url({{ asset('frontend/images/backgrounds/banner-switch.jpeg') }});"></div>
                    <!-- /.image-layer -->
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="main-slider-four__content">
                                    <div class="main-slider-four__border"></div>
                                    <h2 class="main-slider-four__title">
                                        Broadband High Speed <br>Internet service Provider
                                    </h2>
                                    {{-- <p class="main-slider-four__text">
                                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor<br> 
                                        incididunt ut labore et dolore magna aliqua
                                    </p> --}}
                                    {{-- <div class="main-slider-four__btn-box">
                                        <a class="thm-btn thm-btn--home-four" href="about.html">Discover More</a>
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- Item -->
            </div>
        </div>
    </section>
    <!--Main Slider End-->

    <!--newsletter-two Start-->
    <section class="newsletter-two" id="billing-tracker">
        <div class="newsletter-two__bg" style="background-image: url({{ asset('frontend/images/shapes/mail-bg-2.png') }});"></div>
        <div class="container">
            <div class="row d-flex align-items-center">
                <div class="col-md-10 wow fadeInLeft w-50">
                    <h3 class="newsletter-two__title">Track Your Billing Details</h3>
                </div>
                <div class="col-md-2 wow fadeInRight w-50 text-end">
                    <a href="#"  data-bs-toggle="modal" data-bs-target="#billingTrackerModal"  class="thm-btn thm-btn--home-four rounded" id='trackButton'>Track Billing</a>
                </div>
            </div>
        </div>
    </section>
    <!--newsletter-two End-->

    <!--online-payment Start-->
    <section class="online-payment" id="online-payment">
        <div class="newsletter-two__bg" style="background-image: url({{ asset('frontend/images/shapes/movie-bg-2.png') }});"></div>
        <div class="container">
            <div class="row d-flex align-items-center">
                <div class="col-md-2 wow fadeInLeft w-50 rounded">
                    <a href="#"  data-bs-toggle="modal" data-bs-target="#billingTrackerModal"  class="thm-btn thm-btn--home-four rounded">Pay now</a>
                </div>
                <div class="col-md-10 wow fadeInRight text-end w-50">
                    <h3 class="newsletter-two__title mb-0 me-2">Pay online with Gcash/Bank</h3>
                    <img src="{{ asset('img/payment-logo.jpg') }}" alt="PAYMENTLOGO" height="30" class='rounded'>
                </div>
            </div>
        </div>
    </section>
    <!--online-payment End-->
    <!--apply-section Start-->
    <section class="newsletter-two-2" id="newsletter-two-2">
        <div class="newsletter-two-2__bg" style="background-image: url({{ asset('frontend/images/shapes/mail-bg-3.png') }});"></div>
        <div class="container">
            <div class="row d-flex align-items-center">
                <div class="col-md-10 wow fadeInLeft w-50">
                    <h3 class="newsletter-two-2__title mb-0 me-2">Apply for Unlimited Internet</h3>
                </div>
                <div class="col-md-2 wow fadeInRight w-50 text-end">
                    <a href="#"  data-bs-toggle="modal" data-bs-target="#applyPlansModal"  class="thm-btn thm-btn--home-four rounded" id='applyButton'>Apply now</a>
                </div>
            </div>
        </div>
    </section>
    <!--apply-section End-->

    <!--Price Start-->
    <section class="price-three" id="pricing">
        <div class="container">
            <div class="section-title section-title--home-four text-center">
                <span class="section-title__tagline">FAST FIBER INTERNET PLAN</span>
                <h2 class="section-title__title">
                    Choose Our Perfect <br>Internet Plans
                </h2>
            </div>
    {{--
            <div class="price-three__item wow fadeInUp" data-wow-delay="00ms">
                <div>
                    <img style="margin-left: 50px;" src="{{ asset('img/kazibufastnet.png') }}" alt="kazibufastnet" width="120">
                </div>
                <div class="price-three__item__content">
                    <h3 style="font-size: 30px;" class="price-three__item__title">BASIC HOME PLAN</h3>
                    <div style="font-size: 30px;" class="price-three__item__price">&#8369; 995</div>
                </div>
                <div class="price-three__item__list" style="margin-top: 20px;">
                    <li>Up to 15Mbps</li>
                    <li>Can connect up to 6 devices</li>
                </div>
                <div class="price-three__item__btn" style="margin-top: 20px;">
                    <div class="price-three__item__pack">15<span>Mbps</span></div>
                </div>
            </div>
            <div class="price-three__item wow fadeInUp" data-wow-delay="00ms">
                <div>
                    <img style="margin-left: 50px;" src="{{ asset('img/kazibufastnet.png') }}" alt="kazibufastnet" width="120">
                </div>
                <div class="price-three__item__content">
                    <h3 style="font-size: 30px;" class="price-three__item__title">STANDARD <br> ECONOMY PLAN</h3>
                    <div style="font-size: 30px;" class="price-three__item__price">&#8369; 1,495</div>
                </div>
                <div class="price-three__item__list" style="margin-top: 20px;">
                    <li>Up to 35Mbps</li>
                    <li>Can connect up to 10 devices</li>
                </div>
                <div class="price-three__item__btn" style="margin-top: 20px;">
                    <div class="price-three__item__pack">35<span>Mbps</span></div>
                </div>
            </div>
            <div class="price-three__item wow fadeInUp" data-wow-delay="00ms">
                <div>
                    <img style="margin-left: 50px;" src="{{ asset('img/kazibufastnet.png') }}" alt="kazibufastnet" width="120">
                </div>
                <div class="price-three__item__content">
                    <h3 style="font-size: 30px;" class="price-three__item__title">BUSINESS <br> STARTER PLAN</h3>
                    <div style="font-size: 30px;" class="price-three__item__price">&#8369; 1,695</div>
                </div>
                <div class="price-three__item__list" style="margin-top: 20px;">
                    <li>Up to 50Mbps</li>
                    <li>Can connect up to 12 devices</li>
                </div>
                <div class="price-three__item__btn" style="margin-top: 20px;">
                    <div class="price-three__item__pack">50<span>Mbps</span></div>
                </div>
            </div>
            <div class="price-three__item wow fadeInUp" data-wow-delay="00ms">
                <div>
                    <img style="margin-left: 50px;" src="{{ asset('img/kazibufastnet.png') }}" alt="kazibufastnet" width="120">
                </div>
                <div class="price-three__item__content">
                    <h3 style="font-size: 30px;" class="price-three__item__title">BUSINESS <br> PREMIUM PLAN</h3>
                    <div style="font-size: 30px;" class="price-three__item__price">&#8369; 1,995</div>
                </div>
                <div class="price-three__item__list" style="margin-top: 20px;">
                    <li>Up to 75Mbps</li>
                    <li>Can connect up to 15 devices</li>
                </div>
                <div class="price-three__item__btn" style="margin-top: 20px;">
                    <div class="price-three__item__pack">75<span>Mbps</span></div>
                </div>
            </div>
            <div class="price-three__item wow fadeInUp" data-wow-delay="00ms">
                <div>
                    <img style="margin-left: 50px;" src="{{ asset('img/kazibufastnet.png') }}" alt="kazibufastnet" width="120">
                </div>
                <div class="price-three__item__content">
                    <h3 style="font-size: 30px;" class="price-three__item__title">BUSINESS VIP PLAN</h3>
                    <div style="font-size: 30px;" class="price-three__item__price">&#8369; 2,495</div>
                </div>
                <div class="price-three__item__list" style="margin-top: 20px;">
                    <li>Up to 100Mbps</li>
                    <li>Can connect up to 20 devices</li>
                </div>
                <div class="price-three__item__btn" style="margin-top: 20px;">
                    <div class="price-three__item__pack">100<span>Mbps</span></div>
                </div>
            </div> --}}
            <div class="row">
                <div class="col-md-12">
                    <img src="{{ asset('frontend/images/kazibufastnet-plans3.png') }}" class="img-fluid" alt="">
                </div>
            </div>
            <div class="text-center" style="margin-top: 50px;">
                <a href="#"  data-bs-toggle="modal" data-bs-target="#applyPlansModal" class="thm-btn thm-btn--home-four rounded">Apply Now</a>
            </div>
        </div>
    </section>
    <!--Price End-->
    {{-- <!--Service Start-->
    <section class="service-four" style="background-image: url({{ asset('frontend/images/shapes/service-bg-5.png') }});" id="services">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="section-title section-title--home-four text-left">
                        <span class="section-title__tagline">WHAT WE OFFER</span>
                        <h2 class="section-title__title">
                            We are Professional Internet <br>Service Provider.
                        </h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-four__btn">
                        <a href="services.html" class="thm-btn thm-btn--home-four">View all services</a>
                    </div>
                </div>
            </div>
            <div class="row gutter-y-30">
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="00ms">
                    <div class="service-four__item">
                        <div class="service-four__item__normal">
                            <div class="service-four__item__normal__thumb">
                                <img src="assets/images/resources/service-5-1-normal.jpg" alt="zeinet">
                            </div>
                            <div class="service-four__item__normal__icon"><i class="icon-router"></i></div>
                            <h3 class="service-four__item__normal__title">Wi-Fi Internet</h3>
                            <p class="service-four__item__normal__text">Duis aute irure dolor in reprehenderit voluptate velit esse cillum dolore</p>
                            <a class="service-four__item__normal__btn" href="broadband.html"><i class="icon-right-arrow"></i></a>
                        </div><!-- feature-normal-content -->
                        <div class="service-four__item__hover" style="background-image: url({{ asset('frontend/images/resources/service-5-1.jpg') }});">
                            <div class="service-four__item__hover__icon"><i class="icon-router"></i></div>
                            <h3 class="service-four__item__hover__title"><a href="broadband.html">Wi-Fi Internet</a></h3>
                            <p class="service-four__item__hover__text">Duis aute irure dolor in reprehenderit voluptate velit esse cillum dolore</p>
                            <div class="service-four__item__hover__btn"><a href="broadband.html"><i class="icon-right-arrow"></i></a></div>
                        </div><!-- feature-hover-content -->
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                    <div class="service-four__item">
                        <div class="service-four__item__normal">
                            <div class="service-four__item__normal__thumb">
                                <img src="{{ asset('frontend/images/resources/service-5-2-normal.jpg') }}" alt="zeinet">
                            </div>
                            <div class="service-four__item__normal__icon"><i class="zeinet-icons-two-satelite"></i></div>
                            <h3 class="service-four__item__normal__title">Mobile Connection</h3>
                            <p class="service-four__item__normal__text">Duis aute irure dolor in reprehenderit voluptate velit esse cillum dolore</p>
                            <a class="service-four__item__normal__btn" href="all-for-mobile.html"><i class="icon-right-arrow"></i></a>
                        </div><!-- feature-normal-content -->
                        <div class="service-four__item__hover" style="background-image: url({{ asset('frontend/images/resources/service-5-2.jpg') }});">
                            <div class="service-four__item__hover__icon"><i class="zeinet-icons-two-satelite"></i></div>
                            <h3 class="service-four__item__hover__title"><a href="all-for-mobile.html">Mobile Connection</a></h3>
                            <p class="service-four__item__hover__text">Duis aute irure dolor in reprehenderit voluptate velit esse cillum dolore</p>
                            <div class="service-four__item__hover__btn"><a href="all-for-mobile.html"><i class="icon-right-arrow"></i></a></div>
                        </div><!-- feature-hover-content -->
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                    <div class="service-four__item">
                        <div class="service-four__item__normal">
                            <div class="service-four__item__normal__thumb">
                                <img src="{{ asset('frontend/images/resources/service-5-3-normal.jpg') }}" alt="zeinet">
                            </div>
                            <div class="service-four__item__normal__icon"><i class="icon-high-speed"></i></div>
                            <h3 class="service-four__item__normal__title">Home Connection</h3>
                            <p class="service-four__item__normal__text">Duis aute irure dolor in reprehenderit voluptate velit esse cillum dolore</p>
                            <a class="service-four__item__normal__btn" href="broadsatelite-tvand.html"><i class="icon-right-arrow"></i></a>
                        </div><!-- feature-normal-content -->
                        <div class="service-four__item__hover" style="background-image: url({{ asset('frontend/images/resources/service-5-3.jpg') }});">
                            <div class="service-four__item__hover__icon"><i class="icon-high-speed"></i></div>
                            <h3 class="service-four__item__hover__title"><a href="satelite-tv.html">Home Connection</a></h3>
                            <p class="service-four__item__hover__text">Duis aute irure dolor in reprehenderit voluptate velit esse cillum dolore</p>
                            <div class="service-four__item__hover__btn"><a href="satelite-tv.html"><i class="icon-right-arrow"></i></a></div>
                        </div><!-- feature-hover-content -->
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="300ms">
                    <div class="service-four__item">
                        <div class="service-four__item__normal">
                            <div class="service-four__item__normal__thumb">
                                <img src="{{ asset('frontend/images/resources/service-5-4-normal.jpg') }}" alt="zeinet">
                            </div>
                            <div class="service-four__item__normal__icon"><i class="zeinet-icons-two-movie"></i></div>
                            <h3 class="service-four__item__normal__title">Live Tv Connection</h3>
                            <p class="service-four__item__normal__text">Duis aute irure dolor in reprehenderit voluptate velit esse cillum dolore</p>
                            <a class="service-four__item__normal__btn" href="tv-streaming.html"><i class="icon-right-arrow"></i></a>
                        </div><!-- feature-normal-content -->
                        <div class="service-four__item__hover" style="background-image: url({{ asset('frontend/images/resources/service-5-4.jpg') }});">
                            <div class="service-four__item__hover__icon"><i class="zeinet-icons-two-movie"></i></div>
                            <h3 class="service-four__item__hover__title"><a href="tv-streaming.html">Live Tv Connection</a></h3>
                            <p class="service-four__item__hover__text">Duis aute irure dolor in reprehenderit voluptate velit esse cillum dolore</p>
                            <div class="service-four__item__hover__btn"><a href="tv-streaming.html"><i class="icon-right-arrow"></i></a></div>
                        </div><!-- feature-hover-content -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Service End--> --}}

    {{-- <!--Offer Start-->
    <section class="offer-one" style="background-image: url({{ asset('frontend/images/backgrounds/offer-bg.png') }});">
        <div class="offer-one__bg" style="background-image: url({{ asset('frontend/images/shapes/offer-bg-2.png') }});"></div>
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="offer-one__content">
                        <div class="section-title section-title--home-four text-left">
                            <span class="section-title__tagline">EXCLUSIVE OFFERS</span>
                            <h2 class="section-title__title">
                                Why You Should Choose Zeinet Services
                            </h2>
                        </div>
                        <p class="offer-one__content__text">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore 
                            magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                        </p>
                        <h4 class="offer-one__content__heading">Mobile Plans Starting From</h4>
                        <ul class="offer-one__content__price">
                            <li>$<span>20</span>/ 1 month</li>
                            <li>$<span>50</span>/ 4 month</li>
                        </ul>
                        <div class="offer-one__content__info-wrapper">
                            <a href="packages-01.html" class="thm-btn thm-btn--home-four">Get Start Now</a>
                            <div class="offer-one__content__info">
                                <div class="offer-one__content__info__icon"><img src="{{ asset('frontend/images/shapes/info-icon.png') }}" alt="zeinet"></div>
                                <div class="offer-one__content__info__content">
                                    <span class="offer-one__content__info__title">Emergency</span>
                                    <h5 class="offer-one__content__info__text"><a href="tel:+99012356987">(+99) 012356987</a></h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 wow slideInRight">
                    <div class="offer-one__img">
                        <img src="{{ asset('frontend/images/resources/offer-img-1.jpg') }}" alt="zeinet">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Offer End--> --}}

    <!--Testimonial Four Start-->
    <section class="testimonial-four" id="testimonial">
        <div class="container">
            <div class="section-title section-title--home-four text-center">
                <span class="section-title__tagline">Testimonials</span>
                <h2 class="section-title__title">
                    What our clients say
                </h2>
            </div>
            <div class="testimonial-four__carousel owl-carousel owl-theme thm-owl__carousel" data-owl-options='{
                "loop": true,
                "autoplay": true,
                "margin": 30,
                "dots": false,
                "smartSpeed": 500,
                "autoplayTimeout": 10000,
                "nav": true,
                "navText": ["<span class=\"zeinet-icons-two-arrow-left\"></span>","<span class=\"zeinet-icons-two-arrow-right\"></span>"],
                "responsive": {
                    "0": {
                        "items": 1
                    },
                    "992": {
                        "items": 2
                    }
                }
                }'>
                <div class="item">
                    <!--Testimonial Item Start-->
                    <div class="testimonial-four__single">
                        <div class="testimonial-four__single__top">
                            <h3 class="testimonial-four__title">MANUEL M.</h3>
                            {{-- <p class="testimonial-four__designation">CEO, Agence</p> --}}
                            <div class="testimonial-four__rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <p class="testimonial-four__text">
                                "Very good service. Recommended to anyone who needs internet service with reliable internet."
                            </p>
                            <div class="testimonial-four__quote" style="background-image: url({{ asset('frontend/images/shapes/quote-icon.png') }});"></div>
                        </div>
                        <div class="testimonial-four__author">
                            <img src="{{ asset('img/kazibufastnet.png') }}" alt="kazibufastnet">
                        </div>
                    </div>
                    <!--Testimonial Item End-->
                </div>
                <div class="item">
                    <!--Testimonial Item Start-->
                    <div class="testimonial-four__single">
                        <div class="testimonial-four__single__top">
                            <h3 class="testimonial-four__title">Jelly A.</h3>
                            {{-- <p class="testimonial-four__designation">Founder, Agence</p> --}}
                            <div class="testimonial-four__rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <p class="testimonial-four__text">
                                "Quality service and very quick response to concern and inquiry."
                            </p>
                            <div class="testimonial-four__quote" style="background-image: url({{ asset('frontend/images/shapes/quote-icon.png') }});"></div>
                        </div>
                        <div class="testimonial-four__author">
                            <img src="{{ asset('img/kazibufastnet.png') }}" alt="kazibufastnet">
                        </div>
                    </div>
                    <!--Testimonial Item End-->
                </div>
                <div class="item">
                    <!--Testimonial Item Start-->
                    <div class="testimonial-four__single">
                        <div class="testimonial-four__single__top">
                            <h3 class="testimonial-four__title">Mark S.</h3>
                            {{-- <p class="testimonial-four__designation">Customer</p> --}}
                            <div class="testimonial-four__rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <p class="testimonial-four__text">
                                "Absolutely fantastic service! The internet speed is lightning-fast, and the connection is incredibly reliable. The customer support team is responsive and always willing to go the extra mile. Highly recommend for anyone looking for hassle-free, top-notch internet service!"
                            </p>
                            <div class="testimonial-four__quote" style="background-image: url({{ asset('frontend/images/shapes/quote-icon.png') }});"></div>
                        </div>
                        <div class="testimonial-four__author">
                            <img src="{{ asset('img/kazibufastnet.png') }}" alt="kazibufastnet">
                        </div>
                    </div>
                    <!--Testimonial Item End-->
                </div>
                <div class="item">
                    <!--Testimonial Item Start-->
                    <div class="testimonial-four__single">
                        <div class="testimonial-four__single__top">
                            <h3 class="testimonial-four__title">Marlon P.</h3>
                            {{-- <p class="testimonial-four__designation">Customer</p> --}}
                            <div class="testimonial-four__rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <p class="testimonial-four__text">
                                "Absolutely fantastic service! The internet speed is lightning-fast, and the connection is incredibly reliable. The customer support team is responsive and always willing to go the extra mile. Highly recommend for anyone looking for hassle-free, top-notch internet service!"
                            </p>
                            <div class="testimonial-four__quote" style="background-image: url({{ asset('frontend/images/shapes/quote-icon.png') }});"></div>
                        </div>
                        <div class="testimonial-four__author">
                            <img src="{{ asset('img/kazibufastnet.png') }}" alt="kazibufastnet">
                        </div>
                    </div>
                    <!--Testimonial Item End-->
                </div>
            </div>
        </div>
    </section>
    <!--Testimonial Four End-->

    <!--Site Footer Start-->
    <footer class="site-footer-two" style="background-image: url({{ asset('frontend/images/backgrounds/footer-bg.jpg') }});">
        <div class="site-footer-two__shape" style="background-image: url({{ asset('frontend/images/shapes/footer-two-shape-1.png') }});"></div>
        <div class="container">
            <div class="site-footer-two__top" style="background-image: url({{ asset('frontend/images/shapes/footer-two-shape-2.png') }});">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                        <div class="footer-widget__column site-footer-two__about">
                            <div class="site-footer-two__about__logo">
                                <a href="https://kazibufastnet.com/#"><img src="{{ asset('img/logo.png') }}" alt="kazibufastnet" width="151"></a>
                            </div>
                            <p class="site-footer-two__about__text">
                                is a leading Internet Service Provider (ISP) based in Bohol, Philippines, dedicated to delivering high-speed, reliable, and affordable internet connectivity. With a focus on innovation and customer satisfaction, KAZIBUFASTNET offers a range of services tailored to meet the needs of residential, business, and community users, ensuring seamless online experiences across the region
                            </p>
                            <div class="site-footer-two__about__social">
                                <a href="https://www.facebook.com/kazibufast">
                                    <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                    <span class="sr-only">Facebook Page</span>
                                </a>
                                {{-- <a href="https://twitter.com/">
                                    <i class="fab fa-twitter" aria-hidden="true"></i>
                                    <span class="sr-only">Twitter</span>
                                </a>
                                <a href="https://pinterest.com/">
                                    <i class="fab fa-pinterest-p" aria-hidden="true"></i>
                                    <span class="sr-only">Pinterest</span>
                                </a>
                                <a href="https://instagram.com/">
                                    <i class="fab fa-instagram" aria-hidden="true"></i>
                                    <span class="sr-only">Instagram</span>
                                </a> --}}
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                        <div class="footer-widget__column footer-widget__links clearfix">
                            <h3 class="footer-widget__title">Quick Links</h3>
                            <ul class="footer-widget__links-list list-unstyled clearfix">
                                <li><a href="index.html">Home</a></li>
                                <li><a href="about.html">Billing Tracker</a></li>
                                <li><a href="news-sidebar.html">Pricing</a></li>
                                <li><a href="sevices.html">Testimonial</a></li>
                            </ul>
                        </div>
                    </div> -->
                    <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="300ms">
                        <div class="footer-widget__column footer-widget__links clearfix">
                            {{-- <h3 class="footer-widget__title">Quick Links</h3> --}}
                            <ul class="footer-widget__links-list list-unstyled clearfix">
                                <li><a href="#" data-bs-toggle="modal" data-bs-target="#privacyPolicyModal">Privacy & Policy</a></li>
                                <li><a href="#" data-bs-toggle="modal" data-bs-target="#termsAndConditionsModal">Terms & Conditions</a></li>
                                {{-- <li><a href="faq.html">FAQ</a></li> --}}
                                <li><a href="https://web.facebook.com/kazibufast">Chat Us on FaceBook</a></li>
                                <li><a href="tel:09305401449">Contact Us</a></li>
                            </ul>
                        </div>
                    </div>
                    {{-- <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="400ms">
                        <div class="footer-widget__column site-footer-two__mailchimp">
                            <h3 class="footer-widget__title">Subscribe Newsletter</h3>
                            <form class="site-footer-two__form">
                                <input type="email" placeholder="Email Address" name="email">
                                <button type="submit" class="thm-btn thm-btn--home-four">Subscribe Now</button>
                            </form>
                        </div>
                    </div> --}}
                </div>
            </div>
            <div class="site-footer-two__copyright">© All Copyright {{ date('Y') }} by <a href="www.kazibufastnet.com">kazibufastnet.com</a></div>
        </div>
    </footer>
    <!--Site Footer End-->

@include('layouts.frontend.modals.privacy_policy.index')
@include('layouts.frontend.modals.terms_conditions.index')
@include('layouts.frontend.modals.apply_plans.index')
@include('layouts.frontend.modals.billing_tracker.index')

@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            confirmButtonText: 'OK',
        });
    </script>
@endif

@if (session('error'))
    <script>
        Swal.fire({
            icon: 'warning',
            title: 'Error!',
            text: '{{ session('error') }}',
            confirmButtonText: 'OK',
        });
    </script>
@endif

</div><!-- /.page-wrapper -->


<div class="mobile-nav__wrapper">
    <div class="mobile-nav__overlay mobile-nav__toggler"></div>
    <!-- /.mobile-nav__overlay -->
    <div class="mobile-nav__content">
        <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

        <div class="logo-box">
            <a href="#" aria-label="logo image"><img src="{{ asset('img/logo.png') }}" width="125"
                    height="43" alt="" /></a>
        </div>
        <!-- /.logo-box -->
        <div class="mobile-nav__container"></div>
        <!-- /.mobile-nav__container -->

        <ul class="mobile-nav__contact list-unstyled">
            <li>
                <i class="fa fa-envelope"></i>
                <a href="mailto:kazibufast@gmail.com">kazibufast@gmail.com</a>
            </li>
            <li>
                <i class="fa fa-phone-alt"></i>
                <a href="tel:09305401449">(+63) 930 540 1449</a>
            </li>
        </ul><!-- /.mobile-nav__contact -->
        <div class="mobile-nav__top">
            <div class="mobile-nav__social">
                {{-- <a href="#" class="fab fa-twitter"></a> --}}
                <a href="https://web.facebook.com/kazibufast" class="fab fa-facebook-square"></a>
                {{-- <a href="#" class="fab fa-pinterest-p"></a>
                <a href="#" class="fab fa-instagram"></a> --}}
            </div><!-- /.mobile-nav__social -->
        </div><!-- /.mobile-nav__top -->



    </div>
    <!-- /.mobile-nav__content -->
</div>
<!-- /.mobile-nav__wrapper -->

{{-- <div class="search-popup">
    <div class="search-popup__overlay search-toggler"></div>
    <!-- /.search-popup__overlay -->
    <div class="search-popup__content">
        <form action="#">
            <label for="search" class="sr-only">search here</label><!-- /.sr-only -->
            <input type="text" id="search" placeholder="Search Here..." />
            <button type="submit" aria-label="search submit" class="thm-btn thm-btn--home-four">
                <i class="icon-magnifying-glass"></i>
            </button>
        </form>
    </div>
    <!-- /.search-popup__content -->
</div> --}}
<!-- /.search-popup -->
@endsection

@section('scripts')
    <!-- Script to Enable/Disable Submit Button -->
    <script>

        document.addEventListener('DOMContentLoaded', function () {
            const completeName = document.getElementById('complete_name');
            const mobileNumber = document.getElementById('mobile_number');
            const plan = document.getElementById('plan');
            const sendApplicationBtn = document.getElementById('sendApplicationBtn');
            const termsCheckbox = document.getElementById('termsCheckbox');

            // Function to validate inputs
            function validateForm() {
                if (completeName.value.trim() !== '' &&
                    mobileNumber.value.trim() !== '' &&
                    termsCheckbox.checked &&
                    plan.value !== '') {
                    sendApplicationBtn.disabled = false;
                } else {
                    sendApplicationBtn.disabled = true;
                }
            }

            // Event listeners to monitor input changes
            completeName.addEventListener('input', validateForm);
            mobileNumber.addEventListener('input', validateForm);
            termsCheckbox.addEventListener('change', validateForm);
            plan.addEventListener('change', validateForm);
        });

        // Enable or disable the search button based on input
        function toggleSearchButton() {
            const input = document.getElementById('accountNumberInput').value.trim();
            const button = document.getElementById('searchAccountButton');
            button.disabled = input === '';
        }

        function searchAccount() {
            const accountNumber = $('#accountNumberInput').val().trim();
            const csrfToken = $('meta[name="csrf-token"]').attr('content');

            // Clear existing data
            $('#detailsSection').hide();

            // Validate input
            if (!accountNumber) {
                alert('Please enter a valid account number.');
                return;
            }

            // Show loading indicator (optional)
            $('#searchAccountButton')
                .html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Searching...')
                .prop('disabled', true);

            // AJAX request
            $.ajax({
                url: '/api/frontend/track-billing',
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                },
                contentType: 'application/json',
                data: JSON.stringify({ accountNumber }),
                success: function(data) {
                    console.log('Success:', data);
                    $('#searchAccountButton')
                        .html('<i class="bi bi-search"></i> Search')
                        .prop('disabled', false);
                    populateDetails(data);
                },
                error: function(xhr, status, error, data) {
                    $('#searchAccountButton')
                        .html('<i class="bi bi-search"></i> Search')
                        .prop('disabled', false);

                    // // console.error('Error:', error);
                    console.log('Error:', error);
                    console.log('Error:', data);
                    
                    // alert(`Error: ${xhr.responseJSON.message}`);
                }
            });
        }

        // Populate the details section with fetched data
        function populateDetails(data) {
            document.getElementById('accountNumber').textContent = data.subscription.subscription_id ?? 'N/A';
            document.getElementById('accountName').textContent = data.subscription.user.name ?? 'N/A';
            document.getElementById('planDetails').textContent = data.subscription.plan.name + ' - ' + data.subscription.plan.description ?? 'N/A';
            document.getElementById('planPrice').textContent = data.subscription.plan.price 
                    ? `₱${new Intl.NumberFormat('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(data.subscription.plan.price)}`
                    : 'N/A';

            document.getElementById('subscriptionStatus').textContent = data.subscription.status ?? 'N/A';
            document.getElementById('branch').textContent = data.subscription.branch.name ?? 'N/A';
            document.getElementById('applicationDate').textContent = data.subscription.transaction_date ?? 'N/A';
            document.getElementById('dueDate').textContent = data.current_billing.due_date ?? 'N/A';
            document.getElementById('previousBalance').textContent = data.current_billing.prev_balance
                    ? `₱${new Intl.NumberFormat('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(data.current_billing.prev_balance)}`
                    : '0.00';
            document.getElementById('currentCharges').textContent = data.current_billing.original_amount 
                    ? `₱${new Intl.NumberFormat('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(data.current_billing.original_amount)}`
                    : '0.00';
             const dueDate = new Date(data.current_billing.due_date);
            const today = new Date();
            const diffTime = today - dueDate; // difference in milliseconds
            const diffDays = diffTime / (1000 * 60 * 60 * 24); // convert to days

            const penaltyAmount = (diffDays > 9) ? 100 : 0;

            document.getElementById('penalty').textContent = `₱${new Intl.NumberFormat('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(penaltyAmount)}`;
            // for checking if the total amount due is already computed or need to combined manually
            document.getElementById('totalAmountDue').textContent = data.current_billing.amount_due 
                    ? `₱${new Intl.NumberFormat('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(data.current_billing.amount_due + penaltyAmount)}`
                    : '0.00';

            // Populate billing history
            const historyRows = document.getElementById('billingHistoryRows');
            historyRows.innerHTML = '';

            const paymentUrl = `/payment-portal/${data.current_billing.id}`;
            
            const payLink = document.querySelector('a.pay');
            if (payLink) {
                payLink.href = paymentUrl;
            }

            const formatCurrency = (value) => {
                if (value === null || value === undefined || value === '') return 'N/A';
                return `₱${new Intl.NumberFormat('en-PH', { 
                    minimumFractionDigits: 2, 
                    maximumFractionDigits: 2 
                }).format(value)}`;
            };

            data.billings.forEach((entry) => {
                const row = `
                    <div class="row text-center">
                        <div class="col-md-3">${entry.due_date ?? 'N/A'}</div>
                        <div class="col-md-3">${formatCurrency(entry.amount_due)}</div>
                        <div class="col-md-3">${entry.payment_date ?? 'N/A'}</div>
                        <div class="col-md-3">${formatCurrency(entry.amount_paid)}</div>
                    </div>
                    <hr>
                `;
                historyRows.innerHTML += row;
            });

            // Show details section
            document.getElementById('detailsSection').style.display = 'block';
        }

        $('#payButton').on('click', function(e) {
            e.preventDefault(); // Prevent default anchor behavior (optional)

            Swal.fire({
                title: 'Payment Guide',
                html: '<img src="{{ asset("img/instruction1.png") }}" alt="Payment Image" style="max-width: 100%; height: auto; margin: 10px 0;"><img src="{{ asset("img/instruction2.png") }}" alt="Payment Image" style="max-width: 100%; height: auto; margin: 10px 0;">',
            })
        });
        
        $('#town').select2();
    </script>
@endsection