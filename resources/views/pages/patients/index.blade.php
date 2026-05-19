@extends('layouts.app')
@section('title', 'Patients')
@section('content')

    @push('styles')
        <style>
            .actes-title {
                font-weight: bold;
                font-size: 18px;
                margin-bottom: 15px;
                text-transform: uppercase;
                color: #0d6efd;
                border-left: 5px solid #0d6efd;
                padding-left: 10px;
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

            /* CONTENEUR PAGINATION */
            .dataTables_paginate {
                margin-top: 15px !important;
                text-align: center !important;
            }

            /* BOUTONS */
            .dataTables_paginate .paginate_button {
                display: inline-block !important;
                padding: 6px 12px !important;
                margin: 0 3px !important;
                border-radius: 50px !important;
                border: 1px solid #dee2e6 !important;
                background-color: #fff !important;
                color: #0d6efd !important;
                cursor: pointer !important;
                transition: all 0.3s ease !important;
            }

            /* HOVER */
            .dataTables_paginate .paginate_button:hover {
                background-color: #e9f2ff !important;
                border-color: #0d6efd !important;
            }

            /* PAGE ACTIVE */
            .dataTables_paginate .paginate_button.current {
                background-color: #0d6efd !important;
                color: #fff !important;
                border-color: #0d6efd !important;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2) !important;
            }

            /* DISABLED */
            .dataTables_paginate .paginate_button.disabled {
                opacity: 0.5 !important;
                cursor: not-allowed !important;
            }

            /* FLÈCHES */
            .dataTables_paginate #tablePatients_previous,
            .dataTables_paginate #tablePatients_next {
                font-weight: bold !important;
            }

            /* CONTENEUR SEARCH */
            .dataTables_filter {
                display: flex !important;
                justify-content: flex-end !important;
                margin-bottom: 15px !important;
            }

            /* LABEL */
            .dataTables_filter label {
                display: flex !important;
                align-items: center !important;
                gap: 10px !important;
                font-weight: 500 !important;
            }

            /* INPUT */
            .dataTables_filter input {
                border-radius: 25px !important;
                border: 1px solid #ced4da !important;
                padding: 6px 15px !important;
                outline: none !important;
                transition: 0.3s !important;
                min-width: 220px !important;
            }

            /* FOCUS */
            .dataTables_filter input:focus {
                border-color: #0d6efd !important;
                box-shadow: 0 0 6px rgba(13, 110, 253, 0.4) !important;
            }

            /* HOVER */
            .dataTables_filter input:hover {
                border-color: #0d6efd !important;
            }

            /* ==================== BASE ==================== */
            html,
            body {
                height: 100%;
                margin: 0;
            }

            body {
                display: flex;
                flex-direction: column;
                min-height: 100vh;
            }

            .container-fluid {
                flex: 1;
                padding: 0 20px;
            }

            /* ---------------- DataTables base ---------------- */
            .table-responsive {
                overflow-x: visible;
                /* PAS de scroll horizontal */
            }

            table.dataTable {
                width: 100% !important;
                font-size: 0.9rem;
                table-layout: auto;
                /* auto pour que les colonnes s’adaptent */
            }

            table.dataTable th,
            table.dataTable td {
                white-space: normal;
                /* permet à texte de revenir à la ligne */
                word-break: break-word;
            }

            .table td .btn {
                padding: 0.35rem 0.6rem;
                font-size: 0.85rem;
                margin: 0 2px;
            }

            /* ---------------- DataTables Search ---------------- */
            .dataTables_filter {
                text-align: right;
                margin-bottom: 10px;
            }

            .dataTables_filter label {
                font-weight: 500;
                font-size: 0.9rem;
                color: #111827;
                display: flex;
                align-items: center;
                gap: 5px;
            }

            .dataTables_filter input {
                border: 1px solid #ced4da;
                border-radius: 0.375rem;
                padding: 0.3rem 0.6rem;
                font-size: 0.95rem;
                width: 250px;
                transition: all 0.2s;
            }

            .dataTables_filter input:focus {
                outline: none;
                border-color: #0d6efd;
                box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
            }

            /* ---------------- DataTables Pagination ---------------- */
            .dataTables_paginate {
                margin-top: 10px;
                text-align: right;
            }

            .dataTables_paginate .paginate_button {
                border: 1px solid #ced4da;
                background-color: #f8f9fa;
                color: #111827;
                padding: 0.3rem 0.6rem;
                margin: 0 2px;
                border-radius: 0.375rem;
                cursor: pointer;
                font-size: 0.85rem;
                transition: all 0.2s;
                text-decoration: none;
            }

            .dataTables_paginate .paginate_button:hover {
                background-color: #0d6efd;
                color: #fff;
                border-color: #0d6efd;
            }

            .dataTables_paginate .paginate_button.current {
                background-color: #0d6efd;
                color: #fff !important;
                border-color: #0d6efd;
            }

            /* ==================== MOBILE ==================== */
            @media (max-width: 768px) {

                /* Conteneur principal */
                .container-fluid {
                    padding: 0 10px;
                }

                /* Header plus compact */
                .p-4.bg-light {
                    padding: 15px;
                    text-align: center;
                }

                .p-4.bg-light h1 {
                    font-size: 1.5rem;
                }

                .p-4.bg-light p {
                    font-size: 0.9rem;
                }

                /* Card header flex en colonne */
                .card-header {
                    flex-direction: column !important;
                    align-items: flex-start !important;
                    gap: 10px;
                }

                .card-header h5 {
                    font-size: 1rem;
                }

                .card-header button {
                    align-self: stretch;
                    width: 100%;
                }

                /* Table responsive avec scroll horizontal seulement */
                .table-responsive {
                    overflow-x: auto;
                    /* scroll horizontal activé */
                    overflow-y: hidden;
                    /* scroll vertical désactivé */
                    -webkit-overflow-scrolling: touch;
                    /* scroll fluide sur iOS */
                }

                table.dataTable {
                    font-size: 0.8rem;
                    width: 100% !important;
                    table-layout: auto;
                    /* colonnes s'ajustent */
                    min-width: 600px;
                    /* force le scroll horizontal si nécessaire */
                }

                table.dataTable th,
                table.dataTable td {
                    white-space: nowrap;
                    /* empêche le wrap */
                    word-break: normal;
                }

                .table td .btn {
                    padding: 0.25rem 0.4rem;
                    font-size: 0.75rem;
                }

                /* Modal formulaire */
                .modal-dialog {
                    max-width: 95%;
                    margin: 1.5rem auto;
                }

                .modal-body input {
                    font-size: 0.85rem;
                }

                .modal-footer button {
                    font-size: 0.8rem;
                    padding: 0.35rem 0.7rem;
                }

                /* DataTables Search */
                .dataTables_filter {
                    text-align: left;
                    margin-bottom: 8px;
                }

                .dataTables_filter input {
                    width: 65%;
                    /* input plus large */
                }

                /* Pagination */
                .dataTables_paginate {
                    text-align: center;
                    margin-top: 8px;
                }

                .dataTables_paginate .paginate_button {
                    padding: 0.25rem 0.5rem;
                    font-size: 0.75rem;
                    margin: 2px;
                    background-color: #0d6efd;
                    color: #fff;
                    font-weight: 700;
                    border-radius: 0.375rem;
                }

                .dataTables_paginate .paginate_button.current {
                    background-color: #0b5ed7;
                    color: #fff;
                }

                .dataTables_paginate .paginate_button:hover {
                    background-color: #0a58ca;
                    color: #fff;
                }

                /* Scrollbar horizontal personnalisée */
                .table-responsive::-webkit-scrollbar {
                    height: 8px;
                }

                .table-responsive::-webkit-scrollbar-track {
                    background: #f1f1f1;
                    border-radius: 4px;
                }

                .table-responsive::-webkit-scrollbar-thumb {
                    background: #0d6efd;
                    border-radius: 4px;
                }

                .table-responsive::-webkit-scrollbar-thumb:hover {
                    background: #0a58ca;
                }
            }
        </style>
    @endpush


    <div class="container-fluid d-flex flex-column min-vh-100 p-0">

        <!-- Header -->
        <div class="p-4 mt-3">
            <h1 class="fw-bold page-title">Gestion des Patients</h1>
            <p class="text-muted page-subtitle mb-0" style="margin-left: 40px;">
                Consultez, ajoutez ou mettez à jour les informations des patients.
            </p>
        </div>

        <!-- Table -->
        <div class="container mt-3 flex-grow-1">
            <div class="card shadow border-1">
                <div class="card-header  text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 actes-title">
                        <i class="bi bi-people-fill me-2"></i> Liste des Patients
                    </h5>
                    <button class="btn btn-light btn-sm bg-primary  text-white  p-2"
                        style="font-weight: 700;border-radius: 10px !important;" data-bs-toggle="modal"
                        data-bs-target="#addPatientModal">
                        <i class="bi bi-person-plus-fill me-1"></i> Ajouter Patient
                    </button>
                </div>

                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-hover table-striped align-middle text-center mb-0" id="tablePatients">

                            <!-- HEADER -->
                            <thead class="text-uppercase small">
                                <tr>
                                    <th class="text-center">ID</th>
                                    <th class="text-center">Nom</th>
                                    <th class="text-center">Prénom</th>
                                    <th class="text-center">CIN</th>
                                    <th class="text-center">Téléphone</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($patients as $patient)
                                    <tr class="align-middle text-center">
                                        <td>{{ $patient->id }}</td>
                                        <td>{{ $patient->nom }}</td>
                                        <td>{{ $patient->prenom }}</td>
                                        <td>{{ $patient->cin }}</td>
                                        <td>{{ $patient->telephone }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('SoinDentaireIndex', $patient->id) }}"
                                                class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                data-bs-target="#editPatientModal" data-id="{{ $patient->id }}"
                                                data-nom="{{ $patient->nom }}" data-prenom="{{ $patient->prenom }}"
                                                data-cin="{{ $patient->cin }}" data-dateN="{{ $patient->dateN }}"
                                                data-sexe="{{ $patient->sexe }}"
                                                data-telephone="{{ $patient->telephone }}"
                                                data-adresse="{{ $patient->adresse }}" data-email="{{ $patient->email }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                           @include('pages.patients.delete')
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            Aucun patient trouvé.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('pages.patients.add')
    @include('pages.patients.update')

    <script>
        /* ---------- Gestion erreurs popup ---------- */
        @if ($errors->any())
            document.addEventListener("DOMContentLoaded", function() {

                Swal.fire({
                    icon: 'error',
                    title: 'Erreur de validation',
                    html: `
            Swal.fire({
                icon: 'error',
                title: 'Erreur de validation',
                html: `
            @foreach ($errors->all() as $error)
                • {{ $error }} <br>
            @endforeach
        `,
                    confirmButtonColor: '#d33'
                });

                let modal = new bootstrap.Modal(
                    document.getElementById('addPatientModal')
                );
                modal.show();
                confirmButtonColor: '#d33'
            });
            let modal = new bootstrap.Modal(document.getElementById('addPatientModal'));
            modal.show();
        @endif

        /* ---------- Message succès ---------- */
        @if (session('success'))
            document.addEventListener("DOMContentLoaded", function() {

                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: "{{ session('success') }}",
                    confirmButtonColor: '#198754',
                    timer: 2500,
                    showConfirmButton: false
                });

            Swal.fire({
                icon: 'success',
                title: 'Succès',
                text: "{{ session('success') }}",
                confirmButtonColor: '#198754',
                timer: 2500,
                showConfirmButton: false
            });
        @endif

        // mettre les données du patient dans le modal de modification

        document.getElementById('editPatientModal').addEventListener('show.bs.modal', function(event) {
            let button = event.relatedTarget;
            let id = button.getAttribute('data-id');
            let nom = button.getAttribute('data-nom');
            let prenom = button.getAttribute('data-prenom');
            let cin = button.getAttribute('data-cin');
            let dateN = button.getAttribute('data-dateN');
            let sexe = button.getAttribute('data-sexe');
            let telephone = button.getAttribute('data-telephone');
            let adresse = button.getAttribute('data-adresse');
            let email = button.getAttribute('data-email');

            let modal = this;
            modal.querySelector('#editId').value = id;
            modal.querySelector('#editNom').value = nom;
            modal.querySelector('#editPrenom').value = prenom;
            modal.querySelector('#editCin').value = cin;
            modal.querySelector('#editDateN').value = dateN;
            sexe == 'Homme' ? modal.querySelector('#editSexe').value = 'Homme' : modal.querySelector('#editSexe')
                .value = 'Femme';
            modal.querySelector('#editTelephone').value = telephone;
            modal.querySelector('#editAdresse').value = adresse;
            modal.querySelector('#editEmail').value = email;
        });

        // confirmation suppression patient
        document.querySelectorAll('form[id^="deletePatientForm"]').forEach(form => {
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                Swal.fire({
                    title: 'Êtes-vous sûr de vouloir supprimer ce patient ?',
                    text: "Cette action est irréversible !",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, supprimer !',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // initialisation datatable
        // BUG FIX: DataTable est initialisé dans resources/js/app.js pour les tables avec la classe 'datatable'
        // Assurez-vous que votre table a la classe 'datatable'
        // const table = new DataTable('#tablePatients', { ... }); // Cette ligne est maintenant gérée par resources/js/app.js

        document.addEventListener("DOMContentLoaded", function() {
            const table = new DataTable('#tablePatients', {
                pageLength: 5,
                lengthMenu: [5, 10, 25, 50],
                lengthChange: false,
                info: false,
                responsive: true,
                language: {
                    search: "",
                    zeroRecords: "Aucun résultat trouvé",
                    emptyTable: "Aucune donnée disponible",
                    paginate: {
                        previous: "←",
                        next: "→",
                    },
                }
            });
        // Personnalisation du champ de recherche (peut rester ici si spécifique à cette page)
        const searchInput = document.querySelector('#tablePatients_filter input');
        if (searchInput) {
            searchInput.setAttribute("placeholder", "Rechercher un patient...");
            searchInput.classList.add("form-control");
        }

            // personnalisation du champ de recherche
            const searchInput = document.querySelector('#tablePatients_filter input');
            if (searchInput) {
                searchInput.setAttribute("placeholder", "Rechercher un patient...");
                searchInput.classList.add("form-control");
        // Pour s'assurer que DataTable est bien initialisé pour #tablePatients
        // Si vous voulez des options spécifiques, vous pouvez les définir ici
        // et les passer à l'initialisation dans resources/js/app.js
        // Ou, si cette table a des besoins très spécifiques, l'initialiser ici
        // mais en s'assurant que cela ne rentre pas en conflit avec l'initialisation globale.
        // Pour l'instant, on se base sur l'initialisation globale via la classe 'datatable'.
        const tablePatientsElement = document.getElementById('tablePatients');
        if (tablePatientsElement && !tablePatientsElement.classList.contains('datatable')) {
            tablePatientsElement.classList.add('datatable'); // Ajoute la classe pour l'initialisation globale
            }
        });
    </script>

@endsection
