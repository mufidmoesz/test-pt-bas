@extends('layouts.base')

@section('title', 'Landing | ' . config('app.name', 'Velzon'))
@section('body-class', 'landing-body')
@section('body-attributes', 'data-bs-spy="scroll" data-bs-target="#navbar-example"')

@section('body')
    <div class="layout-wrapper landing">
        @hasSection('topbar')
            @yield('topbar')
        @else
            <x-layout.topbar variant="landing" />
        @endif

        @hasSection('sidebar')
            @yield('sidebar')
        @else
            <x-layout.sidebar variant="none" />
        @endif

        <x-layout.main class="landing-main">
            @yield('content')
        </x-layout.main>

        @hasSection('footer')
            @yield('footer')
        @else
            <x-layout.footer variant="landing" />
        @endif
    </div>
@endsection

@push('styles')
    <link href="{{ asset('assets/libs/swiper/swiper-bundle.min.css') }}" rel="stylesheet" />
@endpush

@push('scripts')
    <script src="{{ asset('assets/libs/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/landing.init.js') }}"></script>
@endpush
