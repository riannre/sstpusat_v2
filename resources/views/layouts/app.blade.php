<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr"
  data-theme="theme-default"
  data-assets-path="{{ asset('assets') }}/"
  data-template="horizontal-menu-template">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SST')</title>

    @include('partials.header')
    
    @stack('styles')
    <style>
      .menu-item, .text-sm{
        font-size:12px
      }

      .bootstrap-select.is-invalid .dropdown-toggle {
          border-color: #dc3545 !important;
      }

      .bootstrap-select.is-invalid .dropdown-toggle:focus {
          border-color: #dc3545 !important;
          box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
      }
    </style>
  </head>

  <body>
    <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
      <div class="layout-container" x-data>

        <!-- Navbar -->

        <nav class="layout-navbar navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
            <div class="container-xxl">
            <div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-4">
                <a href="index.html" class="app-brand-link gap-2">
                <span class="app-brand-logo demo">
                    <img src="{{ asset('sst-logo.jpg') }}" width="20px">
                </span>
                <span class="app-brand-text demo menu-text fw-bold">SST PUSAT</span>
                </a>

                <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-xl-none">
                <i class="ti ti-x ti-sm align-middle"></i>
                </a>
            </div>

            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="ti ti-menu-2 ti-sm"></i>
                </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                <ul class="navbar-nav flex-row align-items-center ms-auto">
                
                <!-- Search -->
                <li class="nav-item navbar-search-wrapper me-2 me-xl-0" id="navbar-search">
                    <a class="nav-link search-toggler" href="javascript:void(0);">
                    <i class="ti ti-search ti-md"></i>
                    </a>
                </li>
                <!-- /Search -->

                <li class="nav-item me-2 me-xl-0">
                    <a class="nav-link " href="javascript:void(0);" @click=startTour>
                    <i class="ti ti-question-mark ti-md"></i>
                    </a>
                </li>

                <!-- Style Switcher -->
                <li class="nav-item dropdown-style-switcher dropdown me-2 me-xl-0" id="navbar-theme">
                    <a class="nav-link dropdown-toggle hide-arrow" id="tour-theme" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <i class="ti ti-md"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-styles" id="tour-theme-menu">
                    <li>
                        <a class="dropdown-item" href="javascript:void(0);" data-theme="light">
                        <span class="align-middle"><i class="ti ti-sun me-2"></i>Light</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="javascript:void(0);" data-theme="dark">
                        <span class="align-middle"><i class="ti ti-moon me-2"></i>Dark</span>
                        </a>
                    </li>
                    </ul>
                </li>
                <!-- / Style Switcher-->

                <!-- Notification -->
                <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
                    <a
                    class="nav-link dropdown-toggle hide-arrow"
                    href="javascript:void(0);"
                    data-bs-toggle="dropdown"
                    data-bs-auto-close="outside"
                    aria-expanded="false">
                    <i class="ti ti-bell ti-md"></i>
                    <span class="badge bg-danger rounded-pill badge-notifications">5</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end py-0">
                    <li class="dropdown-menu-header border-bottom">
                        <div class="dropdown-header d-flex align-items-center py-3">
                        <h5 class="text-body mb-0 me-auto">Notification</h5>
                        <a
                            href="javascript:void(0)"
                            class="dropdown-notifications-all text-body"
                            data-bs-toggle="tooltip"
                            data-bs-placement="top"
                            title="Mark all as read"
                            ><i class="ti ti-mail-opened fs-4"></i
                        ></a>
                        </div>
                    </li>
                    <li class="dropdown-notifications-list scrollable-container">
                        <ul class="list-group list-group-flush">
                        <li class="list-group-item list-group-item-action dropdown-notifications-item">
                            <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <div class="avatar">
                                <img src="{{ asset('assets') }}/img/avatars/1.png" alt class="h-auto rounded-circle" />
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">Congratulation Lettie 🎉</h6>
                                <p class="mb-0">Won the monthly best seller gold badge</p>
                                <small class="text-muted">1h ago</small>
                            </div>
                            <div class="flex-shrink-0 dropdown-notifications-actions">
                                <a href="javascript:void(0)" class="dropdown-notifications-read"
                                ><span class="badge badge-dot"></span
                                ></a>
                                <a href="javascript:void(0)" class="dropdown-notifications-archive"
                                ><span class="ti ti-x"></span
                                ></a>
                            </div>
                            </div>
                        </li>
                        <li class="list-group-item list-group-item-action dropdown-notifications-item">
                            <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <div class="avatar">
                                <span class="avatar-initial rounded-circle bg-label-danger">CF</span>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">Charles Franklin</h6>
                                <p class="mb-0">Accepted your connection</p>
                                <small class="text-muted">12hr ago</small>
                            </div>
                            <div class="flex-shrink-0 dropdown-notifications-actions">
                                <a href="javascript:void(0)" class="dropdown-notifications-read"
                                ><span class="badge badge-dot"></span
                                ></a>
                                <a href="javascript:void(0)" class="dropdown-notifications-archive"
                                ><span class="ti ti-x"></span
                                ></a>
                            </div>
                            </div>
                        </li>
                        </ul>
                    </li>
                    <li class="dropdown-menu-footer border-top">
                        <a
                        href="javascript:void(0);"
                        class="dropdown-item d-flex justify-content-center text-primary p-2 h-px-40 mb-1 align-items-center">
                        View all notifications
                        </a>
                    </li>
                    </ul>
                </li>
                <!--/ Notification -->

                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown" id="navbar-user">
                    <a class="nav-link dropdown-toggle hide-arrow" id="tour-user-toggle" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <!-- <div class="avatar avatar-online"> -->
                        <!-- <img src="{{ asset('assets') }}/img/avatars/1.png" alt class="h-auto rounded-circle" /> -->
                        <i class="ti ti-user ti-md"></i>
                    <!-- </div> -->
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" id="tour-user-menu">
                        @include('partials.navbar_user')
                    </ul>
                </li>
                <!--/ User -->
                </ul>
            </div>

            <!-- Search Small Screens -->
            <div class="navbar-search-wrapper search-input-wrapper container-xxl d-none">
                <input
                type="text"
                class="form-control search-input border-0"
                placeholder="Search..."
                aria-label="Search..." />
                <i class="ti ti-x ti-sm search-toggler cursor-pointer"></i>
            </div>
            </div>
        </nav>

        <!-- / Navbar -->

        <div class="layout-page">
          <div class="content-wrapper">

            <!-- Menu -->
            <aside id="layout-menu" class="layout-menu-horizontal menu-horizontal menu bg-menu-theme flex-grow-0">
              <div class="container-xxl d-flex h-100">
                <ul class="menu-inner">
                  <li class="menu-item">
                      <a href="http://localhost/sstpusat" class="menu-link" >
                          <div>ERP v1</div>
                      </a>
                  </li>

                  @if (session()->get('kategori_menu') === 'ERP')
                  <li class="menu-item @if (request()->is('dashboard')) active @endif">
                      <a href="dashboard" class="menu-link">
                          <div>Dashboard</div>
                      </a>
                  </li>
                  @endif

                  @if (session()->get('kategori_menu') === 'ERP')
                      <li class="menu-item">
                          <a href="Dashboard_pengajuan" class="menu-link">
                              <div>Usulan Pengajuan</div>
                          </a>
                      </li>
                  @else
                        <li class="menu-item">
                          <a href="/" class="menu-link">
                              <div>Kembali ERP</div>
                          </a>
                      </li>
                  @endif

                  @foreach ($menus as $menu)
                      @if (!$menu['hide_menu']) 
                        @include('partials.menu-item', ['menu' => $menu])
                      @endif
                  @endforeach
                 

                </ul>
              </div>
            </aside>
            <!-- / Menu -->

            

            <div class="container-xxl flex-grow-1 container-p-y">
              @yield('content')
            </div>

            <!-- Footer -->
            <footer class="content-footer footer bg-footer-theme">
                <div class="container-xxl">
                <div
                    class="footer-container d-flex align-items-center justify-content-between py-2 flex-md-row flex-column">
                    <div>
                    ©
                    <script>
                        document.write(new Date().getFullYear());
                    </script>
                    , SAPTA SARITAMA
                    </div>
                </div>
                </div>
            </footer>
            <!-- / Footer -->
            

            <div class="content-backdrop fade"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="layout-overlay layout-menu-toggle"></div>
    <div class="drag-target"></div>

    @include('partials.footer')
    
    @stack('scripts')
  </body>
</html>