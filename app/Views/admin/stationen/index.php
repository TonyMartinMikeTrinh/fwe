<?= $this->extend('layout/admin') ?>
<?= $this->section('title') ?>Stationen<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Stationen</h1>
    <a href="<?= site_url('admin/stationen/neu') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Neue Station
    </a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Adresse</th>
                    <th>Reihenfolge</th>
                    <th>Status</th>
                    <th style="width:220px;">Aktionen</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($stationen)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Keine Stationen vorhanden.</td></tr>
                <?php else: ?>
                    <?php foreach ($stationen as $s): ?>
                        <tr>
                            <td><?= (int) $s['id'] ?></td>
                            <td><strong><?= esc($s['name']) ?></strong></td>
                            <td><?= esc($s['adresse'] ?: '–') ?></td>
                            <td><?= (int) $s['reihenfolge'] ?></td>
                            <td>
                                <?php if ($s['aktiv']): ?>
                                    <span class="badge bg-success">aktiv</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">inaktiv</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= site_url('admin/stationen/toggle/' . $s['id']) ?>"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-toggle-on"></i>
                                </a>
                                <a href="<?= site_url('admin/stationen/bearbeiten/' . $s['id']) ?>"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Bearbeiten
                                </a>
                                <a href="<?= site_url('admin/stationen/loeschen/' . $s['id']) ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Station wirklich löschen? Alle Aufgaben gehen verloren!');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
