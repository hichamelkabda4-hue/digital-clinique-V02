
    {{-- modal mettre a jour patient  --}}
    <div class="modal fade" id="editPatientModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i>
                        Modifier le patient
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form id="formEditPatient" action="{{ route('updatePatient') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="text" name="id" id="editId" hidden>
                        <div class="mb-3">
                            <label class="form-label">Nom</label>
                            <input type="text" name="nom" id="editNom" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Prénom</label>
                            <input type="text" name="prenom" id="editPrenom" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">CIN</label>
                            <input type="text" name="cin" id="editCin" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date de naissance</label>
                            <input type="date" name="dateN" id="editDateN" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Sexe</label>
                            <select name="sexe" id="editSexe" class="form-select">
                                <option value="Homme">
                                    Homme</option>
                                <option value="Femme">
                                    Femme</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Téléphone</label>
                            <input type="tel" name="telephone" id="editTelephone" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Adresse</label>
                            <input type="text" name="adresse" id="editAdresse" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" id="editEmail" class="form-control">
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" form="formEditPatient" class="btn btn-primary">
                        Enregistrer
                    </button>
                </div>
            </div>
        </div>
    </div>
