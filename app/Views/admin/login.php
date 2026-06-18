<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin-Login · Stadtrallye</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex align-items-center min-vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>

            <div class="card shadow">
                <div class="card-body p-4">
                    <h3 class="card-title mb-4 text-center">
                        <i class="bi bi-shield-lock-fill"></i> Admin-Login
                    </h3>

                    <form method="post" action="<?= site_url('admin/login') ?>">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label class="form-label">Benutzername</label>
                            <input type="text" class="form-control" name="benutzername"
                                   value="<?= old('benutzername') ?>" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Passwort</label>
                            <input type="password" class="form-control" name="passwort" required>
                        </div>

                        <button type="submit" class="btn btn-dark w-100">Login</button>
                    </form>

                    <p class="text-center mt-3 mb-0">
                        <a href="<?= site_url('/') ?>" class="text-decoration-none">
                            <i class="bi bi-arrow-left"></i> Zurück zur Hauptseite
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
