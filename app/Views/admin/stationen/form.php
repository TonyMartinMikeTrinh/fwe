<?= $this->extend('layout/admin') ?>
<?= $this->section('title') ?><?= $station ? 'Station bearbeiten' : 'Neue Station' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="mb-4"><?= $station ? 'Station bearbeiten' : 'Neue Station' ?></h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="post" action="<?= $action ?>">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Name *</label>
                <input type="text" class="form-control" name="name" required
                       value="<?= esc(old('name', $station['name'] ?? '')) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Beschreibung</label>
                <textarea class="form-control" name="beschreibung" rows="4"><?= esc(old('beschreibung', $station['beschreibung'] ?? '')) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Adresse</label>
                <input type="text" class="form-control" name="adresse"
                       value="<?= esc(old('adresse', $station['adresse'] ?? '')) ?>">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Latitude</label>
                    <input type="text" class="form-control" name="latitude"
                           value="<?= esc(old('latitude', $station['latitude'] ?? '')) ?>" placeholder="z.B. 49.7596">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Longitude</label>
                    <input type="text" class="form-control" name="longitude"
                           value="<?= esc(old('longitude', $station['longitude'] ?? '')) ?>" placeholder="z.B. 6.6442">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Reihenfolge</label>
                <input type="number" class="form-control" name="reihenfolge"
                       value="<?= esc(old('reihenfolge', $station['reihenfolge'] ?? 0)) ?>">
            </div>

            <div class="form-check mb-4">
                <input type="checkbox" class="form-check-input" name="aktiv" value="1" id="aktiv"
                       <?= old('aktiv', $station['aktiv'] ?? 1) ? 'checked' : '' ?>>
                <label class="form-check-label" for="aktiv">Station aktiv</label>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Speichern
            </button>
            <a href="<?= site_url('admin/stationen') ?>" class="btn btn-secondary">Abbrechen</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
