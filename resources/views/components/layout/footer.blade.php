@props([
    'variant' => 'landing',
])

@if ($variant === 'landing')
    <footer class="custom-footer bg-dark py-5 position-relative">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mt-4">
                    <div>
                        <img src="{{ asset('assets/images/logo-light.png') }}" alt="logo light" height="17">
                        <div class="mt-4 fs-13 text-white-50">
                            <p>Premium Multipurpose Admin &amp; Dashboard Template</p>
                            <p class="ff-secondary">Build eCommerce, CRM, CMS, Project Management apps, Admin Panels,
                                and more with Velzon.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7 ms-lg-auto">
                    <div class="row">
                        <div class="col-sm-4 mt-4">
                            <h5 class="text-white mb-0">Company</h5>
                            <div class="text-muted mt-3">
                                <ul class="list-unstyled ff-secondary footer-list fs-14">
                                    <li><a href="#hero">About Us</a></li>
                                    <li><a href="#services">Services</a></li>
                                    <li><a href="#plans">Plans</a></li>
                                    <li><a href="#contact">Contact</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-sm-4 mt-4">
                            <h5 class="text-white mb-0">Apps Pages</h5>
                            <div class="text-muted mt-3">
                                <ul class="list-unstyled ff-secondary footer-list fs-14">
                                    <li><a href="javascript:void(0);">Calendar</a></li>
                                    <li><a href="javascript:void(0);">Mailbox</a></li>
                                    <li><a href="javascript:void(0);">Chat</a></li>
                                    <li><a href="javascript:void(0);">Kanban</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-sm-4 mt-4">
                            <h5 class="text-white mb-0">Support</h5>
                            <div class="text-muted mt-3">
                                <ul class="list-unstyled ff-secondary footer-list fs-14">
                                    <li><a href="#faqs">FAQ</a></li>
                                    <li><a href="#contact">Help Center</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row text-center text-sm-start align-items-center mt-5">
                <div class="col-sm-6">
                    <p class="copy-rights mb-0 text-white-50">
                        &copy; <span id="footer-year">{{ date('Y') }}</span> Velzon - Themesbrand
                    </p>
                </div>
                <div class="col-sm-6">
                    <div class="text-sm-end mt-3 mt-sm-0">
                        <ul class="list-inline mb-0 footer-social-link">
                            <li class="list-inline-item">
                                <a href="javascript:void(0);" class="avatar-xs d-block">
                                    <div class="avatar-title rounded-circle">
                                        <i class="ri-facebook-fill"></i>
                                    </div>
                                </a>
                            </li>
                            <li class="list-inline-item">
                                <a href="javascript:void(0);" class="avatar-xs d-block">
                                    <div class="avatar-title rounded-circle">
                                        <i class="ri-github-fill"></i>
                                    </div>
                                </a>
                            </li>
                            <li class="list-inline-item">
                                <a href="javascript:void(0);" class="avatar-xs d-block">
                                    <div class="avatar-title rounded-circle">
                                        <i class="ri-linkedin-fill"></i>
                                    </div>
                                </a>
                            </li>
                            <li class="list-inline-item">
                                <a href="javascript:void(0);" class="avatar-xs d-block">
                                    <div class="avatar-title rounded-circle">
                                        <i class="ri-twitter-fill"></i>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>
@elseif ($variant === 'app')
    <footer class="footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    {{ date('Y') }} © {{ config('app.name', 'Velzon') }}.
                </div>
                <div class="col-sm-6">
                    <div class="text-sm-end d-none d-sm-block">
                        Design &amp; Develop by Themesbrand
                    </div>
                </div>
            </div>
        </div>
    </footer>
@else
    <footer class="footer border-top">
        <div class="container py-3 text-center text-muted">
            &copy; {{ date('Y') }} {{ config('app.name', 'Velzon') }}
        </div>
    </footer>
@endif
