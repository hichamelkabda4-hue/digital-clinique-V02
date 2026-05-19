<!-- MODAL AJOUT PAIEMENT -->
<div class="modal fade" id="addPaiementModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5>Ajouter paiement</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('storePaiement') }}" method="POST">
                @csrf
                <input type="hidden" name="id_facture" value="{{ $facture->id }}">

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Montant</label>
                        <input type="number" step="50" name="montant" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>séance</label>
                        <select name="seance" id="id_seance" class="form-control">
                            <option value="">Sélectionner une séance</option>
                            @foreach ($seances as $seance)
                                <option value="{{ $seance->id }}">Séance {{ $seance->numero }}</option>
                            @endforeach

                            @if ($seances->isEmpty())
                                <option disabled>Aucune séance</option>
                            @endif
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Date</label>
                        <input type="date" name="date_paiement" class="form-control" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary">Enregistrer</button>
                </div>

            </form>

        </div>
    </div>
</div>
