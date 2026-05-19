        <!-- Modal Facture -->
        <div class="modal fade" id="factureModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary p-3 ">
                        <h3 class="modal-title  text-white "style="padding-left: 266px;font-weight: 900;">Créer une Facture
                        </h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <ul class="nav nav-pills mb-3 d-flex justify-content-center " id="stepWizard">
                            <li class="nav-item"><a class="nav-link nav-style  active" href="#">Trouver un Patient</a>
                            </li>
                            <li class="nav-item"><a class="nav-link nav-style disabled d-none" href="#">Choisir un
                                    Soin</a>
                            </li>
                            <li class="nav-item"><a class="nav-link nav-style disabled d-none" href="#">Effectuer un
                                    Paiement</a>
                            </li>
                            <li class="nav-item"><a class="nav-link nav-style disabled d-none" href="#">Résumé de la
                                    facture</a>
                            </li>
                        </ul>

                        <form id="factureWizardForm" method="POST" action="{{ route('storeFacture') }}">
                            @csrf
                            <!-- Step 1 -->
                            <div class="step active" id="step1" style="height: 350px !important;">
                                <label class="form-label"></label>
                                <input type="text" class="form-control mb-2" id="patient_search"
                                    placeholder="Chercher un patient : Nom, prénom, CIN ou téléphone">
                                <div id="patientList" style="max-height:250px; overflow-y:auto;"></div>
                                <button type="button" class="btn btn-primary next-btn mt-2 button-suivant">Suivant</button>
                            </div>

                            <!-- Step 2 -->
                            <div class="step d-none" id="step2" style="height: 350px !important;">
                                <select id="soin" name="id_soin_dentaire" class="form-select">
                                    <option value="">-- Choisir un soin --</option>
                                </select>
                                <button type="button"
                                    class="btn btn-secondary prev-btn mt-2 button-precedent">Précédent</button>
                                <button type="button" class="btn btn-primary next-btn mt-2 button-suivant">Suivant</button>
                            </div>

                            <!-- Step 3 : Date et montant payé -->
                            <div class="step d-none" id="step3" style="height: 350px !important;">
                                <input type="text" class="form-control mb-2" placeholder="Date de la facture"
                                    id="date_facture" name="date_facture" class="form-control" required>
                                <input type="number" class="form-control mb-2" placeholder="Montant payé (DH) "
                                    id="montant_paye" name="montant_paye" min="0" step="50" required>

                                <button type="button"
                                    class="btn btn-secondary prev-btn mt-2 button-precedent">Précédent</button>
                                <button type="button"
                                    class="btn btn-primary next-btn mt-2 button-suivant">Suivant</button>
                            </div>

                            <!-- Step 4 : Résumé -->
                            <div class="step d-none" id="step4" style="height: 350px !important;">
                                <p class="ms-3"><span style="width: 150px;display:inline-block;"><strong>Patient
                                        </strong></span><strong>:</strong> <span id="summaryPatient"
                                        class="ms-1"></span>
                                </p>
                                <p class="ms-3"><span
                                        style="width: 150px;display:inline-block;"><strong>Soin</strong></span><strong>:</strong>
                                    <span id="summarySoin" class="ms-1"></span>
                                </p>
                                <p class="ms-3"><span style="width: 150px;display:inline-block;"><strong>Coût de
                                            soin</strong></span><strong>:</strong> <span id="summaryMontant"
                                        class="ms-1"></span> DH</p>
                                <p class="ms-3"><span
                                        style="width: 150px;display:inline-block;"><strong>Date</strong></span><strong>:</strong>
                                    <span id="summaryDate" class="ms-1"></span>
                                </p>
                                <p class="ms-3"><span style="width: 150px;display:inline-block;"><strong>Montant
                                            payé</strong></span><strong>:</strong> <span id="summaryPaye"
                                        class="ms-1"></span> DH</p>

                                <button type="button"
                                    class="btn btn-secondary prev-btn mt-2 button-precedent">Précédent</button>
                                <button type="submit" class="btn btn-success mt-2 button-suivant"
                                    style="width: 150px;">Générer Facture</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>