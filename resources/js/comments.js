import $ from 'jquery';

$(function () {

    // Open Edit Comment Modal
    $(document).on('click', '.editCommentBtn', function (e) {

        e.preventDefault();

        let url = $(this).data('url');

        $.ajax({

            url: url,
            type: 'GET',

            success: function (response) {

                $('#editCommentModalContent').html(response);

                let modalElement = document.getElementById('editCommentModal');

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

    // Update Comment Status
    $(document).on('submit', '#editCommentForm', function (e) {

        e.preventDefault();

        let form = $(this);

        $('.text-danger').text('');
        $('.form-select').removeClass('is-invalid');


        $.ajax({

            url: form.attr('action'),
            type: form.attr('method'),
            data: form.serialize(),

            success: function (response) {

                let modal = coreui.Modal.getInstance(
                    document.getElementById('editCommentModal')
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

    // Open Delete Comment Modal
    $(document).on('click', '.deleteCommentBtn', function (e) {

        e.preventDefault();

        let url = $(this).data('url');

        $.ajax({

            url: url,
            type: 'GET',

            success: function (response) {

                $('#deleteCommentModalContent').html(response);

                let modalElement = document.getElementById('deleteCommentModal');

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

    // Delete Comment
    $(document).on('submit', '#deleteCommentForm', function (e) {

        e.preventDefault();

        let form = $(this);

        $.ajax({

            url: form.attr('action'),
            type: form.attr('method'),
            data: form.serialize(),

            success: function () {

                let modal = coreui.Modal.getInstance(
                    document.getElementById('deleteCommentModal')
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
