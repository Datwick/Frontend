<?php
require __DIR__ . "/../../auth/session.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Example | Lernzeit</title>
    <link rel="preload" href="../../assets/fonts/plus-jakarta-sans-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="icon" type="image/svg+xml" href="../../assets/book.svg">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="example.css">
</head>
<body>
    <?php require __DIR__ . '/../../partials/header.php'; ?>
    <main class="container py-4">
        <h1 class="example-heading">Example page</h1>
        <button id="exampleButton" type="button" class="btn btn-primary">Load example data</button>
        <p id="exampleMessage" class="mt-3" role="status">Click the button to load local JSON.</p>
        <a href="../../index.php">Back to home</a>
    </main>

    <?php require __DIR__ . '/../../partials/footer.php'; ?>
    <script type="module" src="example.js"></script>
</body>
</html>
