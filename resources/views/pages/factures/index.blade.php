@extends('layouts.app')
@section('title', 'Factures')

@section('content')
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

        .modal-content {
            height: 80vh;
        }

        .nav-style {
            background: none !important;
            color: #374151 !important;
            font-size: x-large;
            font-weight: 700;
        }

        .button-suivant {
            position: absolute;
            bottom: 30px;
            right: 30px;
            width: 100px;
        }

        .button-precedent {
            position: absolute;
            bottom: 30px;
            left: 30px;
            width: 100px;
        }

        /* CONTENEUR PAGINATION */
        .dataTables_paginate {
            margin-top: 15px;
            text-align: center;
        }

        /* BOUTONS */
        .dataTables_paginate .paginate_button {
            display: inline-block;
            padding: 6px 12px;
            margin: 0 3px;
            border-radius: 50px;
            border: 1px solid #dee2e6;
            background-color: #fff;
            color: #0d6efd !important;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        /* HOVER */
        .dataTables_paginate .paginate_button:hover {
            background-color: #e9f2ff;
            border-color: #0d6efd;
        }

        /* PAGE ACTIVE */
        .dataTables_paginate .paginate_button.current {
            background-color: #0d6efd;
            color: #fff !important;
            border-color: #0d6efd;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }

        /* DISABLED */
        .dataTables_paginate .paginate_button.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* FLÈCHES */
        .dataTables_paginate #tableFactures_previous,
        .dataTables_paginate #tableFactures_next {
            font-weight: bold;
        }

        /* CONTENEUR SEARCH */
        .dataTables_filter {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 15px;
        }

        /* LABEL */
        .dataTables_filter label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
        }

        /* INPUT */
        .dataTables_filter input {
            border-radius: 25px !important;
            border: 1px solid #ced4da;
            padding: 6px 15px;
            outline: none;
            transition: 0.3s;
            min-width: 220px;
        }

        /* FOCUS */
        .dataTables_filter input:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 6px rgba(13, 110, 253, 0.4);
        }

        /* HOVER */
        .dataTables_filter input:hover {
            border-color: #0d6efd;
        }
    </style>
  

    <div class="container mt-4 min-vh-100 p-0">

        <div class="p-4 mt-3">
            <h1 class="fw-bold page-title">Gestion des Factures</h1>
            <p class="text-muted page-subtitle mb-0" >
                Consultez et suivez les paiements des patients.
            </p>
        </div>



        <div class="container mt-4 flex-grow-1">
            <div class="card shadow-lg border-0 rounded-3">

                <!-- HEADER -->
                <div class="card-header bg-white text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-primary actes-title">
                        Liste des Factures
                    </h5>

                    <button class="btn btn-light btn-sm fw-bold bg-primary text-white p-2"
                        style="font-weight: 700;border-radius: 10px !important;" data-bs-toggle="modal"
                        data-bs-target="#factureModal">
                        <i class="bi bi-plus-circle"></i> Nouvelle Facture
                    </button>
                </div>

                <!-- BODY -->
                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-hover table-striped align-middle text-center mb-0" id="tableFactures">

                            <!-- HEADER -->
                            <thead class="text-uppercase small">
                                <tr>
                                    <th class="text-center">ID</th>
                                    <th class="text-center">Patient</th>
                                    <th class="text-center">Date</th>
                                    <th class="text-center">Montant</th>
                                    <th class="text-center">Reste</th>
                                    <th class="text-center">Acte</th>
                                    <th class="text-center">Statut</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>

                            <!-- BODY -->
                            <tbody>

                                @forelse($factures as $facture)
                                    <tr>

                                        <td class="fw-bold text-primary">
                                            #{{ $facture->id }}
                                        </td>

                                        <td class="text-start" style="min-width: 170px">
                                            {{ $facture->patient_nom }} {{ $facture->patient_prenom }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($facture->created_at)->format('d/m/Y') }}
                                        </td>

                                        <td>
                                            <span class="badge bg-success px-3 py-2">
                                                {{ number_format($facture->montant_total, 2) }} DH
                                            </span>
                                        </td>

                                        <td>
                                            <span class="badge bg-danger px-3 py-2">
                                                {{ number_format($facture->montant_total - $facture->total_paye, 2) }} DH
                                            </span>
                                        </td>

                                        <td class="text-muted">
                                            {{ $facture->acte_nom }}
                                        </td>

                                        <td>
                                            @if ($facture->statut == 'payée')
                                                <span class="badge bg-success px-3 py-2">
                                                    <i class="bi bi-check-circle"></i> Payée
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-dark px-3 py-2">
                                                    <i class="bi bi-exclamation-circle"></i> Impayée
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex justify-content-center gap-2">

                                                <a href="{{ route('showFacture', $facture->id) }}"
                                                    class="btn btn-sm btn-info text-white" title="Voir">
                                                    <i class="bi bi-eye"></i>
                                                </a>

                                                <button class="btn btn-sm btn-secondary print-btn"
                                                    data-id="{{ $facture->id }}" title="Imprimer">
                                                    <i class="bi bi-printer"></i>
                                                </button>

                                                <button class="btn btn-sm btn-danger delete-btn"
                                                    data-id="{{ $facture->id }}" title="Supprimer">
                                                    <i class="bi bi-trash"></i>
                                                </button>

                                            </div>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-4 d-block"></i>
                                            Aucune facture trouvée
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
    <!-- Modal Facture -->
    @include('pages.factures.add')
      @if ($errors->any())
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur de validation',
                    html: `
                        <ul class="text-start">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    `,
                    confirmButtonColor: '#d33'
                });
            });
        </script>
    @endif

    @if (session('success'))
        <script>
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
        </script>
    @endif
    <script>
    window.routes = {
        patientsSearch: "{{ route('patients.search') }}",
        soinsFacture: "{{ route('chercherSoinDentaireFacture', ':id') }}",
    };
    window.open(`/factures/pdf/${factureId}`, '_blank');
</script>
@endsection
