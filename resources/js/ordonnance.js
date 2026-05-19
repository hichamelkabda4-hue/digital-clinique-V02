import $ from "jquery";
import Swal from "sweetalert2";
import DataTable from "datatables.net-bs5";

/* ================= PATIENT SEARCH ================= */
$("#cherchePatient").on("input", function () {
    let q = $(this).val();
    if (q.length < 2) {
        $("#patient-results").remove();
        return;
    }

    $.ajax({
        url: window.routes.patientsSearch,
        method: "GET",
        dataType: "json", // 🔥 IMPORTANT
        data: { q: q },

        success: function (data) {
            console.log("DATA:", data);
            let html = "";

            if (data.length > 0) {
                data.forEach((p) => {
                    html += `
                    <div class="patient-item"
                        data-nom="${p.nom}"
                        data-prenom="${p.prenom}"
                        data-daten="${p.dateN}">
                        <b>${p.nom} ${p.prenom}</b>
                    </div>`;
                });
            } else {
                html = `<div class="alert alert-warning mt-2">Aucun patient trouvé</div>`;
            }

        //     $("#patient-results").remove();
        //     $("#cherchePatient").after(
        //         `<div id="patient-results">${html}</div>`,
        //     );
        // },

        // error: function (xhr) {
        //     console.error("ERROR:", xhr.responseText);
        // },
    }});
});

/* ================= SELECT PATIENT ================= */
$(document).on("click", ".patient-item", function () {
    let nom = $(this).data("nom");
    let prenom = $(this).data("prenom");
    let dateN = $(this).data("daten");

    $("input[name='nom']").val(nom);
    $("input[name='prenom']").val(prenom);
    $("input[name='age']").val(calcAge(dateN));

    $("#cherchePatient").val(nom + " " + prenom);
    $("#patient-results").remove();
});

/* ================= AGE ================= */
function calcAge(dateN) {
    if (!dateN) return "";
    let b = new Date(dateN);
    let t = new Date();

    let age = t.getFullYear() - b.getFullYear();
    let m = t.getMonth() - b.getMonth();

    if (m < 0 || (m === 0 && t.getDate() < b.getDate())) age--;

    return age;
}

/* ================= POSOLOGIE ================= */
$("#matinType,#midiType,#soirType").prop("disabled", true);

function toggle(c, s, b) {
    if ($(c).is(":checked")) {
        $(s).prop("disabled", false);
        $(b).addClass("active");
    } else {
        $(s).prop("disabled", true);
        $(b).removeClass("active");
    }
}

$("#matin").change(() => toggle("#matin", "#matinType", "#boxMatin"));
$("#midi").change(() => toggle("#midi", "#midiType", "#boxMidi"));
$("#soir").change(() => toggle("#soir", "#soirType", "#boxSoir"));

function getPosologie() {
    let r = [];
    if ($("#matin").is(":checked")) r.push("Matin " + $("#matinType").val());
    if ($("#midi").is(":checked")) r.push("Midi " + $("#midiType").val());
    if ($("#soir").is(":checked")) r.push("Soir " + $("#soirType").val());
    return r.join(" / ");
}

/* ================= ADD / EDIT MED ================= */
$("#add-med-to-list").click(function () {
    let posologieData = {
        matin: $("#matin").is(":checked") ? $("#matinType").val() : "",
        midi: $("#midi").is(":checked") ? $("#midiType").val() : "",
        soir: $("#soir").is(":checked") ? $("#soirType").val() : "",
    };

    let med = {
        Nom: $("#fNom").val(),
        Dosage: $("#fDosage").val(),
        Unite: $("#fUnite").val(),
        Qte: $("#fQuantite").val(),
        Jours: $("#fJours").val(),
        CP: $("#fComprimes").val(),
        Posologie: getPosologie(),
        PosologieData: posologieData,
    };

    if (!med.Nom) {
        Swal.fire("Erreur", "Nom obligatoire", "error");
        return;
    }

    $("#meds-list").append(`
        <tr data-nom="${med.Nom}" data-dosage="${med.Dosage}" data-unite="${med.Unite}" data-quantite="${med.Qte}" data-jours="${med.Jours}" data-cp="${med.CP}" data-posologie='${JSON.stringify(med.PosologieData)}'>
            <td><input type="checkbox" name="select-med"></td>
            <td>${med.Nom}</td>
            <td>${med.Dosage}${med.Unite}</td>
            <td>${med.Posologie}</td>
        </tr>
    `);

    updateInput();
});

/* ================= UPDATE INPUT ================= */
function updateInput() {
    let meds = [];
    $("#meds-list tr").each(function () {
        let row = $(this);
        meds.push({
            nom: row.data("nom"),
            dosage: row.data("dosage"),
            unite: row.data("unite"),
            quantite: row.data("quantite"),
            jours: row.data("jours"),
            cp: row.data("cp"),
            posologie: row.data("posologie")
        });
    });
    $("#medicaments_input").val(JSON.stringify(meds));
}
