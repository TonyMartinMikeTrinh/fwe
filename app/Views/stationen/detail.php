<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?><?= esc($station['name']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<a href="<?= site_url('stationen') ?>" class="btn btn-link mb-3">
    <i class="bi bi-arrow-left"></i> Zurück zur Übersicht
</a>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h2 class="card-title"><?= esc($station['name']) ?></h2>
        <?php if ($station['adresse']): ?>
            <p class="text-muted"><i class="bi bi-pin-map-fill"></i> <?= esc($station['adresse']) ?></p>
        <?php endif; ?>
        <?php if ($station['beschreibung']): ?>
            <p class="card-text"><?= nl2br(esc($station['beschreibung'])) ?></p>
        <?php endif; ?>
    </div>
</div>

<h3 class="mb-3"><i class="bi bi-puzzle"></i> Aufgaben</h3>

<?php if (empty($aufgaben)): ?>
    <div class="alert alert-info">Für diese Station sind noch keine Aufgaben hinterlegt.</div>
<?php else: ?>
    <?php foreach ($aufgaben as $a): ?>
        <?php $bereits = $beantwortet[$a['id']] ?? null; ?>
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 class="mb-0">Frage</h5>
                    <span class="badge bg-warning text-dark"><?= (int) $a['punkte'] ?> Punkte</span>
                </div>
                <p class="card-text"><?= nl2br(esc($a['frage'])) ?></p>

                <?php if ($bereits): ?>
                    <?php if ($bereits['ist_korrekt']): ?>
                        <div class="alert alert-success mb-0">
                            <i class="bi bi-check-circle-fill"></i>
                            <strong>Bereits korrekt beantwortet.</strong>
                            Du hast <?= (int) $bereits['erhaltene_punkte'] ?> Punkte erhalten.
                        </div>
                    <?php else: ?>
                        <div class="alert alert-danger mb-0">
                            <i class="bi bi-x-circle-fill"></i>
                            Deine Antwort war leider falsch. Eine erneute Eingabe ist nicht möglich.
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <form method="post" action="<?= site_url('antwort/' . $a['id']) ?>">
                        <?= csrf_field() ?>
                        <div class="input-group">
                            <input type="text" class="form-control" name="antwort"
                                   placeholder="Deine Antwort..." required maxlength="255">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Antworten
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
<?= $this->endSection() ?>
