window.initRendezVousCalendar = function (config) {
    const { routes, rdvs, csrfToken } = config;

    function updateStepBadge(step) {
        $(".step-badge").removeClass("active");
        $("#badgeStep" + step).addClass("active");
    }

    // Gestion des Actes (Légende et Select)
    $.get(routes.indexActes, function (actes) {
        let selectHtml = '<option value="">-- Sélectionner --</option>';
        actes.forEach(a => {
            selectHtml += `<option value="${a.id}" data-couleur="${a.couleur}">${a.nom} (${a.prix} DH)</option>`;
        });
        $("#acte").html(selectHtml);
        $("#update_acte").html(selectHtml); // Remplir aussi le select de mise à jour

        let legendHtml = '';
        const maxColumns = 3;
        const maxPerColumn = Math.ceil(actes.length / maxColumns) || 1;

        for (let i = 0; i < maxColumns; i++) {
            let start = i * maxPerColumn;
            let chunk = actes.slice(start, start + maxPerColumn);
            if (chunk.length === 0) continue;

            legendHtml += `<div class="col-md-4"><ul class="actes-list">`;
            chunk.forEach(a => {
                legendHtml += `<li class="acte-item"><span class="color-box" style="background:${a.couleur}"></span><span class="acte-name">${a.nom}</span></li>`;
            });
            legendHtml += `</ul></div>`;
        }
        $("#legendActes").html(legendHtml);
    });

    // Navigation du formulaire (Steps)
    $("#existingPatientSwitch").change(function () {
        const isChecked = $(this).is(":checked");
        $("#existingPatient").toggle(isChecked);
        $("#newPatient").toggle(!isChecked);
    });

    $("#patient_search").on("input", function () {
        let q = $(this).val();
        if (q.length < 2) { $("#patientList").html(""); return; }
        $.get(routes.patientsSearch, { q: q }, function (res) {
            let html = '';
            if (res.length > 0) {
                html += `<div class="table-responsive"><table class="table table-hover table-bordered align-middle"><thead class="table-primary"><tr><th>Nom complet</th><th>Téléphone</th><th>CIN</th><th>Date naissance</th><th>Action</th></tr></thead><tbody>`;
                res.forEach(p => {
                    html += `<tr><td><strong>${p.nom} ${p.prenom}</strong></td><td>${p.telephone ?? '-'}</td><td>${p.cin ?? '-'}</td><td>${p.dateN ?? '-'}</td><td><button class="btn btn-sm btn-success selectPatient" data-nom="${p.nom}" data-prenom="${p.prenom}" data-tel="${p.telephone}">Choisir</button></td></tr>`;
                });
                html += `</tbody></table></div>`;
            } else html = `<div class="alert alert-warning mt-2">Aucun patient trouvé</div>`;
            $("#patientList").html(html);
        });
    });

    $(document).on("click", ".selectPatient", function (e) {
        e.preventDefault();
        $("#patient_nom").val($(this).data("nom"));
        $("#patient_prenom").val($(this).data("prenom"));
        $("#patient_tel").val($(this).data("tel"));
        $("#patientList").html("");
        $("#step1").hide(); $("#step2").show(); updateStepBadge(2);
    });

    $("#toStep2").click(() => { 
        if (!$("#patient_nom").val().trim()) return alert("Remplissez le patient");
        $("#step1").hide(); $("#step2").show(); updateStepBadge(2); 
    });
    $("#backToStep1").click(() => { $("#step2").hide(); $("#step1").show(); updateStepBadge(1); });
    $("#toStep3").click(() => { 
        if (!$("#acte").val()) return alert("Sélectionnez un acte");
        $("#step2").hide(); $("#step3").show(); updateStepBadge(3); 
    });
    $("#backToStep2").click(() => { $("#step3").hide(); $("#step2").show(); updateStepBadge(2); });

    $("#rdv_date").change(function () {
        let date = $(this).val();
        if (!date) return;
        $.get(routes.rdvLibre, { date: date }).done(function (res) {
            let html = '<option value="">-- Sélectionner une heure --</option>';
            if (res.available_slots?.length > 0) {
                res.available_slots.forEach((slot, index) => {
                    html += `<option value="${slot.id}" ${index === 0 ? 'selected' : ''}>${slot.heure}</option>`;
                });
            } else html += '<option value="">Aucun créneau disponible</option>';
            $("#rdv_time").html(html);
        });
    });

    // Initialisation FullCalendar
    const calendarEl = document.getElementById('calendar');
    if (!calendarEl) return;

    const calendar = new FullCalendar.Calendar(calendarEl, {
        plugins: [FullCalendar.dayGridPlugin, FullCalendar.timeGridPlugin, FullCalendar.interactionPlugin],
        locale: 'fr',
        locales: [FullCalendar.frLocale],
        initialView: 'timeGridWeek',
        slotMinTime: '08:00:00',
        slotMaxTime: '18:00:00',
        slotDuration: '00:45:00',

        allDaySlot: false,
        height: 'auto',
        
        headerToolbar: { left: 'prev,next today', center: 'title', right: 'timeGridWeek,timeGridDay' },
        events: rdvs.map(rdv => ({
            id: rdv.id,
            title: `<span style="font-weight:bold;text-transform:uppercase; font-size:12px">${rdv.nom} ${rdv.prenom}</span><br><span style="font-size:11px">${rdv.acte_nom}</span><br><span style="font-size:12px">${rdv.telephone}</span><br><span style="font-weight:bold; color:${rdv.statut === 'confirmé' ? 'green' : (rdv.statut === 'annulé' ? 'red' : '#ffc107')}">Statut: ${rdv.statut}</span>`,
            start: `${rdv.date}T${rdv.heure.substr(0, 5)}`,
            color: rdv.couleur,
            extendedProps: { ...rdv }
        })),
        eventContent: function (arg) {
            const s = arg.event.extendedProps.statut.toLowerCase();
            const isLocked = (s === 'annulé' || s === 'confirmé');
            return {
                html: `
                <div class="d-flex justify-content-between mb-1" style="${isLocked ? 'display:none !important;' : ''}">
                    <form method="POST" action="${routes.confirmRDV}">
                        <input type="hidden" name="_token" value="${csrfToken}"><input type="hidden" name="rdv_id" value="${arg.event.id}">
                        <button class="btn btn-sm btn-success confirmRdv" title="Confirmer"><i class="bi bi-check-lg"></i></button>
                    </form>
                    <form method="POST" action="${routes.cancelRDV}">
                        <input type="hidden" name="_token" value="${csrfToken}"><input type="hidden" name="rdv_id" value="${arg.event.id}">
                        <button class="btn btn-sm btn-danger cancelRdv" title="Annuler"><i class="bi bi-x-lg"></i></button>
                    </form>
                </div>
                <div style="${isLocked ? 'margin-top:35px;' : ''}">${arg.event.title}</div>
                <div class="d-flex justify-content-between mt-1">
                    <button class="btn btn-sm btn-warning editRdv" title="Modifier"><i class="bi bi-pencil-square"></i></button>
                    <form method="POST" action="${routes.deleteRDV}">
                        <input type="hidden" name="_token" value="${csrfToken}"><input type="hidden" name="_method" value="DELETE"><input type="hidden" name="rdv_id" value="${arg.event.id}">
                        <button type="submit" class="btn btn-sm btn-danger deleteRdv" title="Supprimer"><i class="bi bi-trash"></i></button>
                    </form>
                    <button class="btn btn-sm btn-primary newRdvSamePatient" title="Nouveau"><i class="bi bi-plus-circle"></i></button>
                </div>`
            };
        },
        eventDidMount: function (info) {
            new bootstrap.Tooltip(info.el, { title: info.event.title, html: true, placement: 'top', trigger: 'hover', container: 'body' });

            const swalConfirm = (form, title) => {
                Swal.fire({ title, icon: 'warning', showCancelButton: true, confirmButtonText: 'Oui', cancelButtonText: 'Non' })
                    .then((r) => { if (r.isConfirmed) form.submit(); });
            };

            info.el.querySelector(".confirmRdv")?.addEventListener("click", (e) => { e.preventDefault(); e.stopPropagation(); swalConfirm(e.target.closest('form'), "Confirmer ?"); });
            info.el.querySelector(".cancelRdv")?.addEventListener("click", (e) => { e.preventDefault(); e.stopPropagation(); swalConfirm(e.target.closest('form'), "Annuler ?"); });
            info.el.querySelector(".deleteRdv")?.addEventListener("click", (e) => { e.preventDefault(); e.stopPropagation(); swalConfirm(e.target.closest('form'), "Supprimer ?"); });

            info.el.querySelector(".editRdv")?.addEventListener("click", (e) => {
                e.stopPropagation();
                const rdv = info.event;
                $("#update_rdv_id").val(rdv.id);
                $("#update_nom").val(rdv.extendedProps.nom);
                $("#update_prenom").val(rdv.extendedProps.prenom);
                $("#update_tel").val(rdv.extendedProps.telephone);
                $("#update_date").val(rdv.startStr.split('T')[0]);
                $("#update_statut").val(rdv.extendedProps.statut);
                $("#update_acte").val(rdv.extendedProps.id_acte);
                
                // Charger créneaux actuels et libres
                $.get(routes.rdvLibre, { date: rdv.startStr.split('T')[0] }, (res) => {
                    let currentH = rdv.startStr.split('T')[1].substr(0, 5);
                    let html = `<option value="${rdv.extendedProps.id_time}" selected>${currentH} (actuel)</option>`;
                    if (res.available_slots) res.available_slots.forEach(s => { if(s.heure !== currentH) html += `<option value="${s.id}">${s.heure}</option>`; });
                    $("#update_heure").html(html);
                });
                
                new bootstrap.Modal(document.getElementById('updateRdvModal')).show();
            });

            info.el.querySelector(".newRdvSamePatient")?.addEventListener("click", (e) => {
                e.stopPropagation();
                const rdv = info.event;
                new bootstrap.Modal(document.getElementById('addRdvModal')).show();
                $(".step").hide(); $("#step3").show(); updateStepBadge(3);
                $("#patient_nom").val(rdv.extendedProps.nom);
                $("#patient_prenom").val(rdv.extendedProps.prenom);
                $("#patient_tel").val(rdv.extendedProps.telephone);
                $("#acte").val(rdv.extendedProps.id_acte);
            });
        },
        dateClick: function (info) {
            new bootstrap.Modal(document.getElementById('addRdvModal')).show();
            $(".step").hide(); $("#step1").show(); updateStepBadge(1);
            $("#rdv_date").val(info.dateStr.split('T')[0]).trigger('change');
        }
    });
    calendar.render();
};