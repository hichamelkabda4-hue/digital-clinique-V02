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

    <div class="container-fluid d-flex flex-column min-vh-100 p-0">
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

        <div class="container-fluid mt-2">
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
    </div>

    <!-- Modal Ajouter RDV -->
    <div class="modal fade" id="addRdvModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 shadow-lg">
                <div class="modal-header bg-primary text-white border-0">
                    <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i> Nouveau Rendez-vous</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <!-- Badges étapes -->
                    <div class="d-flex justify-content-between mb-4">
                        <div class="text-center flex-fill">
                            <div class="badge step-badge active mb-1" id="badgeStep1">1</div><small>Patient</small>
                        </div>
                        <div class="text-center flex-fill">
                            <div class="badge step-badge mb-1" id="badgeStep2">2</div><small>Acte</small>
                        </div>
                        <div class="text-center flex-fill">
                            <div class="badge step-badge mb-1" id="badgeStep3">3</div><small>Date & Heure</small>
                        </div>
                    </div>

                    <form id="rdvForm" action="{{ route('storeRDV') }}" method="POST">
                        @csrf
                        <div class="step" id="step1">
                            <div class="form-check form-switch mb-3 d-flex align-items-center justify-content-between">
                                <label class="form-check-label" for="existingPatientSwitch">Patient déjà enregistré
                                    ?</label>
                                <input class="form-check-input" type="checkbox" id="existingPatientSwitch"
                                    name="existing_patient">
                            </div>
                            <div id="existingPatient" style="display:none;">
                                <input type="text" class="form-control mb-2" id="patient_search"
                                    placeholder="Nom, prénom, CIN ou téléphone">
                                <div id="patientList" class="list-group" style="max-height:150px; overflow-y:auto;"></div>
                            </div>
                            <div id="newPatient">
                                <div class="mb-3"><label>Nom</label><input type="text" class="form-control"
                                        id="patient_nom" name="nom" required></div>
                                <div class="mb-3"><label>Prénom</label><input type="text" class="form-control"
                                        id="patient_prenom" name="prenom" required></div>
                                <div class="mb-3"><label>Téléphone</label><input type="text" class="form-control"
                                        id="patient_tel" name="telephone" required></div>
                            </div>
                            <button type="button" class="btn btn-primary mt-3" id="toStep2">Suivant</button>
                        </div>

                        <div class="step" id="step2" style="display:none;">
                            <div class="mb-3">
                                <label>Choisir l'acte</label>
                                <select class="form-select" id="acte" name="acte" required></select>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-secondary" id="backToStep1">Précédent</button>
                                <button type="button" class="btn btn-primary" id="toStep3">Suivant</button>
                            </div>
                        </div>

                        <div class="step" id="step3" style="display:none;">
                            <div class="mb-3"><label>Date</label><input type="date" class="form-control"
                                    id="rdv_date" name="date" required></div>
                            <div class="mb-3">
                                <label>Heure</label>
                                <select class="form-select" id="rdv_time" name="heure" required>
                                    <option value="">-- Sélectionner une heure --</option>
                                </select>
                                <small class="text-muted">Les créneaux déjà réservés sont masqués</small>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-secondary" id="backToStep2">Précédent</button>
                                <button type="submit" class="btn btn-success">Ajouter RDV</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Mettre à jour RDV -->
    <div class="modal fade" id="updateRdvModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 shadow-lg">
                <div class="modal-header bg-warning text-dark border-0">
                    <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i> Mettre à jour le RDV</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="updateRdvForm" method="POST" action="{{ route('updateRDV') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="rdv_id" id="update_rdv_id">
                        <div class="mb-3"><label>Nom</label><input type="text" class="form-control" id="update_nom"
                                name="nom" required></div>
                        <div class="mb-3"><label>Prénom</label><input type="text" class="form-control"
                                id="update_prenom" name="prenom" required></div>
                        <div class="mb-3"><label>Téléphone</label><input type="text" class="form-control"
                                id="update_tel" name="telephone" required></div>
                        <div class="mb-3"><label>Date</label><input type="date" class="form-control"
                                id="update_date" name="date" required></div>
                        <div class="mb-3">
                            <label>Heure</label>
                            <select class="form-select" id="update_heure" name="heure" required></select>
                        </div>
                        <div class="mb-3">
                            <label>Acte</label>
                            <select class="form-select" id="update_acte" name="acte" required></select>
                        </div>
                        <div class="mb-3">
                            <label>Statut</label>
                            <select class="form-select" id="update_statut" name="statut" required>
                                <option value="en attente" selected>En attente</option>
                                <option value="confirmé">Confirmé</option>
                                <option value="annulé">Annulé</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success">Mettre à jour</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/index.global.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            function updateStepBadge(step) {
                $(".step-badge").removeClass("active");
                $("#badgeStep" + step).addClass("active");
            }

            // Actes
            $.get("{{ route('indexActes') }}", function(actes) {

                // SELECT (inchangé)
                let selectHtml = '<option value="">-- Sélectionner --</option>';

                actes.forEach(a => {
                    selectHtml += `
                <option value="${a.id}" data-couleur="${a.couleur}">
                    ${a.nom} (${a.prix} DH)
                </option>
            `;
                });

                $("#acte").html(selectHtml);

                // LEGEND (NOUVEAU DESIGN)
                let legendHtml = '';
                let maxColumns = 3;
                let maxPerColumn = 7;

                for (let i = 0; i < maxColumns; i++) {

                    let start = i * maxPerColumn;
                    let chunk = actes.slice(start, start + maxPerColumn);

                    legendHtml += `<div class="col-md-4"><ul class="actes-list">`;

                    chunk.forEach(a => {
                        legendHtml += `
                    <li class="acte-item">
                        <span class="color-box" style="background:${a.couleur}"></span>
                        <span class="acte-name">${a.nom}</span>
                    </li>
                `;
                    });

                    legendHtml += `</ul></div>`;
                }

                $("#legendActes").html(legendHtml);

            });

            // Switch patient
            $("#existingPatientSwitch").change(function() {
                if ($(this).is(":checked")) {
                    $("#existingPatient").show();
                    $("#newPatient").hide();
                } else {
                    $("#existingPatient").hide();
                    $("#newPatient").show();
                }
            });

            // Recherche patient en table
            $("#patient_search").on("input", function() {
                let q = $(this).val();
                if (q.length < 2) {
                    $("#patientList").html("");
                    return;
                }
                $.get("{{ route('patients.search') }}", {
                    q: q
                }, function(res) {
                    let html = '';
                    if (res.length > 0) {
                        html += `<div class="table-responsive"><table class="table table-hover table-bordered align-middle">
                <thead class="table-primary"><tr>
                    <th>Nom complet</th><th>Téléphone</th><th>CIN</th><th>Date naissance</th><th style="width:100px">Action</th>
                </tr></thead><tbody>`;
                        res.forEach(p => {
                            html += `<tr>
                        <td><strong>${p.nom} ${p.prenom}</strong></td>
                        <td><i class="bi bi-telephone"></i> ${p.telephone??'-'}</td>
                        <td><span class="badge bg-secondary">${p.cin??'-'}</span></td>
                        <td>${p.dateN??'-'}</td>
                        <td class="text-center">
                        <button class="btn btn-sm btn-success selectPatient" data-nom="${p.nom}" data-prenom="${p.prenom}" data-cin="${p.cin}" data-dateN="${p.dateN}" data-tel="${p.telephone}"><i class="bi bi-check-circle"></i> Choisir</button></td>
                    </tr>`;
                        });
                        html += `</tbody></table></div>`;
                    } else html =
                        `<div class="alert alert-warning mt-2"><i class="bi bi-exclamation-circle"></i> Aucun patient trouvé</div>`;
                    $("#patientList").html(html);
                });
            });

            $(document).on("click", ".selectPatient", function(e) {
                e.preventDefault();
                $("#patient_nom").val($(this).data("nom"));
                $("#patient_prenom").val($(this).data("prenom"));
                $("#patient_tel").val($(this).data("tel"));
                $("#patientList").html("");
                $("#step1").hide();
                $("#step2").show();
                updateStepBadge(2);
            });

            $("#toStep2").click(function() {
                if ($("#patient_nom").val().trim() == "" || $("#patient_prenom").val().trim() == "" || $(
                        "#patient_tel").val().trim() == "") {
                    alert("Remplissez le patient");
                    return;
                }
                $("#step1").hide();
                $("#step2").show();
                updateStepBadge(2);
            });
            $("#backToStep1").click(function() {
                $("#step2").hide();
                $("#step1").show();
                updateStepBadge(1);
            });
            $("#toStep3").click(function() {
                if ($("#acte").val() == "") {
                    alert("Sélectionnez un acte");
                    return;
                }
                $("#step2").hide();
                $("#step3").show();
                updateStepBadge(3);
            });
            $("#backToStep2").click(function() {
                $("#step3").hide();
                $("#step2").show();
                updateStepBadge(2);
            });

            // Créneaux libres
            $("#rdv_date").change(function() {
                let date = $(this).val();
                if (!date) return;
                $.get("{{ route('rdvLibre') }}", {
                    date: date
                }).done(function(res) {
                    let html = '<option value="">-- Sélectionner une heure --</option>';
                    if (res.available_slots && res.available_slots.length > 0) {
                        res.available_slots.forEach((slot, index) => {
                            html +=
                                `<option value="${slot.id}" ${index===0?'selected':''}>${slot.heure}</option>`;
                        });
                    } else html += '<option value="">Aucun créneau disponible</option>';
                    $("#rdv_time").html(html);
                });
            });
        });

        // FULLCALENDAR
        // FULLCALENDAR avec actions
        document.addEventListener('DOMContentLoaded', function() {
            let calendarEl = document.getElementById('calendar');
            if (!calendarEl) return;

            let calendar = new FullCalendar.Calendar(calendarEl, {
                locale: 'fr',
                initialView: 'timeGridWeek',
                slotMinTime: '08:00:00',
                slotMaxTime: '18:00:00',
                slotDuration: '00:45:00',
                allDaySlot: false,
                height: 'auto',
                expandRows: true,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'timeGridWeek,timeGridDay'
                },
                buttonText: {
                    today: "Aujourd'hui",
                    week: 'Semaine',
                    day: 'Jour'
                },
                events: [
                    @foreach ($rdvs as $rdv)
                        {
                            id: {{ $rdv->id }},
                            title: `<span style="font-weight:bold;text-transform:uppercase; font-size:12px">{{ $rdv->nom }} {{ $rdv->prenom }}</span>
                            <span style="font-weight:bold;font-size:11px"> -- : {{ $rdv->acte_nom }}</span>
                            <span style="font-weight:bold;font-size:12px"><i class="bi bi-telephone"></i> : {{ $rdv->telephone }}</span>
                            <span style="font-weight:bold; color: @if ($rdv->statut == 'confirmé') green @elseif ($rdv->statut == 'annulé') red @else #ffc107 @endif !important;font-weight:bold;"> Statut: {{ $rdv->statut }}</span>`,
                            start: "{{ $rdv->date }}T{{ substr($rdv->heure, 0, 5) }}",
                            color: @if ($rdv->statut == 'Confirmé')
                                '#28a745'
                            @elseif ($rdv->statut == 'En attente')
                                '#ffc107'
                            @elseif ($rdv->statut == 'Annulé')
                                '#dc3545'
                            @else
                                '{{ $rdv->couleur }}'
                            @endif ,
                            extendedProps: {
                                id: {{ $rdv->id }},
                                nom: '{{ $rdv->nom }}',
                                prenom: '{{ $rdv->prenom }}',
                                telephone: '{{ $rdv->telephone }}',
                                acte_id: '{{ $rdv->acte_id }}',
                                times_id: '{{ $rdv->times_id }}', // BUG FIX: Ajout de times_id
                                acte_nom: '{{ $rdv->acte_nom }}',
                                statut: '{{ $rdv->statut }}'
                            }
                        },
                    @endforeach
                ],
                eventContent: function(arg) {
                    const statut = arg.event.extendedProps.statut;
                    const isHidden = (statut === 'annulé' || statut === 'confirmé') ?
                        'display:none !important;' : false;
                    const showStatusButtons = !(statut === 'annulé' || statut === 'confirmé');
                    const titleMarginTop = showStatusButtons ? '' : 'margin-top:35px;'; // BUG FIX: Appliquer margin-top si les boutons sont cachés
                    return {
                        html: `
                    <div class="d-flex justify-content-between mb-1"  id="UpdateStatutRdv${arg.event.extendedProps.id}"  style="${isHidden}">                                       
                    <div class="d-flex justify-content-between mb-1" id="UpdateStatutRdv${arg.event.extendedProps.id}" style="${showStatusButtons ? '' : 'display:none !important;'}">                                       
                        <form method="POST" action="{{ route('ConfirmRDV') }}" class="d-inline">
                            @csrf
                            <input type="hidden" name="rdv_id" value="${arg.event.extendedProps.id}">
                            <button class="btn btn-sm btn-success confirmRdv" title="Confirmer" style='border-color:white;'><i class="bi bi-check-lg"></i></button>
                        </form>
                        <form method="POST" action="{{ route('CancelRDV') }}" class="d-inline">
                            @csrf
                            <input type="hidden" name="rdv_id" value="${arg.event.extendedProps.id}">
                            <button class="btn btn-sm btn-danger cancelRdv" style='border-color:white;' title="Annuler"><i class="bi bi-x-lg"></i></button>
                        </form>
                    </div>
                    <div  style=${isHidden !== false  ?   "margin-top:35px;" : ""} >${arg.event.title.replace(/\n/g,'<br>')}</div>
                    <div style="${titleMarginTop}">${arg.event.title.replace(/\n/g,'<br>')}</div>
                    <div class="d-flex justify-content-between mt-1">
                        <button class="btn btn-sm btn-warning editRdv" style='border-color:white;' title="Mettre à jour"><i class="bi bi-pencil-square"></i></button>
                        <form method="POST" action="{{ route('DeleteRDV') }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="rdv_id" value="${arg.event.extendedProps.id}">
                            <button type="submit" class="btn btn-sm btn-danger  deleteRdv" style='border-color:white;' title="Supprimer"><i class="bi bi-trash"></i></button>
                        </form>
                        <button class="btn btn-sm btn-primary newRdvSamePatient" style='border-color:white;' title="Nouvelle RDV"><i class="bi bi-plus-circle"></i></button>
                    </div>
                `
                    };
                },
                eventDidMount: function(info) {
                    new bootstrap.Tooltip(info.el, {
                        title: info.event.title.replace(/\n/g, '<br>'),
                        title: info.event.title, // BUG FIX: Le titre contient déjà du HTML
                        html: true,
                        placement: 'top',
                        trigger: 'hover',
                        container: 'body'
                    });

                    let eventId = info.event.extendedProps.id;

                    // Confirmer RDV
                    info.el.querySelector(".confirmRdv")?.addEventListener("click", function(e) {
                        e.preventDefault();
                        e.stopPropagation();

                        const form = this.closest('form'); // Récupère le formulaire parent

                        Swal.fire({
                            title: 'Voulez-vous vraiment Confirmer ce rendez-vous ?',
                            text: "Cette action est irréversible !",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#dc3545',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Oui, Confirmer',
                            cancelButtonText: 'Annuler'
                        }).then((result) => {
                            // Si l'utilisateur clique sur "Oui, supprimer"
                            if (result.isConfirmed) {
                                form.submit(); // Soumission manuelle du formulaire
                            }
                        });
                    });

                    // Annuler RDV
                    info.el.querySelector(".cancelRdv")?.addEventListener("click", function(e) {
                        e.preventDefault();
                        e.stopPropagation();

                        const form = this.closest('form'); // Récupère le formulaire parent

                        Swal.fire({
                            title: 'Voulez-vous vraiment Annuler ce rendez-vous ?',
                            text: "Cette action est irréversible !",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#dc3545',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Oui, Annuler',
                            cancelButtonText: 'Annuler'
                        }).then((result) => {
                            // Si l'utilisateur clique sur "Oui, supprimer"
                            if (result.isConfirmed) {
                                form.submit(); // Soumission manuelle du formulaire
                            }
                        });
                    });

                    // Mettre à jour RDV
                    info.el.querySelector(".editRdv")?.addEventListener("click", function(e) {
                        e.stopPropagation();
                        let rdv = info.event;

                        $("#update_rdv_id").val(rdv.extendedProps.id);
                        $("#update_nom").val(rdv.extendedProps.nom);
                        $("#update_prenom").val(rdv.extendedProps.prenom);
                        $("#update_tel").val(rdv.extendedProps.telephone);
                        $("#update_heure").html(
                            `<option value="${rdv.extendedProps.times_id}" selected>${rdv.extendedProps.heure}</option>`
                        );
                        $("#update_date").val(rdv.startStr.split('T')[0]);
                        $("#update_statut").val(rdv.extendedProps.statut);

                        // Charger les actes dynamiquement
                        $.get("{{ route('indexActes') }}", function(actes) {
                            let html = '<option value="">-- Sélectionner --</option>';
                            actes.forEach(a => {
                                let selected = (a.id == rdv.extendedProps
                                    .acte_id) ? 'selected' : '';
                                html +=
                                    `<option value="${a.id}" ${selected}>${a.nom} (${a.prix} DH)</option>`;
                            });
                            $("#update_acte").html(html);
                        });

                        // Créer les créneaux
                        $.get("{{ route('rdvLibre') }}", {
                            date: rdv.startStr.split('T')[0]
                        }, function(res) {

                            let currentHeure = rdv.startStr.split('T')[1].substr(0, 5);
                            let currentId = rdv.extendedProps.times_id;

                            let html = '';

                            // ✅ 1. Garder l'heure actuelle toujours visible
                            html += `<option value="${currentId}" selected>
                ${currentHeure} (actuel)
            </option>`;

                            // ✅ 2. Ajouter les créneaux disponibles
                            if (res.available_slots && res.available_slots.length > 0) {

                                res.available_slots.forEach(slot => {

                                    // ❌ éviter doublon avec heure actuelle
                                    if (slot.heure !== currentHeure) {
                                        html += `<option value="${slot.id}">
                            ${slot.heure}
                        </option>`;
                                    }

                                });

                            } else {
                                html +=
                                    `<option value="">Aucun autre créneau disponible</option>`;
                            }

                            $("#update_heure").html(html);
                        });

                        new bootstrap.Modal(document.getElementById('updateRdvModal')).show();
                    });

                    // Supprimer RDV
                    info.el.querySelector(".deleteRdv")?.addEventListener("click", function(e) {
                        e.preventDefault(); // Empêche l'envoi immédiat du formulaire
                        e.stopPropagation();

                        const form = this.closest('form'); // Récupère le formulaire parent

                        Swal.fire({
                            title: 'Voulez-vous vraiment supprimer ce rendez-vous ?',
                            text: "Cette action est irréversible !",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#dc3545',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Oui, supprimer',
                            cancelButtonText: 'Annuler'
                        }).then((result) => {
                            // Si l'utilisateur clique sur "Oui, supprimer"
                            if (result.isConfirmed) {
                                form.submit(); // Soumission manuelle du formulaire
                            }
                        });
                    });

                    // Nouvelle RDV même patient
                    info.el.querySelector(".newRdvSamePatient")?.addEventListener("click", function(e) {
                        e.stopPropagation();
                        let rdv = info.event;
                        let modal = new bootstrap.Modal(document.getElementById('addRdvModal'));
                        modal.show();
                        $(".step").hide();
                        $("#step3").show();
                        $(".step-badge").removeClass("active");
                        $("#badgeStep3").addClass("active");
                        $("#patient_nom").val(rdv.extendedProps.nom);
                        $("#patient_prenom").val(rdv.extendedProps.prenom);
                        $("#patient_tel").val(rdv.extendedProps.telephone);
                        $("#acte").val(rdv.extendedProps.acte_id).trigger('change');
                    });
                },
                dateClick: function(info) {
                    let modal = new bootstrap.Modal(document.getElementById('addRdvModal'));
                    modal.show();
                    $(".step").hide();
                    $("#step1").show();
                    $(".step-badge").removeClass("active");
                    $("#badgeStep1").addClass("active");
                    $("#rdv_date").val(info.dateStr.split('T')[0]).trigger('change');
                }
            });

            calendar.render();
        });
    </script>

@endsection
