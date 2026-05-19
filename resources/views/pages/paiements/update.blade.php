{{--  model de mettre a jour un paiement  --}}
@foreach ($paiements as $paiement)
    <div class="modal fade" id="editPaiementModal{{ $paiement->id }}">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header bg-warning text-dark">
                    <h5>Modifier paiement</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ route('updatePaiement', $paiement->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">

                        <div class="mb-3">
                            <label>Montant</label>
                            <input type="number" step="50" name="montant" class="form-control"
                                value="{{ $paiement->montant }}" required>
                        </div>

                        <div class="mb-3">
                            <label>Séance</label>
                            <select name="seance" class="form-control">
                                <option value="">Sélectionner une séance</option>
                                @foreach ($seances as $seance)
                                    <option value="{{ $seance->id }}"
                                        {{ $paiement->id_seance == $seance->id ? 'selected' : '' }}>
                                        Séance {{ $seance->numero }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Date</label>
                            <input type="date" name="date_paiement" class="form-control"
                                value="{{ \Carbon\Carbon::parse($paiement->date)->format('Y-m-d') }}" required>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button class="btn btn-warning">Mettre à jour</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endforeach
