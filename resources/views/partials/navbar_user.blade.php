    <li>
        <a class="dropdown-item" href="javascript:void(0);">
        <div class="d-flex">
            <div class="flex-shrink-0 me-3">
            <!-- <div class="avatar avatar-online">
                <img src="{{ asset('assets') }}/img/avatars/1.png" alt class="h-auto rounded-circle" />
            </div> -->
            </div>
            <div class="flex-grow-1">
            <span class="fw-medium d-block">{{ session()->get('user')['username'] }}</span>
            <small class="text-muted">{{ session()->get('user')['user_group'] }}</small>
            </div>
        </div>
        </a>
    </li>
    <li>
        <div class="dropdown-divider"></div>
    </li>
    <li id="change-navbar">
        <a class="dropdown-item" href="javascript:void(0);">
        <i class="ti ti-menu-2 me-2 ti-sm"></i>
        <span class="align-middle">
            @if (session('navbar') == 'TopBar')
    
                Side Bar
            @else
                Top Bar
            @endif

        </span>
        </a>
    </li>
    <li>
        <a class="dropdown-item" href="setting">
        <i class="ti ti-settings me-2 ti-sm"></i>
        <span class="align-middle">Settings</span>
        </a>
    </li>
    
    <li>
        <div class="dropdown-divider"></div>
    </li>
    <li>
        <a class="dropdown-item" href="{{ route('logout') }}">
        <i class="ti ti-logout me-2 ti-sm"></i>
        <span class="align-middle">Log Out</span>
        </a>
    </li>