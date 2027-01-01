import $ from 'jquery';

$(function () {

    // Open Create User Modal
    $(document).on('click', '#addUser', function () {

        let url = $(this).data('url');

        $.ajax({
            url: url,
            type: 'GET',
            success: function (response) {

                $('#createUserModalContent').html(response);

                let modalElement = document.getElementById('createUserModal');
                let modal = coreui.Modal.getInstance(modalElement);

                if (!modal) {
                    modal = new coreui.Modal(modalElement);
                }

                modal.show();
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });

    });

    // Create User
    $(document).on('submit', '#userForm', function (e) {

        e.preventDefault();

        let form = $(this);

        $('.text-danger').text('');
        $('.form-control').removeClass('is-invalid');
        $('.form-select').removeClass('is-invalid');

        $.ajax({

            url: form.attr('action'),
            type: form.attr('method'),
            data: form.serialize(),

            success: function (response) {

                let modal = coreui.Modal.getInstance(
                    document.getElementById('createUserModal')
                );

                modal.hide();

                $('#userForm')[0].reset();

                location.reload();

            },

            error: function (xhr) {

                console.log(xhr);

                if (xhr.status === 422) {

                    let errors = xhr.responseJSON.errors;

                    $.each(errors, function (field, messages) {

                        $('[name="' + field + '"]').addClass('is-invalid');
                        $('.error-' + field).text(messages[0]);

                    });

                }

            }

        });

    });

    // Open Edit User Modal
    $(document).on('click', '.editUserBtn', function (e) {

        e.preventDefault();

        let url = $(this).data('url');

        $.ajax({

            url: url,
            type: 'GET',

            success: function (response) {

                $('#editUserModalContent').html(response);

                let modalElement = document.getElementById('editUserModal');

                let modal = coreui.Modal.getInstance(modalElement);

                if (!modal) {
                    modal = new coreui.Modal(modalElement);
                }

                modal.show();

            },

            error: function (xhr) {
                console.log(xhr);
            }

        });

    });

    // Edit User
    $(document).on('submit', '#editUserForm', function (e) {

        e.preventDefault();

        let form = $(this);

        $('.text-danger').text('');
        $('.form-control').removeClass('is-invalid');
        $('.form-select').removeClass('is-invalid');

        $.ajax({

            url: form.attr('action'),
            type: form.attr('method'),
            data: form.serialize(),

            success: function (response) {

                let modal = coreui.Modal.getInstance(
                    document.getElementById('editUserModal')
                );

                modal.hide();

                location.reload();

            },

            error: function (xhr) {

                console.log(xhr);

                if (xhr.status === 422) {

                    let errors = xhr.responseJSON.errors;

                    $.each(errors, function (field, messages) {

                        $('[name="' + field + '"]').addClass('is-invalid');
                        $('.error-' + field).text(messages[0]);

                    });

                }

            }

        });

    });

    // Open Delete User Modal
    $(document).on('click', '.deleteUserBtn', function (e) {

        e.preventDefault();

        let url = $(this).data('url');

        $.ajax({

            url: url,
            type: 'GET',

            success: function (response) {

                $('#deleteUserModalContent').html(response);

                let modalElement = document.getElementById('deleteUserModal');

                let modal = coreui.Modal.getInstance(modalElement);

                if (!modal) {
                    modal = new coreui.Modal(modalElement);
                }

                modal.show();

            },

            error: function (xhr) {
                console.log(xhr);
            }

        });

    });

    // Delete User
    $(document).on('submit', '#deleteUserForm', function (e) {

        e.preventDefault();

        let form = $(this);

        $.ajax({

            url: form.attr('action'),
            type: form.attr('method'),
            data: form.serialize(),

            success: function (response) {

                let modal = coreui.Modal.getInstance(
                    document.getElementById('deleteUserModal')
                );

                modal.hide();

                location.reload();

            },

            error: function (xhr) {

                console.log(xhr);

            }

        });

    });

});
