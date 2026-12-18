document.querySelector(".site-header").innerHTML = `
<nav class="navbar navbar-expand-sm bg-white border-bottom py-3" aria-label="Hauptnavigation">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold me-0 me-sm-4" href="index.html">
            <img width="34" height="34" alt="">
            Lernzeit
        </a>
        <a class="btn btn-primary order-sm-last ms-auto px-3" href="pages/login/login.html">
            <svg class="d-none d-sm-block" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M14 4h6v16h-6M3 12h12m-5-5 5 5-5 5"/>
            </svg>
            Login
        </a>
        <button class="navbar-toggler ms-2 px-2 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#siteMenu"
                aria-controls="siteMenu" aria-expanded="false" aria-label="Menü öffnen oder schließen">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="siteMenu">
            <div class="navbar-nav gap-sm-3 pt-2 pt-sm-0">
                <a class="nav-link" href="index.html">Home</a>
                <a class="nav-link" href="pages/learn/learn.html">Lernen</a>
            </div>
        </div>
    </div>
</nav>
`;

// Resolve paths relative to this script, including when opening a local HTML file.
const siteRoot = new URL("../", document.currentScript.src);
const currentPath = location.pathname.replace(/\/$/, "/index.html");
document.querySelector(".navbar-brand img").src = new URL("assets/book.svg", siteRoot);
for (const link of document.querySelectorAll(".site-header a[href]")) {
    link.href = new URL(link.getAttribute("href"), siteRoot).href;
    if (!link.classList.contains("navbar-brand") && link.pathname === currentPath) {
        link.setAttribute("aria-current", "page");
    }
}
