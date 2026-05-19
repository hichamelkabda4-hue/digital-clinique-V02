<!-- Patient Info Card -->
        <div class="card shadow mb-4 patient-info-card">
            <div class="card-header py-3">
                <h5 class="actes-title">Informations du Patient</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Nom Complet </strong><span style="font-weight:bold;margin-right:10px;">:</span><span
                                style="font-weight: 500;"> {{ $patient->nom . ' ' . $patient->prenom ?? 'N/A' }}</span></p>
                        <p><strong>CIN</strong><span style="font-weight:bold;margin-right:10px;">:</span><span
                                style="font-weight: 500;"> {{ $patient->cin ?? 'N/A' }}</span></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Téléphone</strong><span style="font-weight:bold;margin-right:10px;">:</span><span
                                style="font-weight: 500;"> {{ $patient->telephone ?? 'N/A' }}</span></p>
                        <p><strong>Date de Naissance</strong><span style="font-weight:bold;margin-right:10px;">:</span><span
                                style="font-weight: 500;"> {{ $patient->dateN ?? 'N/A' }}</span></p>

                    </div>
                    <div class="col-md-6">
                        <p><strong>Adresse</strong><span style="font-weight:bold;margin-right:10px;">:</span><span
                                style="font-weight: 500;"> {{ $patient->adresse ?? 'N/A' }}</span></p>
                        <p><strong>Email</strong><span style="font-weight:bold;margin-right:10px;">:</span><span
                                style="font-weight: 500;"> {{ $patient->email ?? 'N/A' }}</span></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Sexe</strong><span style="font-weight:bold;margin-right:10px;">:</span><span
                                style="font-weight: 500;"> {{ $patient->sexe ?? 'N/A' }}</span></p>
                        <p><strong>Age</strong><span style="font-weight:bold;margin-right:10px;">:</span><span
                                style="font-weight: 500;">
                                {{ \Carbon\Carbon::parse($patient->dateN)->age . ' ans' ?? 'N/A' }}</span></p>
                    </div>
                </div>
            </div>
        </div>
