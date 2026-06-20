<!-- navbar vertical -->
<div class="app-menu">
    <div class="navbar-vertical navbar nav-dashboard">
        <div class="h-100" data-simplebar>
            <!-- Brand logo -->
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <img src="{{ isset($admin_setting->logo) ? asset($admin_setting->logo) : asset('uploads/default.png') }}" />
            </a>
            <!-- Navbar nav -->
            <ul class="navbar-nav flex-column" id="sideNavbar">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard') }}">
                        <i data-feather="home" class="nav-icon me-2 icon-xxs"></i>
                        Dashboard
                    </a>
                </li>

                {{-- Banner Management --}}
                <li class="nav-item {{ request()->routeIs('banner.*') ? 'active' : '' }}">
                    <a class="nav-link has-arrow" data-bs-toggle="collapse" data-bs-target="#bannerManagementCollapse"
                        aria-expanded="{{ request()->routeIs('banner.*') ? 'true' : 'false' }}"
                        aria-controls="bannerManagementCollapse">
                        <i data-feather="image" class="nav-icon me-2 icon-xxs"></i>
                        Banner Management
                    </a>
                    <div id="bannerManagementCollapse"
                        class="collapse {{ request()->routeIs('banner.*') ? 'show' : '' }}"
                        data-bs-parent="#sidebarMenu">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('banner.index*') ? 'active' : '' }}"
                                    href="{{ route('banner.index') }}">Banner</a>
                            </li>
                        </ul>
                    </div>
                </li>

                {{-- Amenities --}}
                <li class="nav-item {{ request()->routeIs('amenities.category.*') ? 'active' : '' }}">
                    <a class="nav-link has-arrow" data-bs-toggle="collapse" data-bs-target="#aminitiesCategoryCollapse"
                        aria-expanded="{{ request()->routeIs('banner.*') ? 'true' : 'false' }}"
                        aria-controls="aminitiesCategoryCollapse">
                        <i data-feather="layers" class="nav-icon me-2 icon-xxs"></i>
                        Amenities
                    </a>
                    <div id="aminitiesCategoryCollapse"
                        class="collapse {{ request()->routeIs('amenities.category.*') ? 'show' : '' }}"
                        data-bs-parent="#sidebarMenu">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('amenities.category.index*') ? 'active' : '' }}"
                                    href="{{ route('amenities.category.index') }}">Amenities Category</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('amenities.category.feature*') ? 'active' : '' }}"
                                    href="{{ route('amenities.category.feature') }}">Amenities Feature</a>
                            </li>
                        </ul>
                    </div>
                </li>

                {{-- Appartment Management --}}
                <li class="nav-item {{ request()->routeIs('appartment.*') ? 'active' : '' }}">
                    <a class="nav-link has-arrow" data-bs-toggle="collapse" data-bs-target="#appartmentCategoryCollapse"
                        aria-expanded="{{ request()->routeIs('appartment.*') ? 'true' : 'false' }}"
                        aria-controls="appartmentCategoryCollapse">
                        <i data-feather="home" class="nav-icon me-2 icon-xxs"></i>
                        Appartment Management
                    </a>
                    <div id="appartmentCategoryCollapse"
                        class="collapse {{ request()->routeIs('appartment.*') ? 'show' : '' }}"
                        data-bs-parent="#sidebarMenu">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('appartment.index*') ? 'active' : '' }}"
                                    href="{{ route('appartment.index') }}">Appartment</a>
                            </li>
                        </ul>
                    </div>
                </li>

                {{-- Booking Management --}}
                <li class="nav-item {{ request()->routeIs('booking.*') ? 'active' : '' }}">
                    <a class="nav-link has-arrow" data-bs-toggle="collapse" data-bs-target="#bookingCategoryCollapse"
                        aria-expanded="{{ request()->routeIs('booking.*') ? 'true' : 'false' }}"
                        aria-controls="bookingCategoryCollapse">
                        <i data-feather="book" class="nav-icon me-2 icon-xxs"></i>
                        Booking Management
                    </a>
                    <div id="bookingCategoryCollapse"
                        class="collapse {{ request()->routeIs('booking.*') ? 'show' : '' }}"
                        data-bs-parent="#sidebarMenu">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('booking.index*') ? 'active' : '' }}"
                                    href="{{ route('booking.index') }}">Booking List</a>
                            </li>
                        </ul>
                    </div>
                </li>

                {{-- Maintenance Requests --}}
                <li class="nav-item {{ request()->routeIs('maintaince.*') ? 'active' : '' }}">
                    <a class="nav-link has-arrow" data-bs-toggle="collapse" data-bs-target="#maintainceCollapse"
                        aria-expanded="{{ request()->routeIs('maintaince.*') ? 'true' : 'false' }}"
                        aria-controls="maintainceCollapse">
                        <i data-feather="tool" class="nav-icon me-2 icon-xxs"></i>
                        Maintenance Requests
                    </a>
                    <div id="maintainceCollapse"
                        class="collapse {{ request()->routeIs('maintaince.*') ? 'show' : '' }}"
                        data-bs-parent="#sidebarMenu">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('maintaince.index*') ? 'active' : '' }}"
                                    href="{{ route('maintaince.index') }}">Request List</a>
                            </li>
                        </ul>
                    </div>
                </li>

                {{-- FAQs --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('faq.index') ? 'active' : '' }}" href="{{ route('faq.index') }}">
                        <i data-feather="help-circle" class="nav-icon me-2 icon-xxs"></i>
                        FAQs
                    </a>
                </li>

                {{-- Dynamic Pages --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dynamic-pages.index') }}">
                        <i data-feather="file-text" class="nav-icon me-2 icon-xxs"></i>
                        Dynamic Pages
                    </a>
                </li>

                {{-- User Contact --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact.index') }}">
                        <i data-feather="mail" class="nav-icon me-2 icon-xxs"></i>
                        User Contact
                    </a>
                </li>

            

                {{-- Settings --}}
                <li class="nav-item {{ request()->routeIs('profile.*', 'mail.*', 'system.*', 'admin.*') ? 'active' : '' }}">
                    <a class="nav-link has-arrow" href="" data-bs-toggle="collapse"
                        data-bs-target="#settingsCollapse"
                        aria-expanded="{{ request()->routeIs('profile.*', 'mail.*', 'system.*', 'admin.*') ? 'true' : 'false' }}"
                        aria-controls="settingsCollapse">
                        <i data-feather="settings" class="nav-icon me-2 icon-xxs"></i>
                        Settings
                    </a>
                    <div id="settingsCollapse"
                        class="collapse {{ request()->routeIs('profile.*', 'mail.*', 'system.*', 'admin.*') ? 'show' : '' }}"
                        data-bs-parent="#sidebarMenu">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('profile.index') ? 'active' : '' }}"
                                    href="{{ route('profile.index') }}">Profile Setting</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('system.index') ? 'active' : '' }}"
                                    href="{{ route('system.index') }}">Website Setting</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.setting.index') ? 'active' : '' }}"
                                    href="{{ route('admin.setting.index') }}">Admin Setting</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('mail.index') ? 'active' : '' }}"
                                    href="{{ route('mail.index') }}">Mail Setting</a>
                            </li>
                        </ul>
                    </div>
                </li>

            </ul>
        </div>
    </div>
</div>
