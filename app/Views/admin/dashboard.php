<?= $this->extend('layout/admin') ?>
<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="mb-4">Dashboard</h1>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card text-bg-primary shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-uppercase">Stationen</h6>
                        <h2 class="mb-0"><?= (int) $anzahlStationen ?></h2>
                    </div>
                    <i class="bi bi-geo-alt-fill" style="font-size:3rem; opacity:.5;"></i>
                </div>
            </div>
            <a href="<?= site_url('admin/stationen') ?>" class="card-footer text-white text-decoration-none">
                Verwalten <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-success shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-uppercase">Aufgaben</h6>
                        <h2 class="mb-0"><?= (int) $anzahlAufgaben ?></h2>
                    </div>
                    <i class="bi bi-puzzle-fill" style="font-size:3rem; opacity:.5;"></i>
                </div>
            </div>
            <a href="<?= site_url('admin/aufgaben') ?>" class="card-footer text-white text-decoration-none">
                Verwalten <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-info shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-uppercase">Teilnehmer</h6>
                        <h2 class="mb-0"><?= (int) $anzahlTeilnehmer ?></h2>
                    </div>
                    <i class="bi bi-people-fill" style="font-size:3rem; opacity:.5;"></i>
                </div>
            </div>
            <a href="<?= site_url('admin/teilnehmer') ?>" class="card-footer text-white text-decoration-none">
                Verwalten <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-warning shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-uppercase">Antworten</h6>
                        <h2 class="mb-0"><?= (int) $anzahlAntworten ?></h2>
                    </div>
                    <i class="bi bi-chat-square-text-fill" style="font-size:3rem; opacity:.5;"></i>
                </div>
            </div>
            <a href="<?= site_url('admin/antworten') ?>" class="card-footer text-dark text-decoration-none">
                Anzeigen <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
