import $ from 'jquery';

window.$ = window.jQuery = $;

import 'summernote/dist/summernote-lite.js';
import 'summernote/dist/summernote-lite.css';

import DataTable from 'datatables.net-bs5';

DataTable.use($);

import 'datatables.net-buttons-bs5';

import './roles';
import './category';
import './posts';
import './users';
import './comments';

$(document).ready(function () {

    if ($('#description').length) {

        $('#description').summernote({
            height: 350,
            placeholder: 'Write your blog here...',
            tabsize: 2
        });

    }

});
