<?php $currentPage = $_SERVER["SCRIPT_NAME"]; ?>
<header class="site-header" lang="de">
    <nav class="navbar navbar-expand-sm bg-white border-bottom py-3" aria-label="Hauptnavigation">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold me-0 me-sm-4" href="/index.php">
                <img src="/assets/book.svg" width="34" height="34" alt="">
                Lernzeit
            </a>
            <?php if($user): ?>
            <form class="order-sm-last ms-auto d-flex align-items-center gap-2" method="post" action="/api/auth/logout">
                <span class="d-none d-md-inline"><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></span>
                <button class="btn btn-outline-primary" type="submit">Abmelden</button>
            </form>
            <?php else: ?>
            <a class="btn btn-primary order-sm-last ms-auto px-3" href="/pages/login/login.php"<?= $currentPage === "/pages/login/login.php" ? ' aria-current="page"' : "" ?>>
                <svg class="d-none d-sm-block" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 4h6v16h-6M3 12h12m-5-5 5 5-5 5"/>
                </svg>
                Login
            </a>
            <?php endif; ?>
            <button class="navbar-toggler ms-2 px-2 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#siteMenu"
                    aria-controls="siteMenu" aria-expanded="false" aria-label="Menü öffnen oder schließen">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="siteMenu">
                <div class="navbar-nav gap-sm-3 pt-2 pt-sm-0">
                    <a class="nav-link" href="/index.php"<?= $currentPage === "/index.php" ? ' aria-current="page"' : "" ?>><?= ($user['role'] ?? null) === 'Student' ? 'Start' : 'Home' ?></a>
                    <?php if (($user['role'] ?? null) === 'Student'): ?>
                    <a class="nav-link" href="/index.php#topicsTitle"<?= $currentPage === "/pages/learn/learn.php" ? ' aria-current="page"' : "" ?>>Meine Fächer</a>
                    <?php elseif (($user['role'] ?? null) === 'Teacher'): ?>
                    <a class="nav-link" href="/pages/classes/classes.php"<?= $currentPage === "/pages/classes/classes.php" ? ' aria-current="page"' : "" ?>>Klassen</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>
