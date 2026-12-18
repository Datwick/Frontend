<?php
require __DIR__ . '/auth/session.php';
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
            <a class="btn btn-primary px-4 py-2" href="pages/learn/learn.php">
                Lernen starten
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 12h16m-7-7 7 7-7 7" />
                </svg>
            </a>
        </section>

        <?php if ($user): ?>
        <section class="pb-5" aria-labelledby="topicsTitle">
            <h2 class="h4 mb-4" id="topicsTitle">Themen</h2>
            <div class="row row-cols-1 row-cols-md-3 g-3 g-lg-4" id="topics"></div>
            <template id="topicTemplate">
                <div class="col">
                    <a class="card topic h-100 p-4 text-decoration-none">
                        <svg class="topic-icon mb-4" width="46" height="46" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <use></use>
                        </svg>
                        <h3 class="h5 mb-2"></h3>
                        <div class="d-flex align-items-center justify-content-between text-secondary">
                            <span></span>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 12h16m-7-7 7 7-7 7" />
                            </svg>
                        </div>
                    </a>
                </div>
            </template>
            <svg class="d-none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <symbol id="code" viewBox="0 0 24 24">
                    <path d="m7 7-5 5 5 5m10-10 5 5-5 5M14 4l-4 16" />
                </symbol>
                <symbol id="database" viewBox="0 0 24 24">
                    <ellipse cx="12" cy="5" rx="8" ry="3" />
                    <path d="M4 5v14a8 3 0 0 0 16 0V5M4 12a8 3 0 0 0 16 0" />
                </symbol>
                <symbol id="network" viewBox="0 0 24 24">
                    <rect x="9" y="2" width="6" height="6" rx="1" />
                    <rect x="2" y="16" width="6" height="6" rx="1" />
                    <rect x="16" y="16" width="6" height="6" rx="1" />
                    <path d="M12 8v4M5 16v-4h14v4" />
                </symbol>
            </svg>
        </section>
        <?php endif; ?>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
    <?php if ($user): ?>
    <script src="pages/learn/topics.php"></script>
    <script src="home.js"></script>
    <?php endif; ?>
</body>

</html>
