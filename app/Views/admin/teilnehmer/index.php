<?= $this->extend('layout/admin') ?>
<?= $this->section('title') ?>Teilnehmer<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="mb-4">Teilnehmer</h1>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Benutzername</th>
                    <th>E-Mail</th>
                    <th>Gruppe</th>
                    <th>Registriert am</th>
                    <th style="width:120px;">Aktion</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($teilnehmer)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Keine Teilnehmer registriert.</td></tr>
                <?php else: ?>
                    <?php foreach ($teilnehmer as $t): ?>
                        <tr>
                            <td><?= (int) $t['id'] ?></td>
                            <td><strong><?= esc($t['benutzername']) ?></strong></td>
                            <td><?= esc($t['email']) ?></td>
                            <td><?= esc($t['gruppenname'] ?: '–') ?></td>
                            <td><small><?= esc($t['registriert_am']) ?></small></td>
                            <td>
                                <a href="<?= site_url('admin/teilnehmer/loeschen/' . $t['id']) ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Teilnehmer wirklich löschen?');">
                                    <i class="bi bi-trash"></i> Löschen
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
