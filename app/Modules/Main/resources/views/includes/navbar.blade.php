@inject('companyService', 'App\Modules\Settings\Services\CompanyService')
@php
$company = $companyService->get();
@endphp

<header id="page-topbar">
    <div class="navbar-header">
        <!-- Left Side: Logo + Menu Toggle -->
        <div class="d-flex align-items-center">
            <!-- Logo -->
            <div class="navbar-brand-box">
                <a href="{{ route('dashboard.home') }}" class="logo logo-dark">
                    <span class="logo-lg" style="font-size: 1.5rem; font-weight: 700; color: var(--gray-800); letter-spacing: -0.5px;">
                        Flynora
                    </span>
                </a>
            </div>

            @inject('themeService', 'App\Modules\Settings\Services\ThemeService')
            @php
            $layoutType = $themeService->get('layout_type') ?? 'vertical';
            @endphp

            <!-- Menu Toggle -->
            @if($layoutType == 'vertical')
            <button type="button" class="btn btn-sm header-item menu-toggle-btn" id="vertical-menu-btn">
                <i class="fa fa-fw fa-bars"></i>
            </button>
            @endif
        </div>

        <!-- Right Side: Dark Mode + User Profile -->
        <div class="d-flex align-items-center gap-2">
            <!-- Dark Mode Toggle -->
            @php
            $theme = $themeService->get();
            $isCustomTheme = ($theme['topbar_color'] ?? '') == 'custom' || ($theme['sidebar_color'] ?? '') == 'custom' || ($theme['footer_color'] ?? '') == 'custom';
            @endphp

            @if(!$isCustomTheme)
            <button type="button" class="btn header-item" id="mode-setting-btn">
                <i class="bx bx-moon font-size-20 layout-mode-dark"></i>
                <i class="bx bx-sun font-size-20 layout-mode-light"></i>
            </button>
            @endif

            <!-- Notification Dropdown -->
            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item noti-icon" id="page-header-notifications-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="bx bx-bell"></i>
                    <span class="badge bg-danger rounded-pill">3</span>
                </button>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0" aria-labelledby="page-header-notifications-dropdown">
                    <div class="p-3">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="m-0">Notifications</h6>
                            </div>
                            <div class="col-auto">
                                <a href="#!" class="small">View All</a>
                            </div>
                        </div>
                    </div>
                    <div data-simplebar style="max-height: 230px;">
                        <x-Main::premium.notification-item
                            title="Your order is placed"
                            description="If several languages coalesce the grammar"
                            time="3 min ago" />

                        <x-Main::premium.notification-item
                            title="James Lemire"
                            description="It will seem like simplified English."
                            time="1 hours ago" />

                        <x-Main::premium.notification-item
                            title="Your item is shipped"
                            description="If several languages coalesce the grammar"
                            time="3 min ago" />
                    </div>
                </div>

                <!-- User Profile -->
                <div class="dropdown d-inline-block">
                    <button type="button" class="btn header-item user-avatar-btn" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <div class="user-icon-box">
                            <i class="bx bx-user"></i>
                        </div>
                        <span class="d-none d-xl-inline-block ms-2 fw-medium font-size-14">{{ auth()->user()->name ?? 'User' }}</span>
                        <i class="mdi mdi-chevron-down d-none d-xl-inline-block ms-1"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <!-- item-->
                        <a class="dropdown-item" href="{{ route('dashboard.user.profile') }}"><i class="bx bx-user font-size-16 align-middle me-1"></i> Profile</a>
                        @can("user-change-password")
                        <a class="dropdown-item" href="javascript:void(0)" route="{{ route('dashboard.user.profile.change-password') }}" data-toggle="dynamicModal"><i class="bx bx-lock font-size-16 align-middle me-1"></i> Change Password</a>
                        @endcan
                        <div class="dropdown-divider"></div>
                        @if (session()->has('impersonate_id'))
                        <a class="dropdown-item text-warning" href="{{ route('dashboard.user.impersonate.leave') }}"><i class="fa fa-times me-2"></i> Leave Impersonation</a>
                        @endif
                        <a class="dropdown-item text-danger" href="{{ route('auth.logout') }}"><i class="bx bx-power-off font-size-16 align-middle me-1 text-danger"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
</header>