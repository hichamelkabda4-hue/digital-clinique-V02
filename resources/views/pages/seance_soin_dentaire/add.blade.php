<div class="modal fade" id="seanceModalStore" tabindex="-1" aria-labelledby="seanceModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <!-- En-tête du modal -->
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="seanceModalLabel">Ajouter une séance</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>

                    <!-- Corps du modal -->
                    <div class="modal-body">
                        <form id="formAddSeance" action="{{ route('seanceSoinStore') }}" method="POST">
                            @csrf
                            <input type="hidden" name="id_soin_dentaire" value="{{ $acte_acc->id }}">
                            <!-- Exemple de champ date -->
                            <div class="mb-3">
                                <label for="dateSeance" class="form-label">Date de la séance</label>
                                <input type="date" class="form-control" id="dateSeance" name="date" required>
                            </div>

                            <!-- Exemple de champ description -->
                            <div class="mb-3">
                                <label for="descriptionSeance" class="form-label">Description</label>
                                <textarea class="form-control" id="descriptionSeance" name="notes" rows="7"
                                    placeholder="Détails de la séance"></textarea>
                            </div>
                        </form>
                    </div>

                    <!-- Pied du modal -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" form="formAddSeance" class="btn btn-primary">Ajouter</button>
                    </div>

                </div>
            </div>
        </div>