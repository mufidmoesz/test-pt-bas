@props([
    'variant' => 'vertical',
    'class' => '',
])

@php($isHome = request()->routeIs('home'))
@php($isCustomers = request()->routeIs('customers.*'))

@if ($variant === 'none')
    {{-- Sidebar intentionally hidden --}}
@else
    <div class="app-menu navbar-menu {{ $class }}">
        <div class="navbar-brand-box">
            <a href="{{ url('/') }}" class="logo logo-dark">
                <span class="logo-sm">
                    <img src="{{ asset('assets/images/logo-sm.png') }}" alt="logo" height="22">
                </span>
                <span class="logo-lg">
                    <img src="{{ asset('assets/images/logo-dark.png') }}" alt="logo" height="17">
                </span>
            </a>
            <a href="{{ url('/') }}" class="logo logo-light">
                <span class="logo-sm">
                    <img src="{{ asset('assets/images/logo-sm.png') }}" alt="logo" height="22">
                </span>
                <span class="logo-lg">
                    <img src="{{ asset('assets/images/logo-light.png') }}" alt="logo" height="17">
                </span>
            </a>
        </div>

        <div id="scrollbar">
            <div class="container-fluid">
                <ul class="navbar-nav" id="navbar-nav">
                    <li class="menu-title"><span>Menu</span></li>

                    <li class="nav-item">
                        <a class="nav-link menu-link" data-bs-toggle="collapse" role="button"
                            aria-expanded="{{ $isHome ? 'true' : 'false' }}" aria-controls="sidebarDashboards"
                            href="#sidebarDashboards">
                            <i class="mdi mdi-speedometer"></i> <span>Dashboards</span>
                        </a>
                        <div class="collapse menu-dropdown {{ $isHome ? 'show' : '' }}" id="sidebarDashboards">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('home') }}"
                                        class="nav-link {{ $isHome ? 'active' : '' }}">Overview</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">CRM</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">Ecommerce</a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('customers.index') }}"
                            class="nav-link menu-link {{ $isCustomers ? 'active' : '' }}">
                            <i class="mdi mdi-account-multiple-outline"></i> <span>Customers</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarApps" href="#sidebarApps">
                            <i class="mdi mdi-view-grid-plus-outline"></i> <span>Apps</span>
                        </a>
                        <div class="collapse menu-dropdown" id="sidebarApps">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">Calendar</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">Chat</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">Email</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">Tasks</a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="menu-title"><span>Pages</span></li>
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#sidebarAuth" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarAuth">
                            <i class="mdi mdi-account-circle-outline"></i> <span>Authentication</span>
                        </a>
                        <div class="collapse menu-dropdown" id="sidebarAuth">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('login') }}" class="nav-link">Sign In</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('register') }}" class="nav-link">Sign Up</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endif
