<!-- Modal Ajouter RDV -->
    <div class="modal fade" id="addRdvModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 shadow-lg">
                <div class="modal-header bg-primary text-white border-0">
                    <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i> Nouveau Rendez-vous</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <!-- Badges étapes -->
                    <div class="d-flex justify-content-between mb-4">
                        <div class="text-center flex-fill">
                            <div class="badge step-badge active mb-1" id="badgeStep1">1</div><small>Patient</small>
                        </div>
                        <div class="text-center flex-fill">
                            <div class="badge step-badge mb-1" id="badgeStep2">2</div><small>Acte</small>
                        </div>
                        <div class="text-center flex-fill">
                            <div class="badge step-badge mb-1" id="badgeStep3">3</div><small>Date & Heure</small>
                        </div>
                    </div>

                    <form id="rdvForm" action="{{ route('storeRDV') }}" method="POST">
                        @csrf
                        <div class="step" id="step1">
                            <div class="form-check form-switch mb-3 d-flex align-items-center justify-content-between">
                                <label class="form-check-label" for="existingPatientSwitch">Patient déjà enregistré
                                    ?</label>
                                <input class="form-check-input" type="checkbox" id="existingPatientSwitch"
                                    name="existing_patient">
                            </div>
                            <div id="existingPatient" style="display:none;">
                                <input type="text" class="form-control mb-2" id="patient_search"
                                    placeholder="Nom, prénom, CIN ou téléphone">
                                <div id="patientList" class="list-group" style="max-height:150px; overflow-y:auto;"></div>
                            </div>
                            <div id="newPatient">
                                <div class="mb-3"><label>Nom</label><input type="text" class="form-control"
                                        id="patient_nom" name="nom" required></div>
                                <div class="mb-3"><label>Prénom</label><input type="text" class="form-control"
                                        id="patient_prenom" name="prenom" required></div>
                                <div class="mb-3"><label>Téléphone</label><input type="text" class="form-control"
                                        id="patient_tel" name="telephone" required></div>
                            </div>
                            <button type="button" class="btn btn-primary mt-3" id="toStep2">Suivant</button>
                        </div>

                        <div class="step" id="step2" style="display:none;">
                            <div class="mb-3">
                                <label>Choisir l'acte</label>
                                <select class="form-select" id="acte" name="acte" required></select>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-secondary" id="backToStep1">Précédent</button>
                                <button type="button" class="btn btn-primary" id="toStep3">Suivant</button>
                            </div>
                        </div>

                        <div class="step" id="step3" style="display:none;">
                            <div class="mb-3"><label>Date</label><input type="date" class="form-control"
                                    id="rdv_date" name="date" required></div>
                            <div class="mb-3">
                                <label>Heure</label>
                                <select class="form-select" id="rdv_time" name="heure" required>
                                    <option value="">-- Sélectionner une heure --</option>
                                </select>
                                <small class="text-muted">Les créneaux déjà réservés sont masqués</small>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-secondary" id="backToStep2">Précédent</button>
                                <button type="submit" class="btn btn-success">Ajouter RDV</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>