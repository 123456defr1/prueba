<p class="text-muted">Gestión de documentos nacionales</p>
</div>
<div class="col-md-4 text-end">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#subirDocModal">
        <i class="bi bi-cloud-upload me-2"></i>Subir Documento
    </button>
</div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (!empty($documentos)): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Tipo</th>
                            <th>Descripción</th>
                            <th>Visibilidad</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($documentos as $doc): ?>
                            <tr>
                                <td>
                                    <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                                    <strong><?= htmlspecialchars($doc['nombre']) ?></strong>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= strtoupper($doc['tipo']) ?></span>
                                </td>
                                <td>
                                    <small
                                        class="text-muted"><?= htmlspecialchars(substr($doc['descripcion'] ?? '', 0, 50)) ?></small>
                                </td>
                                <td>
                                    <?php if ($doc['visible_publico']): ?>
                                        <span class="badge bg-success"><i class="bi bi-eye"></i> Público</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning"><i class="bi bi-eye-slash"></i> Privado</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small><?= date('d/m/Y', strtotime($doc['fecha_creacion'])) ?></small>
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>uploads/documentos/<?= $doc['archivo'] ?>"
                                        class="btn btn-sm btn-outline-primary" target="_blank">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">No hay documentos registrados</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Subir Documento -->
<div class="modal fade" id="subirDocModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="procesar_documento.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Subir Documento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre del Documento</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Archivo</label>
                        <input type="file" name="archivo" class="form-control" required>
                        <small class="text-muted">Formatos permitidos: PDF, DOC, DOCX, XLS, XLSX</small>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="visible_publico" value="1"
                                id="publicoCheck">
                            <label class="form-check-label" for="publicoCheck">
                                Visible para todos (público)
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Subir</button>
                </div>
            </form>
        </div>
    </div>
</div>