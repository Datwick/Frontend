<?php
require __DIR__ . '/auth/session.php';
$isStudent = ($user['role'] ?? null) === 'Student';
?>

<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home | Lernzeit</title>
    <link rel="preload" href="assets/fonts/plus-jakarta-sans-latin-wght-normal.woff2" as="font" type="font/woff2"
        crossorigin>
    <link rel="icon" type="image/svg+xml" href="assets/book.svg">
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php require __DIR__ . '/partials/header.php'; ?>

    <main class="container">
        <section class="intro">
            <h1>Willkommen bei Lernzeit</h1>
            <p class="text-secondary fs-5 mb-4">Wiederhole den Stoff aus der Berufsschule mit kurzen Lernkarten.</p>
            <?php if ($isStudent): ?>
            <a class="btn btn-primary px-4 py-2" href="#topicsTitle">
                Fächer ansehen
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 12h16m-7-7 7 7-7 7" />
                </svg>
            </a>
            <?php elseif (!$user): ?>
            <a class="btn btn-primary px-4 py-2" href="/pages/login/login.php">Anmelden</a>
            <?php else: ?>
            <a class="btn btn-primary px-4 py-2" href="/pages/classes/classes.php">Klassen ansehen</a>
            <?php endif; ?>
        </section>

        <?php if ($isStudent): ?>
        <section class="pb-5" aria-labelledby="topicsTitle">
            <h2 class="h4 mb-4" id="topicsTitle">Meine Fächer</h2>
            <p class="text-secondary">Die Fachübersicht ist derzeit nicht verfügbar.</p>
        </section>
        <?php endif; ?>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
