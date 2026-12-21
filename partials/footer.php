<footer class="site-footer" lang="de">
    <div class="container d-flex flex-column flex-sm-row justify-content-sm-between align-items-center gap-1 text-secondary py-3">
        <small class="d-inline-flex align-items-center gap-2">
            © 2026 Lernzeit
            <span aria-hidden="true">·</span>
            <span class="d-inline-flex align-items-center">
                von
                <img class="object-fit-cover" src="/assets/datwick-logo.png"
                     width="114" height="22" alt="datwick">
            </span>
        </small>
        <button type="button" class="help-link d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#accountHelp">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9.5"/>
                <path d="M9 9a3 3 0 1 1 4.5 2.6C12.4 12.2 12 12.7 12 14m0 3h.01"/>
            </svg>
            Hilfe zur Anmeldung
        </button>
    </div>
    <div class="modal fade" id="accountHelp" tabindex="-1" aria-labelledby="helpTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="helpTitle">Hilfe zur Anmeldung</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Schließen"></button>
                </div>
                <div class="modal-body">
                    <p>Melde dich mit deinem Microsoft-Schulkonto der BS Linz 2 an.</p>
                    <p class="mb-0">Bei fehlender Freigabe wende dich an die IT der Schule.</p>
                </div>
            </div>
        </div>
    </div>
</footer>
<script src="/node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<?php if ($user): ?>
<script src="/auth/keepalive.js"></script>
<?php endif; ?>
