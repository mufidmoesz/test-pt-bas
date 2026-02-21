@extends('layouts.app')

@section('page-title', 'Profile')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title mb-0">Edit Profile</h4>
                            <p class="text-muted mb-0">Update username, email, or password for your login session.</p>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-danger d-none" id="profileFormAlert"></div>
                        <form id="profileForm">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="profile-username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="profile-username" name="username"
                                    value="{{ old('username', $user->username) }}" required maxlength="60">
                            </div>
                            <div class="mb-3">
                                <label for="profile-email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="profile-email" name="email"
                                    value="{{ old('email', $user->email) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="profile-password" class="form-label">Password <small
                                        class="text-muted">(leave blank to keep current)</small></label>
                                <input type="password" class="form-control" id="profile-password" name="password"
                                    minlength="8">
                            </div>
                            <div class="mb-3">
                                <label for="profile-password-confirmation" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="profile-password-confirmation"
                                    name="password_confirmation" minlength="8">
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-success" id="profileFormSubmit">
                                    <span class="spinner-border spinner-border-sm d-none me-1" role="status"
                                        aria-hidden="true"></span>
                                    <span class="btn-text">Save Changes</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function($) {
            'use strict';

            const $form = $('#profileForm');
            const $alert = $('#profileFormAlert');
            const $submit = $('#profileFormSubmit');
            const $spinner = $submit.find('.spinner-border');
            const $btnText = $submit.find('.btn-text');
            const route = "{{ route('profile.update') }}";

            function setLoading(isLoading) {
                $spinner.toggleClass('d-none', !isLoading);
                $submit.prop('disabled', isLoading);
                $btnText.text(isLoading ? 'Processing...' : 'Save Changes');
            }

            function showToast(message, variant = 'success') {
                const toast = $(`<div class="toast align-items-center text-bg-${variant} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body">${message}</div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>`);
                const container = $('<div class="toast-container position-fixed top-0 end-0 p-3"></div>');
                container.append(toast);
                $('body').append(container);
                const bsToast = new bootstrap.Toast(toast[0], { delay: 2500 });
                bsToast.show();
                toast.on('hidden.bs.toast', () => container.remove());
            }

            $form.on('submit', function(event) {
                event.preventDefault();
                setLoading(true);
                $alert.addClass('d-none').text('');

                $.ajax({
                    url: route,
                    method: 'POST',
                    data: $form.serialize(),
                    success(response) {
                        showToast(response.message || 'Profile updated.');
                        $form.find('#profile-password, #profile-password-confirmation').val('');
                    },
                    error(xhr) {
                        const errors = xhr.responseJSON?.errors;
                        if (errors) {
                            const messages = Object.values(errors).flat();
                            $alert.text(messages.join('\n')).removeClass('d-none');
                        } else {
                            $alert.text(xhr.responseJSON?.message || 'Update failed.').removeClass('d-none');
                        }
                    },
                    complete() {
                        setLoading(false);
                    }
                });
            });
        })(window.jQuery);
    </script>
@endpush
