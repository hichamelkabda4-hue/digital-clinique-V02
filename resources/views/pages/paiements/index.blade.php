@extends('layouts.app')
@section('title', 'Détails Facture')

@section('content')

    <style>
        .actes-title {
            font-weight: bold;
            font-size: 18px;
            text-transform: uppercase;
            color: #0d6efd;
            border-left: 5px solid #0d6efd;
            padding-left: 10px;
        }

        .page-title {
            font-weight: 700;
            font-size: x-large;
            color: #31caf8;
            text-align: center;
        }

        .page-subtitle {
            font-size: 0.95rem;
            color: #6c757d;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>

    <div class="container-fluid d-flex flex-column min-vh-100 p-0">

        <!-- HEADER -->
        <div class="p-4 mt-3">
            <h1 class="fw-bold page-title">Détails de la Facture</h1>
            <p class="page-subtitle">
                Consultation des informations de la facture et des paiements associés
            </p>
        </div>

        <div class="container flex-grow-1">

            <!-- INFOS PATIENT -->
            <div class="card shadow mb-4 patient-info-card">
                <div class="card-header py-3">
                    <h5 class="actes-title">Informations du Patient</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong><span style="width: 150px;display:inline-block;">Nom Complet</span> </strong><span
                                    style="font-weight:bold;margin-right:10px;">:</span><span
                                    style="font-weight: 500;">{{ $patient->nom . ' ' . $patient->prenom ?? 'N/A' }}</span>
                            </p>
                            <p><strong><span style="width: 150px;display:inline-block;">CIN</span></strong><span
                                    style="font-weight:bold;margin-right:10px;">:</span><span style="font-weight: 500;">
                                    {{ $patient->cin ?? 'N/A' }}</span></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong><span style="width: 150px;display:inline-block;">Téléphone</span></strong><span
                                    style="font-weight:bold;margin-right:10px;">:</span><span style="font-weight: 500;">
                                    {{ $patient->telephone ?? 'N/A' }}</span></p>
                            <p><strong><span style="width: 150px;display:inline-block;">Date de
                                        Naissance</span></strong><span
                                    style="font-weight:bold;margin-right:10px;">:</span><span style="font-weight: 500;">
                                    {{ $patient->dateN ?? 'N/A' }}</span></p>

                        </div>
                        <div class="col-md-6">
                            <p><strong><span style="width: 150px;display:inline-block;">Adresse</span></strong><span
                                    style="font-weight:bold;margin-right:10px;">:</span><span style="font-weight: 500;">
                                    {{ $patient->adresse ?? 'N/A' }}</span></p>
                            <p><strong><span style="width: 150px;display:inline-block;">Email</span></strong><span
                                    style="font-weight:bold;margin-right:10px;">:</span><span style="font-weight: 500;">
                                    {{ $patient->email ?? 'N/A' }}</span></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong><span style="width: 150px;display:inline-block;">Sexe</span></strong><span
                                    style="font-weight:bold;margin-right:10px;">:</span><span style="font-weight: 500;">
                                    {{ $patient->sexe ?? 'N/A' }}</span></p>
                            <p><strong><span style="width: 150px;display:inline-block;">Age</span></strong><span
                                    style="font-weight:bold;margin-right:10px;">:</span><span style="font-weight: 500;">
                                    {{ \Carbon\Carbon::parse($patient->dateN)->age . ' ans' ?? 'N/A' }}</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FACTURE -->
            <div class="card shadow mb-4">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="actes-title">
                        Facture {{ $facture->id }}
                    </h5>

                    <!-- Bouton ajouter paiement -->
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addPaiementModal">
                        <i class="bi bi-cash"></i> Ajouter paiement
                    </button>
                </div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Acte / Soin</th>
                            <td>{{ $facture->acte_nom ?? 'N/A' }}</td>
                        </tr>


                        <tr>
                            <th>montant à payer</th>
                            <td>{{ number_format($facture->montant_total, 2, ',', ' ') }} DH</td>
                        </tr>
                        <tr>
                            <th>montant payée</th>
                            <td>{{ number_format($facture->total_paye, 2, ',', ' ') }} DH</td>
                        </tr>
                        <tr>
                            <th>Date de Facture</th>
                            <td>{{ \Carbon\Carbon::parse($facture->date)->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Statut</th>
                            <td>
                                @if ($facture->statut == 'payée')
                                    <span class="badge bg-success"
                                        style="width: 100px;text-align:center;padding:10px 0;">Payé</span>
                                @else
                                    <span class="badge bg-danger" style="width: 100px;text-align:center;padding:10px 0;">Non
                                        payé</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- TABLE PAIEMENTS -->
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h5 class="actes-title">
                        Historique des paiements
                    </h5>
                </div>

                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-hover table-striped text-center" id="tablePaiements">

                            <thead>
                                <tr class="bg-light text-dark text-uppercase fw-bold text-center">
                                    <th>ID</th>
                                    <th>Montant</th>
                                    <th>Séance</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($paiements as $paiement)
                                    <tr>
                                        <td>{{ $paiement->id }}</td>
                                        <td>{{ number_format($paiement->montant, 2, ',', ' ') }} DH</td>
                                        <td>Séance {{ $paiement->numero_seance }}</td>
                                        <td>{{ \Carbon\Carbon::parse($paiement->date)->format('d/m/Y') }}</td>
                                        <td class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                data-bs-target="#editPaiementModal{{ $paiement->id }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            @include('pages.paiements.delete')
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">Aucun paiement</td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>

                    </div>
                </div>
            </div>

        </div>
    </div>
    @include('pages.paiements.add')
    @include('pages.paiements.update')

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // DataTable
            if (typeof $ !== 'undefined') {
                $.fn.dataTable.ext.errMode = 'none';

                $('#tablePaiements').DataTable({
                    paging: false,
                    searching: false,
                    info: false,
                    ordering: false,
                    columnDefs: [{
                        targets: '_all',
                        defaultContent: '-'
                    }]
                });
            }

            // Messages Laravel
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: "{{ session('success') }}",
                    timer: 3000,
                    showConfirmButton: false
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: "{{ session('error') }}",
                    timer: 3000,
                    showConfirmButton: false
                });
            @endif

            // Confirmation suppression
            document.querySelectorAll('.deletePaiementForm').forEach(form => {
                form.addEventListener('submit', function(event) {
                    event.preventDefault();

                    Swal.fire({
                        title: 'Êtes-vous sûr ?',
                        text: "Cette action supprimera le paiement définitivement !",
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

        });
    </script>

@endsection
