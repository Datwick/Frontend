<?php
require __DIR__ . "/../../auth/session.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Page not found | Lernzeit</title>
    <link rel="preload" href="../../assets/fonts/plus-jakarta-sans-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="icon" type="image/svg+xml" href="../../assets/book.svg">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <?php require __DIR__ . '/../../partials/header.php'; ?>
    <main class="container py-4">
        <h1>404 - Page not found</h1>
        <p>The requested page could not be found.</p>
        <a href="../../index.php">Back to home</a>
    </main>

    <?php require __DIR__ . '/../../partials/footer.php'; ?>
</body>
</html>
