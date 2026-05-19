import $ from "jquery";
import Swal from "sweetalert2";

function canPrintOrdonnance() {
    let nom = $('input[name="nom"]').val().trim();
    let prenom = $('input[name="prenom"]').val().trim();
    let age = $('input[name="age"]').val().trim();

    if (!nom || !prenom || !age) {
        Swal.fire('Erreur', 'Infos patient manquantes', 'error');
        return false;
    }

    return true;
}

$("#btn-imprimer").click(function () {
    if (!canPrintOrdonnance()) return;

    let nom = $('input[name="nom"]').val();
    let prenom = $('input[name="prenom"]').val();
    let age = $('input[name="age"]').val();

    let medsHtml = '';

    $("#meds-list tr").each(function () {
        let row = $(this);

        if (!row.find("input[name='select-med']").is(':checked')) return;

        medsHtml += `
            <li>
                <strong>${row.data('nom')}</strong><br>
                ${row.data('dosage')}
            </li>
        `;
    });

    let html = `
        <html>
        <body>
            <h2>Ordonnance</h2>
            <p>${nom} ${prenom} - ${age} ans</p>
            <ul>${medsHtml}</ul>
        </body>
        </html>
    `;

    let win = window.open('', '_blank');
    win.document.write(html);
    win.document.close();
    win.print();
});