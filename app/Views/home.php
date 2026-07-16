<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>Team 18 – Startseite<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="text-center my-4">
    <h1 class="display-4 fw-bold text-primary">Team 18</h1>
    <p class="lead">Wähle eine Anwendung:</p>
</div>

<div class="row g-4 justify-content-center">
    <!-- FlightMeet -->
    <div class="col-md-5">
        <div class="card h-100 shadow-sm text-center">
            <div class="card-body d-flex flex-column">
                <i class="bi bi-airplane-engines text-primary" style="font-size: 4rem;"></i>
                <h2 class="card-title mt-3">FlightMeet</h2>
                <p class="card-text flex-grow-1">
                    Flugtreffen, Nachrichten, Personen &amp; Umsätze –
                    die dynamische React-App mit KI-generierter UI.
                </p>
                <a href="/flightmeet-react/" class="btn btn-primary btn-lg">
                    <i class="bi bi-box-arrow-up-right"></i> FlightMeet öffnen
                </a>
            </div>
        </div>
    </div>

    <!-- Stadtrallye -->
    <div class="col-md-5">
        <div class="card h-100 shadow-sm text-center">
            <div class="card-body d-flex flex-column">
                <i class="bi bi-map text-primary" style="font-size: 4rem;"></i>
                <h2 class="card-title mt-3">Stadtrallye</h2>
                <p class="card-text flex-grow-1">
                    Entdecke die Stadt, löse Aufgaben an verschiedenen Stationen
                    und sammle Punkte fürs Leaderboard.
                </p>
                <?php if (session()->get('teilnehmer_id')): ?>
                    <a href="<?= site_url('stationen') ?>" class="btn btn-primary btn-lg">
                        <i class="bi bi-geo-alt"></i> Zu den Stationen
                    </a>
                    <a href="<?= site_url('leaderboard') ?>" class="btn btn-outline-primary btn-lg mt-2">
                        <i class="bi bi-trophy"></i> Leaderboard
                    </a>
                <?php else: ?>
                    <a href="<?= site_url('registrieren') ?>" class="btn btn-primary btn-lg">
                        <i class="bi bi-person-plus"></i> Registrieren
                    </a>
                    <a href="<?= site_url('login') ?>" class="btn btn-outline-primary btn-lg mt-2">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
