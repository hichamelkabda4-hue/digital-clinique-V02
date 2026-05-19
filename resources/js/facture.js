import $ from "jquery";
import Swal from "sweetalert2";
import DataTable from "datatables.net-bs5";

$(document).ready(function () {

    let currentStep = 1;

    function showStep(step) {
        $('.step').addClass('d-none').removeClass('active');
        $('#step' + step).removeClass('d-none').addClass('active');
        $('#stepWizard .nav-link').addClass('d-none').removeClass('active');
        $('#stepWizard li:nth-child(' + step + ') .nav-link')
            .removeClass('d-none')
            .addClass('active');
    }

    $('.next-btn').click(function () {
        if (currentStep === 1 && !$('#patient_search').data('id')) {
            Swal.fire('Erreur', 'Veuillez choisir un patient', 'error');
            return;
        }

        if (currentStep === 2 && !$('#soin').val()) {
            Swal.fire('Erreur', 'Veuillez choisir un soin', 'error');
            return;
        }

        if (currentStep === 3 && (!$('#date_facture').val() || !$('#montant_paye').val())) {
            Swal.fire('Erreur', 'Veuillez saisir la date et le montant payé', 'error');
            return;
        }

        if (currentStep < 4) currentStep++;

        if (currentStep === 4) {
            $('#summaryPatient').text($('#patient_search').val());
            $('#summarySoin').text($("#soin option:selected").data("nom"));
            $('#summaryMontant').text($("#soin option:selected").data('prix') || 0);
            $('#summaryDate').text($('#date_facture').val());
            $('#summaryPaye').text($('#montant_paye').val());
        }

        showStep(currentStep);
    });

    $('.prev-btn').click(function () {
        if (currentStep > 1) currentStep--;
        showStep(currentStep);
    });

    // 🔎 Recherche patient
    $("#patient_search").on("input", function () {
        let q = $(this).val();

        if (q.length < 1) {
            $("#patientList").html("");
            return;
        }

        $.get(window.routes.patientsSearch, { q: q }, function (res) {
            let html = '';

            if (res.length > 0) {
                html += `<div class="table-responsive"><table class="table table-hover table-bordered align-middle">
                <thead class="table-primary">
                <tr>
                    <th>Nom complet</th>
                    <th>Téléphone</th>
                    <th>CIN</th>
                    <th>Date naissance</th>
                    <th>Action</th>
                </tr></thead><tbody>`;

                res.forEach(p => {
                    html += `<tr>
                        <td><strong>${p.nom} ${p.prenom}</strong></td>
                        <td>${p.telephone ?? '-'}</td>
                        <td>${p.cin ?? '-'}</td>
                        <td>${p.dateN ?? '-'}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-success selectPatient"
                                data-id="${p.id}"
                                data-nom="${p.nom}"
                                data-prenom="${p.prenom}">
                                Choisir
                            </button>
                        </td>
                    </tr>`;
                });

                html += `</tbody></table></div>`;
            } else {
                html = `<div class="alert alert-warning mt-2">Aucun patient trouvé</div>`;
            }

            $("#patientList").html(html);
        });
    });

    // Sélection patient
    $(document).on("click", ".selectPatient", function () {
        let nom = $(this).data("nom");
        let prenom = $(this).data("prenom");
        let id = $(this).data("id");

        $("#patient_search")
            .val(nom.toUpperCase() + ' ' + prenom)
            .data("id", id);

        $("#patientList").html("");
        currentStep = 2;
        showStep(currentStep);
        let route = window.routes.soinsFacture.replace(':id', id);
        $.get(route, function (soins) {
            let options = `<option value="">-- Choisir un soin --</option>`;

            soins.forEach(s => {
                options += `<option value="${s.id}" data-prix="${s.prix}" data-nom="${s.nom}">
                    ${s.nom} - ${s.prix} DH
                </option>`;
            });

            $("#soin").html(options);
        });
    });

    $("#date_facture").on("focus", function () {
        $(this).attr("type", "date");
    });

    $("#date_facture").on("blur", function () {
        $(this).attr("type", "text");
    });

    $("#montant_paye").on("focus", function () {
        $(this).attr("type", "number");
    });

    $("#montant_paye").on("blur", function () {
        $(this).attr("type", "text");
    });

    // DataTable
    $('#tableFactures').DataTable({
    pageLength: 25,
    lengthChange: false,
    info: false,
    order: [[0, 'desc']],
    language: {
        search: "",
        lengthMenu: "Afficher _MENU_",
        info: "Affichage _START_ à _END_ sur _TOTAL_ factures",
        paginate: {
            previous: "←",
            next: "→"
        }
    },
    columnDefs: [
        {
            targets: "_all",
            defaultContent: ""
        }
    ]
});

});