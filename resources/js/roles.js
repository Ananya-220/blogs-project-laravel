// Create Role Modal
$(function () {

    $('#addRole').on('click', function () {

        let url = $(this).data('url');

        $.ajax({

            url: url,
            type: 'GET',

            success: function (response) {

                $('#createRoleModalContent').html(response);

                let modalElement = document.getElementById('createRoleModal');

                let modal = coreui.Modal.getInstance(modalElement);

                if (modal == null) {
                    modal = new coreui.Modal(modalElement);
                }

                modal.show();

            },

            error: function (xhr) {

                console.log(xhr);

            }

        });

    });

});

// Create Role
$(document).on('submit', '#roleForm', function (e) {

    e.preventDefault();

    let form = $(this);
    let formData = new FormData(this);

    $('.text-danger').text('');
    $('.form-control').removeClass('is-invalid');

    $.ajax({

        url: form.attr('action'),
        type: form.attr('method'),
        data: formData,
        processData: false,
        contentType: false,

        success: function () {

            let modalElement = document.getElementById('createRoleModal');

            let modal = coreui.Modal.getInstance(modalElement);

            modal.hide();

            location.reload();

        },

        error: function (xhr) {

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

// Assign Permissions
$(document).on('click', '.assignPermissionBtn', function (e) {

    e.preventDefault();

    let roleId = $(this).data('id');

    $.ajax({

        url: '/roles/' + roleId + '/permissions',
        type: 'GET',

        success: function (response) {

            $('#permissionSection').html(response);

            $('html, body').animate({

                scrollTop: $('#permissionSection').offset().top

            }, 500);

        },

        error: function (xhr) {

            console.log(xhr);

        }

    });

});

// Edit Role Modal
$(document).on('click', '.editRoleBtn', function (e) {

    e.preventDefault();

    let url = $(this).data('url');

    $.ajax({

        url: url,
        type: 'GET',

        success: function (response) {

            $('#editRoleModalContent').html(response);

            let modalElement = document.getElementById('editRoleModal');

            let modal = coreui.Modal.getInstance(modalElement);

            if (modal == null) {
                modal = new coreui.Modal(modalElement);
            }

            modal.show();

        },

        error: function (xhr) {

            console.log(xhr);

        }

    });

});

// Edit Role
$(document).on('submit', '#editRoleForm', function (e) {

    e.preventDefault();

    let form = $(this);
    let formData = new FormData(this);

    $('.text-danger').text('');
    $('.form-control').removeClass('is-invalid');

    $.ajax({

        url: form.attr('action'),
        type: form.attr('method'),
        data: formData,
        processData: false,
        contentType: false,

        success: function () {

            let modalElement = document.getElementById('editRoleModal');

            let modal = coreui.Modal.getInstance(modalElement);

            modal.hide();

            location.reload();

        },

        error: function (xhr) {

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

// Delete Role Modal
$(document).on('click', '.deleteRoleBtn', function (e) {

    e.preventDefault();

    let url = $(this).data('url');

    $.ajax({

        url: url,
        type: 'GET',

        success: function (response) {

            $('#deleteRoleModalContent').html(response);

            let modalElement = document.getElementById('deleteRoleModal');

            let modal = coreui.Modal.getInstance(modalElement);

            if (modal == null) {
                modal = new coreui.Modal(modalElement);
            }

            modal.show();

        },

        error: function (xhr) {

            console.log(xhr);

        }

    });

});

// Delete Role
$(document).on('submit', '#deleteRoleForm', function (e) {

    e.preventDefault();

    let form = $(this);

    $.ajax({

        url: form.attr('action'),
        type: form.attr('method'),
        data: form.serialize(),

        success: function () {

            let modalElement = document.getElementById('deleteRoleModal');

            let modal = coreui.Modal.getInstance(modalElement);

            modal.hide();

            location.reload();

        },

        error: function (xhr) {

            console.log(xhr);

        }

    });

});
