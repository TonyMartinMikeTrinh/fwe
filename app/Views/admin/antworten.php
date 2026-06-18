<?= $this->extend('layout/admin') ?>
<?= $this->section('title') ?>Antworten<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="mb-4">Alle Antworten</h1>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Zeitpunkt</th>
                    <th>Teilnehmer</th>
                    <th>Station</th>
                    <th>Frage</th>
                    <th>Antwort</th>
                    <th>Status</th>
                    <th class="text-end">Punkte</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($antworten)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Noch keine Antworten abgegeben.</td></tr>
                <?php else: ?>
                    <?php foreach ($antworten as $a): ?>
                        <tr>
                            <td><small><?= esc($a['beantwortet_am']) ?></small></td>
                            <td><?= esc($a['benutzername']) ?></td>
                            <td><span class="badge bg-info"><?= esc($a['station_name']) ?></span></td>
                            <td><?= esc(mb_strimwidth($a['frage'], 0, 60, '…')) ?></td>
                            <td><code><?= esc($a['gegebene_antwort']) ?></code></td>
                            <td>
                                <?php if ($a['ist_korrekt']): ?>
                                    <span class="badge bg-success">✓ korrekt</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">✗ falsch</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end"><strong><?= (int) $a['erhaltene_punkte'] ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
