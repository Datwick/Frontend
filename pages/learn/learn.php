<?php
require __DIR__ . '/../../auth/session.php';
if (!$user) {
    header('Location: /pages/login/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lernen | Lernzeit</title>
    <link rel="preload" href="../../assets/fonts/plus-jakarta-sans-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="icon" type="image/svg+xml" href="../../assets/book.svg">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <?php require __DIR__ . '/../../partials/header.php'; ?>

    <main class="container lesson">
        <a href="../../index.php" class="text-decoration-none">← Zur Themenübersicht</a>
        <h1 class="h2 mt-4 mb-4" id="lessonTitle">Alle Lernkarten</h1>
        <section class="card p-4 p-sm-5" aria-labelledby="question">
            <div aria-live="polite">
                <p class="text-secondary small" id="counter"></p>
                <h2 class="h4 lh-base mb-4" id="question"></h2>
                <p class="border-top pt-4 mb-4" id="answer" hidden></p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-outline-secondary" type="button" id="previous">Zurück</button>
                <button class="btn btn-primary" type="button" id="next">Antwort zeigen</button>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../../partials/footer.php'; ?>
    <script src="topics.php"></script>
    <script src="learn.js"></script>
</body>
</html>
