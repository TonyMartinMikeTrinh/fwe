<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>Registrieren<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h3 class="card-title mb-4 text-center">
                    <i class="bi bi-person-plus"></i> Registrierung
                </h3>

                <form method="post" action="<?= site_url('registrieren') ?>">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="benutzername" class="form-label">Benutzername *</label>
                        <input type="text" class="form-control" id="benutzername" name="benutzername"
                               value="<?= old('benutzername') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">E-Mail *</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?= old('email') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="passwort" class="form-label">Passwort *</label>
                        <input type="password" class="form-control" id="passwort" name="passwort" required>
                        <small class="text-muted">Mindestens 6 Zeichen.</small>
                    </div>

                    <div class="mb-3">
                        <label for="passwort2" class="form-label">Passwort wiederholen *</label>
                        <input type="password" class="form-control" id="passwort2" name="passwort2" required>
                    </div>

                    <div class="mb-3">
                        <label for="gruppenname" class="form-label">Gruppenname (optional)</label>
                        <input type="text" class="form-control" id="gruppenname" name="gruppenname"
                               value="<?= old('gruppenname') ?>">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Registrieren</button>
                </form>

                <p class="text-center mt-3 mb-0">
                    Bereits ein Konto? <a href="<?= site_url('login') ?>">Login</a>
                </p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
