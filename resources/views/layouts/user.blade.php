<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charSet="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>@hasSection('title')@yield('title') – MathLexicon @else MathLexicon – Qaraqalpaqsha matematikalıq sózlik @endif</title>
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
    <link rel="preconnect" href="https://fonts.bunny.net"/>
    <link rel="stylesheet" href="{{ asset('/frontend/assets/css/templatemo-villa-agency.css') }}"/>
    <link rel="stylesheet" href="{{ asset('/frontend/assets/css/owl.css') }}"/>
    <link rel="stylesheet" href="{{ asset('/frontend/assets/css/animate.css') }}"/>
    <link rel="stylesheet" href="{{ asset('/frontend/vendor/bootstrap/css/bootstrap.min.css') }}"/>
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=inter:400,400i,600,700&display=swap"/>
    <link rel="stylesheet" href="{{ asset('/frontend/assets/css/style.css') }}"/>
    <style>
        @font-face {
            font-family: "Jura";
            src: url('{{ asset('frontend/assets/webfonts/font.woff') }}') format('woff');
        }
    </style>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
          integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
          crossOrigin="anonymous" referrerPolicy="no-referrer"/>
    @yield('style')
</head>
<body>

<div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
        <span class="dot"></span>
        <div class="dots">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</div>

<div class="sub-header">
    <div class="container">
        <div class="d-flex">
            <div class="py-2 w-100 info" style="font-size: 14px;">
                <div class="d-inline-block me-4">
                    <i class="fa fa-envelope"></i> info@mathlexicon.uz
                </div>
                <div class="d-inline-block">
                    <i class="fa fa-map"></i> QR, Nókis qalası, Ch.Abdirov kóshesi 1-úy
                </div>
            </div>
            <div class="py-1 flex-shrink-1">
                <a href="https://play.google.com/store/apps/details?id=com.karsu.mathematic&pcampaignid=web_share" class="btn btn-primary btn-sm">
                    <div class="d-flex">
                        <i class="fab fa-google-play me-2 align-self-center"></i>
                        <div class="d-inline-block">PlayMarket</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<header class="header-area header-sticky">
    <div class="container">
        <nav class="main-nav">
            <h2 class="logo fw-bold">
                <a href="{{ url('/') }}" class="text-black">MathLexicon</a>
            </h2>
            <ul class="nav">
                <li>
                    <a href="{{ url('/') }}" @if(Request::is('/')) class="active" aria-current="page" @endif>
                        Bas menyu
                    </a>
                </li>
                <li>
                    <a href="{{ url('/word-list') }}"
                       @if(Request::is('word-list') || Request::is('category*') || Request::is('term*')) class="active" aria-current="page" @endif>
                        Terminler
                    </a>
                </li>
                <li>
                    <a href="{{ url('/symbols') }}" @if(Request::is('symbols')) class="active" aria-current="page" @endif>
                        Belgilewler
                    </a>
                </li>
                <li>
                    <a href="{{ url('/scientists') }}" @if(Request::is('scientists')) class="active" aria-current="page" @endif>
                        Alımlar
                    </a>
                </li>
                <li>
                    <a href="{{ url('/about') }}" @if(Request::is('about')) class="active" aria-current="page" @endif>
                        Joybar haqqında
                    </a>
                </li>
                <li>
                    @if(auth()->check())
                        @if(auth()->user()->roles[0]->name == 'super_admin')
                            <a href="{{ asset('/admin') }}">
                                <i class="fas fa-user-tie"></i>
                                Admin panel
                            </a>
                        @else
                            <a href="{{ asset('/logout') }}">
                                <i class="fas fa-user"></i>
                                Shıǵıw
                            </a>
                        @endif
                    @else
                        <a href="{{ asset('/login') }}">
                            <i class="fas fa-sign-in-alt"></i>
                            Kiriw
                        </a>
                    @endif
                </li>
            </ul>
            <a class="menu-trigger">
                <span>Menu</span>
            </a>
        </nav>
    </div>
</header>

@include('frontend.search')

@yield('content')

<footer>
    <div class="container pt-4 text-light small">
        <div class="row">
            <div class="col-md-4 text-center">
                IZ-2020082938 – Matematika fanidan Qoraqalpoq tilidagi izohli lug‘at va uning onlayn-paltformasini
                yaratish
            </div>
            <div class="col-md-4"></div>
            <div class="col-md-4 text-center mb-3" style="text-align: right">
                <div>
                    &copy; 2023-{{ date('Y') }}
                </div>
                <div>
                    <a href="https://mathlexicon.uz" target="_blank" class="text-white">Mathlexicon.uz</a>
                </div>
                <div>
                    <a href="https://play.google.com/store/apps/details?id=com.karsu.mathematic&pcampaignid=web_share" class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center"
                       target="_blank" aria-label="PlayMarket"
                       style="width: 35px; height: 35px; color: #f35525">
                        <i class="fab fa-google-play"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>
<script src="{{ asset('frontend/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('frontend/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('frontend/assets/js/search.js') }}"></script>
@yield('script')
<script src="{{ asset('frontend/assets/js/isotope.min.js') }}"></script>
<script src="{{ asset('frontend/assets/js/owl-carousel.js') }}"></script>
<script src="{{ asset('frontend/assets/js/counter.js') }}"></script>
<script src="{{ asset('frontend/assets/js/custom.js') }}"></script>
</body>
</html>
