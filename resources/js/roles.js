$(function () {

    $('#addRole').on('click', function () {

        $.ajax({
            url: $(this).data('url'),
            type: 'GET',

            success: function (response) {

                $('#createRoleModalContent').html(response);

                const modalElement = document.getElementById('createRoleModal');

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

        success: function (response) {

            const modal = coreui.Modal.getInstance(
                document.getElementById('createRoleModal')
            );

            modal.hide();

            location.reload();

        },

        error: function (xhr) {

            if (xhr.status === 422) {

                let errors = xhr.responseJSON.errors;

                $.each(errors, function (key, value) {

                    $('[name="' + key + '"]').addClass('is-invalid');
                    $('.error-' + key).text(value[0]);

                });

            }

        }

    });

});

$(document).on('click', '.assignPermissionBtn', function (e) {

    e.preventDefault();

    let roleId = $(this).data('id');

    $.ajax({

        url: `/roles/${roleId}/permissions`,
        type: 'GET',

        success: function (response) {

            $('#permissionSection').html(response);

            $('html, body').animate({
                scrollTop: $('#permissionSection').offset().top
            }, 500);

        },

        error: function (xhr) {

            console.log(xhr.responseText);

        }

    });

});
