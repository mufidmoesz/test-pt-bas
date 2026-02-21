@extends('layouts.app')

@section('page-title', 'Customers')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h4 class="mb-0">Customer Master</h4>
                    <p class="text-muted mb-0">Manage customer records with live search &amp; inline actions.</p>
                </div>
                <button class="btn btn-primary" id="addCustomerBtn">
                    <i class="ri-user-add-line align-middle me-1"></i>
                    Add Customer
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle table-striped" id="customers-table" style="width:100%">
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="customerModal" tabindex="-1" aria-labelledby="customerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="customerModalLabel">Add Customer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger d-none" id="customerFormAlert"></div>
                    <form id="customerForm">
                        @csrf
                        <input type="hidden" name="_method" value="POST">
                        <div class="mb-3">
                            <label for="customer-name" class="form-label">Name</label>
                            <input type="text" name="name" id="customer-name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="customer-email" class="form-label">Email</label>
                            <input type="email" name="email" id="customer-email" class="form-control" required>
                        </div>
                        <div class="mb-3" id="customer-status-note">
                            <div class="alert alert-info mb-0">
                                Status customer baru akan otomatis menjadi <strong>NEW CUSTOMER</strong>. Kamu bisa
                                mengubah status setelah data tersimpan.
                            </div>
                        </div>
                        <div class="mb-3 d-none" id="customer-status-group">
                            <label for="customer-status" class="form-label">Status</label>
                            <select name="status" id="customer-status" class="form-select">
                                <option value="NEW CUSTOMER">NEW CUSTOMER</option>
                                <option value="LOYAL CUSTOMER">LOYAL CUSTOMER</option>
                            </select>
                        </div>
                        <div class="text-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success" id="customerFormSubmit">
                                <span class="spinner-border spinner-border-sm d-none me-1" role="status"
                                    aria-hidden="true"></span>
                                <span class="btn-text">Save</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script>
        (function($) {
            'use strict';

            const routes = {
                data: "{{ route('customers.data') }}",
                store: "{{ route('customers.store') }}",
                show: "{{ route('customers.show', 'CUSTOMER_ID') }}",
                update: "{{ route('customers.update', 'CUSTOMER_ID') }}",
                delete: "{{ route('customers.destroy', 'CUSTOMER_ID') }}"
            };

            const $table = $('#customers-table');
            const modalInstance = new bootstrap.Modal(document.getElementById('customerModal'));
            const $form = $('#customerForm');
            const $alert = $('#customerFormAlert');
            const $submitBtn = $('#customerFormSubmit');
            const $spinner = $submitBtn.find('.spinner-border');
            const $btnText = $submitBtn.find('.btn-text');
            const $statusGroup = $('#customer-status-group');
            const $statusField = $('#customer-status');
            const $statusNote = $('#customer-status-note');

            const dataTable = $table.DataTable({
                processing: true,
                serverSide: true,
                ajax: routes.data,
                order: [
                    [0, 'desc']
                ],
                columns: [{
                        data: 'user_id',
                        name: 'user_id'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ],
                columnDefs: [{
                    targets: [3, 4],
                    createdCell: function(td, cellData) {
                        $(td).html(cellData);
                    }
                }]
            });

            function setFormMode(mode = 'create') {
                if (mode === 'edit') {
                    $statusGroup.removeClass('d-none');
                    $statusField.prop('disabled', false);
                    $statusNote.addClass('d-none');
                } else {
                    $statusGroup.addClass('d-none');
                    $statusField.prop('disabled', true).val('NEW CUSTOMER');
                    $statusNote.removeClass('d-none');
                }
            }

            function resetForm() {
                $alert.addClass('d-none').text('');
                $form[0].reset();
                $form.data('url', routes.store);
                $form.find('input[name="_method"]').val('POST');
                $('#customerModalLabel').text('Add Customer');
                $btnText.text('Save');
                setFormMode('create');
            }

            function setLoading(isLoading) {
                $spinner.toggleClass('d-none', !isLoading);
                $submitBtn.prop('disabled', isLoading);
                $btnText.text(isLoading ? 'Processing...' : 'Save');
            }

            function buildRoute(template, id) {
                return template.replace('CUSTOMER_ID', id);
            }

            $('#addCustomerBtn').on('click', function() {
                resetForm();
                modalInstance.show();
            });

            $form.on('submit', function(event) {
                event.preventDefault();
                setLoading(true);

                const method = $form.find('input[name="_method"]').val() || 'POST';
                const url = $form.data('url') || routes.store;

                $.ajax({
                    url: url,
                    method: method,
                    data: $form.serialize(),
                    success: function(response) {
                        modalInstance.hide();
                        dataTable.ajax.reload(null, false);
                        showToast(response.message || 'Saved successfully.');
                    },
                    error: function(xhr) {
                        const errors = xhr.responseJSON?.errors;
                        if (errors) {
                            const messages = Object.values(errors).flat();
                            $alert.text(messages.join('\n')).removeClass('d-none');
                        } else {
                            $alert.text(xhr.responseJSON?.message || 'An error occurred.')
                                .removeClass('d-none');
                        }
                    },
                    complete: function() {
                        setLoading(false);
                    }
                });
            });

            $table.on('click', '.edit-customer', function() {
                const id = $(this).data('id');
                $.ajax({
                    url: buildRoute(routes.show, id),
                    method: 'GET',
                    success: function(response) {
                        resetForm();
                        $('#customerModalLabel').text('Edit Customer');
                        $form.data('url', buildRoute(routes.update, id));
                        $form.find('input[name="_method"]').val('PUT');
                        setFormMode('edit');
                        $('#customer-name').val(response.data.name);
                        $('#customer-email').val(response.data.email);
                        $('#customer-status').val(response.data.status);
                        modalInstance.show();
                    },
                    error: function() {
                        showToast('Failed to fetch customer details.', 'danger');
                    }
                });
            });

            $table.on('click', '.delete-customer', function() {
                const id = $(this).data('id');
                if (!confirm('Delete this customer?')) {
                    return;
                }
                $.ajax({
                    url: buildRoute(routes.delete, id),
                    type: 'POST',
                    data: {
                        _method: 'DELETE',
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        dataTable.ajax.reload(null, false);
                        showToast(response.message || 'Customer deleted.');
                    },
                    error: function(xhr) {
                        console.log(xhr);
                        showToast('Failed to delete customer.', 'danger');
                    }
                });
            });

            function showToast(message, type = 'success') {
                const toast = $(`
                    <div class="toast align-items-center text-bg-${type} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">${message}</div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>
                `);
                $('.toast-container').remove();
                const container = $('<div class="toast-container position-fixed top-0 end-0 p-3"></div>');
                container.append(toast);
                $('body').append(container);
                const bsToast = new bootstrap.Toast(toast[0], {
                    delay: 2500
                });
                bsToast.show();
                toast.on('hidden.bs.toast', function() {
                    container.remove();
                });
            }
        })(window.jQuery);
    </script>
@endpush
