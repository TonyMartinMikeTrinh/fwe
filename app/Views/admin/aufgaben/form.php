<?= $this->extend('layout/admin') ?>
<?= $this->section('title') ?><?= $aufgabe ? 'Aufgabe bearbeiten' : 'Neue Aufgabe' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="mb-4"><?= $aufgabe ? 'Aufgabe bearbeiten' : 'Neue Aufgabe' ?></h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="post" action="<?= $action ?>">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Station *</label>
                <select class="form-select" name="station_id" required>
                    <option value="">– bitte wählen –</option>
                    <?php foreach ($stationen as $s): ?>
                        <option value="<?= $s['id'] ?>"
                            <?= old('station_id', $aufgabe['station_id'] ?? '') == $s['id'] ? 'selected' : '' ?>>
                            <?= esc($s['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Frage *</label>
                <textarea class="form-control" name="frage" rows="3" required><?= esc(old('frage', $aufgabe['frage'] ?? '')) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Korrekte Antwort *</label>
                <input type="text" class="form-control" name="korrekte_antwort" required
                       value="<?= esc(old('korrekte_antwort', $aufgabe['korrekte_antwort'] ?? '')) ?>">
                <small class="text-muted">Vergleich erfolgt case-insensitive und ohne führende/abschließende Leerzeichen.</small>
            </div>

            <div class="mb-4">
                <label class="form-label">Punkte</label>
                <input type="number" class="form-control" name="punkte" min="0"
                       value="<?= esc(old('punkte', $aufgabe['punkte'] ?? 10)) ?>">
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Speichern
            </button>
            <a href="<?= site_url('admin/aufgaben') ?>" class="btn btn-secondary">Abbrechen</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
