import $ from "jquery";

$(document).ready(function () {
    $(document).on("click", ".print-btn", function () {
        let factureId = $(this).data("id");

        $.ajax({
            url: `/cabinet-majda-bouzalmad/factures/pdf/${factureId}`,
            method: "GET",
            success: function (data) {
                let imprimer = `
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Facture</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 14px;
            margin: 30px;
        }

        .header {
            text-align: center;
            line-height: 1.5;
            display: flex;
            flex-direction: row;
            flex-wrap: nowrap;
            align-content: center;
            align-items: center;
            justify-content: center;
        }

        .header h2 {
            margin: 0;
            font-size: 18px;
        }

        .arabic {
            direction: rtl;
            font-size: 14px;
        }

        .section {
        margin-top:-50px;
        }

        .info-table {
            width: 70%;
            margin-top: 120px;
            margin-left: 17%;
        }

        .info-table td {
            padding: 6px 0;
        }

        hr {
            display: block;
            margin-top: 100px;
            width: 75%;
            margin-left: auto;
            border: 1px solid brown;

        }

        .label {
            font-weight: bold;
            width: 70px;
        }

        .value {
            font-weight: bold;
            width: 60%;
        }

        .value span {
            margin-right: 50px;
        }

        .facture-meta {
            margin-top: 70px;
            width: 100%;
            direction: rtl;
            padding-right: 30px;
            font-size: larger;
        }

        .facture-meta td {
            padding: 5px;
        }

        .signature {
            margin-top: 100px;
            text-align: right;
            margin-right: 50px;
            font-weight: bold;
            font-size: larger;
        }

        .title {
            text-align: center;
            margin-top: 30px;
            font-size: 20px;
            font-weight: bold;
        }

        @media print {

            /* 1. Supprimer les en-têtes et pieds de page par défaut du navigateur */
            @page {
                margin: 0;
                /* Élimine les marges physiques qui contiennent l'URL et la date */
            }

            body {
                margin: 1.5cm;
                /* Rétablit une marge interne pour que le texte ne colle pas au bord de la feuille */
            }

            /* 2. Cacher les éléments que vous ne voulez pas voir à l'impression (si nécessaire) */
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header ">
        <div style="text-align: center;width: 250px">
            <h3 style="font-weight: 900;margin-bottom:0px;">Dr. BOUZALMAD MAJDA</h3>
            <div style="text-transform: uppercase;font-weight: 900;">Chirurgien Dentiste</div>
            <div style="text-transform: capitalize;font-weight: 900;color:rgb(241, 166, 4);">Diplômé de la faculté de
                médecine dentaire de Rabat</div>
            <div>
                Soins - Prothèse - Parodontologie <br> Chirurgie - Orthodontie - Pédodontie <br> Radiologie -
                Blanchiment
            </div>
        </div>
        <div class="logo" style="width: 150px;padding-top:30px;">
            <img src="../../images/logoPDF.png" alt="Logo" style="max-width:100px; height: auto;">
        </div>

        <div class="arabic" style="padding-top: 27px !important;">
            <h2 style="font-weight: 900;font-size: 22px;">الدكتورة بوزلماظ ماجدة</h2>
            <div style="text-transform: uppercase;font-weight: 900;font-size: 18px;">طبيبة جراحة للأسنان</div>
            <div style="text-transform: capitalize;font-weight: 900;color:rgb(241, 166, 4);font-size: 18px;">خريجة كلية
                طب الأسنان بالرباط</div>
            <div style="font-size: 18px;text-direction:rlt;">
                علاج - تعويض - علاج اللثة <br>جراحة - تقويم - طب أسنان الأطفال <br> أشعة - تبييض
            </div>
        </div>
    </div>

    <hr>

    <!-- TITRE -->
    <div class="title">
        Facture N° ${data.id}
    </div>

    <!-- META -->
    <table class="facture-meta">
        <tr>
            <td><strong>Le : ${data.date}</strong></td>
        </tr>
    </table>

    <!-- INFOS PATIENT -->
    <div class="section">
        <table class="info-table">
            <tr>
                <strong>
                    <td class="label">Nom Complet </td>
                    <td class="value"><span>:</span><span
                            style="text-transform: uppercase;margin-right:0px">${data.p_nom}</span><span
                            style="text-transform:capitalize;">
                            ${data.p_prenom}</span></td>
                </strong>
            </tr>
            <tr>
                <strong>
                    <td class="label">Carte nationale identité</td>
                    <td class="value"><span>:</span>${data.p_cin}</td>
                </strong>
            </tr>
            <tr>
                <strong>

                    <td class="label">Date de naissance </td>
                    <td class="value"><span>:</span>${data.p_dateN}</td>
                </strong>
            </tr>
            <tr>
                <strong>
                    <td class="label">Soin </td>
                    <td class="value"><span>:</span>${data.act_nom}</td>
                </strong>
            </tr>
            <tr>
                <strong>
                    <td class="label">Montant </td>
                    <td class="value"><span>:</span>${data.montant_total} DH</td>
                </strong>
            </tr>
        </table>
    </div>

    <!-- SIGNATURE -->
    <div class="signature">
        La signature
    </div>
    
    <div>
        <hr style="border:1px solid brown;margin-top:100px; margin-bottom:20px;">
    <div style="text-align:center;font-weight:bold;margin-bottom:15px;">INPE : 024204430 - ICE : 003458231000060</div>

        <span style='font-size: 18px;direction:rtl;text-align:center;display:block;font-weight:700;'>
            <i class="bi bi-geo-alt"style="color:brown;margin-right:10px;"></i>
            <span>📍 عمارة رقم 69 الطابق الأول </span>
            <span>(فوق مخبزة الجوهرة الخضراء )</span>
            <span> المدينة الجديدة - الدريوش</span>
        </span>
        <span
            style='font-size: 18px;
            font-weight: 700;
            display: flex;
            flex-direction: row;
            flex-wrap: nowrap;
            align-content: center;
            justify-content: space-around;
            margin-top:10px;'>
            <span> <i class="bi bi-envelope-at-fill"
                    style="color:brown;margin-right:10px;"></i> ✉️  majdabouzalmad@gmail.com</span>
            <span> <i class="bi bi-telephone-fill"style="color:brown;margin-right:10px;"></i> 📞 05 30 19 94 95</span>
        </span>
    </div>
   
</body>

</html> 
                `;

                let win = window.open("", "", "width=900,height=700");

                win.document.write(imprimer);
                win.document.close();

                win.onload = function () {
                    win.print();
                    win.close();
                };
            },
            error: function () {
                alert("Erreur chargement facture");
            },
        });
    });
});
