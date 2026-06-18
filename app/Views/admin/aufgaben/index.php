<?= $this->extend('layout/admin') ?>
<?= $this->section('title') ?>Aufgaben<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Aufgaben</h1>
    <a href="<?= site_url('admin/aufgaben/neu') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Neue Aufgabe
    </a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Station</th>
                    <th>Frage</th>
                    <th>Korrekte Antwort</th>
                    <th>Punkte</th>
                    <th style="width:180px;">Aktionen</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($aufgaben)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Keine Aufgaben vorhanden.</td></tr>
                <?php else: ?>
                    <?php foreach ($aufgaben as $a): ?>
                        <tr>
                            <td><?= (int) $a['id'] ?></td>
                            <td><span class="badge bg-info"><?= esc($a['station_name']) ?></span></td>
                            <td><?= esc(mb_strimwidth($a['frage'], 0, 80, '…')) ?></td>
                            <td><code><?= esc($a['korrekte_antwort']) ?></code></td>
                            <td><strong><?= (int) $a['punkte'] ?></strong></td>
                            <td>
                                <a href="<?= site_url('admin/aufgaben/bearbeiten/' . $a['id']) ?>"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= site_url('admin/aufgaben/loeschen/' . $a['id']) ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Aufgabe wirklich löschen?');">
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
