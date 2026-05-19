@extends('layouts.app')
@section('title', 'Fiche Technique Dentaire')
@section('content')
    <div class="container">




        <style>
            .Odontogram {
                max-width: 100%;
                color: #2c3e50;
            }

            .Odontogram g {
                transition: 0.2s;
            }




            .selected {
                color: #e74c3c !important;
            }

            .carie {
                color: #e74c3c !important;
            }

            .implant {
                color: #3498db !important;
            }

            .extraction {
                color: #2c3e50 !important;
                opacity: 0.3;
            }

            .couronne {
                color: #f1c40f !important;
            }

            .patient-card {
                border-radius: 15px;
                background: #ffffff;
            }



            .patient-card h5 {
                font-size: 1.2rem;
            }

            .patient-card h5 {
                font-size: 1.2rem;
            }

            .form-label {
                font-weight: 600;
                color: #555;
            }

            .form-label {
                font-weight: 600;
                color: #555;
            }

            .form-control {
                border-radius: 10px;
                padding: 10px;
                border: 1px solid #ddd;
                transition: all 0.2s ease;
            }

            .form-control {
                border-radius: 10px;
                padding: 10px;
                border: 1px solid #ddd;
                transition: all 0.2s ease;
            }

            .form-control:focus {
                border-color: #0d6efd;
                box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.2);
            }

            .form-control:focus {
                border-color: #0d6efd;
                box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.2);
            }

            button.btn-primary {
                border-radius: 10px;
                padding: 8px 20px;
                font-weight: 500;
            }

            button.btn-primary {
                border-radius: 10px;
                padding: 8px 20px;
                font-weight: 500;
            }

            .actes-title {
                font-weight: bold !important;
                font-size: 18px;
                text-transform: uppercase !important;
                margin-bottom: 15px;
                color: #0d6efd;
                border-left: 5px solid #0d6efd;
                padding-left: 10px;
            }

            .actes-list {
                list-style: none;
                padding: 0;
            }

            .acte-item {
                display: flex;
                align-items: center;
                margin-bottom: 8px;
                font-size: 14px;
            }

            .color-box {
                width: 16px;
                height: 16px;
                border-radius: 4px;
                margin-right: 8px;
                border: 1px solid #ccc;
            }

            strong {
                width: 150px;
                display: inline-block;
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
        </style>

        <div class="mb-4">
            <h1 class="h3 mb-2 text-gray-800 page-title">Fiche Technique Dentaire</h1>
            <p class="text-muted fs-6 page-subtitle">
                Retrouvez ici toutes les informations détaillées sur les soins et interventions dentaires effectués pour
                chaque patient.
                Ce suivi complet permet d'assurer une prise en charge précise et personnalisée, avec un historique clair et
                facilement consultable.
            </p>
        </div>

        @include('pages.soin_dentaire.infoPatient')

        <div class="card p-3">
            <div class="card shadow mb-4 patient-info-card">
                <div class="card-header py-3">
                    <h5 class="actes-title">Liste des actes</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach ($actes->chunk(7) as $chunk)
                            <div class="col-md-4">
                                <ul class="actes-list">
                                    @foreach ($chunk as $acte)
                                        <li class="acte-item">
                                            <span class="color-box" style="background-color: {{ $acte->couleur }}"></span>
                                            <span class="acte-name">{{ $acte->nom }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>


            {{-- ================= SVG ODONTOGRAM ================= --}}

            @include('pages.soin_dentaire.odontogram')

            <!-- Modal  ajouter-->

            @include('pages.soin_dentaire.add')

            <!-- Modal modifier -->
            
            @include('pages.soin_dentaire.update')

            <!-- Tableau des Soins -->
            <div class="card mt-3 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 actes-title">
                        <i class="bi bi-journal-medical me-2"></i> Historique des soins
                    </h5>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#soinModal">
                        <i class="bi bi-plus-circle me-1"></i> Ajouter un soin
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>Dent</th>
                                    <th>Acte</th>
                                    <th>Remarque</th>
                                    <th>Prix</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($soinsDentaires as $soin)
                                    <tr>
                                        <td><span class="badge bg-secondary">Dent {{ $soin->numero }}</span></td>
                                        <td><span class="badge"
                                                style="background-color: {{ $soin->couleur }}">{{ $soin->acte_nom }}</span>
                                        </td>
                                        <td style="text-align: justify;width:450px;">{{ $soin->remarque }}</td>
                                        <td>{{ number_format($soin->prix, 2) }} DH</td>
                                        <td>{{ $soin->date }}</td>
                                        <td>
                                            <!-- Bouton Voir plus -->
                                            <a href="{{ route('seanceSoinIndex', $soin->id) }}"class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <!-- Bouton Ajouter facture -->
                                            <a class="btn btn-success btn-sm">
                                                <i class="bi bi-receipt"></i>
                                            </a>
                                            <!-- Bouton Modifier -->
                                            <button class="btn btn-warning btn-sm" id="btn-edit-soin">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <!-- Bouton Supprimer -->
                                           @include('pages.soin_dentaire.delete')

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <script>
                // ---------- Coloration camembert des dents avec plusieurs actes ----------

                document.addEventListener("DOMContentLoaded", function() {

                    function polarToCartesian(centerX, centerY, radius, angleInDegrees) {
                        var angleInRadians = (angleInDegrees - 90) * Math.PI / 180.0;
                        return {
                            x: centerX + (radius * Math.cos(angleInRadians)),
                            y: centerY + (radius * Math.sin(angleInRadians))
                        };
                    }

                    function getSlicePath(cx, cy, r, startAngle, endAngle) {
                        const sliceSweep = endAngle - startAngle;
                        if (sliceSweep >= 360) {
                            endAngle = startAngle + 359.99; // Éviter un arc de 360 degrés complet
                        }

                        const start = polarToCartesian(cx, cy, r, endAngle);
                        const end = polarToCartesian(cx, cy, r, startAngle);
                        const largeArcFlag = sliceSweep <= 180 ? '0' : '1';

                        return `M ${cx},${cy} L ${start.x},${start.y} A ${r},${r} 0 ${largeArcFlag} 0 ${end.x},${end.y} Z`;
                    }

                    const soins = @json($soinsDentaires);
                    const actsByTooth = {};

                    // 1. Grouper les actes par numéro de dent
                    soins.forEach(soin => {
                        if (!actsByTooth[soin.numero]) {
                            actsByTooth[soin.numero] = [];
                        }
                        actsByTooth[soin.numero].push(soin);
                    });

                    const svg = document.querySelector('.Odontogram');
                    let defs = svg.querySelector('defs');
                    if (!defs) {
                        defs = document.createElementNS('http://www.w3.org/2000/svg', 'defs');
                        svg.prepend(defs);
                    }

                    Object.keys(actsByTooth).forEach(num => {
                        const acts = actsByTooth[num];
                        const toothGroup = document.querySelector(`.teeth-${num}`);
                        if (!toothGroup) return;

                        toothGroup.classList.remove('selected');

                        if (acts.length === 1) {
                            // Cas simple : un seul acte -> couleur unique
                            toothGroup.style.color = acts[0].couleur;
                        } else {
                            // Cas multiple : coloration en camembert
                            const fillPath = toothGroup.querySelector('path[fill="currentColor"]');
                            if (!fillPath) return;

                            const bbox = fillPath.getBBox();
                            const cx = bbox.x + bbox.width / 2;
                            const cy = bbox.y + bbox.height / 2;
                            const radius = Math.max(bbox.width, bbox.height) * 0.8; // Rayon pour couvrir la dent

                            const sliceAngle = 360 / acts.length;
                            let currentAngle = -90; // Démarrer du haut

                            // Utiliser la forme de la dent comme masque de découpage
                            const clipId = `clip-tooth-${num}`;
                            const clipPath = document.createElementNS('http://www.w3.org/2000/svg', 'clipPath');
                            clipPath.setAttribute('id', clipId);
                            const clipPathGeom = fillPath.cloneNode(true);
                            clipPath.appendChild(clipPathGeom);
                            defs.appendChild(clipPath);

                            const pieGroup = document.createElementNS('http://www.w3.org/2000/svg', 'g');
                            pieGroup.setAttribute('clip-path', `url(#${clipId})`);

                            acts.forEach(act => {
                                const startAngle = currentAngle;
                                const endAngle = currentAngle + sliceAngle;

                                const slice = document.createElementNS('http://www.w3.org/2000/svg',
                                    'path');
                                const d = getSlicePath(cx, cy, radius, startAngle, endAngle);
                                slice.setAttribute('d', d);
                                slice.setAttribute('fill', act.couleur);
                                pieGroup.appendChild(slice);

                                currentAngle += sliceAngle;
                            });

                            fillPath.style.visibility = 'hidden'; // Cacher le remplissage original
                            toothGroup.appendChild(pieGroup);
                            toothGroup.style.color = '#2c3e50'; // Garder les contours visibles
                        }
                    });

                });

                /* ---------- Gestion erreurs popup ---------- */
                @if ($errors->any())
                    document.addEventListener("DOMContentLoaded", function() {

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
                    });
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

                    });
                @endif

                // --------- Confirmation suppression ----------
                document.querySelectorAll('#delete-form').forEach(form => {
                    form.addEventListener('submit', function(event) {
                        event.preventDefault();
                        Swal.fire({
                            title: 'Êtes-vous sûr de vouloir supprimer ce soin ?',
                            text: "Vous ne pourrez pas revenir en arrière!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Oui, supprimez-le!',
                            cancelButtonText: 'Annuler'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                this.submit();
                            }
                        });
                    });
                });

                // --------- Gestion de la modification d'un soin ----------
                document.querySelectorAll('#btn-edit-soin').forEach(button => {
                    button.addEventListener('click', function() {
                        const row = this.closest('tr');
                        const soinId = row.querySelector('form').action.split('/').pop();

                        // Récupération des données de la ligne
                        const dentNumero = row.cells[0].textContent.replace('Dent ', '').trim();
                        const acteNom = row.cells[1].textContent.trim();
                        const remarque = row.cells[2].textContent.trim();
                        const date = row.cells[4].textContent.trim();

                        const modalElement = document.getElementById('soinModalUpdate');
                        const form = modalElement.querySelector('#soinFormUpdate');

                        // Mise à jour de l'ID du soin dans le champ caché
                        form.querySelector('#soin_id').value = soinId;

                        // Pré-remplissage des champs
                        const selectDent = form.querySelector('#id_dent');
                        Array.from(selectDent.options).forEach(option => {
                            if (option.text === dentNumero) option.selected = true;
                        });

                        const selectActe = form.querySelector('#id_acte');
                        Array.from(selectActe.options).forEach(option => {
                            if (option.text === acteNom) option.selected = true;
                        });

                        form.querySelector('#date').value = date;
                        form.querySelector('#remarque').value = remarque;

                        const modal = new bootstrap.Modal(modalElement);
                        modal.show();
                    });
                });
            </script>

            </script>
        </div>
    @endsection
