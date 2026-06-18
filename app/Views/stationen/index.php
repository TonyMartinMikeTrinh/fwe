<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>Stationen<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="mb-4"><i class="bi bi-geo-alt-fill text-primary"></i> Stationen</h1>

<?php if (empty($stationen)): ?>
    <div class="alert alert-info">Aktuell sind keine Stationen verfügbar.</div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($stationen as $s): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0"><?= esc($s['name']) ?></h5>
                            <span class="badge bg-primary">#<?= esc($s['reihenfolge']) ?></span>
                        </div>
                        <?php if ($s['adresse']): ?>
                            <p class="text-muted small mb-2">
                                <i class="bi bi-pin-map"></i> <?= esc($s['adresse']) ?>
                            </p>
                        <?php endif; ?>
                        <p class="card-text"><?= esc(mb_strimwidth($s['beschreibung'] ?? '', 0, 120, '…')) ?></p>
                    </div>
                    <div class="card-footer bg-white border-0">
                        <a href="<?= site_url('station/' . $s['id']) ?>" class="btn btn-primary w-100">
                            Zur Station <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
