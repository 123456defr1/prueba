<div class="col-md-6 col-lg-4">
    <div class="card shadow-sm h-100">
        <?php if ($item['tipo'] === 'foto'): ?>
            <!-- Foto -->
            <img src="<?= htmlspecialchars($item['url']) ?>" class="card-img-top" alt="Foto" style="height: 250px; object-fit: cover;">
        <?php else: ?>
            <!-- Video -->
            <div class="ratio ratio-16x9">
                <iframe src="<?= htmlspecialchars($item['url']) ?>" allowfullscreen></iframe>
            </div>
        <?php endif; ?>
        
        <div class="card-body">
            <?php if (!empty($item['titulo'])): ?>
                <h6 class="card-title"><?= htmlspecialchars($item['titulo']) ?></h6>
            <?php endif; ?>
            
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="bi bi-<?= $item['tipo'] === 'foto' ? 'image' : 'play-circle' ?> me-1"></i>
                    <?= ucfirst($item['tipo']) ?>
                </small>
                <small class="text-muted">
                    <?= date('d/m/Y', strtotime($item['fecha_subida'])) ?>
                </small>
            </div>
        </div>
        
        <div class="card-footer bg-light">
            <div class="d-flex gap-2">
                <?php if ($item['tipo'] === 'foto'): ?>
                    <a href="<?= htmlspecialchars($item['url']) ?>" class="btn btn-sm btn-outline-primary flex-fill" target="_blank">
                        <i class="bi bi-arrows-fullscreen"></i> Ver
                    </a>
                <?php endif; ?>
                <button class="btn btn-sm btn-outline-danger flex-fill" onclick="confirmarEliminar(<?= $item['idmultimedia'] ?>)">
                    <i class="bi bi-trash"></i> Eliminar
                </button>
            </div>
        </div>
    </div>
</div>
