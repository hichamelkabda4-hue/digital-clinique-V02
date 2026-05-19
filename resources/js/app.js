// CSS
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap-icons/font/bootstrap-icons.css';
import 'datatables.net-bs5/css/dataTables.bootstrap5.min.css';

// JS
import './bootstrap'; // contient bootstrap + axios

import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

import $ from 'jquery';
window.$ = window.jQuery = $;

import Swal from 'sweetalert2';
import DataTable from 'datatables.net-bs5';

import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import frLocale from '@fullcalendar/core/locales/fr';

import Alpine from 'alpinejs';

// Globals
window.Swal = Swal;
window.DataTable = DataTable;
window.Alpine = Alpine;
window.FullCalendar = {
    Calendar,
    dayGridPlugin,
    timeGridPlugin,
    interactionPlugin,
    frLocale,
    locales: [frLocale]
};

// Init
$(document).ready(function() {
    Alpine.start();

    if ($('.datatable').length > 0) {
        $('.datatable').DataTable({
            language: { url: 'https://datatables.net' }
        });
    }
});

import './rendezvous';
import './facture';
import './imprimerFacture';
import './ordonnance';
import './imprimerOrdonnance';