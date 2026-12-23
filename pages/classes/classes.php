<?php
require __DIR__ . '/../../auth/session.php';
if (!$user) {
    header('Location: /pages/login/login.php');
    exit;
}
if ($user['role'] !== 'Teacher') {
    header('Location: /index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Klassen | Lernzeit</title>
    <link rel="preload" href="../../assets/fonts/plus-jakarta-sans-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="icon" type="image/svg+xml" href="../../assets/book.svg">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <?php require __DIR__ . '/../../partials/header.php'; ?>

    <main class="container py-4 py-sm-5">
        <h1 class="h2 mb-4">Klassen</h1>
        <p id="classStatus" role="status">Klassen werden geladen …</p>
        <button class="btn btn-outline-primary mb-3" type="button" id="retryClasses" hidden>Erneut versuchen</button>
        <div class="row row-cols-1 row-cols-md-3 g-3" id="classList"></div>
        <template id="classTemplate">
            <div class="col">
                <article class="card h-100 p-4 text-break">
                    <h2 class="h5 mb-2"></h2>
                    <p class="text-secondary mb-0"></p>
                </article>
            </div>
        </template>
    </main>

    <?php require __DIR__ . '/../../partials/footer.php'; ?>
    <script type="module" src="classes.js"></script>
</body>
</html>
