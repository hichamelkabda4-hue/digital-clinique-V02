<div class="modal fade" id="soinModalUpdate" tabindex="-1" aria-labelledby="soinModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-warning text-white ">
                            <h5 class="modal-title" id="soinModalLabel">Modifier un Soin</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="soinFormUpdate" action="{{ route('SoinDentaireUpdate') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="id_patient" value="{{ $patient->id }}">
                                <input type="hidden" id="soin_id" name="soin_id" value="">

                                <div class="mb-3">
                                    <label for="id_dent" class="form-label">Dent</label>
                                    <select class="form-select" id="id_dent" name="id_dent">
                                        <option value="" selected disabled>Choisir une dent...</option>
                                        <option value="">Aucune dent</option>
                                        @foreach ($dents as $dent)
                                            <option value="{{ $dent->id }}">{{ $dent->numero }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="id_acte" class="form-label">Acte</label>
                                    <select class="form-select" id="id_acte" name="id_acte" required>
                                        <option value="" selected disabled>Choisir un acte...</option>
                                        @foreach ($actes as $acte)
                                            <option value="{{ $acte->id }}">{{ $acte->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="date" class="form-label">Date</label>
                                    <input type="date" class="form-control" id="date" name="date" required>
                                </div>

                                <div class="mb-3">
                                    <label for="remarque" class="form-label">Remarque</label>
                                    <textarea class="form-control" id="remarque" name="remarque" rows="3"></textarea>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                            <button type="submit" form="soinFormUpdate" class="btn btn-primary">Enregistrer</button>
                        </div>
                    </div>
                </div>
            </div>