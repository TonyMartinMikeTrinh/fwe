<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>Startseite<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row align-items-center">
    <div class="col-md-7">
        <h1 class="display-4 fw-bold text-primary">Willkommen zur Stadtrallye!</h1>
        <p class="lead">
            Entdecke die Stadt, löse spannende Aufgaben an verschiedenen Stationen und
            sammle Punkte für dein Team. Wer schafft es ganz nach oben aufs Leaderboard?
        </p>
        <hr class="my-4">
        <?php if (session()->get('teilnehmer_id')): ?>
            <a href="<?= site_url('stationen') ?>" class="btn btn-primary btn-lg">
                <i class="bi bi-geo-alt"></i> Zu den Stationen
            </a>
            <a href="<?= site_url('leaderboard') ?>" class="btn btn-outline-primary btn-lg">
                <i class="bi bi-trophy"></i> Leaderboard
            </a>
        <?php else: ?>
            <a href="<?= site_url('registrieren') ?>" class="btn btn-primary btn-lg">
                <i class="bi bi-person-plus"></i> Jetzt registrieren
            </a>
            <a href="<?= site_url('login') ?>" class="btn btn-outline-primary btn-lg">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
        <?php endif; ?>
    </div>
    <div class="col-md-5 text-center">
        <i class="bi bi-map" style="font-size: 12rem; color: #0d6efd;"></i>
    </div>
</div>

<div class="row g-4 mt-5">
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-1-circle-fill text-primary" style="font-size: 3rem;"></i>
                <h5 class="card-title mt-3">Registrieren</h5>
                <p class="card-text">Lege ein Konto an und wähle einen Gruppennamen.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-2-circle-fill text-primary" style="font-size: 3rem;"></i>
                <h5 class="card-title mt-3">Stationen besuchen</h5>
                <p class="card-text">Löse Aufgaben an verschiedenen Orten der Stadt.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-3-circle-fill text-primary" style="font-size: 3rem;"></i>
                <h5 class="card-title mt-3">Punkte sammeln</h5>
                <p class="card-text">Klettere im Leaderboard nach oben.</p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
