@extends('layouts.app')
@section('title', 'Rendez-vous')

@section('content')


    <style>
        /* ===== BODY ===== */
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        h1 {
            margin: 20px 0;
            font-weight: 900;
            font-size: 1.8rem;
            color: black;
            text-align: left;
        }

        .page-description {
            font-size: 1rem;
            color: #555;
            margin-bottom: 20px;
            text-align: left;
        }

        /* ===== CARDS ===== */
        .card {
            border: none;
            border-radius: 0.75rem;
        }

        .card-header {
            border-top-left-radius: 0.75rem;
            border-top-right-radius: 0.75rem;
        }

        /* ===== CALENDAR ===== */
        #calendar {
            width: 100%;
            height: fit-content;
            padding: 10px;
        }

        .fc-timegrid-slot {
            height: 100px !important;
            min-height: 150px;
        }

        .fc-event {
            border: none;
            border-radius: 6px;
            padding: 6px;
            font-size: 13px;
            white-space: normal;
            height: 180px;
            width: 100% !important;
            box-sizing: border-box;
        }

        .fc-timegrid-event-harness-inset {
            left: 0px !important;
            height: 180px !important;
            /* Ou en utilisant inset si vous voulez tout réécrire */
        }

        /* ===== LEGEND ===== */
        .legend {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 15px;
            justify-content: center;
        }

        .legend-item {
            display: flex;
            align-items: center;
            font-size: 0.95rem;
            background: #ffffff;
            padding: 6px 10px;
            border-radius: 6px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .legend-item:hover {
            transform: translateY(-2px);
        }

        .legend-color {
            width: 18px;
            height: 18px;
            border-radius: 4px;
            margin-right: 8px;
            border: 1px solid #ddd;
        }

        /* ===== STEP BADGE ===== */
        .step-badge {
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #dee2e6;
            color: #000;
            font-weight: bold;
        }

        .step-badge.active {
            background: #0d6efd;
            color: #fff;
        }

        .fc-scrollgrid thead tr {
            height: 40px !important;
        }

        .fc-scrollgrid tr {
            height: 180px;
        }

        .page-title {
            font-weight: 700;
            font-size: x-large;
            margin-bottom: 10px;
            color: #31caf8;
            padding-bottom: 12px;
            text-align: center;
        }

        .page-subtitle {
            font-size: 0.95rem;
            line-height: 1.5;
            color: #6c757d;
            margin-bottom: 20px;
        }

        .patient-info-card {
            border-radius: 12px;
        }

        .actes-title {
            font-weight: 600;
            color: #2c3e50;
        }

        .actes-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .acte-item {
            display: flex;
            align-items: center;
            padding: 6px 8px;
            border-radius: 6px;
        }



        .color-box {
            width: 14px;
            height: 14px;
            border-radius: 3px;
            margin-right: 10px;
            border: 1px solid #ccc;
        }

        .acte-name {
            font-size: 14px;
            color: #333;
        }

        .card-title {
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 15px;
            color: #0d6efd;
            text-transform: uppercase;
            border-left: 5px solid #0d6efd;
            padding-left: 10px;
        }

        .fc-toolbar-title {
            font-size: 24px !important;
            font-weight: 600;
            color: #000000;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            text-transform: uppercase;
        }

        .fc-prev-button,
        .fc-next-button,
        .fc-today-button,
        .fc-timeGridWeek-button,
        .fc-timeGridDay-button {
            background-color: #000000 !important;
            margin-right: 10px !important;
            color: white !important;
            border: none !important;
            border-radius: 4px !important;
            font-size: 14px !important;
            font-weight: 500 !important;
        }

         .c-timegrid-event-harness-inset {
            inset: 180px 0% -630px 50% !important;
            z-index: 2;
        }

        /* ===== RESPONSIVE MOBILE ===== */
        /* ================= MOBILE VERSION ================= */

        @media (max-width:768px) {

            .page-header {
                padding: 15px;
                margin: 10px;
            }

            .page-header h1 {
                font-size: 20px;
            }

            .page-description {
                font-size: 13px;
            }

            /* calendrier scroll horizontal */

            #calendar {
                overflow-x: auto;
            }

            /* colonnes plus larges */
            .fc-scrollgrid-sync-table {
                min-width: 900px;
            }

            /* slots plus grands pour voir les infos */
            .fc-timegrid-slot {
                height: 120px !important;
            }

            /* events lisibles */
            .fc-event {
                font-size: 11px;
                padding: 4px;
            }

            /* boutons plus petits */
            .fc-event .btn {
                padding: 2px 5px;
                font-size: 10px;
            }

        }
    </style>
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#0d6efd',
                    confirmButtonText: 'OK'
                });
            });
        </script>
    @endif
    <div class="container mt-4">
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title"> Gestion des Rendez-vous</h1>
            <p class="page-subtitle">
                Planifiez, confirmez ou annulez les rendez-vous des patients facilement.
                Utilisez le calendrier pour visualiser le planning hebdomadaire et gérer les consultations.
            </p>
        </div>
    </div>

    <div class="card shadow mb-4 patient-info-card">
        <div class="card-header py-3">
            <h5 class="card-title">
                Liste des actes
            </h5>
        </div>

        <div class="card-body">
            <div class="row" id="legendActes">
                <!-- Contenu dynamique -->
            </div>
        </div>
    </div>

    <div class="container mt-2">
        <div class="card shadow border-1 p-2 rounded-2">
            <div class="card-header  text-white d-flex justify-content-between align-items-center">
                <h5 class="card-title"> Planning des Rendez-vous</h5>
                <button class="btn btn-light btn-sm bg-primary text-white p-2 rounded-2" data-bs-toggle="modal"
                    data-bs-target="#addRdvModal">
                    <i class="bi bi-plus-circle me-1"></i> Nouveau RDV
                </button>
            </div>
            <div class="card-body p-0">
                <div id="calendar"></div>
            </div>
        </div>
    </div>
    @include('pages.rendez_vous.add')
    @include('pages.rendez_vous.update')
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            initRendezVousCalendar({
                routes: {
                    indexActes: "{{ route('indexActes') }}",
                    patientsSearch: "{{ route('patients.search') }}",
                    rdvLibre: "{{ route('rdvLibre') }}",
                    confirmRDV: "{{ route('ConfirmRDV') }}",
                    cancelRDV: "{{ route('CancelRDV') }}",
                    deleteRDV: "{{ route('DeleteRDV') }}"
                },
                rdvs: @json($rdvs),
                csrfToken: "{{ csrf_token() }}"
            });
        });
    </script>

@endsection
