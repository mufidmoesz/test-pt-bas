@extends('layouts.auth')

@section('page-title', 'Sign Up')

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
                        <h5 class="text-primary">Create New Account</h5>
                        <p class="text-muted">Get your free Velzon account now</p>
                    </div>
                    <div class="p-2 mt-4">
                        <form id="registerForm" method="POST" action="{{ route('auth.register') }}" novalidate>
                            @csrf
                            <div class="alert alert-success d-none" id="registerSuccess"></div>
                            <div class="alert alert-danger d-none" id="registerError"></div>

                            <div class="mb-3">
                                <label for="register-name" class="form-label">Full Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="register-name" name="name"
                                    placeholder="Enter full name" required>
                            </div>

                            <div class="mb-3">
                                <label for="register-username" class="form-label">Username <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="register-username" name="username"
                                    placeholder="Enter username" required>
                            </div>

                            <div class="mb-3">
                                <label for="register-email" class="form-label">Email <span
                                        class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="register-email" name="email"
                                    placeholder="Enter email address" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="register-password">Password</label>
                                <div class="position-relative auth-pass-inputgroup">
                                    <input type="password" class="form-control pe-5 password-input" placeholder="Enter password"
                                        id="register-password" name="password" minlength="8" required>
                                    <button
                                        class="btn btn-link position-absolute end-0 top-0 text-decoration-none shadow-none text-muted password-addon"
                                        type="button"><i class="ri-eye-fill align-middle"></i></button>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="register-password-confirmation">Confirm Password</label>
                                <input type="password" class="form-control" id="register-password-confirmation"
                                    name="password_confirmation" placeholder="Re-enter password" required minlength="8">
                            </div>

                            <div class="mb-4">
                                <p class="mb-0 fs-12 text-muted fst-italic">By registering you agree to the Velzon
                                    <a href="javascript:void(0);" class="text-primary text-decoration-underline fst-normal fw-medium">Terms
                                        of Use</a>
                                </p>
                            </div>

                            <div class="mt-4">
                                <button class="btn btn-success w-100 d-flex align-items-center justify-content-center gap-2"
                                    type="submit" id="registerSubmit">
                                    <span class="spinner-border spinner-border-sm d-none" role="status"
                                        aria-hidden="true"></span>
                                    <span class="btn-text">Sign Up</span>
                                </button>
                            </div>

                            <div class="mt-4 text-center">
                                <p class="mb-0">Already have an account?
                                    <a href="{{ route('login') }}" class="fw-semibold text-primary text-decoration-underline">
                                        Sign In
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
<script src="{{ asset('assets/js/pages/passowrd-create.init.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function () {

    const $form = $('#registerForm');
    const $success = $('#registerSuccess');
    const $error = $('#registerError');
    const $button = $('#registerSubmit');
    const $spinner = $button.find('.spinner-border');
    const $text = $button.find('.btn-text');

    if (!$form.length) return;

    function setLoading(state) {
        $spinner.toggleClass('d-none', !state);
        $button.prop('disabled', state);
        $text.text(state ? 'Creating account...' : 'Sign Up');
    }

    $form.on('submit', function (e) {
        e.preventDefault();

        $success.addClass('d-none').text('');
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

                $success.removeClass('d-none')
                        .text(response.message || 'Registration successful.');

                setTimeout(function () {
                    window.location.href = response.redirect || "{{ route('home') }}";
                }, 800);
            },
            error: function (xhr) {

                let message = 'Registration failed. Please review the fields.';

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
