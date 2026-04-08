<div class="tab-pane fade" id="tab-3" role="tabpanel" data-tab="3">

    <div class="card mb-4">
        <div class="card-header bg-light">
            <h4 class="m-0 text-dark"><i class="bi bi-file-earmark-text me-2"></i>DOCUMENTACIÓ</h4>
        </div>
        <div class="card-body">

            <!-- DOCUMENTS GUIDE -->
            <div class="alert alert-info mb-4">
                <h5 class="alert-heading fw-bold"><i class="bi bi-info-circle-fill me-2"></i> Instruccions</h5>
                <p class="mb-2">
                    Un cop creeu el vostre perfil, disposeu de <strong>15 dies naturals</strong>
                    per adjuntar tota la documentació requerida.
                </p>
                <ul class="mb-0 small">
                    <li> Primer heu de <strong>descarregar el document PDF</strong>.</li>
                    <li> Imprimiu-lo i signeu-lo.</li>
                    <li> Un cop descarregat, s’habilitarà l’opció per <strong>penjar el document</strong>.</li>
                    <li> Disposeu de <strong>15 dies</strong> des de la descàrrega per penjar-lo.</li>
                    <li> Un cop penjat correctament, <strong>no es podrà tornar a penjar</strong>.</li>
                </ul>
            </div>

            <div class="row">
                <!-- 2.1 Drets d'imatge -->
                <div class="col-md-6 mb-4">
                    <div class="doc-item border rounded p-3 h-100 bg-white" data-doc="image_rights" id="doc-section-1">
                        <h6 class="fw-bold mb-2">2.1 Drets d'imatge</h6>
                        <p class="small text-muted mb-3">Heu de descarregar l'arxiu PDF, signar-lo i penjar-lo.</p>

                        <div class="mb-3">
                            <a href="https://applicodes.com/newtorresever/wp-content/uploads/2025/12/3.1.DRET-IMATGE.pdf" target="_blank" class="btn btn-sm btn-outline-primary w-100 mb-2 doc-download">
                                <i class="bi bi-download me-2"></i> Descarregar PDF
                            </a>
                        </div>

                        <div class="doc-upload custom-file-upload">
                            <label class="form-label small fw-bold">Penjar PDF signat:</label>
                            <div class="input-group input-group-sm">
                                <label class="input-group-text btn btn-outline-primary mb-0 d-flex" for="doc_image_rights">
                                    <i class="bi bi-upload me-2"></i><?php _e('Choose File', 'hello-elementor-child'); ?>
                                </label>
                                <input type="file" id="doc_image_rights" class="form-control d-none file-input-translated" accept="application/pdf">
                                <span class="form-control file-name-display text-muted small"><?php _e('No file chosen', 'hello-elementor-child'); ?></span>
                            </div>
                            <small class="timer-text d-block mt-1 text-danger"></small>
                        </div>

                        <div class="doc-status mt-2 small"></div>
                    </div>
                </div>

                <!-- 2.2 Protecció de dades -->
                <div class="col-md-6 mb-4">
                    <div class="doc-item border rounded p-3 h-100 bg-white" data-doc="data_protection" id="doc-section-2">
                        <h6 class="fw-bold mb-2">2.2 Protecció de dades</h6>
                        <p class="small text-muted mb-3">Heu de descarregar l'arxiu PDF, signar-lo i penjar-lo.</p>

                        <div class="mb-3">
                            <a href="https://applicodes.com/newtorresever/wp-content/uploads/2025/12/3.2.PROTECCIO-DE-DADES.pdf" target="_blank" class="btn btn-sm btn-outline-primary w-100 mb-2 doc-download">
                                <i class="bi bi-download me-2"></i> Descarregar PDF
                            </a>
                        </div>

                        <div class="doc-upload custom-file-upload">
                            <label class="form-label small fw-bold">Penjar PDF signat:</label>
                            <div class="input-group input-group-sm">
                                <label class="input-group-text btn btn-outline-primary mb-0 d-flex" for="doc_data_protection">
                                    <i class="bi bi-upload me-2"></i><?php _e('Choose File', 'hello-elementor-child'); ?>
                                </label>
                                <input type="file" id="doc_data_protection" class="form-control d-none file-input-translated" accept="application/pdf">
                                <span class="form-control file-name-display text-muted small"><?php _e('No file chosen', 'hello-elementor-child'); ?></span>
                            </div>
                            <small class="timer-text d-block mt-1 text-danger"></small>
                        </div>

                        <div class="doc-status mt-2 small"></div>
                    </div>
                </div>

                <!-- 2.3 DNI -->
                <div class="col-md-6 mb-4">
                    <div class="doc-item border rounded p-3 h-100 bg-white" data-doc="dni" id="doc-section-3">
                        <h6 class="fw-bold mb-2">2.3. DNI</h6>
                        <p class="small text-muted mb-3">Ens heu de fer arribar la fotografia del DNI de tots dos per davant i per darrere.</p>

                        <div class="doc-upload custom-file-upload">
                            <label class="form-label small fw-bold">Penjar DNI (PDF/JPG):</label>
                            <div class="input-group input-group-sm">
                                <label class="input-group-text btn btn-outline-primary mb-0 d-flex" for="doc_dni">
                                    <i class="bi bi-upload me-2"></i><?php _e('Choose File', 'hello-elementor-child'); ?>
                                </label>
                                <input type="file" id="doc_dni" class="form-control d-none file-input-translated" accept="application/pdf,image/jpeg,image/png">
                                <span class="form-control file-name-display text-muted small"><?php _e('No file chosen', 'hello-elementor-child'); ?></span>
                            </div>
                        </div>

                        <div class="doc-status mt-2 small"></div>
                    </div>
                </div>

                <!-- 2.4 Pressupost firmat -->
                <div class="col-md-6 mb-4">
                    <div class="doc-item border rounded p-3 h-100 bg-white" data-doc="budget_signed" id="doc-section-4">
                        <h6 class="fw-bold mb-2">2.4. Pressupost signat</h6>
                        <p class="small text-muted mb-3">Ens heu de fer arribar el PDF del pressupost signat que us haurem enviat nosaltres prèviament per email.</p>

                        <div class="doc-upload custom-file-upload">
                            <label class="form-label small fw-bold">Penjar Pressupost (PDF/JPG):</label>
                            <div class="input-group input-group-sm">
                                <label class="input-group-text btn btn-outline-primary mb-0 d-flex" for="doc_budget_signed">
                                    <i class="bi bi-upload me-2"></i><?php _e('Choose File', 'hello-elementor-child'); ?>
                                </label>
                                <input type="file" id="doc_budget_signed" class="form-control d-none file-input-translated" accept="application/pdf,image/jpeg,image/png">
                                <span class="form-control file-name-display text-muted small"><?php _e('No file chosen', 'hello-elementor-child'); ?></span>
                            </div>
                        </div>

                        <div class="doc-status mt-2 small"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- <button type="button" class="btn btn-success save-tab" data-tab="3">Save</button> -->
</div>
