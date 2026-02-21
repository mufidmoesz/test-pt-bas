@extends('layouts.landing')

@section('content')
    <section class="section pb-0 hero-section" id="hero">
        <div class="bg-overlay bg-overlay-pattern"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-sm-10">
                    <div class="text-center mt-lg-5 pt-5">
                        <h1 class="display-6 fw-semibold mb-3 lh-base">
                            The better way to manage your website with
                            <span class="text-success">Velzon</span>
                        </h1>
                        <p class="lead text-muted lh-base">
                            Velzon is a fully responsive, multipurpose, and premium Bootstrap 5 Admin &amp;
                            Dashboard Template built in multiple frameworks.
                        </p>

                        <div class="d-flex gap-2 justify-content-center mt-4">
                            <a href="{{ route('register') }}" class="btn btn-primary">Get Started
                                <i class="ri-arrow-right-line align-middle ms-1"></i></a>
                            <a href="#plans" class="btn btn-danger">View Plans
                                <i class="ri-eye-line align-middle ms-1"></i></a>
                        </div>
                    </div>

                    <div class="mt-4 mt-sm-5 pt-sm-5 mb-sm-n5 demo-carousel">
                        <div class="demo-img-patten-top d-none d-sm-block">
                            <img src="{{ asset('assets/images/landing/img-pattern.png') }}" class="d-block img-fluid"
                                alt="pattern top">
                        </div>
                        <div class="demo-img-patten-bottom d-none d-sm-block">
                            <img src="{{ asset('assets/images/landing/img-pattern.png') }}" class="d-block img-fluid"
                                alt="pattern bottom">
                        </div>
                        <div class="carousel slide carousel-fade" data-bs-ride="carousel">
                            <div class="carousel-inner shadow-lg p-2 bg-white rounded">
                                @foreach ([
        'default.png',
        'saas.png',
        'material.png',
        'minimal.png',
        'creative.png',
        'modern.png',
        'interactive.png',
    ] as $index => $demo)
                                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}" data-bs-interval="2000">
                                        <img src="{{ asset("assets/images/demos/$demo") }}" class="d-block w-100"
                                            alt="demo {{ $index + 1 }}">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="position-absolute start-0 end-0 bottom-0 hero-shape-svg">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120">
                <g fill="none">
                    <path d="M 0,118 C 288,98.6 1152,40.4 1440,21L1440 140L0 140z"></path>
                </g>
            </svg>
        </div>
    </section>

    <div class="pt-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center mt-5">
                        <h5 class="fs-20">Trusted <span class="text-primary text-decoration-underline">by</span> the
                            world's best</h5>
                        <div class="swiper trusted-client-slider mt-sm-5 mt-4 mb-sm-5 mb-4" dir="ltr">
                            <div class="swiper-wrapper">
                                @foreach (['amazon', 'walmart', 'lenovo', 'paypal', 'shopify', 'verizon'] as $client)
                                    <div class="swiper-slide">
                                        <div class="client-images">
                                            <img src="{{ asset("assets/images/clients/$client.svg") }}" alt="client"
                                                class="mx-auto img-fluid d-block">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="section" id="services">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="text-center mb-5">
                        <h3 class="fw-semibold">What Velzon Can Do?</h3>
                        <p class="text-muted">Harness the power of modular components to build dashboards faster.</p>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                @foreach ([
        ['icon' => 'ri-stack-line', 'title' => 'Modular Components', 'text' => 'Mix-and-match widgets to create unique dashboards.'],
        ['icon' => 'ri-magic-line', 'title' => 'Beautiful UI', 'text' => 'Crafted with attention to detail on every page.'],
        ['icon' => 'ri-flashlight-line', 'title' => 'Lightning Fast', 'text' => 'Optimized assets deliver excellent performance.'],
    ] as $service)
                    <div class="col-lg-4">
                        <div class="card text-center service-box h-100">
                            <div class="card-body">
                                <div class="service-icon bg-light rounded">
                                    <i class="{{ $service['icon'] }}"></i>
                                </div>
                                <h5 class="mt-4">{{ $service['title'] }}</h5>
                                <p class="text-muted">{{ $service['text'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section bg-light" id="features">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6">
                    <img src="{{ asset('assets/images/landing/features.png') }}" alt="features" class="img-fluid">
                </div>
                <div class="col-lg-6">
                    <div class="ms-lg-4">
                        <h3 class="fw-semibold mb-3">Features that help you move faster</h3>
                        <p class="text-muted">Multiple layouts, mode switches, and pre-built widgets help teams launch
                            scalable admin panels rapidly.</p>
                        <ul class="list-unstyled text-muted vstack gap-3">
                            <li><i class="ri-check-double-line text-success me-2"></i>Light/dark modes &amp; RTL
                                support</li>
                            <li><i class="ri-check-double-line text-success me-2"></i>Laravel, Vue, React &amp; more
                                stack support</li>
                            <li><i class="ri-check-double-line text-success me-2"></i>Well-documented with clean code
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="plans">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="text-center mb-5">
                        <h3 class="fw-semibold">Choose a plan</h3>
                        <p class="text-muted">Simple per-project pricing to match your roadmap.</p>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                @foreach ([
        ['title' => 'Starter', 'price' => '29', 'features' => ['Single project license', 'One year updates', 'Email support']],
        ['title' => 'Growth', 'price' => '79', 'features' => ['Unlimited projects', 'Lifetime updates', 'Priority support']],
        ['title' => 'Enterprise', 'price' => '129', 'features' => ['Extended license', 'Dedicated engineer', 'Design assets']],
    ] as $plan)
                    <div class="col-lg-4">
                        <div class="card pricing-box ribbon-box right h-100">
                            <div class="card-body">
                                <div class="ribbon ribbon-info">{{ $plan['title'] }}</div>
                                <h5 class="fs-17">{{ $plan['title'] }}</h5>
                                <h2 class="mt-4 mb-1">$ {{ $plan['price'] }} <small class="fs-12 text-muted">/ license</small>
                                </h2>
                                <ul class="list-unstyled text-muted vstack gap-2 mt-4">
                                    @foreach ($plan['features'] as $item)
                                        <li><i class="ri-checkbox-circle-line text-success me-2"></i>{{ $item }}</li>
                                    @endforeach
                                </ul>
                                <div class="mt-4">
                                    <a href="{{ route('register') }}" class="btn btn-soft-primary w-100">Get Started</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section bg-primary" id="reviews">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6">
                    <div class="text-white">
                        <h3 class="fw-semibold">Loved by teams worldwide</h3>
                        <p class="text-white-50">Developers, designers, and product teams choose Velzon for its flexible
                            architecture and polished UI.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="swiper client-review-swiper rounded" dir="ltr">
                        <div class="swiper-wrapper">
                            @foreach ([
        ['text' => 'Theme is great and the support team is super helpful.', 'author' => 'gregoriusus', 'role' => 'Skote User'],
        ['text' => 'Awesome support. Everything looks clean and good. Highly recommended!', 'author' => 'GeekyGreenOwl', 'role' => 'Skote User'],
        ['text' => 'Amazing template, clean code and great documentation.', 'author' => 'sreeks456', 'role' => 'Veltrix User'],
    ] as $review)
                                <div class="swiper-slide">
                                    <div class="row justify-content-center">
                                        <div class="col-10">
                                            <div class="text-white-50">
                                                <p class="fs-20 ff-secondary mb-4">" {{ $review['text'] }} "</p>
                                                <div>
                                                    <h5 class="text-white mb-0">{{ $review['author'] }}</h5>
                                                    <p class="mb-0">{{ $review['role'] }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper-button-next bg-white rounded-circle"></div>
                        <div class="swiper-button-prev bg-white rounded-circle"></div>
                        <div class="swiper-pagination position-relative mt-2"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 position-relative bg-light" id="team">
        <div class="container">
            <div class="row text-center gy-4">
                @foreach ([
        ['count' => '100', 'label' => 'Projects Completed'],
        ['count' => '24', 'label' => 'Layouts'],
        ['count' => '55', 'label' => 'Integrations'],
        ['count' => '100', 'label' => 'Happy Clients'],
    ] as $stat)
                    <div class="col-lg-3 col-6">
                        <h2 class="mb-2"><span class="counter-value" data-target="{{ $stat['count'] }}">0</span>+</h2>
                        <div class="text-muted">{{ $stat['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section" id="contact">
        <div class="container">
            <div class="row gy-4 align-items-center">
                <div class="col-lg-6">
                    <div>
                        <h3 class="fw-semibold">Ready to build?</h3>
                        <p class="text-muted">Share your project needs and our team will get back to you quickly.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body p-4">
                            <form id="contactForm" action="{{ route('contact.submit') }}" method="POST" novalidate>
                                @csrf
                                <div class="alert alert-success d-none" id="contactSuccess"></div>
                                <div class="alert alert-danger d-none" id="contactError"></div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-4">
                                            <label for="contact-name" class="form-label fs-13">Name</label>
                                            <input name="name" id="contact-name" type="text"
                                                class="form-control bg-light border-light" placeholder="Your name*"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-4">
                                            <label for="contact-email" class="form-label fs-13">Email</label>
                                            <input name="email" id="contact-email" type="email"
                                                class="form-control bg-light border-light" placeholder="Your email*"
                                                required>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label for="contact-subject" class="form-label fs-13">Subject</label>
                                    <input type="text" class="form-control bg-light border-light" id="contact-subject"
                                        name="subject" placeholder="Your Subject.." required />
                                </div>
                                <div class="mb-4">
                                    <label for="contact-message" class="form-label fs-13">Message</label>
                                    <textarea name="message" id="contact-message" rows="3"
                                        class="form-control bg-light border-light" placeholder="Your message..." required></textarea>
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary" id="contactSubmitBtn">
                                        <span class="spinner-border spinner-border-sm me-2 d-none" role="status"
                                            aria-hidden="true"></span>
                                        Send Message
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function($) {
            'use strict';
            const $form = $('#contactForm');
            if (!$form.length) {
                return;
            }

            const $success = $('#contactSuccess');
            const $error = $('#contactError');
            const $button = $('#contactSubmitBtn');
            const $spinner = $button.find('.spinner-border');

            $form.on('submit', function(event) {
                event.preventDefault();
                $success.addClass('d-none').text('');
                $error.addClass('d-none').text('');

                $spinner.removeClass('d-none');
                $button.prop('disabled', true);

                $.ajax({
                    url: $form.attr('action'),
                    method: 'POST',
                    data: $form.serialize(),
                    success: function(response) {
                        $success.removeClass('d-none').text(response.message || 'Message sent successfully.');
                        $form.trigger('reset');
                    },
                    error: function(xhr) {
                        const message = xhr.responseJSON?.message ||
                            'Failed to submit your message. Please try again later.';
                        $error.removeClass('d-none').text(message);
                    },
                    complete: function() {
                        $spinner.addClass('d-none');
                        $button.prop('disabled', false);
                    }
                });
            });
        })(window.jQuery);
    </script>
@endpush
