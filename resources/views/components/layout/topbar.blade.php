@props([
    'variant' => 'landing',
])

@if ($variant === 'landing')
    <nav class="navbar navbar-expand-lg navbar-landing fixed-top" id="navbar">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('assets/images/logo-dark.png') }}" class="card-logo card-logo-dark" alt="logo dark"
                    height="17">
                <img src="{{ asset('assets/images/logo-light.png') }}" class="card-logo card-logo-light" alt="logo light"
                    height="17">
            </a>
            <button class="navbar-toggler py-0 fs-20 text-body" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <i class="mdi mdi-menu"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mx-auto mt-2 mt-lg-0" id="navbar-example">
                    <li class="nav-item">
                        <a class="nav-link fs-14 active" href="#hero">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-14" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-14" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-14" href="#plans">Plans</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-14" href="#reviews">Reviews</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-14" href="#team">Team</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-14" href="#contact">Contact</a>
                    </li>
                </ul>

                <div>
                    <a href="{{ route('login') }}" class="btn btn-link fw-medium text-decoration-none text-dark">Sign
                        in</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Sign Up</a>
                </div>
            </div>
        </div>
    </nav>
    <div class="vertical-overlay" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent.show"></div>
@elseif ($variant === 'app')
    @php($user = auth()->user())
    <header id="page-topbar">
        <div class="layout-width">
            <div class="navbar-header">
                <div class="d-flex">
                    <div class="navbar-brand-box horizontal-logo">
                        <a href="{{ route('home') }}" class="logo logo-dark">
                            <span class="logo-sm">
                                <img src="{{ asset('assets/images/logo-sm.png') }}" alt="logo" height="22">
                            </span>
                            <span class="logo-lg">
                                <img src="{{ asset('assets/images/logo-dark.png') }}" alt="logo" height="17">
                            </span>
                        </a>

                        <a href="{{ route('home') }}" class="logo logo-light">
                            <span class="logo-sm">
                                <img src="{{ asset('assets/images/logo-sm.png') }}" alt="logo" height="22">
                            </span>
                            <span class="logo-lg">
                                <img src="{{ asset('assets/images/logo-light.png') }}" alt="logo" height="17">
                            </span>
                        </a>
                    </div>

                    <button type="button"
                        class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger shadow-none"
                        id="topnav-hamburger-icon">
                        <span class="hamburger-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                    </button>

                    <form class="app-search d-none d-md-block ms-2">
                        <div class="position-relative">
                            <input type="text" class="form-control" placeholder="Search..." autocomplete="off">
                            <span class="mdi mdi-magnify search-widget-icon"></span>
                        </div>
                    </form>
                </div>

                <div class="d-flex align-items-center">
                    <div class="dropdown d-md-none topbar-head-dropdown header-item">
                        <button class="btn btn-icon btn-topbar btn-ghost-primary rounded-circle" id="page-header-search-dropdown"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="bx bx-search fs-22"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0" aria-labelledby="page-header-search-dropdown">
                            <form class="p-3">
                                <div class="m-0">
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Search ..." aria-label="Search Result">
                                        <button class="btn btn-primary" type="submit"><i class="mdi mdi-magnify"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="dropdown ms-sm-3 header-item topbar-user">
                        <button type="button" class="btn shadow-none" id="page-header-user-dropdown" data-bs-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            <span class="d-flex align-items-center">
                                <img class="rounded-circle header-profile-user"
                                    src="{{ asset('assets/images/users/avatar-1.jpg') }}" alt="Header Avatar">
                                <span class="text-start ms-xl-2">
                                    <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">
                                        {{ $user?->name ?? 'Guest' }}
                                    </span>
                                    <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text text-muted">
                                        {{ $user?->username ?? __('Visitor') }}
                                    </span>
                                </span>
                            </span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <h6 class="dropdown-header">Welcome {{ $user?->name ?? 'Guest' }}!</h6>
                            <a class="dropdown-item" href="{{ route('landing') }}"><i
                                    class="mdi mdi-home text-muted fs-16 align-middle me-1"></i>
                                <span class="align-middle">Landing</span></a>
                            @auth
                                <a class="dropdown-item" href="{{ route('profile.edit') }}"><i
                                        class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i>
                                    <span class="align-middle">Profile</span></a>
                                <a class="dropdown-item" href="{{ route('auth.logout') }}"
                                onclick="event.preventDefault(); document.getElementById('topbar-logout-form').submit();">
                                    <i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i>
                                    <span class="align-middle">Logout</span>
                                </a>

                                <form id="topbar-logout-form"
                                    action="{{ route('auth.logout') }}"
                                    method="POST"
                                    class="d-none">
                                    @csrf
                                </form>
                            @else
                                <a class="dropdown-item" href="{{ route('login') }}">
                                    <i class="mdi mdi-login text-muted fs-16 align-middle me-1"></i>
                                    <span class="align-middle">Sign In</span>
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    @push('scripts')
        <script>
            (function($) {
                'use strict';
                const $logoutTrigger = $('#logout-trigger');
                if ($logoutTrigger.length) {
                    $logoutTrigger.on('click', function(e) {
                        e.preventDefault();
                        $.ajax({
                            url: '{{ route('auth.logout') }}',
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                window.location.href = response.redirect || '{{ route('landing') }}';
                            },
                            error: function() {
                                window.location.href = '{{ route('landing') }}';
                            }
                        });
                    });
                }
            })(window.jQuery);
        </script>
    @endpush
@else
    <header class="navbar navbar-expand bg-white border-bottom">
        <div class="container-fluid">
            <a class="navbar-brand fw-semibold" href="{{ url('/') }}">{{ config('app.name', 'Velzon') }}</a>
            <div class="ms-auto d-flex align-items-center gap-3">
                {{ $slot ?? '' }}
            </div>
        </div>
    </header>
@endif
