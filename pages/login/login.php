<?php
require __DIR__ . '/../../auth/session.php';
if ($user) {
    header('Location: /index.php');
    exit;
}
$loginError = $_SESSION['loginError'] ?? null;
unset($_SESSION['loginError']);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Anmelden | Lernzeit</title>
    <link rel="preload" href="../../assets/fonts/plus-jakarta-sans-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="icon" type="image/svg+xml" href="../../assets/book.svg">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <?php require __DIR__ . '/../../partials/header.php'; ?>

    <main class="container account">
        <section class="card p-4 p-sm-5" aria-labelledby="accountTitle">
            <h1 class="h3 mb-3" id="accountTitle">Anmelden</h1>
            <p class="text-secondary">Verwende dein Microsoft-Schulkonto der BS Linz 2.</p>
            <?php if (!$loginConfigured): ?>
                <p class="alert alert-secondary mb-0">Die Microsoft-Anmeldung ist noch nicht eingerichtet.</p>
            <?php else: ?>
                <?php if ($loginError): ?>
                    <p class="alert alert-danger" role="alert">
                        <?= $loginError === 'denied'
                            ? 'Für dieses Konto fehlt die Freigabe der BS Linz 2.'
                            : 'Anmeldung fehlgeschlagen. Bitte versuche es erneut.' ?>
                    </p>
                <?php endif; ?>
                <a class="btn btn-primary" href="/auth/callback.php?start=1">Mit Microsoft anmelden</a>
            <?php endif; ?>
        </section>
    </main>
    <?php require __DIR__ . '/../../partials/footer.php'; ?>

</body>
</html>
