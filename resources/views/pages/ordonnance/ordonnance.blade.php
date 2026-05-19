@extends('layouts.app')

@section('title', 'Gestion de l\'Ordonnance')

@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body {
            background: #f4f7fb;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background: linear-gradient(45deg, #0d6efd, #0a58ca);
            color: #fff;
            font-weight: bold;
        }

        label {
            font-weight: 600;
            font-size: 13px;
        }

        /* PATIENT SEARCH */
        #patient-results {
            position: absolute;
            background: #fff;
            width: 100%;
            z-index: 999;
            max-height: 250px;
            overflow-y: auto;
            border-radius: 10px;
        }

        .patient-item {
            padding: 8px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
        }

        .patient-item:hover {
            background: #f1f5f9;
        }

        /* POSOLOGIE */
        .poso-container {
            display: flex;
            gap: 10px;
            flex-wrap: nowrap;
        }

        .poso-box {
            display: flex;
            align-items: center;
            border: 1px solid #ced4da;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
            width: 100%;
        }

        .poso-box.active {
            border-color: #0d6efd;
            box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.15);
        }

        .poso-label {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px;
            background: #f8f9fa;
            border-right: 1px solid #ced4da;
            min-width: 90px;
            font-weight: 600;
            cursor: pointer;
        }

        .poso-check {
            width: 18px;
            height: 18px;
            accent-color: #0d6efd;
        }

        .poso-box select {
            border: none !important;
            box-shadow: none !important;
            flex: 1;
            padding: 10px;
        }
    </style>

    <div class="container py-4">

        <h3 class="text-primary mb-3">
            <i class="bi bi-prescription2"></i> Nouvelle Ordonnance
        </h3>

        <div class="row g-3 mb-3">

            <!-- ================= PATIENT ================= -->
            <div class="col-md-4 position-relative">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="bi bi-person"></i> Patient
                    </div>

                    <div class="card-body">

                        <input type="text" id="cherchePatient" class="form-control mb-2"
                            placeholder="Chercher patient (nom, prénom, CIN...)">

                        <div class="mb-2">
                            <label>Nom</label>
                            <input type="text" name="nom" class="form-control">
                        </div>

                        <div class="mb-2">
                            <label>Prénom</label>
                            <input type="text" name="prenom" class="form-control">
                        </div>

                        <div class="mb-2">
                            <label>Âge</label>
                            <input type="number" name="age" class="form-control">
                        </div>

                        <div class="mb-2">
                            <label>Date</label>
                            <input type="date" name="date" class="form-control">
                        </div>

                        <div class="mb-2">
                            <label>Durée</label>
                            <input type="number" name="duree" class="form-control">
                        </div>


                    </div>
                </div>
            </div>

            <!-- ================= MEDICAMENT ================= -->
            <div class="col-md-8">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="bi bi-capsule"></i> Médicament
                    </div>
                    <form id="ordonnance-form" action="{{ route('storeOrdonnance') }}" method="POST">
                        @csrf

                        <input type="hidden" name="medicaments" id="medicaments_input">

                        <div class="card-body">

                            <div class="row g-2">

                                <div class="col-md-6">
                                    <label>Nom</label>
                                    <input type="text" name="nom_medicament" id="fNom" class="form-control">
                                </div>

                                <div class="col-md-4">
                                    <label>Dosage</label>
                                    <input type="float" name="dosage" id="fDosage" class="form-control">
                                </div>

                                <div class="col-md-2">
                                    <label>Unité</label>
                                    <select id="fUnite" name="unite" class="form-select">
                                        <option value="mg" selected>mg</option>
                                        <option value="g">g</option>
                                        <option value="ml">ml</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label>Qté</label>
                                    <input type="number" name="quantite" id="fQuantite" class="form-control"
                                        value="1">
                                </div>

                                <div class="col-md-4">
                                    <label>Jours</label>
                                    <input type="number" name="jours" id="fJours" class="form-control" value="7">
                                </div>

                                <div class="col-md-4">
                                    <label>CP</label>
                                    <input type="number" name="cp" id="fComprimes" class="form-control"
                                        value="1">
                                </div>

                            </div>

                            <!-- POSOLOGIE -->
                            <div class="mt-3">
                                <label>Posologie</label>

                                <div class="poso-container mt-2">

                                    <div class="poso-box" id="boxMatin">
                                        <label class="poso-label">
                                            <input type="checkbox" id="matin" class="poso-check">
                                            Matin
                                        </label>
                                        <select id="matinType" name="matinPosologie">
                                            <option value=" Avant le repas" selected>Avant repas</option>
                                            <option value=" Après le repas">Après repas</option>
                                        </select>
                                    </div>

                                    <div class="poso-box" id="boxMidi">
                                        <label class="poso-label">
                                            <input type="checkbox" id="midi" class="poso-check">
                                            Midi
                                        </label>
                                        <select id="midiType" name="midiPosologie">
                                            <option value=" Avant le repas" selected>Avant repas</option>
                                            <option value=" Après le repas">Après repas</option>
                                        </select>
                                    </div>

                                    <div class="poso-box" id="boxSoir">
                                        <label class="poso-label">
                                            <input type="checkbox" id="soir" class="poso-check">
                                            Soir
                                        </label>
                                        <select id="soirType" name="soirPosologie">
                                            <option value="Avant le repas" selected>Avant repas</option>
                                            <option value="Après le repas">Après repas</option>
                                        </select>
                                    </div>

                                </div>
                            </div>

                            <div class="mt-5  text-end">
                                <button type="button" id="btn-imprimer" class="btn btn-secondary">
                                    <i class="bi bi-print"></i> Imprimer
                                </button>
                                <button type="button" id="add-med-to-list" class="btn btn-success">
                                    <i class="bi bi-plus"></i> Ajouter
                                </button>

                                <button type="submit" id="btn-save-only" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Enregistrer
                                </button>

                            </div>

                        </div>
                    </form>
                </div>
            </div>

        </div>

        <!-- ================= TABLE ================= -->
        <div class="card">
            <div class="card-header">
                Liste des médicaments
            </div>

            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th><input type="checkbox" name="select-all" id="select-all"></th>
                            <th class="text-center">Nom Médicament</th>
                            <th class="text-center">Détails</th>
                            <th class="text-center">Posologie</th>
                            <th class="text-center">action</th>
                        </tr>
                    </thead>
                    <tbody id="meds-list">
                        @foreach ($medicaments as $medicament)
                            <tr data-id="{{ $medicament->id }}" data-nom="{{ $medicament->Nom_medicament }}"
                                data-dosage="{{ $medicament->Dosage }}" data-unite="{{ $medicament->Unite }}"
                                data-quantite="{{ $medicament->Quantite }}" data-jours="{{ $medicament->Jours }}"
                                data-cp="{{ $medicament->Comprimes }}" data-posologie='{{ $medicament->Posologie }}'>
                                <td>
                                    <input type="checkbox" name="select-med" value="{{ $medicament->id }}">
                                </td>
                                <td class="text-center" style="text-transform: uppercase; font-weight: bold;">
                                    {{ $medicament->Nom_medicament }}</td>
                                <td class="text-center">
                                    <strong>Dosage:</strong> {{ $medicament->Dosage }}{{ $medicament->Unite }}
                                    <strong> || Quantité:</strong> {{ $medicament->Quantite }}<br>

                                    <strong>Jours:</strong> {{ $medicament->Jours }}
                                    <strong> || Comprimés:</strong> {{ $medicament->Comprimes }}
                                </td>
                                @php
                                    $posologie = json_decode($medicament->Posologie, true);
                                @endphp
                                <td class="text-center">
                                    @if (!empty($posologie['matin']))
                                        <strong>Matin:</strong> {{ $posologie['matin'] }} <br>
                                    @endif

                                    @if (!empty($posologie['midi']))
                                        <strong>Midi:</strong> {{ $posologie['midi'] }} <br>
                                    @endif

                                    @if (!empty($posologie['soir']))
                                        <strong>Soir:</strong> {{ $posologie['soir'] }}
                                    @endif
                                </td>
                                <td class="text-center d-flex justify-content-center gap-2">
                                    <form action="{{ route('deleteOrdonnance', ['id' => $medicament->id]) }}"
                                        method="POST" id="delete-form-{{ $medicament->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"
                                            onclick="confirmDelete(event, {{ $medicament->id }})">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-warning btn-sm"
                                        onclick="editMedicament({{ $medicament->id }})">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>

    </div>


   <script>
    window.routes = {
        patientsSearch: "{{ route('patients.search') }}"
    };
</script>

@endsection
