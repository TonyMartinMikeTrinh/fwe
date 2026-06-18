<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>Login<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h3 class="card-title mb-4 text-center">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </h3>

                <form method="post" action="<?= site_url('login') ?>">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="benutzername" class="form-label">Benutzername</label>
                        <input type="text" class="form-control" id="benutzername" name="benutzername"
                               value="<?= old('benutzername') ?>" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="passwort" class="form-label">Passwort</label>
                        <input type="password" class="form-control" id="passwort" name="passwort" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>

                <p class="text-center mt-3 mb-0">
                    Noch kein Konto? <a href="<?= site_url('registrieren') ?>">Jetzt registrieren</a>
                </p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
