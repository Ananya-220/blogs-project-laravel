// Open Create Category Modal
$(function () {

    $('#addCategory').on('click', function () {

        let url = $(this).data('url');

        $.ajax({

            url: url,
            type: 'GET',

            success: function (response) {

                $('#createCategoryModalContent').html(response);

                let modalElement = document.getElementById('createCategoryModal');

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

});

// Create Category
$(document).on('submit', '#categoryForm', function (e) {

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
                document.getElementById('createCategoryModal')
            );

            modal.hide();

            $('#categoryForm')[0].reset();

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

// Open Edit Category Modal
$(document).on('click', '.editCategoryBtn', function (e) {

    e.preventDefault();

    let url = $(this).data('url');

    $.ajax({

        url: url,
        type: 'GET',

        success: function (response) {

            $('#editCategoryModalContent').html(response);

            let modalElement = document.getElementById('editCategoryModal');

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

// Edit Category
$(document).on('submit', '#editCategoryForm', function (e) {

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
                document.getElementById('editCategoryModal')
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

// Open Delete Category Modal
$(document).on('click', '.deleteCategoryBtn', function (e) {

    e.preventDefault();

    let url = $(this).data('url');

    $.ajax({

        url: url,
        type: 'GET',

        success: function (response) {

            $('#deleteCategoryModalContent').html(response);

            let modalElement = document.getElementById('deleteCategoryModal');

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

// Delete Category
$(document).on('submit', '#deleteCategoryForm', function (e) {

    e.preventDefault();

    let form = $(this);

    $.ajax({

        url: form.attr('action'),
        type: form.attr('method'),
        data: form.serialize(),

        success: function (response) {

            let modal = coreui.Modal.getInstance(
                document.getElementById('deleteCategoryModal')
            );

            modal.hide();

            location.reload();

        },

        error: function (xhr) {
            console.log(xhr);
        }

    });

});