<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>Leaderboard<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="mb-4"><i class="bi bi-trophy-fill text-warning"></i> Leaderboard</h1>

<?php if (empty($eintraege)): ?>
    <div class="alert alert-info">Noch keine Teilnehmer registriert.</div>
<?php else: ?>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-primary">
                    <tr>
                        <th style="width:80px;">Rang</th>
                        <th>Benutzername</th>
                        <th>Gruppe</th>
                        <th class="text-end">Gelöste Aufgaben</th>
                        <th class="text-end">Punkte</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($eintraege as $i => $e): ?>
                        <?php $rang = $i + 1; ?>
                        <tr>
                            <td>
                                <?php if ($rang === 1): ?>
                                    <span class="badge bg-warning text-dark fs-6">🥇 1</span>
                                <?php elseif ($rang === 2): ?>
                                    <span class="badge bg-secondary fs-6">🥈 2</span>
                                <?php elseif ($rang === 3): ?>
                                    <span class="badge text-dark fs-6" style="background:#cd7f32;">🥉 3</span>
                                <?php else: ?>
                                    <strong><?= $rang ?></strong>
                                <?php endif; ?>
                            </td>
                            <td><?= esc($e['benutzername']) ?></td>
                            <td><?= esc($e['gruppenname'] ?: '–') ?></td>
                            <td class="text-end"><?= (int) $e['geloeste_aufgaben'] ?></td>
                            <td class="text-end"><strong><?= (int) $e['gesamtpunkte'] ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
