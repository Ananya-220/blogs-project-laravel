import $ from 'jquery';

$(document).on('click', '.editPostBtn', function (e) {

    e.preventDefault();

    let url = $(this).data('url');

    $.ajax({

        url: url,
        type: 'GET',

        success: function (response) {

            $('#editPostOffcanvasContent').html(response);

            let offcanvasElement = document.getElementById('editPostOffcanvas');

            let offcanvas = coreui.Offcanvas.getOrCreateInstance(offcanvasElement);

            offcanvas.show();


            // Initialize Summernote after loading content
            $('#description').summernote({
                height: 350,
                placeholder: 'Write your blog here...',
                tabsize: 2
            });

        },

        error: function (xhr) {
            console.log(xhr);
        }

    });

});
