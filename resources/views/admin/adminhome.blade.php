@php
  $user = Auth::user();
  $isUrl = str_starts_with($user->profile_photo_path, 'http');
@endphp


<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Restaurant Admin</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="{{asset('admin/assets/vendors/mdi/css/materialdesignicons.min.css')}}">
  <link rel="stylesheet" href="{{asset('admin/assets/vendors/ti-icons/css/themify-icons.css')}}">
  <link rel="stylesheet" href="{{asset('admin/assets/vendors/css/vendor.bundle.base.css')}}">
  <link rel="stylesheet" href="{{asset('admin/assets/vendors/font-awesome/css/font-awesome.min.css')}}">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="{{asset('admin/assets/vendors/font-awesome/css/font-awesome.min.css')}}" />
  <link rel="stylesheet" href="{{asset('admin/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css')}}">
  <link rel="stylesheet" href="{{asset('admin/assets/css/style.css')}}">
  <!-- End layout styles -->
  <link rel="shortcut icon" href="{{asset('admin/assets/images/favicon.png')}}" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">


  {{-- @livewireStyles --}}


  <style>
    .sidebar .nav .nav-item.active>.nav-link .menu-title {
      color: #fb5849 !important;
    }

    .sidebar .nav .nav-item.active>.nav-link i {
      color: #fb5849 !important;
    }

    .bg-gradient-primary {
      background: linear-gradient(to right, #ec675b, #fb5849) !important;
    }

    .btn.btn-outline-primary {
      border-color: #fb5849 !important;
      color: #fb5849;
    }

    .btn.btn-primary {
      border-color: #fb5849 !important;
      background-color: #fb5849 !important;
      color: #fff;
    }

    /* .btn.btn-danger {
      border-color: #c01000 !important;
      background-color: #c01000 !important;
      color: #fff;
    } */

    .btn-outline-primary:hover,
    .btn-outline-primary:focus,
    .btn-outline-primary:active {
      background: linear-gradient(to right, #ec675b, #fb5849) !important;
      color: #ffffff;
    }

    /* .btn-outline-danger:hover,
    .btn-outline-danger:focus,
    .btn-outline-danger:active {
      background: linear-gradient(to right,  #c01000c1, #c01000) !important;
      color: #ffffff;
    } */

    .page-title .page-title-icon {
      box-shadow: none;
    }

    .sidebar .nav.sub-menu .nav-item .nav-link.active {
      color: #fb5849;
      background: transparent;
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
      justify-content: flex-end;
      font-size: 13px;
      padding-left: 0;
      list-style: none;
      display: flex;
    }

    .pagination .page-item {
      margin: 0 4px;
    }

    .pagination .page-link {
      background-color: #f2f4f7;
      /* خلفية هادية */
      border: 1px solid #c4ccd4;
      color: #4a5568;
      padding: 4px 8px;
      border-radius: 6px;
      text-decoration: none;
      transition: 0.2s all ease-in-out;
      line-height: 1;
    }

    .pagination .page-item.active .page-link {
      background-color: #5a7ca0;
      border-color: #5a7ca0;
      color: #fff;
      font-weight: bold;
    }

    .pagination .page-link:hover {
      background-color: #5a7ca0;
      border-color: #5a7ca0;
      color: #fff;
    }
  </style>
</head>

<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
        <a class="navbar-brand brand-logo" href="index.html"><img src="{{asset('assets/images/klassy-logo.png')}}"
            alt="logo" style="height: 45px;" /></a>
        <a class="navbar-brand brand-logo-mini ps-3" href="index.html"><img
            src="{{asset('assets/images/klassy-logo-mini.png')}}" alt="logo" style="height: 40px; width: 40px;" /></a>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-stretch">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
          <span class="mdi mdi-menu"></span>
        </button>
        <div class="search-field d-none d-md-block col-4">
          <form class="d-flex align-items-center h-100" method="GET" action="{{ route('search') }}">
            <div class="input-group w-100">
              <div class="input-group-prepend bg-transparent">
                <i class="input-group-text border-0 mdi mdi-magnify"></i>
              </div>
              <input type="text" name="q" class="form-control bg-transparent border-0"
                placeholder="{{ $searchPlaceholder ?? 'Search...' }}" value="{{ request('q') }}" autocomplete="off">
              <input type="hidden" name="page" value="{{ $currentPage ?? 'dashboard' }}">
            </div>
          </form>
        </div>

        <ul class="navbar-nav navbar-nav-right">
          <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" id="profileDropdown" href="#" data-bs-toggle="dropdown"
              aria-expanded="false">
              <div class="nav-profile-img">
                <img src="{{$user->image_path}}"
                  alt="image" class="rounded-circle" style="object-fit: cover;">
                <span class="availability-status online"></span>
              </div>
            </a>
            <div class="dropdown-menu navbar-dropdown" aria-labelledby="profileDropdown">
              <a class="dropdown-item" href="#">
                <i class="mdi mdi-cached me-2 text-success"></i> Activity Log </a>
              <div class="dropdown-divider"></div>

              <form method="POST" action="{{ route('logout') }}" id="logout-form">
                @csrf
                <a class="dropdown-item" href="#"
                  onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                  <i class="mdi mdi-logout me-2 text-primary"></i> Signout
                </a>
              </form>
            </div>
          </li>
          <li class="nav-item d-none d-lg-block full-screen-link">
            <a class="nav-link">
              <i class="mdi mdi-fullscreen" id="fullscreen-button"></i>
            </a>
          </li>

          <!-- Notification bell with dropdown -->
          <li class="nav-item dropdown">
            <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#"
              data-bs-toggle="dropdown">
              <i class="mdi mdi-bell-outline"></i>
              @if(auth()->user()->unreadNotifications->count() > 0)
          <span class="count-symbol bg-danger"></span>
        @endif
            </a>

            <div class="dropdown-menu  dropdown-menu-end navbar-dropdown preview-list"
              aria-labelledby="notificationDropdown" style="min-width: 350px; border-radius: 15px !important;">
              <h6 class="p-3 mb-0">Notifications</h6>
              <div class="dropdown-divider"></div>

              @forelse(auth()->user()->notifications->take(5) as $notification)
          <a class="dropdown-item preview-item py-2">
          <div class="preview-thumbnail">
            <div class="preview-icon bg-info">
            <i class="mdi mdi-bell"></i>
            </div>
          </div>
          <div class="preview-item-content flex-grow-1">
            <div class="d-flex justify-content-between align-items-center w-100">
            <h6 class="preview-subject font-weight-normal mb-0" style="font-size: 14px;">
              {{ $notification->data['title'] ?? 'Notification' }} <small class="text-muted"
              style="font-size: 12px;">
              ({{ $notification->created_at->diffForHumans() }})
              </small>
            </h6>

            </div>
            <p class="text-muted mt-1 mb-0" style="font-size: 13px;">
            {{ $notification->data['message'] ?? 'No message' }}
            </p>
          </div>
          </a>
          <div class="dropdown-divider"></div>
        @empty
          <p class="px-3 mb-0 text-muted">No notifications found</p>
        @endforelse

              <h6 class="p-3 mb-0 text-center">
                <a href="{{route('notifications.index')}}">See all notifications</a>
              </h6>
            </div>
          </li>



        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
          data-toggle="offcanvas">
          <span class="mdi mdi-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item nav-profile">
            <a href="#" class="nav-link">
              <div class="nav-profile-image">
                <img src="{{ $user->image_path}}"
                  alt="profile" class="rounded-circle" style="object-fit: cover;" />
                <span class="login-status online"></span>
                <!--change to offline or busy as needed-->
              </div>
              <div class="nav-profile-text d-flex flex-column">
                <span class="font-weight-bold mb-2">{{Auth::user()->name}}</span>
                <span class="text-secondary text-small">Admin</span>
              </div>
              <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
            </a>
          </li>

          <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a class="nav-link" href="{{route('dashboard')}}">
              <span class="menu-title">Dashboard</span>
              <i class="mdi mdi-home menu-icon"></i>
            </a>
          </li>
          <li class="nav-item {{ request()->routeIs('users.list') ? 'active' : '' }}">
            <a class="nav-link" href="{{route('users.list')}}">
              <span class="menu-title">Users</span>
              <i class="fa fa-users menu-icon"></i>
            </a>

          </li>
          <li class="nav-item {{ request()->is('orders') || request()->is('orders/*') ? 'active' : '' }}">
            <a class="nav-link " href="{{ route('orders.view') }}">
              <span class="menu-title">Orders</span>
              <i class="fa fa-reorder menu-icon"></i>
            </a>
          </li>

          <li class="nav-item {{ request()->routeIs('chef.view', 'chef.create', 'chef.edit') ? 'active' : '' }}">
            <a class="nav-link " href="{{route('chef.view')}}">
              <span class="menu-title">Chefs</span>
              <i class="mdi mdi-hat-fedora menu-icon"></i>
            </a>
          </li>



          <li class="nav-item {{ request()->routeIs('food.menu', 'food.create', 'food.edit') ? 'active' : '' }}"
            class="{{ request()->is('foods*') ? 'active' : '' }}">
            <a class="nav-link {{ request()->routeIs('food.menu', 'food.create') ? '' : 'collapsed' }}"
              data-bs-toggle="collapse" href="#foods-menu"
              aria-expanded="{{ request()->routeIs('food.menu', 'food.create') ? 'true' : 'false' }}"
              aria-controls="foods-menu">
              <span class="menu-title">Foods</span>
              <i class="fas fa-utensils menu-icon"></i>
            </a>
            <div class="collapse {{ request()->routeIs('food.menu', 'food.create') ? 'show' : '' }}" id="foods-menu">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item">
                  <a class="nav-link " href="{{ route('food.menu') }}">
                    Menu
                  </a>
                </li>
                {{-- <li class="nav-item">
                  <a class="nav-link {{ request()->routeIs('food.create') ? 'active' : '' }}"
                    href="{{ route('food.create') }}">
                    New Food
                  </a>
                </li> --}}
              </ul>
            </div>
          </li>
          <li class="nav-item {{ request()->routeIs('admin.reservations') ? 'active' : '' }}">
            <a class="nav-link" href="{{route('admin.reservation')}}">
              <span class="menu-title">Reservations</span>
              <i class="fas fa-calendar-check menu-icon"></i>
            </a>
          </li>
          <li class="nav-item {{request()->routeIs('custom.profile') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('custom.profile') }}">
              <span class="menu-title">Profile</span>
              <i class="fas fa-user-circle menu-icon"></i>
            </a>
          </li>

        </ul>
      </nav>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="page-header d-flex justify-content-between align-items-center">
            <h3 class="page-title d-flex align-items-center">
              <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="{{ isset($icon) ? $icon : 'mdi mdi-home' }}"></i>
              </span>
              {{-- العنوان يتغير تلقائياً حسب آخر جزء في الرابط --}}
              {{ isset($pagetitle) ? $pagetitle : 'Dashboard' }}

            </h3>

            @yield('breadcrumb')

          </div>

          <div class="row">
            @yield('content')
          </div>

        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2023 <a
                href="https://www.bootstrapdash.com/" target="_blank">BootstrapDash</a>. All rights reserved.</span>
            <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hand-crafted & made with <i
                class="mdi mdi-heart text-danger"></i></span>
          </div>
        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  @stack('scripts')
  {{--
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> --}}
  <!-- Toastr JS -->
  <!-- jQuery (يجب تحميله قبل أي سكريبت يستخدم toastr) -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Bootstrap Bundle with Popper -->

  <!-- Toastr -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

  <!-- إعداد toastr وعرض الرسائل -->
  <script>
    toastr.options = {
      "closeButton": true,
      "progressBar": true,
      "positionClass": "toast-bottom-right",
      "timeOut": "5000"
    };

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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
  <!-- plugins:js -->
  <script src="{{asset('admin/assets/vendors/js/vendor.bundle.base.js')}}"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="{{asset('admin/assets/vendors/chart.js/chart.umd.js')}}"></script>
  <script src="{{asset('admin/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="{{asset('admin/assets/js/off-canvas.js')}}"></script>
  <script src="{{asset('admin/assets/js/misc.js')}}"></script>
  <script src="{{asset('admin/assets/js/settings.js')}}"></script>
  <script src="{{asset('admin/assets/js/todolist.js')}}"></script>
  <script src="{{asset('admin/assets/js/jquery.cookie.js')}}"></script>
  <!-- endinject -->
  <!-- Custom js for this page -->
  <script src="{{asset('admin/assets/js/dashboard.js')}}"></script>
  <!-- End custom js for this page -->
  @livewireScripts
  <script src="//unpkg.com/alpinejs" defer></script>

</body>

</html>