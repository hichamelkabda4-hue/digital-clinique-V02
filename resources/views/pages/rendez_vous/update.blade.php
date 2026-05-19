
    <!-- Modal Mettre à jour RDV -->
    <div class="modal fade" id="updateRdvModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 shadow-lg">
                <div class="modal-header bg-warning text-dark border-0">
                    <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i> Mettre à jour le RDV</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="updateRdvForm" method="POST" action="{{ route('updateRDV') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="rdv_id" id="update_rdv_id">
                        <div class="mb-3"><label>Nom</label><input type="text" class="form-control" id="update_nom"
                                name="nom" required></div>
                        <div class="mb-3"><label>Prénom</label><input type="text" class="form-control"
                                id="update_prenom" name="prenom" required></div>
                        <div class="mb-3"><label>Téléphone</label><input type="text" class="form-control"
                                id="update_tel" name="telephone" required></div>
                        <div class="mb-3"><label>Date</label><input type="date" class="form-control"
                                id="update_date" name="date" required></div>
                        <div class="mb-3">
                            <label>Heure</label>
                            <select class="form-select" id="update_heure" name="heure" required></select>
                        </div>
                        <div class="mb-3">
                            <label>Acte</label>
                            <select class="form-select" id="update_acte" name="acte" required></select>
                        </div>
                        <div class="mb-3">
                            <label>Statut</label>
                            <select class="form-select" id="update_statut" name="statut" required>
                                <option value="en attente" selected>En attente</option>
                                <option value="confirmé">Confirmé</option>
                                <option value="annulé">Annulé</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success">Mettre à jour</button>
                    </form>
                </div>
            </div>
        </div>
    </div>