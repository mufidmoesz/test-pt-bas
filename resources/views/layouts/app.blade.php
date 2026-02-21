@extends('layouts.base')

@section('title', trim($__env->yieldContent('page-title', 'Dashboard')) . ' | ' . config('app.name', 'Velzon'))
@section('body-class', 'app-body')

@section('body')
    <div id="layout-wrapper">
        <x-layout.topbar variant="app" />
        <x-layout.sidebar variant="vertical" />

        <div class="main-content">
            <x-layout.main>
                @yield('content')
            </x-layout.main>

            <x-layout.footer variant="app" />
        </div>
    </div>

    <div class="vertical-overlay"></div>

    <button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top">
        <i class="ri-arrow-up-line"></i>
    </button>
@endsection
