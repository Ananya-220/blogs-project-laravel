import $ from 'jquery';

window.$ = window.jQuery = $;

import DataTable from 'datatables.net-bs5';

DataTable.use($);

import 'datatables.net-buttons-bs5';

import './roles';
import './category';

console.log('APP LOADED', typeof $.fn.DataTable);