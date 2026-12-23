// Keeps the session alive while the tab is open. The call must come from the browser,
// because the backend renews the session in this answer.
async function keepSessionAlive() {
    try {
        const response = await fetch("/api/me", {cache: "no-store"});
        if (response.status === 401 || response.status === 403) {
            location.reload();
        }
    } catch {
        // No connection right now. The next call tries again.
    }
}

keepSessionAlive();
setInterval(keepSessionAlive, 5*60*1000);
