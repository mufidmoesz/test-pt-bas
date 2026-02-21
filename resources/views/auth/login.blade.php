@extends('layouts.auth')

@section('page-title', 'Sign In')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="text-center mt-sm-5 mb-4 text-white-50">
                <a href="{{ url('/') }}" class="d-inline-block auth-logo">
                    <img src="{{ asset('assets/images/logo-light.png') }}" alt="logo" height="20">
                </a>
                <p class="mt-3 fs-15 fw-medium">Premium Admin &amp; Dashboard Template</p>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6 col-xl-5">
            <div class="card mt-4">
                <div class="card-body p-4">
                    <div class="text-center mt-2">
                        <h5 class="text-primary">Welcome Back!</h5>
                        <p class="text-muted">Sign in to continue.</p>
                    </div>
                    <div class="p-2 mt-4">
                        <form id="loginForm" method="POST" action="{{ route('auth.login') }}" novalidate>
                            @csrf
                            <div class="alert alert-danger d-none" id="loginError"></div>

                            <div class="mb-3">
                                <label for="login-username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="login-username" name="username"
                                    placeholder="Enter username" required>
                            </div>

                            <div class="mb-3">
                                <div class="float-end">
                                    <a href="javascript:void(0);" class="text-muted">Forgot password?</a>
                                </div>
                                <label class="form-label" for="login-password">Password</label>
                                <div class="position-relative auth-pass-inputgroup mb-3">
                                    <input type="password" class="form-control pe-5 password-input" placeholder="Enter password"
                                        id="login-password" name="password" required minlength="6">
                                    <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted shadow-none password-addon"
                                        type="button"><i class="ri-eye-fill align-middle"></i></button>
                                </div>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" id="login-remember"
                                    name="remember">
                                <label class="form-check-label" for="login-remember">Remember me</label>
                            </div>

                            <div class="mt-4">
                                <button class="btn btn-success w-100 d-flex align-items-center justify-content-center gap-2"
                                    type="submit" id="loginSubmit">
                                    <span class="spinner-border spinner-border-sm d-none" role="status"
                                        aria-hidden="true"></span>
                                    <span class="btn-text">Sign In</span>
                                </button>
                            </div>

                            <div class="mt-4 text-center">
                                <p class="mb-0">Don't have an account?
                                    <a href="{{ route('register') }}" class="fw-semibold text-primary text-decoration-underline">
                                        Signup
                                    </a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function () {

    const $form = $('#loginForm');
    const $error = $('#loginError');
    const $button = $('#loginSubmit');
    const $spinner = $button.find('.spinner-border');
    const $text = $button.find('.btn-text');

    if (!$form.length) return;

    function setLoading(state) {
        $spinner.toggleClass('d-none', !state);
        $button.prop('disabled', state);
        $text.text(state ? 'Signing in...' : 'Sign In');
    }

    $form.on('submit', function (e) {
        e.preventDefault();

        $error.addClass('d-none').text('');
        setLoading(true);

        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            data: $form.serialize(),
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            success: function (response) {

                if (response.redirect) {
                    window.location.href = response.redirect;
                } else {
                    window.location.href = "{{ route('home') }}";
                }
            },
            error: function (xhr) {

                let message = 'Login failed.';

                if (xhr.responseJSON) {
                    if (xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    if (xhr.responseJSON.errors) {
                        message = Object.values(xhr.responseJSON.errors)
                            .flat()
                            .join('\n');
                    }
                }

                $error.removeClass('d-none').text(message);
            },
            complete: function () {
                setLoading(false);
            }
        });
    });

});
</script>
@endpush
