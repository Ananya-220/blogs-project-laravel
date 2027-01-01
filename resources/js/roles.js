import $ from 'jquery';

// Create Role Modal
$(function () {
    $('#addRole').on('click', function () {
        let url = $(this).data('url');
        // console.log(url);
        $.ajax({
            url: url,
            type: 'GET',
            success: function (response) {
                // console.log(response);
                $('#createRoleModalContent').html(response);
                let modalElement = document.getElementById('createRoleModal');
                let modal = coreui.Modal.getInstance(modalElement);
                if (!modal) {
                    modal = new coreui.Modal(modalElement);
                }
                modal.show();
            },
            error: function (xhr) {
                // console.log(xhr);
                alert(xhr);
            }
        });
    });
});

// Create Role
$(document).on('submit', '#roleForm', function (e) {
    e.preventDefault();
    let form = $(this);
    let formData = new FormData(this);
    // console.log(form.attr('action'));
    // console.log(form.attr('method'));
    $('.text-danger').text('');
    $('.form-control').removeClass('is-invalid');
    $.ajax({
        url: form.attr('action'),
        type: form.attr('method'),
        data: formData,
        processData: false,
        contentType: false,
        success: function () {
            // console.log(response);
            let modalElement = document.getElementById('createRoleModal');
            let modal = coreui.Modal.getInstance(modalElement);
            modal.hide();
            location.reload();
        },
        error: function (xhr) {
            console.log(xhr);
            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                console.log(errors);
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
    // console.log(roleId);
    $.ajax({
        url: '/roles/' + roleId + '/permissions',
        type: 'GET',
        success: function (response) {
            // console.log(response);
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
    // console.log(url);
    $.ajax({
        url: url,
        type: 'GET',
        success: function (response) {
            // console.log(response);
            $('#editRoleModalContent').html(response);
            let modalElement = document.getElementById('editRoleModal');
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

// Edit Role
$(document).on('submit', '#editRoleForm', function (e) {
    e.preventDefault();
    let form = $(this);
    let formData = new FormData(this);
    // console.log(form.attr('action'));
    $('.text-danger').text('');
    $('.form-control').removeClass('is-invalid');
    $.ajax({
        url: form.attr('action'),
        type: form.attr('method'),
        data: formData,
        processData: false,
        contentType: false,
        success: function () {
            // console.log(response);
            let modalElement = document.getElementById('editRoleModal');
            let modal = coreui.Modal.getInstance(modalElement);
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

// Delete Role Modal
$(document).on('click', '.deleteRoleBtn', function (e) {
    e.preventDefault();
    let url = $(this).data('url');
    // console.log(url);
    $.ajax({
        url: url,
        type: 'GET',
        success: function (response) {
            // console.log(response);
            $('#deleteRoleModalContent').html(response);
            let modalElement = document.getElementById('deleteRoleModal');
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

// Delete Role
$(document).on('submit', '#deleteRoleForm', function (e) {
    e.preventDefault();
    let form = $(this);
    // console.log(form.attr('action'));
    $.ajax({
        url: form.attr('action'),
        type: form.attr('method'),
        data: form.serialize(),
        success: function () {
            // console.log(response);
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
