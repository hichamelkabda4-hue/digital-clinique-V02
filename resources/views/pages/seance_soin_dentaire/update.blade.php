<div class="modal fade" id="seanceModalEdit" tabindex="-1" aria-labelledby="seanceModalEditLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <!-- En-tête du modal -->
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title" id="seanceModalEditLabel">Modifier la séance</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>

                    <!-- Corps du modal -->
                    <div class="modal-body">
                        <form id="formEditSeance" action="{{ route('seanceSoinUpdate') }}" method="POST">
                            @csrf
                            @method('PUT') <!-- pour la méthode update dans Laravel -->

                            <input type="hidden" id="seance_id" name="seance_id">
                            <div class="mb-3">
                                <label for="editDateSeance" class="form-label">Date de la séance</label>
                                <input type="date" class="form-control" id="editDateSeance" name="date"
                                    value="" required>
                            </div>
                            <div class="mb-3">
                                <label for="editDescriptionSeance" class="form-label">Description</label>
                                <textarea class="form-control" id="editDescriptionSeance" name="notes" rows="7"></textarea>
                            </div>
                        </form>
                    </div>

                    <!-- Pied du modal -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" form="formEditSeance" class="btn btn-warning text-white">Mettre à
                            jour</button>
                    </div>

                </div>
            </div>
        </div>
