<!DOCTYPE html>
<html lang="en">

<head>
    <base href="/public">
    {{-- <base href="{{ asset('') }}"> --}}
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Font Awesome 6 (Latest) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <title>Klassy Cafe - Restaurant</title>
    <!--
    
TemplateMo 558 Klassy Cafe

https://templatemo.com/tm-558-klassy-cafe

-->
    <!-- Additional CSS Files -->
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.css">

    <link rel="stylesheet" href="assets/css/templatemo-klassy-cafe.css">

    <link rel="stylesheet" href="assets/css/owl-carousel.css">

    <link rel="stylesheet" href="assets/css/lightbox.css">
    @stack('styles')

    @vite(['resources/js/app.js'])


</head>

<body>
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            /* min-height: 100vh; */
        }

        main {
            flex: 1;
        }

        .header-area .main-nav .nav li{
            height: 100px;
        }
        .custom-toastr.toast-success {
            background-color: #28a745 !important;
        }

        .custom-toastr.toast-error {
            background-color: #dc3545 !important;
        }

        .list-group-item.active {
            background-color: #fff !important;
            border-color: #fb5849 !important;
            color: #fb5849 !important;
        }

        .list-group-item.active:hover {
            background-color: #fbefef !important;
        }

        .pagination {
            justify-content: right;
            font-size: 14px;
            padding-left: 0;
            list-style: none;
            display: flex;
        }

        .pagination .page-item {
            margin: 0 5px;
        }

        .pagination .page-link {
            background-color: transparent;
            border: 1px solid #ada6a6;
            color: #ada6a6;
            padding: 8px 12px;
            border-radius: 4px;
            text-decoration: none;
        }

        .pagination .page-item.active .page-link {
            background-color: #979393;
            border-color: #979393;
            color: #fff;
        }

        .pagination .page-link:hover {
            background-color: #979393;
            border-color: #979393;
            color: #fff;
        }

        .btn-outline-danger {
            border-color: #fb5849;
            color: #fb5849;
            background-color: transparent;
            font-weight: 500;
        }

        .btn-outline-danger:hover {
            background-color: #fb5849;
            color: white;
        }

        .btn-custom-primary {
            background-color: #fb5849;
            border-color: #fb5849;
            color: #fff;
        }

        .btn-custom-primary:hover {
            background-color: #fb5849e8;
            border-color: #fb5849;
            color: #fff;
        }

        .list-group-item.active {
            background-color: #fff !important;
            border-color: #fb5849 !important;
            color: #fb5849 !important;
        }

        .list-group-item.active:hover {
            background-color: #fbefef !important;
        }

        .pagination {
            justify-content: right;
            font-size: 14px;
            padding-left: 0;
            list-style: none;
            display: flex;
        }

        .pagination .page-item {
            margin: 0 5px;
        }

        .pagination .page-link {
            background-color: transparent;
            border: 1px solid #ada6a6;
            color: #ada6a6;
            padding: 8px 12px;
            border-radius: 4px;
            text-decoration: none;
        }

        .pagination .page-item.active .page-link {
            background-color: #979393;
            border-color: #979393;
            color: #fff;
        }

        .pagination .page-link:hover {
            background-color: #979393;
            border-color: #979393;
            color: #fff;
        }
    </style>

    <!-- ***** Preloader Start ***** -->
    <div id="preloader">
        <div class="jumper">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>
    <!-- ***** Preloader End ***** -->


    <!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row mx-5">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="index.html" class="logo">
                            <img src="assets/images/klassy-logo.png" align="klassy cafe html template"
                                class="px-5 py-3">
                        </a>
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->
                        <ul class="nav" style="height: 100px">
                            <li class="scroll-to-section"><a href="{{route('dashboard')}}"
                                    class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Home</a></li>

                            <li class="scroll-to-section"><a href="{{route('dashboard')}}#about">About</a></li>


                            <li class="scroll-to-section"><a href="{{route('dashboard')}}#chefs">Chefs</a></li>

                            <li class="scroll-to-section"><a href="{{route('food.menu')}}"
                                    class="{{ request()->routeIs('food.menu') ? 'active' : '' }}">Menu</a></li>

                            @auth
                                <li class="scroll-to-section"> <a href="{{route('cart.show', Auth::user()->id)}}"
                                        class="{{ request()->routeIs('cart.show') ? 'active' : '' }}">
                                        Cart </a> </li>
                                <li class="scroll-to-section"><a href="{{route('orders.view')}}"
                                        class="{{ request()->routeIs('orders.view') ? 'active' : '' }}">Orders</a></li>

                                <li class="scroll-to-section position-relative dropdown mx-2">
                                    <a href="#" class="dropdown-toggle position-relative" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="fa fa-bell"></i>
                                        @if(Auth::user()->unreadNotifications->count() > 0)
                                            <span
                                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                                {{ Auth::user()->unreadNotifications->count() }}
                                            </span>
                                        @endif
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm p-2"
                                        style="min-width: 250px; max-height: 300px; overflow-y: auto;">
                                        @forelse(Auth::user()->unreadNotifications as $notification)
                                            <li class="mb-1">
                                                <div class="text-wrap small px-2 py-1">
                                                    <strong>{{ $notification->data['message'] }}</strong><br>
                                                    <small class="text-muted">Order number:
                                                        {{ $notification->data['order_id'] }}</small>
                                                </div>
                                            </li>
                                        @empty
                                            <li class="text-center text-muted p-2">No New Notification</li>
                                        @endforelse
                                    </ul>
                                </li>
                            @endauth

                            @if(Auth::user())
                                <li class="scroll-to-section mx-0"><x-app-layout></x-app-layout></li>
                            @else
                                <li class="scroll-to-section"><a href="{{route('login')}}">Login</a></li>
                                <li class="scroll-to-section"><a href="{{route('register')}}">Rigester</a></li>
                            @endif
                        </ul>
                        <a href="{{route('food.menu')}}" class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        <!-- ***** Menu End ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ***** Header Area End ***** -->

    <main>
        @yield('content')
    </main>
    <!-- ***** Footer Start ***** -->
    <footer style=" padding: 20px 0;">
        <div class="container">
            <div
                class="d-flex flex-column flex-lg-row justify-content-between align-items-center text-center text-lg-start">

                <!-- Social Icons -->
                <div class="mb-3 mb-lg-0">
                    <ul class="social-icons list-inline mb-0 social-icons">
                        <li class="list-inline-item"><a href="#"><i class="fa fa-facebook text-white"></i></a></li>
                        <li class="list-inline-item"><a href="#"><i class="fa fa-twitter text-white"></i></a></li>
                        <li class="list-inline-item"><a href="#"><i class="fa fa-linkedin text-white"></i></a></li>
                        <li class="list-inline-item"><a href="#"><i class="fa fa-instagram text-white"></i></a></li>
                    </ul>
                </div>

                <!-- Logo -->
                <div class="mb-3 mb-lg-0">
                    <a href="index.html"><img src="assets/images/white-logo.png" alt="Logo" style="height: 40px;"></a>
                </div>

                <!-- Copyright -->
                <div>
                    <p class="mb-0 text-white small">© Copyright Klassy Cafe Co.</p>
                </div>

            </div>
        </div>
    </footer>
    @stack('scripts')

    <!-- Bootstrap 5 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "toastClass": "custom-toastr", // use a custom class
            "positionClass": "toast-bottom-right"
        };
    </script>
    <!-- Bootstrap -->
    <script src="{{asset('assets/js/popper.js')}}"></script>
    <script src="{{asset('assets/js/bootstrap.min.js')}}"></script>

    <!-- Plugins -->
    <script src="{{asset('assets/js/owl-carousel.js')}}"></script>
    <script src="{{asset('assets/js/accordions.js')}}"></script>
    <script src="{{asset('assets/js/datepicker.js')}}"></script>
    <script src="{{asset('assets/js/scrollreveal.min.js')}}"></script>
    <script src="{{asset('assets/js/waypoints.min.js')}}"></script>
    <script src="{{asset('assets/js/jquery.counterup.min.js')}}"></script>
    <script src="{{asset('assets/js/imgfix.min.js')}}"></script>
    <script src="{{asset('assets/js/slick.js')}}"></script>
    <script src="{{asset('assets/js/lightbox.js')}}"></script>
    <script src="{{asset('assets/js/isotope.js')}}"></script>

    <!-- Global Init -->
    <script src="{{asset('assets/js/custom.js')}}"></script>
    <script>

        $(function () {
            var selectedClass = "";
            $("p").click(function () {
                selectedClass = $(this).attr("data-rel");
                $("#portfolio").fadeTo(50, 0.1);
                $("#portfolio div").not("." + selectedClass).fadeOut();
                setTimeout(function () {
                    $("." + selectedClass).fadeIn();
                    $("#portfolio").fadeTo(50, 1);
                }, 500);

            });
        });

    </script>
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    <script>
        window.userId = {{ Auth::id() }};
    </script>
    <script>
        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error("{{ $error }}");
            @endforeach
        @endif
    </script>
    {{-- @stack('scripts') --}}


</body>

</html>